const assert = require('node:assert/strict')
const crypto = require('node:crypto')
const fs = require('node:fs')
const os = require('node:os')
const path = require('node:path')
const { after, before, test } = require('node:test')
const { crearServidor } = require('../server')

let carpetaTemporal
let servidor
let origen

async function crearCliente() {
  let cookie = ''
  let csrf = ''
  const cliente = {
    async preparar() {
      const respuesta = await fetch(origen + '/api/sesion')
      const datos = await respuesta.json()
      const cookies = respuesta.headers.getSetCookie?.() || [respuesta.headers.get('set-cookie') || '']
      cookie = cookies[0].split(';')[0]
      csrf = datos.csrf
      return datos
    },
    async pedir(ruta, opciones = {}) {
      const metodo = opciones.method || 'GET'
      const encabezados = { Accept: 'application/json' }
      if (cookie) encabezados.Cookie = cookie
      if (metodo !== 'GET' && metodo !== 'HEAD' && opciones.sinCsrf !== true) encabezados['X-CSRF-Token'] = csrf
      if (opciones.body !== undefined) encabezados['Content-Type'] = 'application/json'
      const respuesta = await fetch(origen + ruta, {
        method: metodo,
        headers: encabezados,
        body: opciones.body === undefined ? undefined : JSON.stringify(opciones.body)
      })
      const cookies = respuesta.headers.getSetCookie?.() || [respuesta.headers.get('set-cookie') || '']
      if (cookies[0]) cookie = cookies[0].split(';')[0]
      const datos = await respuesta.json()
      if (datos.csrf) csrf = datos.csrf
      return { estado: respuesta.status, datos }
    },
    async entrar(correo, clave) {
      return cliente.pedir('/api/auth/entrar', { method: 'POST', body: { correo, clave } })
    }
  }
  await cliente.preparar()
  return cliente
}

function nuevaFecha(dias) {
  const fecha = new Date()
  fecha.setDate(fecha.getDate() + dias)
  return fecha.toLocaleDateString('sv-SE', { timeZone: 'America/Mexico_City' })
}

async function cuentaEstudiante() {
  const cliente = await crearCliente()
  const respuesta = await cliente.entrar('alumno@jobstart.test', 'Alumno2026!')
  assert.equal(respuesta.estado, 200)
  return cliente
}

async function cuentaPublicador() {
  const cliente = await crearCliente()
  const respuesta = await cliente.entrar('publicador@jobstart.test', 'Publicador2026!')
  assert.equal(respuesta.estado, 200)
  return cliente
}

async function cuentaAdmin() {
  const cliente = await crearCliente()
  const respuesta = await cliente.entrar('admin@jobstart.test', 'AdminJob2026!')
  assert.equal(respuesta.estado, 200)
  return cliente
}

before(async () => {
  carpetaTemporal = fs.mkdtempSync(path.join(os.tmpdir(), 'jobstart-pruebas-'))
  servidor = crearServidor({ rutaBase: path.join(carpetaTemporal, 'pruebas.sqlite') })
  await new Promise(resolver => servidor.listen(0, '127.0.0.1', resolver))
  origen = 'http://127.0.0.1:' + servidor.address().port
})

after(async () => {
  if (servidor) {
    servidor.closeAllConnections()
    await new Promise(resolver => servidor.close(resolver))
    servidor.baseDatos.close()
  }
  if (carpetaTemporal) fs.rmSync(carpetaTemporal, { recursive: true, force: true })
})

test('T-01 el catálogo muestra oportunidades abiertas', async () => {
  const cliente = await crearCliente()
  const respuesta = await cliente.pedir('/api/oportunidades')
  assert.equal(respuesta.estado, 200)
  assert.ok(respuesta.datos.oportunidades.length >= 5)
  assert.ok(respuesta.datos.oportunidades.every(item => item.habilidades.length > 0))
})

