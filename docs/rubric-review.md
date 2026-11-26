# Matriz de trazabilidad de la guía oficial

## Fuente y alcance

La matriz se basa en Final Projects.pdf, 34 páginas. Se revisaron la tecnología obligatoria (p. 6), criterios de la Revisión 2 (pp. 7–9), ficha de JobStart (pp. 30–31) y plantilla/test manual (pp. 32–33). Esta tabla registra cobertura y evidencia observada; la puntuación final corresponde al docente.

## Stack obligatorio — página 6

| Requisito | Implementación activa | Evidencia | Estado y límite |
| --- | --- | --- | --- |
| PHP puro 8.x | Aplicación en PHP nativo | Corrida local PHP 8.6.0; reauditoría independiente reportó PHP 8.3.6 | Cumplido según evidencia disponible; el registro PHP 8.3.6 no fue entregado y no se reproduce localmente |
| SQLite mediante PDO | Persistencia SQLite con PDO, claves foráneas, constraints y transacciones | Instalación, integridad, rollback y suite | Verificado localmente |
| HTML5 | Vistas semánticas renderizadas por servidor | Recorridos de páginas y código HTML | Verificado en navegador |
| Tailwind utility classes | Clases Tailwind Browser CDN fijadas exactamente en 4.3.5 | URL versionada consultada y vistas observadas | Cumplido; el recurso necesita Internet |
| CSS propio mínimo | Reglas globales y navegación adaptable | public/assets/app.css | Cumplido |
| Google Fonts | Plus Jakarta Sans | Enlace a Google Fonts en la vista | Cumplido cuando hay conexión |
| JavaScript nativo | Menú adaptable, confirmaciones y contadores; sin framework | public/assets/app.js | Cumplido |
| Dependencias prohibidas | Sin Node.js activo, npm, Composer, framework o build tool en PHP | Árbol de develop publicado en b3c21e3; clon limpio confirma ausencia de manifests/runtime Node | Verificado en la clonación publicada |

## Requisitos funcionales — páginas 30–31

| Página | Requisito | Implementación | Evidencia | Estado |
| --- | --- | --- | --- | --- |
| 30 | Perfil estudiantil editable con biografía, habilidades y enlaces | Perfil propio, validación HTTP/HTTPS y escape de salida | Suite, US-E02 y manual M-02 | Implementado; base local comparada |
| 30 | Portafolio con proyectos y evidencia | CRUD con propiedad verificada | Suite, US-E04, M-03 y M-06 | Implementado; se prueba intento de borrar proyecto ajeno |
| 30 | Catálogo, búsqueda y fecha límite | Catálogo SQL con detalle | Suite y M-01 | Implementado |
| 30 | Filtros por tecnología/habilidad, tipo y fecha | Filtros combinables con modalidad | Suite, URL y resultado M-01 | Implementado |
| 30 | Solicitud y seguimiento de estado | Estado inicial pendiente, estados terminales aceptado/rechazado, sin duplicados | Suite, M-04, M-06 y M-07 | Implementado |
| 30–31 | Perfiles y capacidades de estudiante, publicador y administración | Registro solo de estudiante; publicador limitado a lo propio; administración global | Suite y recorridos de los tres roles | Implementado |
| 31 | Validación de URL, fecha y duplicado | Límites, URL HTTP/HTTPS, fecha y unicidad | Suite y casos negativos M-09–M-12 | Implementado |
| 31 | Rechazo de oportunidad vencida o cerrada | No acepta solicitudes si la fecha ya venció o el estado está cerrado | Casos de vencida y cerrada con cierre futuro | Implementado |
| 31 | Funciones fuera de alcance | No hay contratación, nómina, scraping, pagos ni salario | Modelo, formulario y validación de migración | Implementado |

## Criterios de evaluación — páginas 7–9

