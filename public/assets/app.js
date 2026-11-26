import { api, suscribirCambiosSesion } from './firebase.js'

const estado = {
  usuario: null,
  vista: 'catalogo',
  busqueda: '',
  tipo: '',
  cierre: '',
  habilidad: '',
  oportunidades: [],
  oportunidad: null,
  idOportunidad: '',
  perfil: null,
  perfilCargando: false,
  postulaciones: [],
  postulacionesCargando: false,
  oportunidadesPropias: [],
  postulacionesRecibidas: [],
  panelCargando: false,
  edicionOportunidad: null,
  edicionProyecto: null,
  aviso: null,
  retorno: '',
  sinConexion: !navigator.onLine
}

const contenedor = document.querySelector('#app')
let temporizadorBusqueda = 0
let cambioAuthLocal = false
let sesionInicializada = false

function escapar(valor) {
  return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  })[caracter])
}

function fechaBonita(fecha) {
  if (!fecha) return 'Sin fecha'
  return new Date(fecha + 'T12:00:00').toLocaleDateString('es-MX', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    timeZone: 'America/Mexico_City'
  })
}

function diasParaCierre(fecha) {
  const hoy = new Date(new Intl.DateTimeFormat('en-CA', {
    timeZone: 'America/Mexico_City',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit'
  }).format(new Date()) + 'T12:00:00')
  const cierre = new Date(fecha + 'T12:00:00')
  return Math.ceil((cierre - hoy) / 86400000)
}

function textoCierre(fecha) {
  const dias = diasParaCierre(fecha)
  if (dias < 0) return 'Convocatoria cerrada'
  if (dias === 0) return 'Cierra hoy'
  if (dias === 1) return 'Cierra mañana'
  return 'Cierra en ' + dias + ' días'
}

function iniciales(nombre) {
  return String(nombre || 'JobStart').split(/\s+/).slice(0, 2).map(parte => parte.charAt(0)).join('').toUpperCase()
}

function avisoHtml() {
  const conectividad = estado.sinConexion
    ? '<div class="aviso aviso--conectividad" role="status" aria-live="polite">Sin conexión de red. Los cambios no están confirmados; espera la reconexión y el aviso de JobStart antes de repetir la acción.</div>'
    : ''
  const aviso = estado.aviso
    ? '<div class="aviso' + (estado.aviso.error ? ' aviso--error' : '') + '" role="status" aria-live="polite">' + escapar(estado.aviso.texto) + '</div>'
    : ''
  return conectividad + aviso
}

function mostrarAviso(texto, error = false) {
  estado.aviso = { texto, error }
  renderizar()
  window.clearTimeout(mostrarAviso.temporizador)
  mostrarAviso.temporizador = window.setTimeout(() => {
    estado.aviso = null
    renderizar()
  }, 4300)
}

function boton(texto, accion, clase = 'boton--principal', extra = '') {
  return '<button class="boton ' + clase + '" type="button" data-action="' + escapar(accion) + '" ' + extra + '>' + texto + '</button>'
}

function etiqueta(texto, clase = '') {
  return '<span class="etiqueta ' + clase + '">' + escapar(texto) + '</span>'
}

function cabecera() {
  const usuario = estado.usuario
  const enlaces = [
    ['catalogo', 'Explorar'],
    ...(usuario?.rol === 'estudiante' ? [['perfil', 'Mi perfil'], ['postulaciones', 'Mis postulaciones']] : []),
    ...(usuario && ['publicador', 'administrador'].includes(usuario.rol) ? [['publicador', 'Panel de convocatorias']] : [])
  ]
  const navegacion = enlaces.map(([vista, texto]) => (
    '<button class="enlace-nav' + (estado.vista === vista || (vista === 'catalogo' && estado.vista === 'detalle') ? ' enlace-nav--activo' : '') +
    '" type="button" data-action="navegar" data-vista="' + vista + '">' + texto + '</button>'
  )).join('')
  const controlCuenta = usuario
    ? '<div class="cuenta"><span class="cuenta-nombre">' + escapar(usuario.nombre) + '</span>' +
      boton('Salir', 'salir', 'boton--suave boton--pequeno') + '</div>'
    : '<div class="cuenta">' +
      boton('Entrar', 'ir-entrar', 'boton--suave boton--pequeno') +
      boton('Crear cuenta', 'ir-registro', 'boton--principal boton--pequeno') +
      '</div>'
  return '<header class="barra-superior flex flex-wrap items-center gap-4">' +
    '<a class="marca-enlace" href="/" data-action="navegar" data-vista="catalogo" aria-label="JobStart, inicio">' +
    '<span class="marca" aria-hidden="true"><i></i><i></i><i></i></span><span class="marca-nombre">JobStart</span></a>' +
    '<nav class="navegacion flex flex-wrap items-center gap-1" aria-label="Navegación principal">' + navegacion + '</nav>' + controlCuenta +
    '</header>'
}

function pie() {
  return '<footer class="contenedor pie-pagina"><span>JobStart · oportunidades para empezar</span><span>Proyectos, aprendizaje y comunidad</span></footer>'
}

function contenedorPagina(contenido) {
  return cabecera() + '<main class="contenedor contenido mx-auto w-full max-w-[1240px] px-4 sm:px-6">' + avisoHtml() + contenido + '</main>' + pie()
}