test('T-02 el registro y el perfil conservan los cambios', async () => {
  const cliente = await crearCliente()
  const correo = 'estudiante-' + crypto.randomUUID() + '@ejemplo.test'
  const registro = await cliente.pedir('/api/auth/registro', {
    method: 'POST',
    body: { nombre: 'María Ejemplo', correo, clave: 'ClaveSegura2026!' }
  })
  assert.equal(registro.estado, 201)
  const guardado = await cliente.pedir('/api/perfil', {
    method: 'PUT',
    body: {
      nombre: 'María Ejemplo',
      biografia: 'Me interesa crear herramientas sencillas para aprender en equipo.',
      habilidades: ['JavaScript', 'Diseño'],
      github_url: 'https://github.com/ejemplo',
      portafolio_url: '',
      linkedin_url: ''
    }
  })
  assert.equal(guardado.estado, 200)
  const perfil = await cliente.pedir('/api/perfil')
  assert.equal(perfil.datos.perfil.biografia, 'Me interesa crear herramientas sencillas para aprender en equipo.')
  assert.deepEqual(perfil.datos.perfil.habilidades, ['Diseño', 'JavaScript'])
})

test('T-03 el estudiante puede crear, editar y eliminar un proyecto propio', async () => {
  const cliente = await cuentaEstudiante()
  const creado = await cliente.pedir('/api/proyectos', {
    method: 'POST',
    body: {
      titulo: 'Agenda de estudio',
      descripcion: 'Una agenda sencilla para organizar sesiones de estudio en equipo.',
      tecnologias: ['JavaScript', 'SQLite'],
      repositorio_url: 'https://github.com/ejemplo/agenda',
      evidencia_url: ''
    }
  })
  assert.equal(creado.estado, 201)
  const id = creado.datos.proyecto.id
  const editado = await cliente.pedir('/api/proyectos/' + id, {
    method: 'PUT',
    body: {
      titulo: 'Agenda de estudio mejorada',
      descripcion: 'Una agenda sencilla para organizar sesiones de estudio en equipo.',
      tecnologias: ['JavaScript'],
      repositorio_url: 'https://github.com/ejemplo/agenda',
      evidencia_url: ''
    }
  })
  assert.equal(editado.datos.proyecto.titulo, 'Agenda de estudio mejorada')
  const perfil = await cliente.pedir('/api/perfil')
  assert.ok(perfil.datos.perfil.proyectos.some(proyecto => proyecto.id === id))
  const eliminado = await cliente.pedir('/api/proyectos/' + id, { method: 'DELETE' })
  assert.equal(eliminado.estado, 200)
})

test('T-04 una cuenta de estudiante no puede publicar oportunidades', async () => {
  const cliente = await cuentaEstudiante()
  const respuesta = await cliente.pedir('/api/oportunidades', {
    method: 'POST',
    body: {
      titulo: 'Proyecto de estudiante no autorizado',
      organizacion: 'Equipo de prueba',
      tipo: 'Reto corto',
      modalidad: 'Remoto',
      descripcion: 'Una convocatoria creada para comprobar los permisos del sistema.',
      fecha_cierre: nuevaFecha(10),
      habilidades: ['JavaScript']
    }
  })
  assert.equal(respuesta.estado, 403)
})

test('T-05 una segunda postulación idéntica se rechaza', async () => {
  const cliente = await cuentaEstudiante()
  const cuerpo = {
    oportunidad_id: 'oportunidad-datos-verdes',
    mensaje: 'Me interesa aportar con JavaScript y documentar los cambios del equipo.'
  }
  const primera = await cliente.pedir('/api/postulaciones', { method: 'POST', body: cuerpo })
  const segunda = await cliente.pedir('/api/postulaciones', { method: 'POST', body: cuerpo })
  assert.equal(primera.estado, 201)
  assert.equal(segunda.estado, 409)
})

