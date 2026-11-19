const fs = require('node:fs')
const path = require('node:path')
const { chromium } = require('playwright')

async function capturar() {
  const carpeta = path.join(__dirname, '..', 'docs', 'evidencias')
  fs.mkdirSync(carpeta, { recursive: true })
  const navegador = await chromium.launch({ channel: 'chrome', headless: true })
  const pagina = await navegador.newPage({
    viewport: { width: 1440, height: 1000 },
    deviceScaleFactor: 1
  })

  try {
    await pagina.goto('http://127.0.0.1:3000', { waitUntil: 'networkidle' })
    await pagina.getByRole('heading', { name: 'Oportunidades para ti' }).waitFor()
    await pagina.evaluate(() => document.fonts.ready.then(() => true))
    await pagina.screenshot({
      path: path.join(carpeta, '01-catalogo.png'),
      fullPage: true
    })

    await pagina.getByLabel('Buscar oportunidades por tecnología o habilidad').fill('JavaScript')
    await pagina.waitForTimeout(600)
    await pagina.screenshot({
      path: path.join(carpeta, '02-busqueda.png'),
      fullPage: true
    })

    await pagina.locator('.oportunidad-fila button[data-action="detalle"]').first().click()
    await pagina.locator('.detalle-titulo').waitFor()
    await pagina.evaluate(() => document.fonts.ready.then(() => true))
    await pagina.screenshot({
      path: path.join(carpeta, '03-detalle.png'),
      fullPage: true
    })

    await pagina.getByRole('button', { name: 'Entrar', exact: true }).first().click()
    await pagina.getByLabel('Correo', { exact: true }).fill('alumno@jobstart.test')
    await pagina.getByLabel('Contraseña', { exact: true }).fill('Alumno2026!')
    await pagina.locator('form[data-form="entrar"] button[type="submit"]').click()
    await pagina.locator('#nombre-perfil').waitFor()
    await pagina.evaluate(() => document.fonts.ready.then(() => true))
    await pagina.screenshot({
      path: path.join(carpeta, '04-perfil.png'),
      fullPage: true
    })
  } finally {
    await navegador.close()
  }
}

capturar().catch(error => {
  console.error(error)
  process.exitCode = 1
})
