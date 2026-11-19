const http = require('node:http')
const fs = require('node:fs')
const path = require('node:path')
const crypto = require('node:crypto')
const { DatabaseSync } = require('node:sqlite')

const carpetaPublica = path.join(__dirname, 'public')
const carpetaBase = path.join(__dirname, 'database')
const tiposPermitidos = ['Reto corto', 'Práctica académica', 'Proyecto universitario', 'Voluntariado']
const modalidadesPermitidas = ['Presencial', 'Híbrido', 'Remoto']
const estadosPostulacion = ['aceptada', 'rechazada']
const limiteCuerpo = 65536

class ErrorHttp extends Error {
  constructor(estado, mensaje) {
    super(mensaje)
    this.estado = estado
  }
}

function fechaDeHoy() {
  const partes = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'America/Mexico_City',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).formatToParts(new Date())
  const valores = Object.fromEntries(partes.map(parte => [parte.type, parte.value]))
  return valores.year + '-' + valores.month + '-' + valores.day
}

function resumirUsuario(fila) {
  if (!fila) return null
  return { id: fila.id, nombre: fila.nombre, correo: fila.correo, rol: fila.rol }
}

function crearHash(clave) {
  const sal = crypto.randomBytes(16)
  const hash = crypto.scryptSync(clave, sal, 64)
  return 'scrypt$' + sal.toString('base64') + '$' + hash.toString('hex')
}

function verificarHash(clave, valor) {
  const partes = String(valor).split('$')
  if (partes.length !== 3 || partes[0] !== 'scrypt') return false
  try {
    const sal = Buffer.from(partes[1], 'base64')
    const hashGuardado = Buffer.from(partes[2], 'hex')
    const hashRecibido = crypto.scryptSync(clave, sal, hashGuardado.length)
    return hashGuardado.length === hashRecibido.length && crypto.timingSafeEqual(hashGuardado, hashRecibido)
  } catch {
    return false
  }
}

function validarTexto(valor, etiqueta, minimo, maximo, obligatorio = true) {
  const texto = String(valor ?? '').trim()
  if (obligatorio && texto.length < minimo) {
    throw new ErrorHttp(400, etiqueta + ' debe tener al menos ' + minimo + ' caracteres.')
  }
  if (texto.length > maximo) {
    throw new ErrorHttp(400, etiqueta + ' no puede superar ' + maximo + ' caracteres.')
  }
  return texto
}

function validarUrl(valor, etiqueta) {
  const texto = String(valor ?? '').trim()
  if (!texto) return ''
  let direccion
  try {
    direccion = new URL(texto)
  } catch {
    throw new ErrorHttp(400, etiqueta + ' debe ser un enlace válido.')
  }
  if (!['http:', 'https:'].includes(direccion.protocol) || !direccion.hostname) {
    throw new ErrorHttp(400, etiqueta + ' debe empezar con http:// o https://.')
  }
  return direccion.href
}

function validarFecha(valor) {
  const fecha = String(valor ?? '').trim()
  if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha)) {
    throw new ErrorHttp(400, 'Elige una fecha de cierre válida.')
  }
  const fechaReal = new Date(fecha + 'T12:00:00')
  if (Number.isNaN(fechaReal.getTime()) || fechaReal.toISOString().slice(0, 10) !== fecha) {
    throw new ErrorHttp(400, 'Elige una fecha de cierre válida.')
  }
  if (fecha < fechaDeHoy()) {
    throw new ErrorHttp(400, 'La fecha de cierre debe ser hoy o posterior.')
  }
  return fecha
}

function normalizarLista(valor, maximo, etiqueta) {
  const elementos = Array.isArray(valor) ? valor : String(valor ?? '').split(',')
  const unicos = [...new Set(elementos.map(item => String(item).trim()).filter(Boolean))]
  if (unicos.length > maximo) {
    throw new ErrorHttp(400, 'Agrega como máximo ' + maximo + ' ' + etiqueta + '.')
  }
  if (unicos.some(item => item.length > 32)) {
    throw new ErrorHttp(400, 'Cada elemento de ' + etiqueta + ' debe tener 32 caracteres o menos.')
  }
  return unicos
}