test('T-06 no se puede postular a una oportunidad vencida', async () => {
  const id = 'oportunidad-vencida-prueba'
  servidor.baseDatos.prepare(
    "INSERT INTO oportunidades (id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre) " +
    "VALUES (?, 'demo-publicador', 'Convocatoria ya vencida', 'Equipo de prueba', 'Reto corto', 'Remoto', " +
    "'Oportunidad vencida usada para probar el límite de fecha.', date('now', 'localtime', '-1 day'))"
  ).run(id)
  const cliente = await cuentaEstudiante()
  const respuesta = await cliente.pedir('/api/postulaciones', {
    method: 'POST',
    body: { oportunidad_id: id, mensaje: 'Me interesa participar y aportar en esta actividad.' }
  })
  assert.equal(respuesta.estado, 409)
  const total = servidor.baseDatos.prepare('SELECT COUNT(*) AS total FROM postulaciones WHERE oportunidad_id = ?').get(id).total
  assert.equal(total, 0)
})

test('T-07 el publicador puede crear y editar su convocatoria', async () => {
  const cliente = await cuentaPublicador()
  const creada = await cliente.pedir('/api/oportunidades', {
    method: 'POST',
    body: {
      titulo: 'Prueba de prototipo universitario',
      organizacion: 'Laboratorio de prueba',
      tipo: 'Proyecto universitario',
      modalidad: 'Híbrido',
      descripcion: 'Convocatoria para revisar el flujo de creación y edición del publicador.',
      fecha_cierre: nuevaFecha(12),
      habilidades: ['Figma', 'Diseño']
    }
  })
  assert.equal(creada.estado, 201)
  const actualizada = await cliente.pedir('/api/oportunidades/' + creada.datos.oportunidad.id, {
    method: 'PUT',
    body: {
      titulo: 'Prueba de prototipo universitario final',
      organizacion: 'Laboratorio de prueba',
      tipo: 'Proyecto universitario',
      modalidad: 'Híbrido',
      descripcion: 'Convocatoria para revisar el flujo de creación y edición del publicador.',
      fecha_cierre: nuevaFecha(14),
      habilidades: ['Figma', 'Diseño']
    }
  })
  assert.equal(actualizada.estado, 200)
  assert.equal(actualizada.datos.oportunidad.titulo, 'Prueba de prototipo universitario final')
})

test('T-08 un publicador no puede editar oportunidades ajenas', async () => {
  const sal = Buffer.from('otro-publicador-pruebas').toString('base64')
  const hash = crypto.scryptSync('OtroPublicador2026!', 'otro-publicador-pruebas', 64).toString('hex')
  servidor.baseDatos.prepare('INSERT INTO usuarios (id, nombre, correo, clave_hash, rol) VALUES (?, ?, ?, ?, ?)').run(
    'publicador-ajeno-prueba',
    'Otro publicador',
    'otro-publicador@jobstart.test',
    'scrypt$' + sal + '$' + hash,
    'publicador'
  )
  const cliente = await crearCliente()
  const ingreso = await cliente.entrar('otro-publicador@jobstart.test', 'OtroPublicador2026!')
  assert.equal(ingreso.estado, 200)
  const respuesta = await cliente.pedir('/api/oportunidades/oportunidad-datos-verdes', {
    method: 'PUT',
    body: {
      titulo: 'Intento de edición ajena',
      organizacion: 'Laboratorio de Innovación UG',
      tipo: 'Reto corto',
      modalidad: 'Híbrido',
      descripcion: 'Esta edición no debería guardarse porque el publicador es diferente.',
      fecha_cierre: nuevaFecha(15),
      habilidades: ['JavaScript']
    }
  })
  assert.equal(respuesta.estado, 403)
})