| Página / criterio | Cobertura observada | Evidencia | Estado académico |
| --- | --- | --- | --- |
| p. 7: persistencia SQLite, lecturas y escrituras | Esquema, seed, CRUD, consultas PDO, reinicio y clonación | Suite de integración y SQL canónico | Verificado localmente y en clon limpio del develop publicado en b3c21e3 |
| p. 7: flujo principal, errores y estados | Registro, perfil, oportunidad, postulación, decisión y seguimiento | Suite que compara mensajes y SQLite; manuales | Verificado localmente |
| p. 8: roles y autorización | Roles, CSRF, propiedad, privilegio fijo y transacción | Suite y negativas de acceso cruzado | Verificado localmente |
| p. 8: API o justificación | No se integra una API de dominio; se justifica en README | Datos locales y no transmisión de perfiles | Cumplido mediante justificación |
| p. 8: mínimo de pruebas manuales y casos negativos | 12 casos registrados; 4 negativos | Formato de página 32 | Registrados; evidencia visual no archivada |
| p. 8: PR adicionales, Issues y colaboración | PR #28 se integró y PR #29 contiene la evidencia documental; Issues #7/#8/#13 conservan la discusión para revisión docente | https://github.com/Amsket/JobStart/pull/28, https://github.com/Amsket/JobStart/pull/29 y clon limpio | Estado de merge y comentarios visibles en GitHub; no se inventa review humana |
| p. 9: estadística/enriquecimiento | Conteo interno de oportunidades abiertas que cierran hoy–7 días | Consulta SQLite, UI y check automatizado | Implementado y reproducible |

## Registro de prueba

En PHP 8.6.0 local se ejecutaron cinco corridas consecutivas con 208 aprobadas y 0 fallidas. Al quitar temporalmente la validación mínima de contraseña, dos checks fallaron como se esperaba; la regla fue restaurada. El usuario reportó que la reauditoría independiente logró PHP 8.3.6, sin registro bruto adjunto. Los detalles y archivos están en docs/test-results.md.

## Entregables académicos — páginas 32–33

- Plantilla completada: docs/ENTREGA_REVISION_2.md.
- Historias con criterios de aceptación: docs/user-stories.md.
- Manual de doce casos con seis columnas: docs/manual-tests-revision-2.md.
- Arquitectura, modelo SQL, guía de instalación y demostración: README.md, docs/architecture.md y docs/demo-guide.md.
- Registro de defectos, Issue/PR y evidencia: docs/defect-resolution-log.md, docs/github-integration-plan.md y docs/evidence/.
- Evidencia ausente declarada: las capturas de navegador desktop/móvil fueron vistas, pero no hay archivos de imagen; no hay log bruto PHP 8.3.6; no hay registro de revisión humana de esta migración.

## Requisitos sin evidencia confirmable

- La independencia de una revisión humana y participación de otra persona no pueden declararse sin registros auténticos. No se inventarán revisores, matrícula o coautores.
- La reauditoría PHP 8.3.6 se informa separada de la verificación local en PHP 8.6.0.
- Capturas de escritorio y móvil genuinas no quedaron archivadas; se identifica la carencia.
- PR #28 está integrado y el clean clone de develop fue verificado. Los Issues #7, #8 y #13 recibirán comentarios con los enlaces finales y resultados después de la integración.
- La resolución del tag para la revisión final queda pendiente con el profesor. El tag histórico v1.0.0 no se moverá ni sustituirá.

## Justificación de ausencia de API externa

La guía hace opcional una API en la ficha del proyecto y permite justificar su ausencia en los criterios. El flujo principal necesita una base local, cuentas, convocatorias, perfiles y postulaciones. Las organizaciones y estudiantes proporcionan manualmente sus enlaces públicos. Una API externa no añadiría una función central y enviaría datos personales fuera del sistema. Como enriquecimiento real, un agregado SQL cuenta oportunidades abiertas que cierran durante los próximos siete días, inclusivo. No se simula una API.
