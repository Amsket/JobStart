# Resultados de pruebas

## Entorno

- PHP CLI: 8.6.0, Homebrew.
- PDO SQLite habilitado; versión SQLite observada: 3.54.1.
- Servidor de desarrollo local en `127.0.0.1:8001`.
- Extensiones presentes: `PDO`, `pdo_sqlite`, `sqlite3`, `session`, `mbstring`, `openssl` y `pcntl`.

## Estado

Ejecución del 25 de noviembre de 2026:

- Lint de 9 archivos PHP: sin errores de sintaxis. Salida: [`evidence/php-lint-2026-11-25.txt`](evidence/php-lint-2026-11-25.txt).
- Suite HTTP integrada: 106 aprobadas, 0 fallidas. Salida completa: [`evidence/test-run-2026-11-25.txt`](evidence/test-run-2026-11-25.txt).
- La suite usó un puerto temporal seleccionado al inicio y una base aislada; no tocó la demostración de `127.0.0.1:8001`.
- Incluyó cuatro procesos de servidor para enviar solicitudes simultáneas con dos sesiones independientes del mismo estudiante; SQLite conservó una sola candidatura.
- Incluyó registro y autenticación de los tres roles, persistencia tras reiniciar PHP, validación negativa, SQL injection, XSS almacenado, CSRF, duplicados, fechas vencidas, cierre y aislamiento de propiedad.

## Revisión visual

- Catálogo de escritorio: 1,280 × 720 px. Navegación, búsqueda y primer resultado se presentan sin recortes.
- Catálogo móvil: 390 × 844 px. `documentElement.scrollWidth` y `body.scrollWidth` midieron 390 px; el menú cambió a expandido al activarlo.
- Sin desbordamiento horizontal en anchos de 320, 390, 768, 1,024 y 1,280 px.
- Se revisaron también paneles de empresa y administración, perfil y formulario en móvil; tablas globales se presentan como tarjetas.
- Las capturas auténticas se mostraron durante la revisión en navegador, pero no se archivaron en `docs/evidence/`: la política del navegador rechazó exportarlas a archivos locales. La evidencia guardada en este repositorio contiene resultados de pruebas y lint, no imágenes.

La revisión no sustituye una auditoría formal de accesibilidad o una prueba de carga.