function renderizarCatalogo() {
  const primera = estado.oportunidades[0]
  const hayFiltros = Boolean(estado.busqueda.trim() || estado.tipo || estado.cierre || estado.habilidad)
  const filtros = new URLSearchParams()
  if (estado.busqueda.trim()) filtros.set('q', estado.busqueda.trim())
  if (estado.tipo) filtros.set('tipo', estado.tipo)
  if (estado.cierre) filtros.set('cierre', estado.cierre)
  if (estado.habilidad) filtros.set('habilidad', estado.habilidad)
  const chips = primera ? primera.habilidades.slice(0, 3).map(habilidad => (
    '<button class="etiqueta" type="button" data-action="filtrar-habilidad" data-habilidad="' + escapar(habilidad) + '">' + escapar(habilidad) + '</button>'
  )).join('') : ''
  const lista = estado.oportunidades.length
    ? estado.oportunidades.map(oportunidad => {
      const tags = oportunidad.habilidades.slice(0, 3).map(habilidad => etiqueta(habilidad)).join('')
      return '<article class="oportunidad-fila">' +
        '<div class="org-marca" aria-hidden="true">' + escapar(iniciales(oportunidad.organizacion)) + '</div>' +
        '<div class="oportunidad-info"><h3>' + escapar(oportunidad.titulo) + '</h3>' +
        '<p>' + escapar(oportunidad.organizacion) + ' · ' + escapar(oportunidad.modalidad) + '</p>' +
        '<div class="etiquetas">' + etiqueta(oportunidad.tipo, 'etiqueta--tipo') + tags + '</div></div>' +
        '<div class="oportunidad-cierre"><strong>' + escapar(textoCierre(oportunidad.fecha_cierre)) + '</strong>' +
        escapar(fechaBonita(oportunidad.fecha_cierre)) + '</div>' +
        '<button class="flecha" type="button" data-action="detalle" data-id="' + escapar(oportunidad.id) + '" aria-label="Ver ' + escapar(oportunidad.titulo) + '">›</button>' +
        '</article>'
    }).join('')
    : hayFiltros
      ? '<div class="vacio"><h3>No encontramos coincidencias</h3><p>Prueba con otra habilidad, cambia los filtros o borra la búsqueda.</p></div>'
      : '<div class="vacio"><h3>Aún no hay convocatorias abiertas</h3><p>Las oportunidades vigentes aparecerán aquí cuando se publiquen.</p></div>'
  const total = estado.oportunidades.length
  const filtrosHtml = '<div class="filtros">' +
    '<label class="sr-only" for="filtro-tipo">Tipo de oportunidad</label>' +
    '<select id="filtro-tipo" data-filtro="tipo"><option value="">Todos los tipos</option>' +
    ['Reto corto', 'Práctica académica', 'Proyecto universitario', 'Voluntariado'].map(tipo =>
      '<option value="' + escapar(tipo) + '"' + (estado.tipo === tipo ? ' selected' : '') + '>' + escapar(tipo) + '</option>'
    ).join('') + '</select>' +
    '<label class="sr-only" for="filtro-cierre">Fecha de cierre</label>' +
    '<select id="filtro-cierre" data-filtro="cierre"><option value="">Cualquier fecha</option>' +
    '<option value="7"' + (estado.cierre === '7' ? ' selected' : '') + '>Cierra en 7 días</option>' +
    '<option value="30"' + (estado.cierre === '30' ? ' selected' : '') + '>Cierra en 30 días</option></select>' +
    (estado.habilidad ? '<button class="boton boton--suave boton--pequeno" type="button" data-action="quitar-habilidad">Quitar ' + escapar(estado.habilidad) + ' ×</button>' : '') +
    '<span class="filtro-resumen">' + total + (total === 1 ? ' oportunidad abierta' : ' oportunidades abiertas') + '</span></div>'
  const destacado = primera
    ? '<aside class="hero-lateral"><div class="hero-lateral-cabecera"><span class="sobretitulo"><i class="punto"></i> Para explorar ahora</span><span class="hero-numero">↗</span></div>' +
      '<div><h2>' + escapar(primera.titulo) + '</h2><p class="hero-organizacion">' + escapar(primera.organizacion) + '</p>' +
      '<div class="etiquetas">' + chips + '</div></div>' +
      '<div class="hero-lateral-pie"><span class="texto-cierre">' + escapar(textoCierre(primera.fecha_cierre)) + '</span>' +
      boton('Ver oportunidad', 'detalle', 'boton--citrico boton--pequeno', 'data-id="' + escapar(primera.id) + '"') + '</div></aside>'
    : '<aside class="hero-lateral"><div class="hero-lateral-cabecera"><span class="sobretitulo"><i class="punto"></i> JobStart</span><span class="hero-numero">✳</span></div>' +
      '<div><h2>Los proyectos pequeños también abren puertas.</h2><p class="hero-organizacion">Comparte lo que sabes y encuentra un reto que sí cabe en tu semana.</p></div>' +
      '<div class="hero-lateral-pie"><span class="texto-cierre">Tu siguiente paso empieza aquí.</span></div></aside>'
  return '<section class="hero grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1.28fr)_minmax(300px,0.72fr)]">' +
    '<div class="hero-principal"><div><span class="sobretitulo"><i class="punto"></i> Convocatorias abiertas</span>' +
    '<h1>Lo que sabes hacer puede llevarte más lejos.</h1>' +
    '<p class="hero-texto">Encuentra proyectos breves, retos académicos y espacios para mostrar lo que ya sabes.</p></div>' +
    '<form class="busqueda grid grid-cols-1 gap-2 md:grid-cols-[minmax(0,1fr)_auto]" data-form="busqueda"><label class="campo-busqueda">' +
    '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"></circle><path d="m16 16 4.1 4.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>' +
    '<input type="search" name="busqueda" data-busqueda value="' + escapar(estado.busqueda) + '" placeholder="Busca una tecnología o habilidad" autocomplete="off" aria-label="Buscar oportunidades por tecnología o habilidad">' +
    '</label><button class="boton boton--principal" type="submit">Buscar</button></form></div>' + destacado +
    '</section>' + filtrosHtml +
    '<section class="seccion-lista" aria-labelledby="titulo-oportunidades">' +
    '<div class="titulo-seccion"><div><h2 id="titulo-oportunidades">Oportunidades para ti</h2><p>Convocatorias de corta duración, con fecha de cierre visible.</p></div></div>' +
    '<div>' + lista + '</div></section>'
}

