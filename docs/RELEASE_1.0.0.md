# JobStart 1.0.0 — release final de PHP y SQLite

## Identificación

- Proyecto: JobStart
- Curso: Aplicaciones de Internet
- Repositorio canónico: https://github.com/Amsket/JobStart
- Ramas requeridas: `develop`, `release/1.0.0` y `master`
- Tag de release: `v1.0.0`
- Implementación: PHP nativo 8.x, PDO, SQLite, HTML, CSS y JavaScript de navegador
- Proyecto individual. No se atribuyen revisores, compañeros ni calificación docente.

## Corrección transparente del release

El `v1.0.0` publicado originalmente apuntaba a una implementación Node.js. Con autorización del propietario, se preservó el tag anotado original completo bajo `legacy-node-v1.0.0`, cuyo objeto original es `ce20eae86a545607acaf94d108cfaa8c44160fe0` y cuyo commit resuelve a `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`. Las notas y la evidencia anteriores de la implementación Node.js se preservaron en [`docs/archive/legacy-node/`](archive/legacy-node/INDEX.md). La release antigua no tenía assets adjuntos. Ninguna rama o historia fue forzada ni eliminada.

El nuevo `v1.0.0` apunta a la línea PHP integrada en `master` mediante el flujo `develop` → `release/1.0.0` → PR a `master`. El estado y los SHA actuales se registran en `docs/release-verification.md`.

## Alcance

Estudiantes pueden mantener su perfil, habilidades, enlaces y portafolio; explorar y filtrar oportunidades; postularse y seguir el estado. Publicadores administran sus propias oportunidades y revisan candidatos. Administración gestiona globalmente publicaciones y solicitudes.

La aplicación aplica hash y verificación de contraseñas, sesiones regeneradas, CSRF, consultas preparadas, validación del servidor, escape HTML, comprobación de roles y propiedad, unicidad de postulación, transacciones y claves foráneas. Los datos demo son sintéticos y el reset está limitado a `storage/demo.sqlite`.

## Verificación

La aceptación desde un clon limpio directo de GitHub/tag registró:

- Suite `env TZ=UTC php tests/integration.php`: 208 aprobadas, 0 fallidas.
- PHP lint: 10 archivos, todos sin errores.
- Base demo: 6 cuentas, 7 oportunidades, 3 postulaciones semilla; SQLite `integrity_check=ok`.
- Flujo real de navegador: publicador creó oportunidad, estudiante postuló, publicador aceptó, estudiante vio el estado después de reiniciar PHP y administración abrió el panel.
- Restricción real: el estudiante recibió HTTP 403 al solicitar la ruta administrativa.
- Sin conexión: la página de oportunidades conservó sus estilos locales; en 390×844 no hubo desbordamiento horizontal. Google Fonts es opcional.
- Responsive: 20 pantallas públicas y de roles probadas en 1440×900, 1280×800, 768×1024 y 390×844; 80 mediciones, cero overflow y cero errores de página/JavaScript.

Registros y capturas auténticas están en `docs/evidence/final-tag/`, `docs/evidence/responsive/` y `docs/evidence/screenshots/`.

## Instalación y presentación

Requisitos: PHP con PDO SQLite y mbstring, más navegador moderno. Desde la raíz del repo:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Abre `http://127.0.0.1:8001`. Cuentas sintéticas y contraseñas para la presentación: `README.md`. No requiere Node.js, npm, Composer ni framework backend.

## Limitaciones conocidas

Es una aplicación académica local, no endurecida para despliegue público. No se hicieron pruebas de carga ni auditoría formal de accesibilidad; no se usaron dispositivos físicos. La conexión HTTPS y Google Fonts no son necesarios para la demo. La calificación final pertenece al docente.
