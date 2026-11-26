# Resultados de pruebas

## Entorno verificado

- PHP CLI Homebrew 8.6.0; `PDO`, `pdo_sqlite`, SQLite 3.54.1, `mbstring`, `openssl`, `session` y `pcntl` disponibles.
- Zona de negocio y presentación: `America/Mexico_City`.
- La suite fuerza `TZ=UTC` en el proceso host; `app/bootstrap.php` fija Mexico City antes de conectar SQLite. La fecha SQL local, la semilla y la fecha PHP coinciden en la prueba.
- Aplicación de demostración aislada en `127.0.0.1:8001`, con `JOBSTART_DB=/tmp/jobstart-manual-revision2.sqlite`; la suite integrada inicia su propio servidor/archivo temporal.
- La suite se ejecutó desde este checkout PHP. No se ejecutó en PHP 8.3 ni en otros intérpretes PHP 8.x.

## Ejecución automatizada final — 25/11/2026

- PHP lint: nueve archivos (`app`, `public`, `tests`), cero errores. Salida íntegra en [`evidence/php-lint-2026-11-25-remediation.txt`](evidence/php-lint-2026-11-25-remediation.txt).
- Suite HTTP/SQLite: **155 aprobadas, 0 fallidas**. Salida íntegra en [`evidence/test-run-2026-11-25-remediation.txt`](evidence/test-run-2026-11-25-remediation.txt).
- `git diff --check`: sin errores en la revisión que precedió la actualización de documentos.
- Los escenarios comprobaron inicialización/seed limpia, versión de esquema, `PRAGMA integrity_check`, transacción, rollback, migración v1→v2, filtros, autenticación y sesión, CSRF, validaciones y mensajes exactos, valores almacenados, permisos, estados, duplicados, fechas, concurrencia, persistencia tras reiniciar PHP y conversión de timestamp UTC a fecha local.
- La concurrencia lanzó solicitudes simultáneas desde sesiones separadas; la clave única conservó una solicitud. Los tests comparan filas o valores persistidos para validaciones negativas y fronteras de propiedad.

## Recorridos manuales y vista

- Se ejecutaron 12 casos de navegador por la interfaz CUA: 12 aprobados. M-09 a M-12 cubren cuatro negativos. El registro con la plantilla de página 32 está en [`manual-tests-revision-2.md`](manual-tests-revision-2.md).
- El filtro combinado entregó una sola coincidencia para modalidad híbrida + PHP + práctica + fecha. Se ejecutaron flujos de estudiante, publicador y administrador, incluidos CRUD, decisión y rechazo de acceso cruzado.
- Después de mover la navegación al breakpoint `lg`, se revisó el catálogo a 1280×900, 768×900 y 390×844 mediante viewport explícito del navegador. `documentElement.scrollWidth` fue 1265, 753 y 375 respectivamente: sin desbordamiento horizontal. La navegación de escritorio apareció a 1280/768; el botón “Menú” y los enlaces en columna aparecieron a 390.
- Capturas auténticas de 1280×900 y 390×844 se mostraron en la sesión CUA; la de 768 px se obtuvo en el recorrido previo. La herramienta no las exportó al repositorio; no se afirma que existan archivos PNG/JPEG.

## Alcance y límites

- Los tests son una suite de integración propia; no sustituyen revisión por pares humana, auditoría formal de accesibilidad ni prueba de carga.
- La auditoría externa nombró PHP 8.3; esa versión no está instalada. La solución de transacción y rollback se ejecutó solo en PHP 8.6.0.
- El CDN de Tailwind Browser y Google Fonts son necesarios para renderizar la capa visual conectada; dominio, perfiles y postulaciones operan con PHP/PDO/SQLite locales.
- La verificación de instalación limpia y SQL se ejecutó desde el checkout local; esta copia aún no se publicó en GitHub.