function leerCuerpo(req) {
  return new Promise((resolver, rechazar) => {
    const longitud = Number(req.headers['content-length'] || 0)
    if (longitud > limiteCuerpo) {
      req.resume()
      rechazar(new ErrorHttp(413, 'El formulario es demasiado grande.'))
      return
    }
    const partes = []
    let total = 0
    req.on('data', parte => {
      total += parte.length
      if (total > limiteCuerpo) {
        req.destroy()
        rechazar(new ErrorHttp(413, 'El formulario es demasiado grande.'))
        return
      }
      partes.push(parte)
    })
    req.on('end', () => {
      if (partes.length === 0) {
        resolver({})
        return
      }
      try {
        resolver(JSON.parse(Buffer.concat(partes).toString('utf8')))
      } catch {
        rechazar(new ErrorHttp(400, 'El contenido del formulario no es válido.'))
      }
    })
    req.on('error', rechazar)
  })
}

function enviarJson(res, estado, datos, encabezados = {}) {
  const cuerpo = JSON.stringify(datos)
  res.writeHead(estado, {
    'Content-Type': 'application/json; charset=utf-8',
    'Content-Length': Buffer.byteLength(cuerpo),
    'Cache-Control': 'no-store',
    'X-Content-Type-Options': 'nosniff',
    ...encabezados
  })
  res.end(cuerpo)
}

function leerCookies(req) {
  return Object.fromEntries(String(req.headers.cookie || '').split(';').map(parte => {
    const indice = parte.indexOf('=')
    if (indice < 0) return ['', '']
    return [parte.slice(0, indice).trim(), decodeURIComponent(parte.slice(indice + 1).trim())]
  }).filter(([nombre]) => nombre))
}

function emitirCookie(res, id) {
  res.setHeader('Set-Cookie', 'jobstart_sid=' + encodeURIComponent(id) + '; Path=/; HttpOnly; SameSite=Lax; Max-Age=86400')
}