test('T-09 el publicador actualiza el estado de una postulación', async () => {
  servidor.baseDatos.prepare(
    "INSERT INTO oportunidades (id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre) " +
    "VALUES ('oportunidad-estado-prueba', 'demo-publicador', 'Seguimiento de estado de práctica', 'Equipo de prueba', " +
    "'Práctica académica', 'Remoto', 'Convocatoria usada para comprobar el seguimiento de estados.', date('now', 'localtime', '+10 days'))"
  ).run()
  const estudiante = await cuentaEstudiante()
  const creada = await estudiante.pedir('/api/postulaciones', {
    method: 'POST',
    body: {
      oportunidad_id: 'oportunidad-estado-prueba',
      mensaje: 'Me gustaría colaborar en la documentación y las pruebas del proyecto.'
    }
  })
  assert.equal(creada.estado, 201)
  const publicador = await cuentaPublicador()
  const actualizada = await publicador.pedir('/api/postulaciones/' + creada.datos.postulacion.id, {
    method: 'PATCH',
    body: { estado: 'aceptada' }
  })
  assert.equal(actualizada.estado, 200)
  assert.equal(actualizada.datos.postulacion.estado, 'aceptada')
  const recibidas = await publicador.pedir('/api/publicador/postulaciones')
  const postulacion = recibidas.datos.postulaciones.find(item => item.id === creada.datos.postulacion.id)
  assert.ok(postulacion)
  assert.equal(postulacion.biografia, 'Estudiante de sistemas. Me interesa resolver problemas del campus con datos y herramientas web.')
  assert.ok(postulacion.habilidades.includes('JavaScript'))
})

test('T-10 una fecha imposible no se acepta al publicar', async () => {
  const cliente = await cuentaPublicador()
  const respuesta = await cliente.pedir('/api/oportunidades', {
    method: 'POST',
    body: {
      titulo: 'Convocatoria con fecha imposible',
      organizacion: 'Equipo de prueba',
      tipo: 'Reto corto',
      modalidad: 'Remoto',
      descripcion: 'Se usa para comprobar la validación de las fechas del formulario.',
      fecha_cierre: '2026-02-30',
      habilidades: ['JavaScript']
    }
  })
  assert.equal(respuesta.estado, 400)
})

test('T-11 el servidor exige el token CSRF para cambios', async () => {
  const cliente = await crearCliente()
  const respuesta = await cliente.pedir('/api/auth/salir', {
    method: 'POST',
    body: {},
    sinCsrf: true
  })
  assert.equal(respuesta.estado, 403)
})

test('T-12 el estudiante puede borrar los datos de su perfil', async () => {
  const cliente = await cuentaEstudiante()
  const eliminado = await cliente.pedir('/api/perfil', { method: 'DELETE' })
  assert.equal(eliminado.estado, 200)
  const perfil = await cliente.pedir('/api/perfil')
  assert.equal(perfil.datos.perfil.biografia, undefined)
  assert.deepEqual(perfil.datos.perfil.habilidades, [])
  assert.deepEqual(perfil.datos.perfil.proyectos, [])
})

test('T-13 un estudiante no puede cambiar el perfil de otra cuenta', async () => {
  const propietaria = await crearCliente()
  const correoPropietaria = 'propietaria-' + crypto.randomUUID() + '@ejemplo.test'
  const registroPropietaria = await propietaria.pedir('/api/auth/registro', {
    method: 'POST',
    body: { nombre: 'Estudiante Propietaria', correo: correoPropietaria, clave: 'ClaveSegura2026!' }
  })
  assert.equal(registroPropietaria.estado, 201)
  await propietaria.pedir('/api/perfil', {
    method: 'PUT',
    body: {
      nombre: 'Estudiante Propietaria',
      biografia: 'Este perfil pertenece a la primera cuenta de prueba.',
      habilidades: ['JavaScript'],
      github_url: '',
      portafolio_url: '',
      linkedin_url: ''
    }
  })

  const otraCuenta = await crearCliente()
  const correoOtraCuenta = 'otra-cuenta-' + crypto.randomUUID() + '@ejemplo.test'
  const registroOtraCuenta = await otraCuenta.pedir('/api/auth/registro', {
    method: 'POST',
    body: { nombre: 'Otra Estudiante', correo: correoOtraCuenta, clave: 'ClaveSegura2026!' }
  })
  assert.equal(registroOtraCuenta.estado, 201)
  const intento = await otraCuenta.pedir('/api/perfil', {
    method: 'PUT',
    body: {
      usuario_id: registroPropietaria.datos.usuario.id,
      nombre: 'Nombre cambiado',
      biografia: 'Este cambio solo debe afectar a la cuenta autenticada.',
      habilidades: ['SQLite'],
      github_url: '',
      portafolio_url: '',
      linkedin_url: ''
    }
  })
  assert.equal(intento.estado, 200)

  const perfilPropietaria = await propietaria.pedir('/api/perfil')
  const perfilOtraCuenta = await otraCuenta.pedir('/api/perfil')
  assert.equal(perfilPropietaria.datos.perfil.nombre, 'Estudiante Propietaria')
  assert.equal(perfilPropietaria.datos.perfil.biografia, 'Este perfil pertenece a la primera cuenta de prueba.')
  assert.equal(perfilOtraCuenta.datos.perfil.nombre, 'Nombre cambiado')
})