function renderizarDetalle() {
  if (!estado.oportunidad) {
    return '<button class="volver" type="button" data-action="navegar" data-vista="catalogo">‹ Volver al catálogo</button>' +
      '<div class="panel"><p class="sin-resultados">Cargando oportunidad…</p></div>'
  }
  const oportunidad = estado.oportunidad
  let accion
  if (estado.usuario?.rol === 'estudiante' && !oportunidad.ya_postulada && diasParaCierre(oportunidad.fecha_cierre) >= 0 && oportunidad.estado === 'publicada') {
    accion = '<form class="formulario" data-form="postulacion"><div class="campo"><label for="mensaje-postulacion">Cuéntale al equipo por qué te interesa</label>' +
      '<textarea class="control" id="mensaje-postulacion" name="mensaje" minlength="25" maxlength="700" required placeholder="Menciona una habilidad o experiencia que te gustaría aportar." aria-describedby="ayuda-postulacion"></textarea>' +
      '<small id="ayuda-postulacion">Escribe entre 25 y 700 caracteres.</small></div>' +
      '<button class="boton boton--principal" type="submit">Enviar interés</button></form>'
  } else if (oportunidad.ya_postulada) {
    accion = '<div class="aviso">Ya enviaste tu interés. Puedes seguir el estado desde tus postulaciones.</div>' +
      '<button class="boton boton--suave" type="button" data-action="navegar" data-vista="postulaciones">Ver mis postulaciones</button>'
  } else if (diasParaCierre(oportunidad.fecha_cierre) < 0 || oportunidad.estado !== 'publicada') {
    accion = '<p class="sin-resultados">La convocatoria ya cerró y no acepta nuevas postulaciones.</p>'
  } else if (!estado.usuario) {
    accion = '<p class="sin-resultados">Inicia sesión como estudiante para enviar tu interés.</p>' +
      '<button class="boton boton--principal" type="button" data-action="ir-entrar">Entrar para postularme</button>'
  } else {
    accion = '<p class="sin-resultados">Las postulaciones están disponibles para cuentas de estudiante.</p>'
  }
  const tecnologias = oportunidad.habilidades.map(habilidad => etiqueta(habilidad)).join('')
  return '<button class="volver" type="button" data-action="navegar" data-vista="catalogo">‹ Volver al catálogo</button>' +
    '<div class="detalle-grid"><article class="panel">' +
    '<div class="etiquetas">' + etiqueta(oportunidad.tipo, 'etiqueta--tipo') + etiqueta(oportunidad.modalidad) + '</div>' +
    '<h1 class="detalle-titulo">' + escapar(oportunidad.titulo) + '</h1>' +
    '<p class="detalle-organizacion">' + escapar(oportunidad.organizacion) + ' · Publicada por ' + escapar(oportunidad.nombre_publicador) + '</p>' +
    '<p class="detalle-descripcion">' + escapar(oportunidad.descripcion) + '</p>' +
    '<h2 class="subtitulo-detalle">Habilidades que puedes aportar</h2>' +
    '<div class="etiquetas">' + tecnologias + '</div></article>' +
    '<aside class="panel detalle-lateral"><h2>Información de la convocatoria</h2>' +
    '<div class="dato"><span>Fecha de cierre</span><strong>' + escapar(fechaBonita(oportunidad.fecha_cierre)) + '</strong></div>' +
    '<div class="dato"><span>Estado</span><strong>' + escapar(textoCierre(oportunidad.fecha_cierre)) + '</strong></div>' +
    '<div class="dato"><span>Intereses recibidos</span><strong>' + Number(oportunidad.total_postulaciones || 0) + '</strong></div>' +
    '<div class="etiquetas">' + etiqueta(oportunidad.tipo, 'etiqueta--tipo') + '</div><div class="margen-accion">' + accion + '</div></aside></div>'
}

function renderizarLogin() {
  return '<section class="tarjeta-auth"><div class="panel">' +
    '<a class="marca-enlace" href="/" data-action="navegar" data-vista="catalogo"><span class="marca" aria-hidden="true"><i></i><i></i><i></i></span><span class="marca-nombre">JobStart</span></a>' +
    '<h1>Qué bueno verte</h1><p>Entra para mostrar tus proyectos o gestionar una convocatoria.</p>' +
    '<form class="formulario" data-form="entrar"><div class="campo"><label for="correo-entrar">Correo</label><input class="control" id="correo-entrar" name="correo" type="email" autocomplete="username" required></div>' +
    '<div class="campo"><label for="clave-entrar">Contraseña</label><input class="control" id="clave-entrar" name="clave" type="password" autocomplete="current-password" minlength="10" required></div>' +
    '<button class="boton boton--principal" type="submit">Entrar</button></form>' +
    '<div class="demo-datos">Las cuentas de publicador y administración se habilitan desde la consola de Firebase.</div>' +
    '<p class="cambio-auth">¿Aún no tienes cuenta? <button type="button" data-action="ir-registro">Crear cuenta de estudiante</button></p>' +
    '</div></section>'
}

function renderizarRegistro() {
  return '<section class="tarjeta-auth"><div class="panel">' +
    '<a class="marca-enlace" href="/" data-action="navegar" data-vista="catalogo"><span class="marca" aria-hidden="true"><i></i><i></i><i></i></span><span class="marca-nombre">JobStart</span></a>' +
    '<h1>Empieza con tu perfil</h1><p>Crea una cuenta de estudiante y agrega tus habilidades y proyectos.</p>' +
    '<form class="formulario" data-form="registro"><div class="campo"><label for="nombre-registro">Nombre</label><input class="control" id="nombre-registro" name="nombre" minlength="2" maxlength="80" autocomplete="name" required></div>' +
    '<div class="campo"><label for="correo-registro">Correo</label><input class="control" id="correo-registro" name="correo" type="email" maxlength="160" autocomplete="email" required></div>' +
    '<div class="campo"><label for="clave-registro">Contraseña</label><input class="control" id="clave-registro" name="clave" type="password" minlength="10" maxlength="100" autocomplete="new-password" required><small>Usa al menos 10 caracteres.</small></div>' +
    '<button class="boton boton--principal" type="submit">Crear cuenta</button></form>' +
    '<p class="cambio-auth">¿Ya tienes cuenta? <button type="button" data-action="ir-entrar">Entrar</button></p>' +
    '</div></section>'
}

function renderizarRecuperacion() {
  return '<section class="tarjeta-auth"><div class="panel">' +
    '<a class="marca-enlace" href="/" data-action="navegar" data-vista="catalogo"><span class="marca" aria-hidden="true"><i></i><i></i><i></i></span><span class="marca-nombre">JobStart</span></a>' +
    '<h1>Completa tu perfil</h1><p>La cuenta de acceso ya existe. Escribe tu nombre para terminar de crear el perfil de estudiante.</p>' +
    '<form class="formulario" data-form="recuperar"><div class="campo"><label for="nombre-recuperacion">Nombre</label><input class="control" id="nombre-recuperacion" name="nombre" minlength="2" maxlength="80" autocomplete="name" required></div>' +
    '<button class="boton boton--principal" type="submit">Continuar</button></form></div></section>'
}