function crearServidor(opciones = {}) {
  const rutaBase = opciones.rutaBase || process.env.JOBSTART_DB_PATH || path.join(__dirname, 'data', 'jobstart.sqlite')
  fs.mkdirSync(path.dirname(rutaBase), { recursive: true })
  const baseDatos = new DatabaseSync(rutaBase)
  baseDatos.exec('PRAGMA foreign_keys = ON; PRAGMA journal_mode = WAL; PRAGMA busy_timeout = 5000;')
  baseDatos.exec(fs.readFileSync(path.join(carpetaBase, 'schema.sql'), 'utf8'))
  baseDatos.exec(fs.readFileSync(path.join(carpetaBase, 'seed.sql'), 'utf8'))

  const sesiones = new Map()
  const intentosInicio = new Map()
  const consultaUsuario = baseDatos.prepare('SELECT id, nombre, correo, clave_hash, rol FROM usuarios WHERE id = ?')
  const consultarUsuarioPorCorreo = baseDatos.prepare('SELECT id, nombre, correo, clave_hash, rol FROM usuarios WHERE correo = ? COLLATE NOCASE')

  function obtenerSesion(req, res) {
    const id = leerCookies(req).jobstart_sid
    let sesion = id ? sesiones.get(id) : null
    if (!sesion || sesion.expira < Date.now()) {
      sesion = { id: crypto.randomBytes(32).toString('hex'), csrf: crypto.randomBytes(24).toString('hex'), usuarioId: null, expira: Date.now() + 86400000 }
      sesiones.set(sesion.id, sesion)
      emitirCookie(res, sesion.id)
    }
    return sesion
  }

  function renovarSesion(res, anterior, usuarioId) {
    sesiones.delete(anterior.id)
    const sesion = { id: crypto.randomBytes(32).toString('hex'), csrf: crypto.randomBytes(24).toString('hex'), usuarioId, expira: Date.now() + 86400000 }
    sesiones.set(sesion.id, sesion)
    emitirCookie(res, sesion.id)
    return sesion
  }

  function validarCsrf(req, sesion) {
    const recibido = Buffer.from(String(req.headers['x-csrf-token'] || ''))
    const esperado = Buffer.from(sesion.csrf)
    if (recibido.length !== esperado.length || !crypto.timingSafeEqual(recibido, esperado)) {
      throw new ErrorHttp(403, 'Actualiza la página e intenta de nuevo.')
    }
  }

  function obtenerUsuario(sesion) {
    return sesion.usuarioId ? consultaUsuario.get(sesion.usuarioId) || null : null
  }

  function requerirUsuario(sesion) {
    const usuario = obtenerUsuario(sesion)
    if (!usuario) throw new ErrorHttp(401, 'Inicia sesión para continuar.')
    return usuario
  }

  function requerirRol(usuario, roles) {
    if (!roles.includes(usuario.rol)) {
      throw new ErrorHttp(403, 'Tu cuenta no tiene permiso para hacer eso.')
    }
  }

  function obtenerOportunidad(id, usuarioId = '') {
    const consulta = [
      'SELECT o.*,',
      'u.nombre AS nombre_publicador,',
      "(SELECT group_concat(h.nombre, '|') FROM oportunidad_habilidades h WHERE h.oportunidad_id = o.id) AS habilidades,",
      '(SELECT COUNT(*) FROM postulaciones p WHERE p.oportunidad_id = o.id) AS total_postulaciones,',
      "CASE WHEN ? = '' THEN 0 ELSE EXISTS (",
      'SELECT 1 FROM postulaciones p WHERE p.oportunidad_id = o.id AND p.estudiante_id = ?',
      ') END AS ya_postulada',
      'FROM oportunidades o',
      'JOIN usuarios u ON u.id = o.publicador_id',
      'WHERE o.id = ?'
    ].join(' ')
    return baseDatos.prepare(consulta).get(usuarioId, usuarioId, id)
  }

  function presentarOportunidad(fila) {
    if (!fila) return null
    return { ...fila, habilidades: fila.habilidades ? fila.habilidades.split('|') : [], ya_postulada: Boolean(fila.ya_postulada) }
  }

  function listarOportunidades(url, usuarioId = '') {
    const condiciones = ["o.estado = 'publicada'", "date(o.fecha_cierre) >= date('now', 'localtime')"]
    const valores = [usuarioId, usuarioId]
    const busqueda = String(url.searchParams.get('q') || '').trim().slice(0, 80)
    const habilidad = String(url.searchParams.get('habilidad') || '').trim().slice(0, 32)
    const tipo = url.searchParams.get('tipo')
    const cierre = url.searchParams.get('cierre')
    if (busqueda) {
      condiciones.push([
        '(',
        'o.titulo LIKE ? COLLATE NOCASE OR',
        'o.organizacion LIKE ? COLLATE NOCASE OR',
        'o.descripcion LIKE ? COLLATE NOCASE OR',
        'EXISTS (SELECT 1 FROM oportunidad_habilidades h WHERE h.oportunidad_id = o.id AND h.nombre LIKE ? COLLATE NOCASE)',
        ')'
      ].join(' '))
      const patron = '%' + busqueda + '%'
      valores.push(patron, patron, patron, patron)
    }
    if (habilidad) {
      condiciones.push('EXISTS (SELECT 1 FROM oportunidad_habilidades h WHERE h.oportunidad_id = o.id AND h.nombre = ? COLLATE NOCASE)')
      valores.push(habilidad)
    }
    if (tiposPermitidos.includes(tipo)) {
      condiciones.push('o.tipo = ?')
      valores.push(tipo)
    }
    if (['7', '30'].includes(cierre)) {
      condiciones.push("date(o.fecha_cierre) <= date('now', 'localtime', ?)")
      valores.push('+' + cierre + ' days')
    }
    const consulta = [
      'SELECT o.*,',
      'u.nombre AS nombre_publicador,',
      "(SELECT group_concat(h.nombre, '|') FROM oportunidad_habilidades h WHERE h.oportunidad_id = o.id) AS habilidades,",
      '(SELECT COUNT(*) FROM postulaciones p WHERE p.oportunidad_id = o.id) AS total_postulaciones,',
      "CASE WHEN ? = '' THEN 0 ELSE EXISTS (",
      'SELECT 1 FROM postulaciones p WHERE p.oportunidad_id = o.id AND p.estudiante_id = ?',
      ') END AS ya_postulada',
      'FROM oportunidades o',
      'JOIN usuarios u ON u.id = o.publicador_id',
      'WHERE ' + condiciones.join(' AND '),
      'ORDER BY date(o.fecha_cierre) ASC, o.creado_en DESC LIMIT 80'
    ].join(' ')
    return baseDatos.prepare(consulta).all(...valores).map(presentarOportunidad)
  }

  function validarOportunidad(cuerpo) {
    const titulo = validarTexto(cuerpo.titulo, 'El título', 8, 100)
    const organizacion = validarTexto(cuerpo.organizacion, 'La organización', 2, 100)
    const descripcion = validarTexto(cuerpo.descripcion, 'La descripción', 30, 2200)
    const tipo = String(cuerpo.tipo || '')
    const modalidad = String(cuerpo.modalidad || '')
    if (!tiposPermitidos.includes(tipo)) throw new ErrorHttp(400, 'Elige un tipo de oportunidad válido.')
    if (!modalidadesPermitidas.includes(modalidad)) throw new ErrorHttp(400, 'Elige una modalidad válida.')
    const fechaCierre = validarFecha(cuerpo.fecha_cierre)
    const habilidades = normalizarLista(cuerpo.habilidades, 8, 'habilidades')
    if (!habilidades.length) throw new ErrorHttp(400, 'Agrega al menos una tecnología o habilidad.')
    return { titulo, organizacion, descripcion, tipo, modalidad, fechaCierre, habilidades }
  }

  function validarProyecto(cuerpo) {
    return {
      titulo: validarTexto(cuerpo.titulo, 'El título', 3, 90),
      descripcion: validarTexto(cuerpo.descripcion, 'La descripción', 20, 700),
      tecnologias: normalizarLista(cuerpo.tecnologias, 8, 'tecnologías').join(', '),
      repositorioUrl: validarUrl(cuerpo.repositorio_url, 'El repositorio'),
      evidenciaUrl: validarUrl(cuerpo.evidencia_url, 'La evidencia')
    }
  }

  function guardarHabilidadesOportunidad(id, habilidades) {
    baseDatos.prepare('DELETE FROM oportunidad_habilidades WHERE oportunidad_id = ?').run(id)
    const insertar = baseDatos.prepare('INSERT INTO oportunidad_habilidades (oportunidad_id, nombre) VALUES (?, ?)')
    for (const habilidad of habilidades) insertar.run(id, habilidad)
  }

  function manejarArchivo(res, rutaSolicitada) {
    let rutaDecodificada
    try {
      rutaDecodificada = decodeURIComponent(rutaSolicitada)
    } catch {
      throw new ErrorHttp(400, 'La dirección no es válida.')
    }
    const relativa = rutaDecodificada === '/' ? '/index.html' : rutaDecodificada
    const archivo = path.resolve(carpetaPublica, '.' + relativa)
    if (!archivo.startsWith(carpetaPublica + path.sep) || relativa.split('/').some(parte => parte.startsWith('.'))) {
      throw new ErrorHttp(404, 'No se encontró esta página.')
    }
    let contenido
    try {
      contenido = fs.readFileSync(archivo)
    } catch {
      throw new ErrorHttp(404, 'No se encontró esta página.')
    }
    const extensiones = {
      '.html': 'text/html; charset=utf-8',
      '.css': 'text/css; charset=utf-8',
      '.js': 'text/javascript; charset=utf-8',
      '.svg': 'image/svg+xml',
      '.png': 'image/png',
      '.ico': 'image/x-icon'
    }
    res.writeHead(200, {
      'Content-Type': extensiones[path.extname(archivo)] || 'application/octet-stream',
      'Content-Length': contenido.length,
      'Cache-Control': path.extname(archivo) === '.html' ? 'no-cache' : 'public, max-age=3600',
      'X-Content-Type-Options': 'nosniff',
      'Referrer-Policy': 'strict-origin-when-cross-origin',
      'Content-Security-Policy': "default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'"
    })
    res.end(contenido)
  }

  async function manejarApi(req, res, url) {
    const sesion = obtenerSesion(req, res)
    const metodo = req.method.toUpperCase()
    const ruta = url.pathname
    if (metodo === 'GET' && ruta === '/api/sesion') {
      const usuario = obtenerUsuario(sesion)
      return enviarJson(res, 200, { usuario: resumirUsuario(usuario), csrf: sesion.csrf })
    }
    if (!['GET', 'HEAD', 'OPTIONS'].includes(metodo)) validarCsrf(req, sesion)

    if (metodo === 'POST' && ruta === '/api/auth/registro') {
      const cuerpo = await leerCuerpo(req)
      const nombre = validarTexto(cuerpo.nombre, 'El nombre', 2, 80)
      const correo = String(cuerpo.correo || '').trim().toLowerCase()
      const clave = String(cuerpo.clave || '')
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo) || correo.length > 160) {
        throw new ErrorHttp(400, 'Escribe un correo válido.')
      }
      if (clave.length < 10 || clave.length > 100) {
        throw new ErrorHttp(400, 'La contraseña debe tener entre 10 y 100 caracteres.')
      }
      const id = crypto.randomUUID()
      try {
        baseDatos.prepare('INSERT INTO usuarios (id, nombre, correo, clave_hash, rol) VALUES (?, ?, ?, ?, ?)').run(id, nombre, correo, crearHash(clave), 'estudiante')
      } catch (error) {
        if (String(error.message).includes('UNIQUE')) throw new ErrorHttp(409, 'Ese correo ya tiene una cuenta.')
        throw error
      }
      baseDatos.prepare('INSERT INTO perfiles (usuario_id) VALUES (?)').run(id)
      const nuevaSesion = renovarSesion(res, sesion, id)
      return enviarJson(res, 201, { usuario: resumirUsuario(consultaUsuario.get(id)), csrf: nuevaSesion.csrf })
    }

    if (metodo === 'POST' && ruta === '/api/auth/entrar') {
      const cuerpo = await leerCuerpo(req)
      const correo = String(cuerpo.correo || '').trim().toLowerCase()
      const clave = String(cuerpo.clave || '')
      const ip = String(req.socket.remoteAddress || 'local')
      const registro = intentosInicio.get(ip) || { cantidad: 0, inicio: Date.now() }
      if (Date.now() - registro.inicio > 900000) {
        registro.cantidad = 0
        registro.inicio = Date.now()
      }
      registro.cantidad += 1
      intentosInicio.set(ip, registro)
      if (registro.cantidad > 12) throw new ErrorHttp(429, 'Espera unos minutos antes de volver a intentar.')
      const usuario = consultarUsuarioPorCorreo.get(correo)
      if (!usuario || !verificarHash(clave, usuario.clave_hash)) {
        throw new ErrorHttp(401, 'El correo o la contraseña no coinciden.')
      }
      intentosInicio.delete(ip)
      const nuevaSesion = renovarSesion(res, sesion, usuario.id)
      return enviarJson(res, 200, { usuario: resumirUsuario(usuario), csrf: nuevaSesion.csrf })
    }

    if (metodo === 'POST' && ruta === '/api/auth/salir') {
      const nuevaSesion = renovarSesion(res, sesion, null)
      return enviarJson(res, 200, { csrf: nuevaSesion.csrf })
    }

    if (metodo === 'GET' && ruta === '/api/oportunidades') {
      return enviarJson(res, 200, { oportunidades: listarOportunidades(url, sesion.usuarioId || '') })
    }

    const rutaOportunidad = ruta.match(/^\/api\/oportunidades\/([^/]+)$/)
    if (metodo === 'GET' && rutaOportunidad) {
      const oportunidad = obtenerOportunidad(rutaOportunidad[1], sesion.usuarioId || '')
      if (!oportunidad) throw new ErrorHttp(404, 'No encontramos esa oportunidad.')
      return enviarJson(res, 200, { oportunidad: presentarOportunidad(oportunidad) })
    }

    if (metodo === 'POST' && ruta === '/api/postulaciones') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const cuerpo = await leerCuerpo(req)
      const oportunidadId = validarTexto(cuerpo.oportunidad_id, 'La oportunidad', 1, 80)
      const mensaje = validarTexto(cuerpo.mensaje, 'El mensaje', 25, 700)
      const oportunidad = obtenerOportunidad(oportunidadId)
      if (!oportunidad || oportunidad.estado !== 'publicada') throw new ErrorHttp(404, 'Esta oportunidad ya no está disponible.')
      if (oportunidad.fecha_cierre < fechaDeHoy()) throw new ErrorHttp(409, 'La convocatoria ya cerró y no acepta postulaciones.')
      const id = crypto.randomUUID()
      try {
        baseDatos.prepare('INSERT INTO postulaciones (id, oportunidad_id, estudiante_id, mensaje) VALUES (?, ?, ?, ?)').run(id, oportunidadId, usuario.id, mensaje)
      } catch (error) {
        if (String(error.message).includes('UNIQUE')) throw new ErrorHttp(409, 'Ya enviaste tu interés para esta oportunidad.')
        throw error
      }
      return enviarJson(res, 201, { postulacion: baseDatos.prepare('SELECT * FROM postulaciones WHERE id = ?').get(id) })
    }

    if (metodo === 'GET' && ruta === '/api/estudiante/postulaciones') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const postulaciones = baseDatos.prepare([
        'SELECT p.id, p.mensaje, p.estado, p.creada_en, p.actualizada_en,',
        'o.id AS oportunidad_id, o.titulo AS oportunidad_titulo, o.organizacion,',
        'o.tipo, o.modalidad, o.fecha_cierre, u.nombre AS nombre_publicador',
        'FROM postulaciones p',
        'JOIN oportunidades o ON o.id = p.oportunidad_id',
        'JOIN usuarios u ON u.id = o.publicador_id',
        'WHERE p.estudiante_id = ?',
        'ORDER BY p.creada_en DESC'
      ].join(' ')).all(usuario.id)
      return enviarJson(res, 200, { postulaciones })
    }

    if (metodo === 'GET' && ruta === '/api/perfil') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const perfil = baseDatos.prepare('SELECT * FROM perfiles WHERE usuario_id = ?').get(usuario.id)
      const habilidades = baseDatos.prepare('SELECT nombre FROM habilidades WHERE usuario_id = ? ORDER BY nombre COLLATE NOCASE').all(usuario.id).map(fila => fila.nombre)
      const proyectos = baseDatos.prepare('SELECT * FROM proyectos WHERE usuario_id = ? ORDER BY creado_en DESC').all(usuario.id)
      return enviarJson(res, 200, { perfil: { ...perfil, nombre: usuario.nombre, correo: usuario.correo, habilidades, proyectos } })
    }

    if (metodo === 'PUT' && ruta === '/api/perfil') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const cuerpo = await leerCuerpo(req)
      const nombre = validarTexto(cuerpo.nombre, 'El nombre', 2, 80)
      const biografia = validarTexto(cuerpo.biografia, 'La biografía', 20, 420)
      const habilidades = normalizarLista(cuerpo.habilidades, 12, 'habilidades')
      if (!habilidades.length) throw new ErrorHttp(400, 'Agrega al menos una habilidad.')
      const github = validarUrl(cuerpo.github_url, 'GitHub')
      const portafolio = validarUrl(cuerpo.portafolio_url, 'El portafolio')
      const linkedin = validarUrl(cuerpo.linkedin_url, 'LinkedIn')
      baseDatos.prepare('UPDATE usuarios SET nombre = ? WHERE id = ?').run(nombre, usuario.id)
      baseDatos.prepare([
        'INSERT INTO perfiles (usuario_id, biografia, github_url, portafolio_url, linkedin_url, actualizado_en)',
        'VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)',
        'ON CONFLICT(usuario_id) DO UPDATE SET biografia = excluded.biografia, github_url = excluded.github_url,',
        'portafolio_url = excluded.portafolio_url, linkedin_url = excluded.linkedin_url, actualizado_en = CURRENT_TIMESTAMP'
      ].join(' ')).run(usuario.id, biografia, github, portafolio, linkedin)
      baseDatos.prepare('DELETE FROM habilidades WHERE usuario_id = ?').run(usuario.id)
      const insertarHabilidad = baseDatos.prepare('INSERT INTO habilidades (usuario_id, nombre) VALUES (?, ?)')
      for (const habilidad of habilidades) insertarHabilidad.run(usuario.id, habilidad)
      return enviarJson(res, 200, { usuario: resumirUsuario(consultaUsuario.get(usuario.id)) })
    }

    if (metodo === 'DELETE' && ruta === '/api/perfil') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      baseDatos.exec('BEGIN IMMEDIATE')
      try {
        baseDatos.prepare('DELETE FROM proyectos WHERE usuario_id = ?').run(usuario.id)
        baseDatos.prepare('DELETE FROM habilidades WHERE usuario_id = ?').run(usuario.id)
        baseDatos.prepare('DELETE FROM perfiles WHERE usuario_id = ?').run(usuario.id)
        baseDatos.exec('COMMIT')
      } catch (error) {
        baseDatos.exec('ROLLBACK')
        throw error
      }
      return enviarJson(res, 200, { eliminado: true })
    }

    if (metodo === 'POST' && ruta === '/api/proyectos') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const datos = validarProyecto(await leerCuerpo(req))
      const id = crypto.randomUUID()
      baseDatos.prepare([
        'INSERT INTO proyectos (id, usuario_id, titulo, descripcion, tecnologias, repositorio_url, evidencia_url)',
        'VALUES (?, ?, ?, ?, ?, ?, ?)'
      ].join(' ')).run(id, usuario.id, datos.titulo, datos.descripcion, datos.tecnologias, datos.repositorioUrl, datos.evidenciaUrl)
      return enviarJson(res, 201, { proyecto: baseDatos.prepare('SELECT * FROM proyectos WHERE id = ?').get(id) })
    }

    const rutaProyecto = ruta.match(/^\/api\/proyectos\/([^/]+)$/)
    if (metodo === 'PUT' && rutaProyecto) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const datos = validarProyecto(await leerCuerpo(req))
      const proyecto = baseDatos.prepare('SELECT id FROM proyectos WHERE id = ? AND usuario_id = ?').get(rutaProyecto[1], usuario.id)
      if (!proyecto) throw new ErrorHttp(404, 'No encontramos ese proyecto en tu perfil.')
      baseDatos.prepare([
        'UPDATE proyectos SET titulo = ?, descripcion = ?, tecnologias = ?, repositorio_url = ?,',
        'evidencia_url = ?, actualizado_en = CURRENT_TIMESTAMP WHERE id = ? AND usuario_id = ?'
      ].join(' ')).run(datos.titulo, datos.descripcion, datos.tecnologias, datos.repositorioUrl, datos.evidenciaUrl, proyecto.id, usuario.id)
      return enviarJson(res, 200, { proyecto: baseDatos.prepare('SELECT * FROM proyectos WHERE id = ?').get(proyecto.id) })
    }

    if (metodo === 'DELETE' && rutaProyecto) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['estudiante'])
      const resultado = baseDatos.prepare('DELETE FROM proyectos WHERE id = ? AND usuario_id = ?').run(rutaProyecto[1], usuario.id)
      if (!resultado.changes) throw new ErrorHttp(404, 'No encontramos ese proyecto en tu perfil.')
      return enviarJson(res, 200, { eliminado: true })
    }

    if (metodo === 'GET' && ruta === '/api/publicador/oportunidades') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const condiciones = usuario.rol === 'administrador' ? '' : 'WHERE o.publicador_id = ?'
      const valores = usuario.rol === 'administrador' ? [] : [usuario.id]
      const oportunidades = baseDatos.prepare([
        "SELECT o.*, (SELECT group_concat(h.nombre, '|') FROM oportunidad_habilidades h WHERE h.oportunidad_id = o.id) AS habilidades,",
        '(SELECT COUNT(*) FROM postulaciones p WHERE p.oportunidad_id = o.id) AS total_postulaciones',
        'FROM oportunidades o ' + condiciones,
        'ORDER BY o.creado_en DESC'
      ].join(' ')).all(...valores).map(presentarOportunidad)
      return enviarJson(res, 200, { oportunidades })
    }

    if (metodo === 'POST' && ruta === '/api/oportunidades') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const datos = validarOportunidad(await leerCuerpo(req))
      const id = crypto.randomUUID()
      baseDatos.prepare([
        'INSERT INTO oportunidades (id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre)',
        'VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
      ].join(' ')).run(id, usuario.id, datos.titulo, datos.organizacion, datos.tipo, datos.modalidad, datos.descripcion, datos.fechaCierre)
      guardarHabilidadesOportunidad(id, datos.habilidades)
      return enviarJson(res, 201, { oportunidad: presentarOportunidad(obtenerOportunidad(id)) })
    }

    const rutaGestionOportunidad = ruta.match(/^\/api\/oportunidades\/([^/]+)$/)
    const rutaCerrarOportunidad = ruta.match(/^\/api\/oportunidades\/([^/]+)\/cerrar$/)
    if (metodo === 'PATCH' && rutaCerrarOportunidad) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const existente = baseDatos.prepare('SELECT * FROM oportunidades WHERE id = ?').get(rutaCerrarOportunidad[1])
      if (!existente) throw new ErrorHttp(404, 'No encontramos esa oportunidad.')
      if (usuario.rol !== 'administrador' && existente.publicador_id !== usuario.id) {
        throw new ErrorHttp(403, 'Solo quien publicó la oportunidad puede cerrarla.')
      }
      baseDatos.prepare("UPDATE oportunidades SET estado = 'cerrada', actualizado_en = CURRENT_TIMESTAMP WHERE id = ?").run(existente.id)
      return enviarJson(res, 200, { cerrada: true })
    }
    if (metodo === 'PUT' && rutaGestionOportunidad) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const existente = baseDatos.prepare('SELECT * FROM oportunidades WHERE id = ?').get(rutaGestionOportunidad[1])
      if (!existente) throw new ErrorHttp(404, 'No encontramos esa oportunidad.')
      if (usuario.rol !== 'administrador' && existente.publicador_id !== usuario.id) {
        throw new ErrorHttp(403, 'Solo quien publicó la oportunidad puede editarla.')
      }
      const datos = validarOportunidad(await leerCuerpo(req))
      baseDatos.prepare([
        'UPDATE oportunidades SET titulo = ?, organizacion = ?, tipo = ?, modalidad = ?, descripcion = ?,',
        'fecha_cierre = ?, actualizado_en = CURRENT_TIMESTAMP WHERE id = ?'
      ].join(' ')).run(datos.titulo, datos.organizacion, datos.tipo, datos.modalidad, datos.descripcion, datos.fechaCierre, existente.id)
      guardarHabilidadesOportunidad(existente.id, datos.habilidades)
      return enviarJson(res, 200, { oportunidad: presentarOportunidad(obtenerOportunidad(existente.id)) })
    }

    if (metodo === 'DELETE' && rutaGestionOportunidad) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const existente = baseDatos.prepare('SELECT * FROM oportunidades WHERE id = ?').get(rutaGestionOportunidad[1])
      if (!existente) throw new ErrorHttp(404, 'No encontramos esa oportunidad.')
      if (usuario.rol !== 'administrador' && existente.publicador_id !== usuario.id) {
        throw new ErrorHttp(403, 'Solo quien publicó la oportunidad puede eliminarla.')
      }
      const total = baseDatos.prepare('SELECT COUNT(*) AS total FROM postulaciones WHERE oportunidad_id = ?').get(existente.id).total
      if (total > 0) throw new ErrorHttp(409, 'Esta oportunidad ya recibió postulaciones. Ciérrala desde el panel para conservar el historial.')
      baseDatos.prepare('DELETE FROM oportunidades WHERE id = ?').run(existente.id)
      return enviarJson(res, 200, { eliminado: true })
    }

    if (metodo === 'GET' && ruta === '/api/publicador/postulaciones') {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const condicion = usuario.rol === 'administrador' ? '' : 'WHERE o.publicador_id = ?'
      const valores = usuario.rol === 'administrador' ? [] : [usuario.id]
      const postulaciones = baseDatos.prepare([
        'SELECT p.id, p.mensaje, p.estado, p.creada_en, o.id AS oportunidad_id,',
        'o.titulo AS oportunidad_titulo, o.organizacion, o.fecha_cierre,',
        'e.id AS estudiante_id, e.nombre AS nombre_estudiante, e.correo AS correo_estudiante,',
        'pr.biografia, pr.github_url, pr.portafolio_url, pr.linkedin_url,',
        "(SELECT group_concat(h.nombre, '|') FROM habilidades h WHERE h.usuario_id = e.id) AS habilidades,",
        "(SELECT group_concat(x.titulo, '|') FROM proyectos x WHERE x.usuario_id = e.id) AS proyectos",
        'FROM postulaciones p',
        'JOIN oportunidades o ON o.id = p.oportunidad_id',
        'JOIN usuarios e ON e.id = p.estudiante_id',
        'LEFT JOIN perfiles pr ON pr.usuario_id = e.id',
        condicion,
        "ORDER BY CASE p.estado WHEN 'pendiente' THEN 0 ELSE 1 END, p.creada_en DESC"
      ].join(' ')).all(...valores)
      return enviarJson(res, 200, { postulaciones })
    }

    const rutaGestionPostulacion = ruta.match(/^\/api\/postulaciones\/([^/]+)$/)
    if (metodo === 'PATCH' && rutaGestionPostulacion) {
      const usuario = requerirUsuario(sesion)
      requerirRol(usuario, ['publicador', 'administrador'])
      const cuerpo = await leerCuerpo(req)
      const estado = String(cuerpo.estado || '')
      if (!estadosPostulacion.includes(estado)) throw new ErrorHttp(400, 'Elige aceptar o rechazar la postulación.')
      const fila = baseDatos.prepare([
        'SELECT p.id, o.publicador_id FROM postulaciones p',
        'JOIN oportunidades o ON o.id = p.oportunidad_id WHERE p.id = ?'
      ].join(' ')).get(rutaGestionPostulacion[1])
      if (!fila) throw new ErrorHttp(404, 'No encontramos esa postulación.')
      if (usuario.rol !== 'administrador' && fila.publicador_id !== usuario.id) {
        throw new ErrorHttp(403, 'No puedes cambiar el estado de esta postulación.')
      }
      baseDatos.prepare('UPDATE postulaciones SET estado = ?, actualizada_en = CURRENT_TIMESTAMP WHERE id = ?').run(estado, fila.id)
      return enviarJson(res, 200, { postulacion: baseDatos.prepare('SELECT * FROM postulaciones WHERE id = ?').get(fila.id) })
    }

    throw new ErrorHttp(404, 'No encontramos esta ruta.')
  }

  const servidor = http.createServer(async (req, res) => {
    try {
      const url = new URL(req.url, 'http://' + (req.headers.host || 'localhost'))
      if (url.pathname.startsWith('/api/')) {
        await manejarApi(req, res, url)
        return
      }
      if (req.method !== 'GET' && req.method !== 'HEAD') throw new ErrorHttp(405, 'Este método no está disponible.')
      manejarArchivo(res, url.pathname)
    } catch (error) {
      if (res.headersSent) {
        res.end()
        return
      }
      const estado = error instanceof ErrorHttp ? error.estado : 500
      const mensaje = error instanceof ErrorHttp ? error.message : 'Ocurrió un error. Intenta de nuevo.'
      enviarJson(res, estado, { error: mensaje })
    }
  })
  servidor.baseDatos = baseDatos
  return servidor
}

if (require.main === module) {
  const puerto = Number(process.env.PORT || 3000)
  const servidor = crearServidor()
  servidor.listen(puerto, '127.0.0.1', () => {
    const direccion = servidor.address()
    console.log('JobStart disponible en http://127.0.0.1:' + direccion.port)
  })
}

module.exports = { crearServidor, ErrorHttp }
