const fs = require('node:fs')
const path = require('node:path')
const { chromium } = require('playwright')

const origen = process.env.JOBSTART_BASE_URL || 'http://127.0.0.1:3000'
const carpeta = path.join(__dirname, '..', 'docs', 'evidencias')

async function iniciarSesion(pagina, correo, clave) {
  await pagina.getByRole('button', { name: 'Entrar', exact: true }).click()
  await pagina.getByLabel('Correo', { exact: true }).fill(correo)
  await pagina.getByLabel('Contraseña', { exact: true }).fill(clave)
  await pagina.getByRole('button', { name: 'Entrar', exact: true }).last().click()
}

async function abrirOportunidad(pagina, id) {
  await pagina.getByRole('button', { name: 'Explorar', exact: true }).click()
  await pagina.locator('button[data-action="detalle"][data-id="' + id + '"]').click()
}

async function capturarConfiguracion() {
  const navegador = await chromium.launch({ channel: 'chrome', headless: true })
  const pagina = await navegador.newPage({ viewport: { width: 1440, height: 1000 } })
  pagina.on('dialog', dialogo => dialogo.accept())
  try {
    await pagina.goto(origen)
    await pagina.getByLabel('Buscar oportunidades por tecnología o habilidad').fill('JavaScript')
    await pagina.getByRole('button', { name: 'Buscar', exact: true }).click()
    await pagina.screenshot({ path: path.join(carpeta, '09-catalogo-desktop.png'), fullPage: true })
    await iniciarSesion(pagina, 'alumno@jobstart.test', 'Alumno2026!')
    await pagina.getByLabel('Nombre', { exact: true }).fill('Estudiante de prueba')
    await pagina.getByLabel('Biografía corta', { exact: true }).fill('Perfil sintético para comprobar persistencia real de SQLite tras reiniciar el servidor.')
    await pagina.getByLabel('Tecnologías y habilidades', { exact: true }).fill('JavaScript, SQLite, Pruebas')
    await pagina.getByRole('button', { name: 'Guardar perfil', exact: true }).click()
    if (!(await pagina.locator('body').innerText()).includes('Proyecto temporal de verificación')) {
      await pagina.getByLabel('Nombre del proyecto').fill('Proyecto temporal de verificación')
      await pagina.getByLabel('Qué hiciste').fill('Proyecto sintético para verificar que los datos sobreviven al reinicio del servidor.')
      await pagina.getByLabel('Tecnologías', { exact: true }).fill('JavaScript, SQLite')
      await pagina.getByLabel('Enlace al repositorio').fill('https://example.com/repo')
      await pagina.getByRole('button', { name: 'Agregar proyecto', exact: true }).click()
      await pagina.getByText('Proyecto agregado.').waitFor()
    }
    await pagina.screenshot({ path: path.join(carpeta, '10-perfil-proyecto-antes-reinicio.png'), fullPage: true })
    await pagina.getByRole('button', { name: 'Explorar', exact: true }).click()
    await pagina.locator('button[data-action="detalle"][data-id="oportunidad-datos-verdes"]').last().click()
    await pagina.getByLabel('Cuéntale al equipo por qué te interesa').fill('Quiero aportar a esta oportunidad con JavaScript y documentar las pruebas del prototipo.')
    await pagina.getByRole('button', { name: 'Enviar interés', exact: true }).click()
    await pagina.getByText('Tu interés quedó registrado.').waitFor()
    await pagina.getByRole('button', { name: 'Mis postulaciones', exact: true }).click()
    await pagina.screenshot({ path: path.join(carpeta, '11-seguimiento-pendiente.png'), fullPage: true })
    await pagina.setViewportSize({ width: 390, height: 844 })
    await pagina.screenshot({ path: path.join(carpeta, '12-seguimiento-movil.png'), fullPage: true })
    console.log('PROFILE_AND_PROJECT_SAVED')
    console.log('APPLICATION_PENDING')
    console.log('MOBILE_VIEW_CAPTURED')
  } finally {
    await navegador.close()
  }
}

async function verificarPersistencia() {
  const navegador = await chromium.launch({ channel: 'chrome', headless: true })
  const pagina = await navegador.newPage({ viewport: { width: 1440, height: 1000 } })
  try {
    await pagina.goto(origen)
    await iniciarSesion(pagina, 'alumno@jobstart.test', 'Alumno2026!')
    const biografia = await pagina.getByLabel('Biografía corta', { exact: true }).evaluate(elemento => elemento.value)
    if (!biografia.includes('persistencia real')) throw new Error('La biografía no sobrevivió al reinicio.')
    await pagina.getByText('Proyecto temporal de verificación', { exact: true }).waitFor()
    await pagina.screenshot({ path: path.join(carpeta, '13-perfil-proyecto-despues-reinicio.png'), fullPage: true })
    console.log('PROFILE_AND_PROJECT_PERSISTED_AFTER_RESTART')
  } finally {
    await navegador.close()
  }
}

