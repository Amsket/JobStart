# Recorridos de navegador y capturas — 2 de diciembre de 2026

**Entorno:** servidor PHP local, datos sintéticos y bases aisladas. Capturas PNG tomadas directamente del navegador; no se editaron para simular funcionalidad. Dimensiones del catálogo y otras pantallas constan en los nombres de archivo.

## Capa visual y catálogo

| Requisito | Evidencia |
|---|---|
| Acceso | `screenshots/login-1440x900.png` |
| Catálogo desktop / filtros | `screenshots/catalog-1440x900.png`, `screenshots/catalog-1280x800.png`, `screenshots/catalog-final-data-1440x900.png` |
| Catálogo tablet / móvil | `screenshots/catalog-768x1024.png`, `screenshots/catalog-390x844.png`, `screenshots/catalog-mobile-menu-open-390x844.png` |
| Detalle | `screenshots/opportunity-detail-1440x900.png` |
| Rechazo de oportunidad cerrada | `screenshots/closed-opportunity-rejection-1440x900.png` |

El catálogo se midió a 1440×900, 1280×800, 768×1024 y 390×844. `scrollWidth` coincidió con el ancho de viewport. En 390 px, el botón de menú abre el panel y conserva ese ancho. Otras vistas fueron capturadas en 1440×900; no se afirma su verificación responsive.

## Ciclo real de postulación

En un servidor temporal con SQLite aislado:

1. El publicador autenticado creó la oportunidad `#8`, “Práctica de demostración de diciembre”. Captura: `screenshots/publisher-dashboard-after-create-1440x900.png`.
2. La cuenta estudiantil abrió la oportunidad y envió una postulación. Captura del resultado: `screenshots/application-submitted-1440x900.png`.
3. El publicador abrió la candidatura y la aceptó. Capturas antes/después: `screenshots/candidate-review-pending-1440x900.png` y `screenshots/candidate-review-accepted-1440x900.png`.
4. La estudiante volvió a seguimiento y observó el estado aceptado. Capturas: `screenshots/application-tracking-pending-1440x900.png` y `screenshots/application-tracking-accepted-1440x900.png`.
5. Administración vio el tablero global. Captura: `screenshots/admin-dashboard-1440x900.png`.
6. Una cuenta estudiantil solicitó una ruta administrativa directamente y recibió HTTP 403. Captura: `screenshots/student-admin-access-denied-1440x900.png`.

El reinicio de esta base temporal no tocó los archivos de datos habituales. Persistencia entre reinicios HTTP y reglas de acceso también se verifican en la suite automatizada.

## Prueba sin conectividad externa

Playwright bloqueó solicitudes HTTPS. La interfaz cargó su CSS, JavaScript y Tailwind local; catálogo y menú móvil siguieron funcionando. Google Fonts fue la única petición externa registrada y recibió el 503 esperado, con fallback de sistema. Registros: `offline-browser-2026-12-02.txt`. Capturas: `screenshots/catalog-offline-390x844.png`, `screenshots/catalog-offline-768x1024.png` y `screenshots/offline-detail-1440x900.png`.

## Aceptación desde clonación local

La clonación local del SHA `fa0333ef9700c2089c90ed094c2c71af7b3d774a` creó la base demo, inició el servidor en el puerto 8022 y completó un recorrido de publicador→estudiante→publicador→estudiante: crear oportunidad #8, postular, aceptar y confirmar el estado. Administración también inició sesión y abrió su panel. El servidor guardó una fila `accepted` en SQLite. La cuenta estudiante inició sesión, la suite pasó 208/208, PHP lint pasó en diez archivos y SQLite devolvió `integrity_check=ok`. Con solicitudes HTTPS bloqueadas, CSS/JS/Tailwind locales devolvieron 200; Google Fonts recibió el 503 previsto y el menú móvil abrió a 390×844 sin overflow. Registro: `clean-clone-2026-12-02.txt`. Esto no sustituye la aceptación desde el remoto canónico, que sigue bloqueado.

## Alcance y límites

No se probó en dispositivos físicos. No se completó el ciclo de registro de una cuenta nueva dentro de este pase, ni se midieron individualmente las otras páginas en tablet/móvil. Los escenarios de expiración, duplicación y propiedad cruzada con verificación SQLite están automatizados; las pantallas de rechazo visual archivadas no sustituyen esos checks de servidor. La guía oficial de evaluación sigue pendiente.