function renderizarPerfil() {
  if (estado.perfilCargando || !estado.perfil) {
    return '<div class="titulo-pagina"><h1>Mi perfil</h1><p>Un perfil claro ayuda a que tus proyectos hablen por ti.</p></div><div class="panel"><p class="sin-resultados">Cargando tu perfil…</p></div>'
  }
  const perfil = estado.perfil
  const habilidades = perfil.habilidades.join(', ')
  const proyectos = perfil.proyectos.length
    ? perfil.proyectos.map(proyecto => '<article class="tarjeta-proyecto"><div class="fila-titulo"><h3>' + escapar(proyecto.titulo) + '</h3>' +
      '<div class="fila-acciones"><button class="boton boton--suave boton--pequeno" type="button" data-action="editar-proyecto" data-id="' + escapar(proyecto.id) + '">Editar</button>' +
      '<button class="boton boton--peligro boton--pequeno" type="button" data-action="eliminar-proyecto" data-id="' + escapar(proyecto.id) + '">Eliminar</button></div></div>' +
      '<p>' + escapar(proyecto.descripcion) + '</p><div class="etiquetas">' + (proyecto.tecnologias || '').split(',').filter(Boolean).map(tecnologia => etiqueta(tecnologia.trim())).join('') + '</div>' +
      '<div class="enlaces-proyecto">' + (proyecto.repositorio_url ? '<a href="' + escapar(proyecto.repositorio_url) + '" target="_blank" rel="noreferrer">Ver repositorio</a>' : '') +
      (proyecto.evidencia_url ? '<a href="' + escapar(proyecto.evidencia_url) + '" target="_blank" rel="noreferrer">Ver evidencia</a>' : '') + '</div></article>'
    ).join('')
    : '<p class="sin-resultados">Agrega tu primer proyecto con una evidencia o enlace que puedas compartir.</p>'
  const proyectoEnEdicion = estado.edicionProyecto
  const proyectoForm = proyectoEnEdicion || { titulo: '', descripcion: '', tecnologias: '', repositorio_url: '', evidencia_url: '' }
  const botonFormulario = proyectoEnEdicion ? 'Guardar cambios' : 'Agregar proyecto'
  return '<div class="titulo-pagina"><span class="sobretitulo"><i class="punto"></i> Perfil de estudiante</span><h1>Tu trabajo merece ser visto.</h1>' +
    '<p>Cuenta qué te interesa, qué herramientas usas y qué has construido hasta ahora.</p></div>' +
    '<div class="rejilla-paneles grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(270px,0.7fr)]"><section class="panel"><h2>Información del perfil</h2>' +
    '<form class="formulario formulario--doble" data-form="perfil">' +
    '<div class="campo"><label for="nombre-perfil">Nombre</label><input class="control" id="nombre-perfil" name="nombre" maxlength="80" value="' + escapar(perfil.nombre) + '" required></div>' +
    '<div class="campo"><label for="habilidades-perfil">Tecnologías y habilidades</label><input class="control" id="habilidades-perfil" name="habilidades" value="' + escapar(habilidades) + '" placeholder="JavaScript, Figma, Python" required><small>Separa cada habilidad con una coma.</small></div>' +
    '<div class="campo campo--ancho"><label for="biografia-perfil">Biografía corta</label><textarea class="control" id="biografia-perfil" name="biografia" minlength="20" maxlength="420" required>' + escapar(perfil.biografia) + '</textarea></div>' +
    '<div class="campo"><label for="github-perfil">GitHub</label><input class="control" id="github-perfil" name="github_url" type="url" value="' + escapar(perfil.github_url) + '" placeholder="https://github.com/usuario"></div>' +
    '<div class="campo"><label for="portafolio-perfil">Portafolio</label><input class="control" id="portafolio-perfil" name="portafolio_url" type="url" value="' + escapar(perfil.portafolio_url) + '" placeholder="https://misproyectos.mx"></div>' +
    '<div class="campo campo--ancho"><label for="linkedin-perfil">LinkedIn</label><input class="control" id="linkedin-perfil" name="linkedin_url" type="url" value="' + escapar(perfil.linkedin_url) + '" placeholder="https://www.linkedin.com/in/usuario"></div>' +
    '<div class="fila-acciones"><button class="boton boton--principal" type="submit">Guardar perfil</button>' +
    '<button class="boton boton--peligro boton--pequeno" type="button" data-action="eliminar-perfil">Eliminar perfil y proyectos</button></div></form></section>' +
    '<section class="panel"><div class="fila-titulo"><h2>Mis proyectos</h2><span class="contador">' + perfil.proyectos.length + '</span></div>' +
    '<div class="lista-tarjetas">' + proyectos + '</div><div class="separador-form"></div><h2>' + (proyectoEnEdicion ? 'Editar proyecto' : 'Agregar un proyecto') + '</h2>' +
    '<form class="formulario" data-form="proyecto"><input type="hidden" name="id" value="' + escapar(proyectoEnEdicion?.id || '') + '">' +
    '<div class="campo"><label for="titulo-proyecto">Nombre del proyecto</label><input class="control" id="titulo-proyecto" name="titulo" minlength="3" maxlength="90" value="' + escapar(proyectoForm.titulo) + '" required></div>' +
    '<div class="campo"><label for="descripcion-proyecto">Qué hiciste</label><textarea class="control" id="descripcion-proyecto" name="descripcion" minlength="20" maxlength="700" required>' + escapar(proyectoForm.descripcion) + '</textarea></div>' +
    '<div class="campo"><label for="tecnologias-proyecto">Tecnologías</label><input class="control" id="tecnologias-proyecto" name="tecnologias" value="' + escapar(proyectoForm.tecnologias) + '" placeholder="HTML, CSS, JavaScript"></div>' +
    '<div class="campo"><label for="repositorio-proyecto">Enlace al repositorio</label><input class="control" id="repositorio-proyecto" name="repositorio_url" type="url" value="' + escapar(proyectoForm.repositorio_url) + '" placeholder="https://github.com/usuario/proyecto"></div>' +
    '<div class="campo"><label for="evidencia-proyecto">Enlace a evidencia</label><input class="control" id="evidencia-proyecto" name="evidencia_url" type="url" value="' + escapar(proyectoForm.evidencia_url) + '" placeholder="https://..."></div>' +
    '<div class="fila-acciones"><button class="boton boton--principal" type="submit">' + botonFormulario + '</button>' +
    (proyectoEnEdicion ? boton('Cancelar', 'cancelar-edicion-proyecto', 'boton--suave') : '') + '</div></form></section></div>'
}

function renderizarPostulaciones() {
  if (estado.postulacionesCargando) return '<div class="titulo-pagina"><h1>Mis postulaciones</h1><p>Consulta el estado de cada oportunidad a la que enviaste interés.</p></div><div class="panel"><p class="sin-resultados">Cargando tus postulaciones…</p></div>'
  const filas = estado.postulaciones.length
    ? estado.postulaciones.map(postulacion => '<article class="fila-lista"><div><h3>' + escapar(postulacion.oportunidad_titulo) + '</h3>' +
      '<p>' + escapar(postulacion.organizacion) + ' · Cierre: ' + escapar(fechaBonita(postulacion.fecha_cierre)) + '</p>' +
      '<p>Tu mensaje: ' + escapar(postulacion.mensaje) + '</p></div><span class="estado estado--' + escapar(postulacion.estado) + '">' + escapar(postulacion.estado) + '</span></article>'
    ).join('')
    : '<div class="vacio"><h3>Tu lista está lista para empezar</h3><p>Cuando envíes interés en una convocatoria, aquí podrás ver si sigue pendiente, fue aceptada o fue rechazada.</p>' +
      '<button class="boton boton--principal" type="button" data-action="navegar" data-vista="catalogo">Explorar oportunidades</button></div>'
  return '<div class="titulo-pagina"><span class="sobretitulo"><i class="punto"></i> Seguimiento</span><h1>Mis postulaciones</h1>' +
    '<p>Consulta el estado de cada oportunidad a la que enviaste interés.</p></div><section class="panel"><div class="tabla-lista">' + filas + '</div></section>'
}

