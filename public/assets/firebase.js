import { initializeApp } from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js'
import { createUserWithEmailAndPassword, getAuth, onAuthStateChanged, signInWithEmailAndPassword, signOut, updateProfile } from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js'
import { collection, collectionGroup, deleteDoc, doc, getDoc, getDocs, getFirestore, increment, orderBy, query, serverTimestamp, setDoc, Timestamp, updateDoc, where, writeBatch } from 'https://www.gstatic.com/firebasejs/13.4.0/firebase-firestore.js'
import { firebaseConfig } from './firebase-config.js'

const configurado = ['apiKey', 'authDomain', 'projectId', 'appId'].every(campo => typeof firebaseConfig[campo] === 'string' && firebaseConfig[campo].trim())
const aplicacion = configurado ? initializeApp(firebaseConfig) : null
const auth = aplicacion ? getAuth(aplicacion) : null
const db = aplicacion ? getFirestore(aplicacion) : null
const canalSesion = typeof BroadcastChannel === 'function' ? new BroadcastChannel('jobstart-cambio-sesion') : null
let resolverSesion
const sesionLista = new Promise(resolver => { resolverSesion = resolver })

function notificarCambioSesion() {
  if (canalSesion) {
    canalSesion.postMessage({ tipo: 'sesion-actualizada' })
    return
  }
  try {
    localStorage.setItem('jobstart-cambio-sesion', String(Date.now()) + '-' + Math.random())
  } catch {}
}

if (auth) {
  onAuthStateChanged(auth, () => {
    resolverSesion(auth.currentUser)
  })
} else {
  resolverSesion(null)
}

function requerirConfiguracion() {
  if (!configurado) throw new Error('Firebase no está configurado. Completa apiKey, authDomain, projectId y appId en public/assets/firebase-config.js con los valores de la consola de Firebase.')
}

function usuarioActual() {
  return auth ? auth.currentUser : null
}

function rutaUsuario(uid) {
  return doc(db, 'usuarios', uid)
}

function rutaPerfil(uid) {
  return doc(db, 'perfiles', uid)
}

function perfilVacio() {
  return {
    biografia: '',
    habilidades: [],
    githubUrl: '',
    portafolioUrl: '',
    linkedinUrl: '',
    actualizadoEn: serverTimestamp()
  }
}

function errorConCodigo(codigo, mensaje) {
  const error = new Error(mensaje)
  error.code = codigo
  return error
}

function textoValido(valor, etiqueta, minimo, maximo, obligatorio = true) {
  const texto = String(valor ?? '').trim()
  if (obligatorio && texto.length < minimo) throw new Error(etiqueta + ' debe tener al menos ' + minimo + ' caracteres.')
  if (texto.length > maximo) throw new Error(etiqueta + ' no puede superar ' + maximo + ' caracteres.')
  return texto
}

function listaValida(valor, maximo, etiqueta) {
  const elementos = Array.isArray(valor) ? valor : String(valor ?? '').split(',')
  const unicos = [...new Set(elementos.map(item => String(item).trim()).filter(Boolean))]
  if (unicos.length > maximo) throw new Error('Agrega como máximo ' + maximo + ' ' + etiqueta + '.')
  if (unicos.some(item => item.length > 32)) throw new Error('Cada elemento de ' + etiqueta + ' debe tener 32 caracteres o menos.')
  return unicos
}

function urlValida(valor, etiqueta) {
  const texto = String(valor ?? '').trim()
  if (!texto) return ''
  if (texto.length > 2048) throw new Error(etiqueta + ' no puede superar 2048 caracteres.')
  let url
  try {
    url = new URL(texto)
  } catch {
    throw new Error(etiqueta + ' debe ser un enlace válido.')
  }
  if (!['http:', 'https:'].includes(url.protocol) || !url.hostname || url.username || url.password) {
    throw new Error(etiqueta + ' debe ser un enlace http o https válido.')
  }
  return url.href
}