test('T-14 el publicador puede rechazar una postulación pendiente', async () => {
  servidor.baseDatos.prepare(
    "INSERT INTO oportunidades (id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre) " +
    "VALUES ('oportunidad-rechazo-prueba', 'demo-publicador', 'Prueba de rechazo', 'Equipo de prueba', " +
    "'Reto corto', 'Remoto', 'Oportunidad aislada para probar el rechazo.', date('now', 'localtime', '+10 days'))"
  ).run()
  const estudiante = await cuentaEstudiante()
  const creada = await estudiante.pedir('/api/postulaciones', {
    method: 'POST',
    body: { oportunidad_id: 'oportunidad-rechazo-prueba', mensaje: 'Me interesa colaborar y documentar las pruebas del proyecto.' }
  })
  assert.equal(creada.estado, 201)
  const publicador = await cuentaPublicador()
  const rechazada = await publicador.pedir('/api/postulaciones/' + creada.datos.postulacion.id, {
    method: 'PATCH',
    body: { estado: 'rechazada' }
  })
  assert.equal(rechazada.estado, 200)
  assert.equal(rechazada.datos.postulacion.estado, 'rechazada')
  const visibles = await estudiante.pedir('/api/estudiante/postulaciones')
  assert.equal(visibles.datos.postulaciones.find(item => item.id === creada.datos.postulacion.id).estado, 'rechazada')
})

test('T-15 el perfil rechaza URL con esquema no permitido', async () => {
  const cliente = await cuentaEstudiante()
  const rechazada = await cliente.pedir('/api/perfil', {
    method: 'PUT',
    body: {
      nombre: 'Ana López',
      biografia: 'Perfil temporal para validar los enlaces de la aplicación.',
      habilidades: ['JavaScript'],
      github_url: 'javascript:alert(1)',
      portafolio_url: '',
      linkedin_url: ''
    }
  })
  assert.equal(rechazada.estado, 400)
  assert.match(rechazada.datos.error, /http:\/\/ o https:\/\//)
})

test('T-16 el administrador puede editar una oportunidad de otro publicador', async () => {
  const admin = await cuentaAdmin()
  const actualizada = await admin.pedir('/api/oportunidades/oportunidad-datos-verdes', {
    method: 'PUT',
    body: {
      titulo: 'Visualiza los datos del campus (revisión admin)',
      organizacion: 'Laboratorio de Innovación UG',
      tipo: 'Reto corto',
      modalidad: 'Híbrido',
      descripcion: 'Convocatoria de semilla editada con el rol administrador.',
      fecha_cierre: nuevaFecha(12),
      habilidades: ['JavaScript', 'SQLite']
    }
  })
  assert.equal(actualizada.estado, 200)
  assert.equal(actualizada.datos.oportunidad.titulo, 'Visualiza los datos del campus (revisión admin)')
})