async function capturarEstados() {
  const navegador = await chromium.launch({ channel: 'chrome', headless: true })
  const pagina = await navegador.newPage({ viewport: { width: 1440, height: 1000 } })
  pagina.on('dialog', dialogo => dialogo.accept())
  try {
    await pagina.goto(origen)
    await iniciarSesion(pagina, 'alumno@jobstart.test', 'Alumno2026!')
    for (const [id, titulo] of [
      ['oportunidad-web-accesible', 'Revisión de accesibilidad web'],
      ['oportunidad-mapa-cultural', 'Mapa digital de espacios culturales'],
      ['oportunidad-guia-datos', 'Guía visual para datos abiertos']
    ]) {
      await pagina.getByRole('button', { name: 'Explorar', exact: true }).click()
      await pagina.locator('button[data-action="detalle"][data-id="' + id + '"]').last().click()
      if (!(await pagina.locator('body').innerText()).includes('Ya enviaste tu interés')) {
        await pagina.getByLabel('Cuéntale al equipo por qué te interesa').fill('Me interesa aportar a esta actividad y documentar los resultados con el equipo.')
        await pagina.getByRole('button', { name: 'Enviar interés', exact: true }).click()
        await pagina.getByText('Tu interés quedó registrado.').waitFor()
      }
    }
    await pagina.getByRole('button', { name: 'Mis postulaciones', exact: true }).click()
    await pagina.screenshot({ path: path.join(carpeta, '14-tres-postulaciones-pendientes.png'), fullPage: true })
    await pagina.getByRole('button', { name: 'Salir', exact: true }).click()
    await iniciarSesion(pagina, 'publicador@jobstart.test', 'Publicador2026!')
    await pagina.getByRole('button', { name: 'Panel de convocatorias', exact: true }).click()
    await pagina.locator('[data-action="resolver-postulacion"][data-estado="aceptada"]').first().click()
    await pagina.getByText('Estado de postulación actualizado.').waitFor()
    await pagina.locator('[data-action="resolver-postulacion"][data-estado="rechazada"]').first().click()
    await pagina.getByText('Estado de postulación actualizado.').waitFor()
    await pagina.screenshot({ path: path.join(carpeta, '15-panel-estados-resueltos.png'), fullPage: true })
    await pagina.getByRole('button', { name: 'Salir', exact: true }).click()
    await iniciarSesion(pagina, 'alumno@jobstart.test', 'Alumno2026!')
    await pagina.getByRole('button', { name: 'Mis postulaciones', exact: true }).click()
    await pagina.getByText(/^pendiente$/i).waitFor()
    await pagina.getByText(/^aceptada$/i).waitFor()
    await pagina.getByText(/^rechazada$/i).waitFor()
    const texto = await pagina.locator('body').innerText()
    for (const estado of ['pendiente', 'aceptada', 'rechazada']) {
      if (!new RegExp('^' + estado + '$', 'im').test(texto)) throw new Error('No aparece el estado ' + estado + ' en el seguimiento.')
    }
    await pagina.screenshot({ path: path.join(carpeta, '16-seguimiento-tres-estados.png'), fullPage: true })
    await pagina.setViewportSize({ width: 390, height: 844 })
    const enlacePerfilMovil = pagina.getByRole('button', { name: 'Mi perfil', exact: true })
    await enlacePerfilMovil.waitFor({ state: 'visible' })
    await enlacePerfilMovil.click()
    await pagina.getByRole('heading', { name: 'Mi perfil' }).waitFor()
    await pagina.screenshot({ path: path.join(carpeta, '18-navegacion-movil.png'), fullPage: true })
    await pagina.getByRole('button', { name: 'Mi perfil', exact: true }).click()
    await pagina.getByLabel('GitHub', { exact: true }).fill('javascript:alert(1)')
    await pagina.getByRole('button', { name: 'Guardar perfil', exact: true }).click()
    await pagina.getByText('GitHub debe empezar con http:// o https://.', { exact: true }).waitFor()
    await pagina.screenshot({ path: path.join(carpeta, '17-url-invalida-rechazada.png'), fullPage: true })
    await pagina.reload()
    await pagina.getByRole('button', { name: 'Mi perfil', exact: true }).click()
    await pagina.getByLabel('Nombre del proyecto').fill('Proyecto de enlace inválido')
    await pagina.getByLabel('Qué hiciste').fill('Registro sintético para comprobar que el formulario rechaza enlaces de repositorio mal formados.')
    await pagina.getByLabel('Tecnologías', { exact: true }).fill('JavaScript')
    await pagina.getByLabel('Enlace al repositorio').fill('esto-no-es-una-url')
    await pagina.getByRole('button', { name: 'Agregar proyecto', exact: true }).click()
    const repositorioValido = await pagina.getByLabel('Enlace al repositorio').evaluate(elemento => elemento.validity.valid)
    if (repositorioValido) throw new Error('El formulario aceptó una URL de repositorio mal formada.')
    await pagina.screenshot({ path: path.join(carpeta, '20-repositorio-invalido-rechazado.png'), fullPage: true })
    console.log('PENDING_ACCEPTED_REJECTED_VISIBLE')
    console.log('INVALID_PROFILE_URL_REJECTED')
    console.log('INVALID_REPOSITORY_URL_REJECTED')
  } finally {
    await navegador.close()
  }
}

async function capturarVacio() {
  const navegador = await chromium.launch({ channel: 'chrome', headless: true })
  const pagina = await navegador.newPage({ viewport: { width: 1440, height: 1000 } })
  try {
    await pagina.goto(origen)
    await iniciarSesion(pagina, 'alumno@jobstart.test', 'Alumno2026!')
    await pagina.getByRole('button', { name: 'Mis postulaciones', exact: true }).click()
    await pagina.getByText('Tu lista está lista para empezar', { exact: true }).waitFor()
    await pagina.screenshot({ path: path.join(carpeta, '19-postulaciones-vacias.png'), fullPage: true })
    console.log('EMPTY_APPLICATIONS_STATE_VISIBLE')
  } finally {
    await navegador.close()
  }
}

async function ejecutar() {
  fs.mkdirSync(carpeta, { recursive: true })
  if (process.env.JOBSTART_VERIFY_RESTART === '1') await verificarPersistencia()
  else if (process.env.JOBSTART_CAPTURE_STATES === '1') await capturarEstados()
  else if (process.env.JOBSTART_CAPTURE_EMPTY === '1') await capturarVacio()
  else await capturarConfiguracion()
}

ejecutar().catch(error => {
  console.error(error)
  process.exitCode = 1
})
