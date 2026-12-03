# Matriz de trazabilidad de la guía oficial

> Registro histórico de Revisión 2. El PDF de la asignatura citado abajo no está incluido en este checkout y no se ha podido cotejar con la guía de la entrega del 3 de diciembre de 2026. No usar esta matriz como rúbrica oficial vigente; consulta `requirements-traceability.md` para el estado verificado de este lanzamiento.

## Fuente y alcance

El registro previo afirma que la matriz se basó en Final Projects.pdf, 34 páginas. Ese archivo no está presente para verificar la identidad del documento, las páginas o su correspondencia con la guía actual. La tabla conserva su valor como antecedente de Revisión 2; no establece puntuación.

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
| Dependencias prohibidas | Sin Node.js activo, npm, Composer, framework o build tool en PHP | Árbol final del branch PHP tras publicación y prueba desde clon | Pendiente de confirmar en GitHub hasta finalizar PR/clonación limpia |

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
| p. 7: persistencia SQLite, lecturas y escrituras | Esquema, seed, CRUD, consultas PDO, reinicio y clonación | Suite de integración y SQL canónico | Verificado localmente; clon del branch publicado se reportará por separado |
| p. 7: flujo principal, errores y estados | Registro, perfil, oportunidad, postulación, decisión y seguimiento | Suite que compara mensajes y SQLite; manuales | Verificado localmente |
| p. 8: roles y autorización | Roles, CSRF, propiedad, privilegio fijo y transacción | Suite y negativas de acceso cruzado | Verificado localmente |
| p. 8: API o justificación | No se integra una API de dominio; se justifica en README | Datos locales y no transmisión de perfiles | Cumplido mediante justificación |
| p. 8: mínimo de pruebas manuales y casos negativos | 12 casos registrados; 4 negativos | Formato de página 32 | Registrados; evidencia visual no archivada |
| p. 8: PR adicionales, Issues y colaboración | PR de PHP y estado de Issues se actualizarán en GitHub después de la verificación | Pull requests e Issues enlazados en la entrega final | Pendiente hasta que los PR y comentarios existan |
| p. 9: estadística/enriquecimiento | Conteo interno de oportunidades abiertas que cierran hoy–7 días | Consulta SQLite, UI y check automatizado | Implementado y reproducible |

## Registro de prueba

En PHP 8.6.0 local se ejecutaron cinco corridas consecutivas con 208 aprobadas y 0 fallidas. Al quitar temporalmente la validación mínima de contraseña, dos checks fallaron como se esperaba; la regla fue restaurada. El usuario reportó que la reauditoría independiente logró PHP 8.3.6, sin registro bruto adjunto. Los detalles y archivos están en docs/test-results.md.

## Entregables académicos — páginas 32–33

- Plantilla completada: docs/ENTREGA_REVISION_2.md.
- Historias con criterios de aceptación: docs/user-stories.md.
- Manual de doce casos con seis columnas: docs/manual-tests-revision-2.md.
- Arquitectura, modelo SQL, guía de instalación y demostración: README.md, docs/architecture.md y docs/demo-guide.md.
- Registro de defectos, Issue/PR y evidencia: docs/defect-resolution-log.md, docs/github-integration-plan.md y docs/evidence/.
- Evidencia ausente declarada: las capturas de navegador desktop/móvil fueron vistas, pero no hay archivos de imagen en este checkout; no hay log bruto PHP 8.3.6; no hay registro de revisión humana de esta migración.

## Requisitos sin evidencia confirmable

- La independencia de una revisión humana y participación de otra persona no pueden declararse sin registros auténticos. No se inventarán revisores, matrícula o coautores.
- La reauditoría PHP 8.3.6 se informa separada de la verificación local en PHP 8.6.0.
- Capturas de escritorio y móvil genuinas no quedaron archivadas; se identifica la carencia.
- Revisión de PR, integración remota, Issues y clean clone permanecen pendientes hasta que sus enlaces y resultados reales estén disponibles.
- La resolución del tag para la revisión final queda pendiente con el profesor. El tag histórico v1.0.0 no se moverá ni sustituirá.

## Justificación de ausencia de API externa

La guía hace opcional una API en la ficha del proyecto y permite justificar su ausencia en los criterios. El flujo principal necesita una base local, cuentas, convocatorias, perfiles y postulaciones. Las organizaciones y estudiantes proporcionan manualmente sus enlaces públicos. Una API externa no añadiría una función central y enviaría datos personales fuera del sistema. Como enriquecimiento real, un agregado SQL cuenta oportunidades abiertas que cierran durante los próximos siete días, inclusivo. No se simula una API.