function formularioOportunidad() {
  const oportunidad = estado.edicionOportunidad || {}
  const valor = campo => escapar(oportunidad[campo] || '')
  const tecnologias = Array.isArray(oportunidad.habilidades) ? oportunidad.habilidades.join(', ') : ''
  const fecha = oportunidad.fecha_cierre || ''
  return '<section class="panel"><div class="fila-titulo"><div><h2>' + (oportunidad.id ? 'Editar convocatoria' : 'Publicar una oportunidad') + '</h2>' +
    '<p class="sin-resultados">Publica retos académicos de corta duración, sin pagos ni procesos de contratación.</p></div>' +
    (oportunidad.id ? boton('Cancelar', 'cancelar-edicion-oportunidad', 'boton--suave boton--pequeno') : '') + '</div>' +
    '<form class="formulario formulario--doble" data-form="oportunidad"><input type="hidden" name="id" value="' + valor('id') + '">' +
    '<div class="campo"><label for="titulo-oportunidad">Título</label><input class="control" id="titulo-oportunidad" name="titulo" minlength="8" maxlength="100" value="' + valor('titulo') + '" required></div>' +
    '<div class="campo"><label for="organizacion-oportunidad">Organización</label><input class="control" id="organizacion-oportunidad" name="organizacion" minlength="2" maxlength="100" value="' + valor('organizacion') + '" required></div>' +
    '<div class="campo"><label for="tipo-oportunidad">Tipo</label><select class="control" id="tipo-oportunidad" name="tipo" required>' +
    ['Reto corto', 'Práctica académica', 'Proyecto universitario', 'Voluntariado'].map(tipo => '<option value="' + escapar(tipo) + '"' + (oportunidad.tipo === tipo ? ' selected' : '') + '>' + escapar(tipo) + '</option>').join('') + '</select></div>' +
    '<div class="campo"><label for="modalidad-oportunidad">Modalidad</label><select class="control" id="modalidad-oportunidad" name="modalidad" required>' +
    ['Presencial', 'Híbrido', 'Remoto'].map(modalidad => '<option value="' + escapar(modalidad) + '"' + (oportunidad.modalidad === modalidad ? ' selected' : '') + '>' + escapar(modalidad) + '</option>').join('') + '</select></div>' +
    '<div class="campo"><label for="cierre-oportunidad">Fecha de cierre</label><input class="control" id="cierre-oportunidad" name="fecha_cierre" type="date" min="' + new Date().toLocaleDateString('sv-SE', { timeZone: 'America/Mexico_City' }) + '" value="' + escapar(fecha) + '" required></div>' +
    '<div class="campo"><label for="habilidades-oportunidad">Tecnologías o habilidades</label><input class="control" id="habilidades-oportunidad" name="habilidades" value="' + escapar(tecnologias) + '" placeholder="JavaScript, Diseño" required><small>Separa cada una con una coma.</small></div>' +
    '<div class="campo campo--ancho"><label for="descripcion-oportunidad">Descripción</label><textarea class="control" id="descripcion-oportunidad" name="descripcion" minlength="30" maxlength="2200" required>' + valor('descripcion') + '</textarea></div>' +
    '<button class="boton boton--principal" type="submit">' + (oportunidad.id ? 'Guardar cambios' : 'Publicar convocatoria') + '</button></form></section>'
}

