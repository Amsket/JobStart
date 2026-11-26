# Matriz de pruebas

La suite automatizada está en `tests/integration.php`. El resultado real y las limitaciones están en [`test-results.md`](test-results.md). Un escenario solo se considera confirmado si aparece en el registro de salida final.

| Área | Escenario verificado | Evidencia y resultado |
| --- | --- | --- |
| Instalación y persistencia | Primera solicitud, esquema v2, seis cuentas de prueba, oportunidades, integridad y datos tras reiniciar servidor | 208/0; salida de integración |
| SQL y esquema | Claves foráneas, roles/estados válidos, unicidad, eliminación de salario y rollback de escritura parcial | 208/0; `database/schema.sql`, `database/seed.sql` |
| Migración | Esquema v1→v2 conserva oportunidades, asigna tipos/tecnologías al fixture reconocido y elimina salario | 208/0 |
| Autenticación y sesión | Registro, login/logout, rehash, sesión regenerada, rol impuesto por servidor y cookie HttpOnly/SameSite | 208/0; incluye mensaje y base |
| CSRF | POST sin token se rechaza; escrituras legítimas usan token | 208/0 |
| Catálogo | Texto, modalidad, tecnología, tipo, fecha y combinación de filtros; fecha imposible | 208/0; coincidencias comparadas por texto |
| Perfil estudiantil | Lectura/actualización, habilidades, enlaces HTTP/HTTPS, XSS, no escritura parcial, eliminación propia | 208/0; se compara SQLite |
| Portafolio | Crear, editar, borrar; propietario correcto; proyecto ajeno no cambia | 208/0; valores persistidos |
| Perfil de organización | Actualización propia; URL insegura rechazada sin cambiar el sitio existente | 208/0; mensaje exacto y valor en base |
| Oportunidades | CRUD publicador, asignación admin, tipo/tecnologías, cierre y eliminación lógica | 208/0; base verificada |
| Aplicaciones | Alta, mensaje inicial, estado pendiente, accepted/rejected, terminales, duplicado, cerrada, vencida y carrera concurrente | 208/0; filas/mensajes/estados comprobados |
| Permisos | Separación estudiante/publicador/admin; dueño A no modifica/inspecciona datos de dueño B | 208/0; rutas y ausencia de mutación |
| XSS e inyección | Búsqueda SQL maliciosa no amplía catálogo; nombres, biografía y proyecto se escapan | 208/0 |
| Fechas locales | Timestamp fijo 26/11/2026 03:05 UTC se presenta 25/11/2026 en Ciudad de México; fecha-only no se desplaza | 208/0; test específico |
| Responsive | Catálogo/filtros/menú medidos a 1280×900, 768×900 y 390×844; `scrollWidth` quedó dentro del viewport | M-08 aprobado; métricas registradas en manuales; capturas de navegador mostradas, no exportadas |
| Guía manual | 12 filas en formato página 32, cuatro negativas ejecutadas | 12 aprobadas; [`manual-tests-revision-2.md`](manual-tests-revision-2.md) |

La concurrencia cubre el invariante de una sola postulación; no es una prueba de carga de producción. No se afirma una auditoría completa WCAG. PHP 8.3.6 fue informado por una reauditoría independiente; la ejecución local se hizo en PHP 8.6.0.