function hoyMexico() {
  return new Intl.DateTimeFormat('en-CA', {
    timeZone: 'America/Mexico_City',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(new Date())
}

function fechaCierreValida(valor) {
  const fecha = String(valor ?? '').trim()
  if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha)) throw new Error('Elige una fecha de cierre válida.')
  const [anio, mes, dia] = fecha.split('-').map(Number)
  const prueba = new Date(Date.UTC(anio, mes - 1, dia))
  if (prueba.getUTCFullYear() !== anio || prueba.getUTCMonth() !== mes - 1 || prueba.getUTCDate() !== dia) {
    throw new Error('Elige una fecha de cierre válida.')
  }
  if (fecha < hoyMexico()) throw new Error('La fecha de cierre debe ser hoy o posterior.')
  return fecha
}

function timestampCierre(fecha) {
  const [anio, mes, dia] = fecha.split('-').map(Number)
  return Timestamp.fromDate(new Date(Date.UTC(anio, mes - 1, dia + 1, 6)))
}

function fechaDesdeCierre(timestamp) {
  const instante = timestamp?.toDate ? new Date(timestamp.toMillis() - 1) : new Date(timestamp)
  return new Intl.DateTimeFormat('en-CA', {
    timeZone: 'America/Mexico_City',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(instante)
}

function avanzarFecha(fecha, dias) {
  const [anio, mes, dia] = fecha.split('-').map(Number)
  return new Intl.DateTimeFormat('en-CA', { timeZone: 'UTC', year: 'numeric', month: '2-digit', day: '2-digit' })
    .format(new Date(Date.UTC(anio, mes - 1, dia + dias)))
}

function validarOportunidad(datos) {
  const titulo = textoValido(datos.titulo, 'El título', 8, 100)
  const organizacion = textoValido(datos.organizacion, 'La organización', 2, 100)
  const descripcion = textoValido(datos.descripcion, 'La descripción', 30, 2200)
  const tipos = ['Reto corto', 'Práctica académica', 'Proyecto universitario', 'Voluntariado']
  const modalidades = ['Presencial', 'Híbrido', 'Remoto']
  if (!tipos.includes(datos.tipo)) throw new Error('Elige un tipo de oportunidad válido.')
  if (!modalidades.includes(datos.modalidad)) throw new Error('Elige una modalidad válida.')
  const fechaCierre = fechaCierreValida(datos.fecha_cierre)
  const habilidades = listaValida(datos.habilidades, 8, 'habilidades')
  if (!habilidades.length) throw new Error('Agrega al menos una tecnología o habilidad.')
  return { titulo, organizacion, descripcion, tipo: datos.tipo, modalidad: datos.modalidad, fechaCierre, habilidades }
}

function validarProyecto(datos) {
  return {
    titulo: textoValido(datos.titulo, 'El título', 3, 90),
    descripcion: textoValido(datos.descripcion, 'La descripción', 20, 700),
    tecnologias: listaValida(datos.tecnologias, 8, 'tecnologías'),
    repositorioUrl: urlValida(datos.repositorio_url, 'El repositorio'),
    evidenciaUrl: urlValida(datos.evidencia_url, 'La evidencia')
  }
}

function datosUsuario(user, registro) {
  return {
    id: user.uid,
    nombre: registro.nombre,
    correo: user.email || '',
    rol: registro.rol
  }
}

async function asegurarRegistros(user, nombreInicial = '') {
  const usuarioRef = rutaUsuario(user.uid)
  const perfilRef = rutaPerfil(user.uid)
  let usuarioSnap = await getDoc(usuarioRef)

  if (!usuarioSnap.exists()) {
    const nombre = String(nombreInicial || user.displayName || '').trim()
    if (nombre.length < 2) throw errorConCodigo('registro/nombre-requerido', 'Tu cuenta de acceso existe, pero falta terminar el perfil. Escribe tu nombre para continuar.')
    const perfilSnap = await getDoc(perfilRef)
    const lote = writeBatch(db)
    lote.set(usuarioRef, { nombre: textoValido(nombre, 'El nombre', 2, 80), rol: 'estudiante', creadoEn: serverTimestamp() })
    if (!perfilSnap.exists()) lote.set(perfilRef, perfilVacio())
    try {
      await lote.commit()
    } catch (error) {
      usuarioSnap = await getDoc(usuarioRef)
      if (!usuarioSnap.exists()) throw error
    }
    usuarioSnap = await getDoc(usuarioRef)
  }

  const registro = usuarioSnap.data()
  if (!['estudiante', 'publicador', 'administrador'].includes(registro.rol)) {
    throw new Error('El rol de esta cuenta no está configurado correctamente.')
  }
  return datosUsuario(user, registro)
}

async function exigirUsuario(roles = []) {
  const user = usuarioActual()
  if (!user) throw new Error('Inicia sesión para continuar.')
  const usuario = await asegurarRegistros(user)
  if (roles.length && !roles.includes(usuario.rol)) throw new Error('Tu cuenta no tiene permiso para hacer eso.')
  return { user, usuario }
}

function fechaString(valor) {
  return valor?.toDate ? fechaDesdeCierre(valor) : String(valor || '')
}

function presentarOportunidad(id, datos, uid = '') {
  return {
    ...datos,
    id,
    publicador_id: datos.publicadorId,
    nombre_publicador: datos.nombrePublicador,
    fecha_cierre: fechaString(datos.fechaCierre),
    creado_en: datos.creadoEn?.toDate ? datos.creadoEn.toDate().toISOString() : '',
    actualizado_en: datos.actualizadoEn?.toDate ? datos.actualizadoEn.toDate().toISOString() : '',
    total_postulaciones: Number(datos.totalPostulaciones || 0),
    ya_postulada: false,
    habilidades: Array.isArray(datos.habilidades) ? datos.habilidades : []
  }
}

async function cargarCatalogo(parametros) {
  const condiciones = [where('estado', '==', 'publicada')]
  const tipo = parametros.get('tipo')
  const cierre = parametros.get('cierre')
  if (['Reto corto', 'Práctica académica', 'Proyecto universitario', 'Voluntariado'].includes(tipo)) {
    condiciones.push(where('tipo', '==', tipo))
  }
  if (['7', '30'].includes(cierre)) {
    condiciones.push(where('fechaCierre', '<=', timestampCierre(avanzarFecha(hoyMexico(), Number(cierre)))))
  }
  condiciones.push(orderBy('fechaCierre', 'asc'))
  const documentos = await getDocs(query(collection(db, 'oportunidades'), ...condiciones))
  const ahora = Date.now()
  const busqueda = String(parametros.get('q') || '').trim().slice(0, 80).toLocaleLowerCase('es-MX')
  const habilidad = String(parametros.get('habilidad') || '').trim().slice(0, 32).toLocaleLowerCase('es-MX')
  const oportunidades = documentos.docs.map(documento => presentarOportunidad(documento.id, documento.data()))
    .filter(oportunidad => new Date(oportunidad.fecha_cierre + 'T23:59:59.999-06:00').getTime() >= ahora)
    .filter(oportunidad => !busqueda || [oportunidad.titulo, oportunidad.organizacion, oportunidad.descripcion, ...oportunidad.habilidades].some(valor => String(valor || '').toLocaleLowerCase('es-MX').includes(busqueda)))
    .filter(oportunidad => !habilidad || oportunidad.habilidades.some(item => item.toLocaleLowerCase('es-MX') === habilidad))
    .sort((a, b) => a.fecha_cierre.localeCompare(b.fecha_cierre) || b.creado_en.localeCompare(a.creado_en))
    .slice(0, 80)
  return oportunidades
}

async function cargarOportunidad(id) {
  let documento
  try {
    documento = await getDoc(doc(db, 'oportunidades', id))
  } catch (error) {
    if (error.code === 'permission-denied') {
      throw errorConCodigo('oportunidad/no-disponible', 'Esta oportunidad ya no está disponible.')
    }
    throw error
  }
  if (!documento.exists()) throw new Error('No encontramos esa oportunidad.')
  const uid = usuarioActual()?.uid || ''
  const oportunidad = presentarOportunidad(documento.id, documento.data())
  if (uid) {
    const postulacion = await getDoc(doc(db, 'oportunidades', id, 'postulaciones', uid))
    oportunidad.ya_postulada = postulacion.exists()
  } else {
    oportunidad.ya_postulada = false
  }
  return oportunidad
}

function presentarProyecto(documento) {
  const datos = documento.data()
  return {
    ...datos,
    id: documento.id,
    usuario_id: datos.usuarioId,
    tecnologias: Array.isArray(datos.tecnologias) ? datos.tecnologias.join(', ') : '',
    repositorio_url: datos.repositorioUrl || '',
    evidencia_url: datos.evidenciaUrl || '',
    creado_en: datos.creadoEn?.toDate ? datos.creadoEn.toDate().toISOString() : ''
  }
}

async function cargarPerfil() {
  const { user, usuario } = await exigirUsuario(['estudiante'])
  const perfilSnap = await getDoc(rutaPerfil(user.uid))
  const documentos = await getDocs(query(collection(db, 'proyectos'), where('usuarioId', '==', user.uid), orderBy('creadoEn', 'desc')))
  const perfil = perfilSnap.exists() ? perfilSnap.data() : perfilVacio()
  return {
    perfil: {
      ...perfil,
      nombre: usuario.nombre,
      correo: user.email || '',
      biografia: perfil.biografia || '',
      github_url: perfil.githubUrl || '',
      portafolio_url: perfil.portafolioUrl || '',
      linkedin_url: perfil.linkedinUrl || '',
      habilidades: Array.isArray(perfil.habilidades) ? perfil.habilidades : [],
      proyectos: documentos.docs.map(presentarProyecto)
    }
  }
}

function presentarPostulacion(documento) {
  const datos = documento.data()
  const oppId = documento.ref.parent.parent.id
  const persona = datos.postulante || {}
  const oportunidad = datos.oportunidad || {}
  return {
    id: oppId + ':' + datos.estudianteId,
    oportunidad_id: oppId,
    estudiante_id: datos.estudianteId,
    nombre_estudiante: persona.nombre || '',
    correo_estudiante: persona.correo || '',
    biografia: persona.biografia || '',
    github_url: persona.githubUrl || '',
    portafolio_url: persona.portafolioUrl || '',
    linkedin_url: persona.linkedinUrl || '',
    habilidades: Array.isArray(persona.habilidades) ? persona.habilidades.join('|') : '',
    proyectos: Array.isArray(persona.proyectos) ? persona.proyectos.map(proyecto => proyecto.titulo).join('|') : '',
    mensaje: datos.mensaje,
    estado: datos.estado,
    creada_en: datos.creadaEn?.toDate ? datos.creadaEn.toDate().toISOString() : '',
    oportunidad_titulo: oportunidad.titulo || '',
    organizacion: oportunidad.organizacion || '',
    fecha_cierre: fechaString(oportunidad.fechaCierre)
  }
}

async function cargarPostulacionesEstudiante() {
  const { user } = await exigirUsuario(['estudiante'])
  const documentos = await getDocs(query(collectionGroup(db, 'postulaciones'), where('estudianteId', '==', user.uid), orderBy('creadaEn', 'desc')))
  return { postulaciones: documentos.docs.map(presentarPostulacion) }
}

async function cargarPanel() {
  const { user, usuario } = await exigirUsuario(['publicador', 'administrador'])
  const filtroOportunidades = usuario.rol === 'administrador' ? [] : [where('publicadorId', '==', user.uid)]
  const consultaOportunidades = query(collection(db, 'oportunidades'), ...filtroOportunidades, orderBy('creadoEn', 'desc'))
  const filtroPostulaciones = usuario.rol === 'administrador' ? [] : [where('publicadorId', '==', user.uid)]
  const consultaPostulaciones = query(collectionGroup(db, 'postulaciones'), ...filtroPostulaciones, orderBy('creadaEn', 'desc'))
  const [opDocs, appDocs] = await Promise.all([getDocs(consultaOportunidades), getDocs(consultaPostulaciones)])
  const oportunidades = opDocs.docs.map(documento => presentarOportunidad(documento.id, documento.data()))
  const postulaciones = appDocs.docs.map(presentarPostulacion).sort((a, b) => {
    if (a.estado === 'pendiente' && b.estado !== 'pendiente') return -1
    if (b.estado === 'pendiente' && a.estado !== 'pendiente') return 1
    return b.creada_en.localeCompare(a.creada_en)
  })
  return { oportunidades, postulaciones }
}

function urlDeColeccion(ruta, expresion) {
  const coincidencia = ruta.match(expresion)
  return coincidencia ? decodeURIComponent(coincidencia[1]) : ''
}

async function guardarPerfil(datos) {
  const { user } = await exigirUsuario(['estudiante'])
  const nombre = textoValido(datos.nombre, 'El nombre', 2, 80)
  const biografia = textoValido(datos.biografia, 'La biografía', 20, 420)
  const habilidades = listaValida(datos.habilidades, 12, 'habilidades')
  if (!habilidades.length) throw new Error('Agrega al menos una habilidad.')
  const lote = writeBatch(db)
  lote.update(rutaUsuario(user.uid), { nombre })
  lote.set(rutaPerfil(user.uid), {
    biografia,
    habilidades,
    githubUrl: urlValida(datos.github_url, 'GitHub'),
    portafolioUrl: urlValida(datos.portafolio_url, 'El portafolio'),
    linkedinUrl: urlValida(datos.linkedin_url, 'LinkedIn'),
    actualizadoEn: serverTimestamp()
  })
  await lote.commit()
  try {
    await updateProfile(user, { displayName: nombre })
  } catch {}
  return { usuario: await asegurarRegistros(user) }
}

async function borrarPerfil() {
  const { user } = await exigirUsuario(['estudiante'])
  const documentos = await getDocs(query(collection(db, 'proyectos'), where('usuarioId', '==', user.uid)))
  for (let inicio = 0; inicio < documentos.docs.length; inicio += 450) {
    const lote = writeBatch(db)
    documentos.docs.slice(inicio, inicio + 450).forEach(documento => lote.delete(documento.ref))
    await lote.commit()
  }
  await deleteDoc(rutaPerfil(user.uid))
  return { eliminado: true }
}

async function guardarProyecto(datos, id = '') {
  const { user } = await exigirUsuario(['estudiante'])
  const proyecto = validarProyecto(datos)
  const registro = {
    usuarioId: user.uid,
    titulo: proyecto.titulo,
    descripcion: proyecto.descripcion,
    tecnologias: proyecto.tecnologias,
    repositorioUrl: proyecto.repositorioUrl,
    evidenciaUrl: proyecto.evidenciaUrl,
    actualizadoEn: serverTimestamp()
  }
  if (id) {
    await updateDoc(doc(db, 'proyectos', id), registro)
    return { proyecto: { ...registro, id } }
  }
  const proyectoRef = doc(collection(db, 'proyectos'))
  await setDoc(proyectoRef, { ...registro, creadoEn: serverTimestamp() })
  return { proyecto: { ...registro, id: proyectoRef.id } }
}

async function eliminarProyecto(id) {
  await exigirUsuario(['estudiante'])
  await deleteDoc(doc(db, 'proyectos', id))
  return { eliminado: true }
}

async function guardarOportunidad(datos, id = '') {
  const { user, usuario } = await exigirUsuario(['publicador', 'administrador'])
  const oportunidad = validarOportunidad(datos)
  const campos = {
    titulo: oportunidad.titulo,
    organizacion: oportunidad.organizacion,
    tipo: oportunidad.tipo,
    modalidad: oportunidad.modalidad,
    descripcion: oportunidad.descripcion,
    fechaCierre: timestampCierre(oportunidad.fechaCierre),
    habilidades: oportunidad.habilidades,
    actualizadoEn: serverTimestamp()
  }
  if (id) {
    await updateDoc(doc(db, 'oportunidades', id), campos)
    return { oportunidad: { ...campos, id } }
  }
  const oportunidadRef = doc(collection(db, 'oportunidades'))
  await setDoc(oportunidadRef, {
    ...campos,
    publicadorId: user.uid,
    nombrePublicador: usuario.nombre,
    estado: 'publicada',
    totalPostulaciones: 0,
    creadoEn: serverTimestamp()
  })
  return { oportunidad: { ...campos, id: oportunidadRef.id } }
}

async function cerrarOportunidad(id) {
  await exigirUsuario(['publicador', 'administrador'])
  await updateDoc(doc(db, 'oportunidades', id), { estado: 'cerrada', actualizadoEn: serverTimestamp() })
  return { cerrada: true }
}

async function eliminarOportunidad(id) {
  await exigirUsuario(['publicador', 'administrador'])
  const oportunidadRef = doc(db, 'oportunidades', id)
  const oportunidad = await getDoc(oportunidadRef)
  if (!oportunidad.exists()) throw new Error('No encontramos esa oportunidad.')
  if (Number(oportunidad.data().totalPostulaciones || 0) > 0) {
    throw new Error('Esta oportunidad ya recibió postulaciones. Ciérrala desde el panel para conservar el historial.')
  }
  await deleteDoc(oportunidadRef)
  return { eliminado: true }
}

async function crearPostulacion(datos) {
  const { user } = await exigirUsuario(['estudiante'])
  const oportunidadId = textoValido(datos.oportunidad_id, 'La oportunidad', 1, 80)
  const mensaje = textoValido(datos.mensaje, 'El mensaje', 25, 700)
  const oportunidadRef = doc(db, 'oportunidades', oportunidadId)
  const appRef = doc(db, 'oportunidades', oportunidadId, 'postulaciones', user.uid)
  const [appExistente, oportunidadSnap, perfilSnap, proyectosSnap, usuarioSnap] = await Promise.all([
    getDoc(appRef),
    getDoc(oportunidadRef),
    getDoc(rutaPerfil(user.uid)),
    getDocs(query(collection(db, 'proyectos'), where('usuarioId', '==', user.uid), orderBy('creadoEn', 'desc'))),
    getDoc(rutaUsuario(user.uid))
  ])
  if (appExistente.exists()) throw new Error('Ya enviaste tu interés para esta oportunidad.')
  if (!oportunidadSnap.exists() || oportunidadSnap.data().estado !== 'publicada') throw new Error('Esta oportunidad ya no está disponible.')
  const datosOportunidad = oportunidadSnap.data()
  if (datosOportunidad.fechaCierre.toMillis() <= Date.now()) throw new Error('La convocatoria ya cerró y no acepta postulaciones.')
  const perfil = perfilSnap.exists() ? perfilSnap.data() : perfilVacio()
  const usuario = usuarioSnap.data()
  const proyectos = proyectosSnap.docs.slice(0, 8).map(documento => {
    const proyecto = documento.data()
    return { titulo: proyecto.titulo, tecnologias: proyecto.tecnologias || [], repositorioUrl: proyecto.repositorioUrl || '', evidenciaUrl: proyecto.evidenciaUrl || '' }
  })
  const postulante = {
    nombre: usuario.nombre,
    correo: user.email || '',
    biografia: perfil.biografia || '',
    habilidades: Array.isArray(perfil.habilidades) ? perfil.habilidades : [],
    githubUrl: perfil.githubUrl || '',
    portafolioUrl: perfil.portafolioUrl || '',
    linkedinUrl: perfil.linkedinUrl || '',
    proyectos
  }
  const resumenOportunidad = {
    titulo: datosOportunidad.titulo,
    organizacion: datosOportunidad.organizacion,
    tipo: datosOportunidad.tipo,
    modalidad: datosOportunidad.modalidad,
    fechaCierre: datosOportunidad.fechaCierre
  }
  const lote = writeBatch(db)
  lote.set(appRef, {
    estudianteId: user.uid,
    oportunidadId,
    publicadorId: datosOportunidad.publicadorId,
    mensaje,
    estado: 'pendiente',
    postulante,
    oportunidad: resumenOportunidad,
    creadaEn: serverTimestamp(),
    actualizadaEn: serverTimestamp()
  })
  lote.update(oportunidadRef, { totalPostulaciones: increment(1), actualizadoEn: serverTimestamp() })
  try {
    await lote.commit()
  } catch (error) {
    const [duplicada, actualizada] = await Promise.all([getDoc(appRef), getDoc(oportunidadRef)])
    if (duplicada.exists()) throw new Error('Ya enviaste tu interés para esta oportunidad.')
    if (!actualizada.exists() || actualizada.data().estado !== 'publicada') throw new Error('Esta oportunidad ya no está disponible.')
    if (actualizada.data().fechaCierre.toMillis() <= Date.now()) throw new Error('La convocatoria ya cerró y no acepta postulaciones.')
    throw error
  }
  return { postulacion: { estado: 'pendiente', id: oportunidadId + ':' + user.uid } }
}

async function resolverPostulacion(id, estado) {
  await exigirUsuario(['publicador', 'administrador'])
  const [oportunidadId, estudianteId] = id.split(':')
  if (!oportunidadId || !estudianteId || !['aceptada', 'rechazada'].includes(estado)) {
    throw new Error('Elige aceptar o rechazar la postulación.')
  }
  await updateDoc(doc(db, 'oportunidades', oportunidadId, 'postulaciones', estudianteId), {
    estado,
    actualizadaEn: serverTimestamp()
  })
  return { postulacion: { estado } }
}

function mensajeError(error) {
  if (error instanceof Error && !error.code) return error.message
  const mensajes = {
    'auth/email-already-in-use': 'Ese correo ya tiene una cuenta.',
    'auth/invalid-credential': 'El correo o la contraseña no coinciden.',
    'auth/invalid-email': 'Escribe un correo válido.',
    'auth/network-request-failed': 'No se pudo conectar con Firebase. Revisa tu conexión e intenta de nuevo.',
    'auth/too-many-requests': 'Espera unos minutos antes de volver a intentar.',
    'auth/weak-password': 'La contraseña no cumple la política configurada en Firebase.',
    'auth/user-disabled': 'Esta cuenta está deshabilitada.',
    'oportunidad/no-disponible': 'Esta oportunidad ya no está disponible.',
    'auth/user-not-found': 'El correo o la contraseña no coinciden.',
    'auth/wrong-password': 'El correo o la contraseña no coinciden.',
    unauthenticated: 'Inicia sesión para continuar.',
    'permission-denied': 'Firebase rechazó la acción por permisos. Revisa tu rol y las reglas publicadas.',
    'unavailable': 'Firebase no está disponible en este momento. Intenta de nuevo.',
    'failed-precondition': 'Firestore requiere un índice pendiente o una base configurada. Revisa la consola de Firebase.',
    'registro/nombre-requerido': error.message
  }
  return mensajes[error.code] || error.message || 'No se pudo completar la acción.'
}

export async function api(ruta, opciones = {}) {
  requerirConfiguracion()
  await sesionLista
  const metodo = opciones.method || 'GET'
  const cuerpo = opciones.body || {}
  const url = new URL(ruta, window.location.origin)
  const camino = url.pathname
  try {
    if (metodo === 'GET' && camino === '/api/sesion') {
      const user = usuarioActual()
      return { usuario: user ? await asegurarRegistros(user) : null }
    }
    if (metodo === 'POST' && camino === '/api/auth/registro') {
      const nombre = textoValido(cuerpo.nombre, 'El nombre', 2, 80)
      const correo = String(cuerpo.correo || '').trim().toLowerCase()
      const clave = String(cuerpo.clave || '')
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo) || correo.length > 160) throw new Error('Escribe un correo válido.')
      if (clave.length < 10 || clave.length > 100) throw new Error('La contraseña debe tener entre 10 y 100 caracteres.')
      const credencial = await createUserWithEmailAndPassword(auth, correo, clave)
      try { await updateProfile(credencial.user, { displayName: nombre }) } catch {}
      const usuario = await asegurarRegistros(credencial.user, nombre)
      notificarCambioSesion()
      return { usuario }
    }
    if (metodo === 'POST' && camino === '/api/auth/entrar') {
      const correo = String(cuerpo.correo || '').trim().toLowerCase()
      const credencial = await signInWithEmailAndPassword(auth, correo, String(cuerpo.clave || ''))
      const usuario = await asegurarRegistros(credencial.user)
      notificarCambioSesion()
      return { usuario }
    }
    if (metodo === 'POST' && camino === '/api/auth/salir') {
      await signOut(auth)
      notificarCambioSesion()
      return { cerrado: true }
    }
    if (metodo === 'GET' && camino === '/api/oportunidades') return { oportunidades: await cargarCatalogo(url.searchParams) }
    if (metodo === 'GET' && /^\/api\/oportunidades\/[^/]+$/.test(camino)) {
      return { oportunidad: await cargarOportunidad(decodeURIComponent(camino.split('/').pop())) }
    }
    if (metodo === 'POST' && camino === '/api/postulaciones') return crearPostulacion(cuerpo)
    if (metodo === 'GET' && camino === '/api/estudiante/postulaciones') return cargarPostulacionesEstudiante()
    if (metodo === 'GET' && camino === '/api/perfil') return cargarPerfil()
    if (metodo === 'PUT' && camino === '/api/perfil') return guardarPerfil(cuerpo)
    if (metodo === 'DELETE' && camino === '/api/perfil') return borrarPerfil()
    if (metodo === 'POST' && camino === '/api/auth/recuperar') {
      const user = usuarioActual()
      if (!user) throw new Error('Inicia sesión para continuar.')
      const nombre = textoValido(cuerpo.nombre, 'El nombre', 2, 80)
      try { await updateProfile(user, { displayName: nombre }) } catch {}
      const usuario = await asegurarRegistros(user, nombre)
      notificarCambioSesion()
      return { usuario }
    }
    if (metodo === 'POST' && camino === '/api/proyectos') return guardarProyecto(cuerpo)
    const proyectoId = urlDeColeccion(camino, /^\/api\/proyectos\/([^/]+)$/)
    if (proyectoId && metodo === 'PUT') return guardarProyecto(cuerpo, proyectoId)
    if (proyectoId && metodo === 'DELETE') return eliminarProyecto(proyectoId)
    if (metodo === 'GET' && camino === '/api/publicador/panel') return cargarPanel()
    if (metodo === 'POST' && camino === '/api/oportunidades') return guardarOportunidad(cuerpo)
    const rutaCerrar = urlDeColeccion(camino, /^\/api\/oportunidades\/([^/]+)\/cerrar$/)
    if (rutaCerrar && metodo === 'PATCH') return cerrarOportunidad(rutaCerrar)
    const oportunidadId = urlDeColeccion(camino, /^\/api\/oportunidades\/([^/]+)$/)
    if (oportunidadId && metodo === 'PUT') return guardarOportunidad(cuerpo, oportunidadId)
    if (oportunidadId && metodo === 'DELETE') return eliminarOportunidad(oportunidadId)
    const postulacionId = urlDeColeccion(camino, /^\/api\/postulaciones\/([^/]+)$/)
    if (postulacionId && metodo === 'PATCH') return resolverPostulacion(postulacionId, cuerpo.estado)
    throw new Error('No encontramos esta acción.')
  } catch (error) {
    const mensaje = mensajeError(error)
    if (mensaje !== error.message) throw errorConCodigo(error.code || '', mensaje)
    throw error
  }
}

export function suscribirCambiosSesion(callback) {
  if (!auth) return () => {}
  const quitarAuth = onAuthStateChanged(auth, user => callback(user?.uid || null))
  const manejarCambioRemoto = evento => {
    if (evento.data?.tipo !== 'sesion-actualizada') return
    window.location.reload()
  }
  const manejarCambioLocalStorage = evento => {
    if (evento.key === 'jobstart-cambio-sesion') window.location.reload()
  }
  if (canalSesion) canalSesion.addEventListener('message', manejarCambioRemoto)
  else window.addEventListener('storage', manejarCambioLocalStorage)
  return () => {
    quitarAuth()
    if (canalSesion) canalSesion.removeEventListener('message', manejarCambioRemoto)
    else window.removeEventListener('storage', manejarCambioLocalStorage)
  }
}

export { auth, db }