function renderizarPanelPublicador() {
  if (estado.panelCargando) return '<div class="titulo-pagina"><h1>Panel de convocatorias</h1><p>Administra las oportunidades y revisa el interés recibido.</p></div><div class="panel"><p class="sin-resultados">Cargando el panel…</p></div>'
  const totalIntereses = estado.oportunidadesPropias.reduce((total, oportunidad) => total + Number(oportunidad.total_postulaciones || 0), 0)
  const promedioIntereses = estado.oportunidadesPropias.length ? (totalIntereses / estado.oportunidadesPropias.length).toFixed(1) : '0.0'
  const propias = estado.oportunidadesPropias.length
    ? estado.oportunidadesPropias.map(oportunidad => '<article class="fila-lista"><div><h3>' + escapar(oportunidad.titulo) + '</h3>' +
      '<p>' + escapar(oportunidad.organizacion) + ' · Cierra ' + escapar(fechaBonita(oportunidad.fecha_cierre)) +
      ' · ' + Number(oportunidad.total_postulaciones || 0) + ' intereses</p><div class="etiquetas">' +
      etiqueta(oportunidad.tipo, 'etiqueta--tipo') + etiqueta(oportunidad.estado === 'publicada' && diasParaCierre(oportunidad.fecha_cierre) >= 0 ? 'Abierta' : 'Cerrada') + '</div></div>' +
      '<div class="fila-acciones"><button class="boton boton--suave boton--pequeno" type="button" data-action="editar-oportunidad" data-id="' + escapar(oportunidad.id) + '">Editar</button>' +
      (oportunidad.estado === 'publicada' && diasParaCierre(oportunidad.fecha_cierre) >= 0 ? '<button class="boton boton--peligro boton--pequeno" type="button" data-action="cerrar-oportunidad" data-id="' + escapar(oportunidad.id) + '">Cerrar</button>' : '') +
      (Number(oportunidad.total_postulaciones || 0) === 0 ? '<button class="boton boton--peligro boton--pequeno" type="button" data-action="eliminar-oportunidad" data-id="' + escapar(oportunidad.id) + '">Eliminar</button>' : '') + '</div></article>'
    ).join('')
    : '<p class="sin-resultados">Aún no hay convocatorias. Publica una para que estudiantes puedan encontrarla.</p>'
  const recibidas = estado.postulacionesRecibidas.length
    ? estado.postulacionesRecibidas.map(postulacion => '<article class="tarjeta-postulacion"><div class="fila-titulo"><h3>' + escapar(postulacion.nombre_estudiante) + '</h3>' +
      '<span class="estado estado--' + escapar(postulacion.estado) + '">' + escapar(postulacion.estado) + '</span></div>' +
      '<p><strong>' + escapar(postulacion.oportunidad_titulo) + '</strong> · ' + escapar(postulacion.correo_estudiante) + '</p>' +
      (postulacion.biografia ? '<p>' + escapar(postulacion.biografia) + '</p>' : '') +
      '<div class="etiquetas">' + String(postulacion.habilidades || '').split('|').filter(Boolean).map(habilidad => etiqueta(habilidad)).join('') + '</div>' +
      '<div class="enlaces-proyecto">' +
      (postulacion.github_url ? '<a href="' + escapar(postulacion.github_url) + '" target="_blank" rel="noopener noreferrer">GitHub</a>' : '') +
      (postulacion.portafolio_url ? '<a href="' + escapar(postulacion.portafolio_url) + '" target="_blank" rel="noopener noreferrer">Portafolio</a>' : '') +
      (postulacion.linkedin_url ? '<a href="' + escapar(postulacion.linkedin_url) + '" target="_blank" rel="noopener noreferrer">LinkedIn</a>' : '') +
      (postulacion.proyectos ? '<span>' + escapar(postulacion.proyectos.split('|').join(' · ')) + '</span>' : '') + '</div>' +
      '<p>' + escapar(postulacion.mensaje) + '</p>' +
      (postulacion.estado === 'pendiente' ? '<div class="fila-acciones"><button class="boton boton--principal boton--pequeno" type="button" data-action="resolver-postulacion" data-id="' + escapar(postulacion.id) + '" data-estado="aceptada">Aceptar</button>' +
        '<button class="boton boton--suave boton--pequeno" type="button" data-action="resolver-postulacion" data-id="' + escapar(postulacion.id) + '" data-estado="rechazada">Rechazar</button></div>' : '') +
      '</article>'
    ).join('')
    : '<p class="sin-resultados">Las postulaciones aparecerán aquí cuando alguien envíe su interés.</p>'
  return '<div class="titulo-pagina"><span class="sobretitulo"><i class="punto"></i> Panel de publicación</span><h1>Convocatorias y estudiantes</h1>' +
    '<p>Publica oportunidades breves y revisa cada postulación desde el mismo lugar.</p></div>' +
    '<dl class="grid grid-cols-1 gap-3 pb-5 sm:grid-cols-3" aria-label="Indicadores de convocatorias">' +
    '<div class="rounded-xl border border-slate-200 bg-white p-4"><dt class="text-sm text-slate-600">Convocatorias</dt><dd class="mt-1 text-2xl font-semibold text-slate-900">' + estado.oportunidadesPropias.length + '</dd></div>' +
    '<div class="rounded-xl border border-slate-200 bg-white p-4"><dt class="text-sm text-slate-600">Intereses recibidos</dt><dd class="mt-1 text-2xl font-semibold text-slate-900">' + totalIntereses + '</dd></div>' +
    '<div class="rounded-xl border border-slate-200 bg-white p-4"><dt class="text-sm text-slate-600">Promedio por convocatoria</dt><dd class="mt-1 text-2xl font-semibold text-slate-900">' + promedioIntereses + '</dd></div></dl>' +
    '<div class="rejilla-paneles grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(270px,0.7fr)]"><div class="lista-tarjetas">' + formularioOportunidad() +
    '<section class="panel"><div class="fila-titulo"><h2>Mis convocatorias</h2><span class="contador">' + estado.oportunidadesPropias.length + '</span></div><div class="tabla-lista">' + propias + '</div></section></div>' +
    '<section class="panel"><div class="fila-titulo"><h2>Interés recibido</h2><span class="contador">' + estado.postulacionesRecibidas.length + '</span></div><div>' + recibidas + '</div></section></div>'
}

function renderizar() {
  const activo = document.activeElement
  const idActivo = activo?.id
  const inicioSeleccion = typeof activo?.selectionStart === 'number' ? activo.selectionStart : null
  const finSeleccion = typeof activo?.selectionEnd === 'number' ? activo.selectionEnd : null
  let contenido
  if (estado.vista === 'catalogo') contenido = renderizarCatalogo()
  else if (estado.vista === 'detalle') contenido = renderizarDetalle()
  else if (estado.vista === 'entrar') contenido = renderizarLogin()
  else if (estado.vista === 'registro') contenido = renderizarRegistro()
  else if (estado.vista === 'recuperar') contenido = renderizarRecuperacion()
  else if (estado.vista === 'perfil') contenido = renderizarPerfil()
  else if (estado.vista === 'postulaciones') contenido = renderizarPostulaciones()
  else if (estado.vista === 'publicador') contenido = renderizarPanelPublicador()
  else contenido = renderizarCatalogo()
  contenedor.innerHTML = contenedorPagina(contenido)
  if (idActivo) {
    const nuevoActivo = document.getElementById(idActivo)
    if (nuevoActivo) {
      nuevoActivo.focus({ preventScroll: true })
      if (inicioSeleccion !== null && typeof nuevoActivo.setSelectionRange === 'function') {
        nuevoActivo.setSelectionRange(inicioSeleccion, finSeleccion)
      }
    }
  }
}

async function cargarOportunidades() {
  const parametros = new URLSearchParams()
  if (estado.busqueda.trim()) parametros.set('q', estado.busqueda.trim())
  if (estado.tipo) parametros.set('tipo', estado.tipo)
  if (estado.cierre) parametros.set('cierre', estado.cierre)
  if (estado.habilidad) parametros.set('habilidad', estado.habilidad)
  try {
    const sufijo = parametros.size ? '?' + parametros.toString() : ''
    const respuesta = await api('/api/oportunidades' + sufijo)
    estado.oportunidades = respuesta.oportunidades
    if (estado.vista === 'catalogo') renderizar()
  } catch (error) {
    mostrarAviso(error.message, true)
  }
}

async function abrirOportunidad(id) {
  estado.idOportunidad = id
  estado.oportunidad = null
  estado.vista = 'detalle'
  renderizar()
  try {
    const respuesta = await api('/api/oportunidades/' + encodeURIComponent(id))
    estado.oportunidad = respuesta.oportunidad
    renderizar()
  } catch (error) {
    mostrarAviso(error.message, true)
    estado.vista = 'catalogo'
    renderizar()
  }
}

async function cargarPerfil() {
  estado.perfilCargando = true
  estado.perfil = null
  renderizar()
  try {
    const respuesta = await api('/api/perfil')
    estado.perfil = respuesta.perfil
  } catch (error) {
    mostrarAviso(error.message, true)
    estado.vista = 'catalogo'
  }
  estado.perfilCargando = false
  renderizar()
}

async function cargarPostulaciones() {
  estado.postulacionesCargando = true
  renderizar()
  try {
    const respuesta = await api('/api/estudiante/postulaciones')
    estado.postulaciones = respuesta.postulaciones
  } catch (error) {
    mostrarAviso(error.message, true)
    estado.vista = 'catalogo'
  }
  estado.postulacionesCargando = false
  renderizar()
}

async function cargarPanelPublicador() {
  estado.panelCargando = true
  renderizar()
  try {
    const respuesta = await api('/api/publicador/panel')
    estado.oportunidadesPropias = respuesta.oportunidades
    estado.postulacionesRecibidas = respuesta.postulaciones
  } catch (error) {
    mostrarAviso(error.message, true)
    estado.vista = 'catalogo'
  }
  estado.panelCargando = false
  renderizar()
}

function navegar(vista) {
  if (vista === 'perfil' && estado.usuario?.rol === 'estudiante') {
    estado.vista = vista
    estado.edicionProyecto = null
    cargarPerfil()
    return
  }
  if (vista === 'postulaciones' && estado.usuario?.rol === 'estudiante') {
    estado.vista = vista
    cargarPostulaciones()
    return
  }
  if (vista === 'publicador' && estado.usuario && ['publicador', 'administrador'].includes(estado.usuario.rol)) {
    estado.vista = vista
    estado.edicionOportunidad = null
    cargarPanelPublicador()
    return
  }
  if (['perfil', 'postulaciones', 'publicador'].includes(vista) && !estado.usuario) {
    estado.retorno = vista
    estado.vista = 'entrar'
    renderizar()
    return
  }
  estado.vista = vista
  renderizar()
}

function datosFormulario(formulario) {
  return Object.fromEntries(new FormData(formulario).entries())
}

async function manejarEnvio(formulario) {
  const tipo = formulario.dataset.form
  const datos = datosFormulario(formulario)
  if (['entrar', 'registro', 'recuperar'].includes(tipo)) cambioAuthLocal = true
  try {
    if (tipo === 'busqueda') {
      estado.busqueda = String(datos.busqueda || '').trim()
      await cargarOportunidades()
      return
    }
    if (tipo === 'entrar') {
      const respuesta = await api('/api/auth/entrar', { method: 'POST', body: datos })
      estado.usuario = respuesta.usuario
      cambioAuthLocal = false
      estado.vista = estado.retorno || (estado.usuario.rol === 'estudiante' ? 'perfil' : 'publicador')
      estado.retorno = ''
      mostrarAviso('Ya iniciaste sesión.')
      if (estado.vista === 'perfil') cargarPerfil()
      else if (estado.vista === 'publicador') cargarPanelPublicador()
      else renderizar()
      return
    }
    if (tipo === 'registro') {
      const respuesta = await api('/api/auth/registro', { method: 'POST', body: datos })
      estado.usuario = respuesta.usuario
      cambioAuthLocal = false
      estado.vista = 'perfil'
      mostrarAviso('Tu cuenta ya está lista. Completa tu perfil cuando quieras.')
      cargarPerfil()
      return
    }
    if (tipo === 'recuperar') {
      const respuesta = await api('/api/auth/recuperar', { method: 'POST', body: datos })
      estado.usuario = respuesta.usuario
      cambioAuthLocal = false
      estado.vista = 'perfil'
      estado.retorno = ''
      mostrarAviso('El perfil de estudiante quedó listo.')
      cargarPerfil()
      return
    }
    if (tipo === 'perfil') {
      await api('/api/perfil', {
        method: 'PUT',
        body: {
          ...datos,
          habilidades: String(datos.habilidades || '').split(',').map(item => item.trim()).filter(Boolean)
        }
      })
      estado.usuario.nombre = String(datos.nombre).trim()
      const respuesta = await api('/api/perfil')
      estado.perfil = respuesta.perfil
      mostrarAviso('Perfil guardado.')
      return
    }
    if (tipo === 'proyecto') {
      const cuerpo = {
        ...datos,
        tecnologias: String(datos.tecnologias || '').split(',').map(item => item.trim()).filter(Boolean)
      }
      if (datos.id) await api('/api/proyectos/' + encodeURIComponent(datos.id), { method: 'PUT', body: cuerpo })
      else await api('/api/proyectos', { method: 'POST', body: cuerpo })
      estado.edicionProyecto = null
      const respuesta = await api('/api/perfil')
      estado.perfil = respuesta.perfil
      mostrarAviso(datos.id ? 'Proyecto actualizado.' : 'Proyecto agregado.')
      return
    }
    if (tipo === 'oportunidad') {
      const cuerpo = {
        ...datos,
        habilidades: String(datos.habilidades || '').split(',').map(item => item.trim()).filter(Boolean)
      }
      if (datos.id) await api('/api/oportunidades/' + encodeURIComponent(datos.id), { method: 'PUT', body: cuerpo })
      else await api('/api/oportunidades', { method: 'POST', body: cuerpo })
      estado.edicionOportunidad = null
      await cargarPanelPublicador()
      mostrarAviso(datos.id ? 'Convocatoria actualizada.' : 'Convocatoria publicada.')
      return
    }
    if (tipo === 'postulacion') {
      await api('/api/postulaciones', {
        method: 'POST',
        body: { oportunidad_id: estado.idOportunidad, mensaje: datos.mensaje }
      })
      const respuesta = await api('/api/oportunidades/' + encodeURIComponent(estado.idOportunidad))
      estado.oportunidad = respuesta.oportunidad
      await cargarOportunidades()
      mostrarAviso('Tu interés quedó registrado.')
      return
    }
  } catch (error) {
    cambioAuthLocal = false
    if (error.code === 'registro/nombre-requerido') estado.vista = 'recuperar'
    mostrarAviso(error.message, true)
  }
}

document.addEventListener('submit', evento => {
  const formulario = evento.target.closest('form[data-form]')
  if (!formulario) return
  evento.preventDefault()
  manejarEnvio(formulario)
})

document.addEventListener('input', evento => {
  if (!evento.target.matches('[data-busqueda]')) return
  estado.busqueda = evento.target.value
  window.clearTimeout(temporizadorBusqueda)
  temporizadorBusqueda = window.setTimeout(cargarOportunidades, 250)
})

document.addEventListener('change', evento => {
  if (!evento.target.matches('[data-filtro]')) return
  estado[evento.target.dataset.filtro] = evento.target.value
  cargarOportunidades()
})

document.addEventListener('click', async evento => {
  const control = evento.target.closest('[data-action]')
  if (!control) return
  if (control.tagName === 'A') evento.preventDefault()
  const accion = control.dataset.action
  if (accion === 'recargar') window.location.reload()
  if (accion === 'navegar') navegar(control.dataset.vista)
  if (accion === 'detalle') abrirOportunidad(control.dataset.id)
  if (accion === 'ir-entrar') {
    estado.vista = 'entrar'
    renderizar()
  }
  if (accion === 'ir-registro') {
    estado.vista = 'registro'
    renderizar()
  }
  if (accion === 'salir') {
    cambioAuthLocal = true
    try {
      await api('/api/auth/salir', { method: 'POST', body: {} })
      estado.usuario = null
      cambioAuthLocal = false
      estado.vista = 'catalogo'
      estado.oportunidad = null
      await cargarOportunidades()
      mostrarAviso('Sesión cerrada.')
    } catch (error) {
      cambioAuthLocal = false
      mostrarAviso(error.message, true)
    }
  }
  if (accion === 'filtrar-habilidad') {
    estado.habilidad = control.dataset.habilidad
    cargarOportunidades()
  }
  if (accion === 'quitar-habilidad') {
    estado.habilidad = ''
    cargarOportunidades()
  }
  if (accion === 'editar-proyecto') {
    estado.edicionProyecto = estado.perfil.proyectos.find(proyecto => proyecto.id === control.dataset.id) || null
    renderizar()
    document.querySelector('#titulo-proyecto')?.focus()
  }
  if (accion === 'cancelar-edicion-proyecto') {
    estado.edicionProyecto = null
    renderizar()
  }
  if (accion === 'eliminar-proyecto') {
    if (!window.confirm('¿Quieres eliminar este proyecto del perfil?')) return
    try {
      await api('/api/proyectos/' + encodeURIComponent(control.dataset.id), { method: 'DELETE' })
      const respuesta = await api('/api/perfil')
      estado.perfil = respuesta.perfil
      mostrarAviso('Proyecto eliminado.')
    } catch (error) {
      mostrarAviso(error.message, true)
    }
  }
  if (accion === 'eliminar-perfil') {
    if (!window.confirm('¿Eliminar tu perfil y todos tus proyectos? La cuenta se conservará, igual que los datos históricos de postulaciones ya enviadas.')) return
    try {
      await api('/api/perfil', { method: 'DELETE' })
      const respuesta = await api('/api/perfil')
      estado.perfil = respuesta.perfil
      mostrarAviso('Perfil y proyectos eliminados. Tu cuenta y las postulaciones históricas se conservaron; puedes crear un perfil nuevo al guardarlo.')
    } catch (error) {
      mostrarAviso(error.message, true)
    }
  }
  if (accion === 'editar-oportunidad') {
    estado.edicionOportunidad = estado.oportunidadesPropias.find(oportunidad => oportunidad.id === control.dataset.id) || null
    if (estado.edicionOportunidad) {
      renderizar()
      document.querySelector('#titulo-oportunidad')?.focus()
    }
  }
  if (accion === 'cancelar-edicion-oportunidad') {
    estado.edicionOportunidad = null
    renderizar()
  }
  if (accion === 'cerrar-oportunidad') {
    if (!window.confirm('¿Cerrar esta convocatoria? Ya no recibirá postulaciones nuevas.')) return
    try {
      await api('/api/oportunidades/' + encodeURIComponent(control.dataset.id) + '/cerrar', { method: 'PATCH', body: {} })
      await cargarPanelPublicador()
      mostrarAviso('Convocatoria cerrada.')
    } catch (error) {
      mostrarAviso(error.message, true)
    }
  }
  if (accion === 'eliminar-oportunidad') {
    if (!window.confirm('¿Eliminar esta convocatoria? Esta acción no se puede deshacer.')) return
    try {
      await api('/api/oportunidades/' + encodeURIComponent(control.dataset.id), { method: 'DELETE' })
      await cargarPanelPublicador()
      mostrarAviso('Convocatoria eliminada.')
    } catch (error) {
      mostrarAviso(error.message, true)
    }
  }
  if (accion === 'resolver-postulacion') {
    const decision = control.dataset.estado === 'aceptada' ? 'aceptar' : 'rechazar'
    if (!window.confirm('¿' + decision.charAt(0).toUpperCase() + decision.slice(1) + ' esta postulación?')) return
    try {
      await api('/api/postulaciones/' + encodeURIComponent(control.dataset.id), {
        method: 'PATCH',
        body: { estado: control.dataset.estado }
      })
      await cargarPanelPublicador()
      mostrarAviso('Estado de postulación actualizado.')
    } catch (error) {
      mostrarAviso(error.message, true)
    }
  }
})

window.addEventListener('offline', () => {
  estado.sinConexion = true
  renderizar()
})

window.addEventListener('online', () => {
  estado.sinConexion = false
  renderizar()
  mostrarAviso('Conexión de red restablecida. Espera la confirmación de JobStart antes de repetir cualquier cambio.')
})

async function iniciar() {
  try {
    const sesion = await api('/api/sesion')
    estado.usuario = sesion.usuario
    const parametros = new URLSearchParams(window.location.search)
    const idInicial = parametros.get('oportunidad')
    await cargarOportunidades()
    if (idInicial) await abrirOportunidad(idInicial)
    else renderizar()
  } catch (error) {
    if (error.code === 'registro/nombre-requerido') {
      estado.vista = 'recuperar'
      renderizar()
      mostrarAviso(error.message, true)
      return
    }
    contenedor.innerHTML = '<main class="contenedor contenido"><div class="panel"><h1>No se pudo abrir JobStart</h1><p>' +
      escapar(error.message) + '</p><button class="boton boton--principal" type="button" data-action="recargar">Intentar de nuevo</button></div></main>'
  }
}

async function sincronizarCambioSesion(uidObservado) {
  if (!sesionInicializada || cambioAuthLocal || uidObservado === (estado.usuario?.id || null)) return
  try {
    const respuesta = await api('/api/sesion')
    const usuario = respuesta.usuario
    if ((usuario?.id || null) !== uidObservado || (usuario?.id || null) === (estado.usuario?.id || null)) return

    estado.usuario = usuario
    estado.retorno = ''
    if (!usuario) {
      estado.vista = 'catalogo'
      estado.oportunidad = null
      estado.idOportunidad = ''
      estado.perfil = null
      estado.postulaciones = []
      estado.oportunidadesPropias = []
      estado.postulacionesRecibidas = []
      estado.edicionOportunidad = null
      estado.edicionProyecto = null
    } else if (['entrar', 'registro', 'recuperar'].includes(estado.vista)) {
      estado.vista = usuario.rol === 'estudiante' ? 'perfil' : 'publicador'
    }

    renderizar()
    if (!usuario) await cargarOportunidades()
    else if (estado.vista === 'perfil' && usuario.rol === 'estudiante') await cargarPerfil()
    else if (estado.vista === 'postulaciones' && usuario.rol === 'estudiante') await cargarPostulaciones()
    else if (estado.vista === 'publicador' && ['publicador', 'administrador'].includes(usuario.rol)) await cargarPanelPublicador()
  } catch (error) {
    mostrarAviso(error.message, true)
  }
}

iniciar().finally(() => {
  sesionInicializada = true
  suscribirCambiosSesion(sincronizarCambioSesion)
})
