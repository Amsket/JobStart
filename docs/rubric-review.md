# Revisión de rúbrica y matriz de trazabilidad

## Fuente y alcance revisados

Se revisó la guía oficial de 34 páginas `Final Projects.pdf`: tecnologías y reglas generales en pp. 6–10, ficha de JobStart en pp. 30–31, plantilla de entrega y casos manuales en pp. 32–33. La fuente exige ejecución demostrable, persistencia real y GitHub trazable. La página 6 establece HTML5/Tailwind/Google Fonts con PHP puro 8.x y SQLite/PDO como variante permitida; una API no es obligatoria si el proyecto no la necesita.

## Requisitos de JobStart — páginas 30–31

| Página | Requisito oficial | Implementación | Evidencia | Estado |
| --- | --- | --- | --- | --- |
| 30 | Perfil estudiantil con biografía, tecnologías y enlaces | Perfil propio editable; habilidades y enlaces HTTP/HTTPS; salidas escapadas | Suite 155/0, historias US-E02, casos M-02 | Implementado y verificado localmente |
| 30 | Proyectos y evidencias | CRUD de portafolio con comprobación de propietario | Suite 155/0, M-03, M-06 | Implementado y verificado |
| 30 | Catálogo con fecha límite | Catálogo persistente, búsqueda y detalle de convocatoria | Suite 155/0, M-01 | Implementado y verificado |
| 30 | Filtros por tecnología, tipo y fecha | Filtros combinables por tecnología/habilidad, tipo y cierre máximo; se conserva modalidad | Suite 155/0, URL y resultado de M-01 | Implementado y verificado |
| 30 | Formulario de interés y estado | Postulación única, estado inicial pendiente y seguimiento; decisiones terminales aceptada/rechazada | Suite 155/0, M-04/M-06/M-07 | Implementado y verificado |
| 30 | Rol estudiante y publicador/administrador | Registro crea únicamente estudiante; publicador limita gestión a lo propio; admin global | Suite 155/0, M-05–M-07/M-11 | Implementado y verificado |
| 30 | Integración GitHub opcional; se permiten enlaces manuales | Se guardan enlaces HTTP/HTTPS; no se consulta API de GitHub | README, architecture, criterio API/enriquecimiento | Justificado; enriquecimiento funcional presente |
| 31 | CRUD autorizado de perfiles y convocatorias; validaciones de enlaces, fechas y duplicados | Perfil y publicación validan; estados terminales; duplicado/cierre/vencimiento rechazados | Suite 155/0; M-09–M-12 | Implementado y probado localmente |
| 31 | Seguimiento de estudiante; permisos; convocatoria vencida | Mis postulaciones y control de acceso en servidor; vencidas no son públicas ni aceptan interés | Suite 155/0, M-12 | Implementado y probado |
| 31 | Fuera de alcance: contratos, nómina, scraping y pagos | Sin salario ni términos de contratación; campo de compensación quitado en v2 | Esquema/semilla/migración y revisión de interfaz | Implementado |

## Requisitos comunes de revisión 2 — páginas 7–9

| Página/criterio | Cobertura real | Evidencia | Estado |
| --- | --- | --- | --- |
| p. 7, persistencia SQLite y al menos dos escrituras/una lectura | CRUD, seed y consultas PDO; persistencia al refrescar/reiniciar | Suite, SQL, manual y resultados | Implementado; pendiente publicar el checkout para que el docente lo ejecute desde GitHub |
| p. 7, flujo central, errores y estados | Recorrido estudiante→oportunidad→postulación→decisión; errores con mensajes y comprobación de datos | Suite y casos manuales | Implementado localmente |
| p. 8, roles y autorización mutable | Roles, CSRF, propiedad, administrador, sesión y transacciones | Suite; M-06/M-07/M-11 | Implementado localmente |
| p. 8, API externa o justificar por qué no aplica | No hay API de dominio; una consulta interna cuenta oportunidades que cierran en siete días | README, architecture, test de métrica | Implementado y medible |
| p. 8, ≥5 pruebas manuales, ≥2 negativas | 12 registradas; cuatro negativas M-09–M-12 ejecutadas | `manual-tests-revision-2.md` | Cumplido localmente; capturas de sesión no archivadas |
| p. 8, ≥2 PR adicionales integrados en develop, Issues actualizadas y evidencia demo | Ninguna operación remota se ha hecho. Existen PR históricos; los Issues #7/#8/#13 siguen sin actualizar por esta remediación | [Plan de integración](github-integration-plan.md) | Pendiente de autorización remota; no se atribuye crédito antes del merge |
| p. 9, estadística/enriquecimiento funcional (3 puntos) | Conteo calculado desde SQLite: oportunidades abiertas con cierre entre hoy y siete días, inclusive | Suite con valor persistido en seed y UI; M-01 | Implementado localmente; la evaluación y puntuación corresponden al docente |

## Revisión 2 — 35 puntos, estado de evidencia

| Criterio oficial | Valor | Evidencia local | Estado académico |
| --- | ---: | --- | --- |
| Persistencia y operaciones de datos | 10 | Esquema, seed, migración, transacciones, integridad, suite | Implementado; no publicado para evaluación aún |
| Flujo central de negocio | 10 | Cuenta, perfil, portafolio, filtros, interés, estados, publicador y admin | Implementado; suite y recorridos reales |
| Validación, errores y permisos básicos | 6 | Mensajes exactos, datos posteriores, propiedad, fechas, transición y CSRF | Implementado; suite y cuatro negativos manuales |
| API externa o enriquecimiento funcional propio | 3 | Conteo de cierres próximos de SQLite | Implementado; test reproducible |
| Pruebas, Issues y documentación técnica | 3 | 155 checks automatizados, 12 casos manuales, plantilla y docs | Parcial: Issues aún no se actualizaron; capturas visuales mostradas pero no archivadas |
| PR y participación colaborativa | 3 | Plan exacto; no hay PR remoto de esta remediación ni review humano independiente | Pendiente; registros no inventados |

Esto es una matriz de cobertura, no una calificación. No se afirma cumplimiento total ni se infiere puntaje sin publicación/evaluación.

## Entregables académicos — páginas 32–33

- Plantilla de entrega completada con los nueve apartados: [`ENTREGA_REVISION_2.md`](ENTREGA_REVISION_2.md).
- Historias con criterios de aceptación: [`user-stories.md`](user-stories.md).
- Matriz manual con las columnas ID / Acción / Resultado esperado / Resultado obtenido / Evidencia / Estado: [`manual-tests-revision-2.md`](manual-tests-revision-2.md).
- Instalación, esquema, seed y demo: README, architecture y [`demo-guide.md`](demo-guide.md).
- Registro de defectos: [`defect-resolution-log.md`](defect-resolution-log.md).
- Evidencia no visual: `docs/evidence/`. Capturas visuales genuinas mostradas en sesión, no archivadas al repositorio.

## Requisitos no confirmados o incompletos

- Runtime: solo se ejecutó PHP 8.6.0. El error original reportado en PHP 8.3 no se reprodujo en 8.3, porque ese binario no está instalado.
- Responsive: viewport 1280×900, 768×900 y 390×844, sin desbordamiento medido; M-08 aprobado. Las capturas no se archivaron.
- Screenshots: CUA capturó imágenes auténticas y las mostró, pero la exportación no estaba permitida; `docs/evidence/` no contiene imágenes.
- GitHub: la nueva rama y los dos PR requeridos no se publicaron; Issues existentes no se actualizaron. Se requiere autorización.
- Participación: GitHub refleja un proyecto individual; no hay revisión humana independiente de esta remediación. La matrícula del titular sigue por completar.
- Tag final: el original ya tiene `v1.0.0` en su master histórico. No se mueve ni se sobrescribe. Si la migración se integra allí, release final requiere decidir una nueva versión (por ejemplo `v2.0.0`) o acordar con el curso otro repositorio/etiqueta; la guía final pide `release/1.0.0` y `v1.0.0`.

## Justificación de ausencia de API

La página 30 marca GitHub API como opcional, y pp. 6/8 permiten no consumir API si no aplica o justificarlo. Las operaciones centrales son locales; enviar perfiles, enlaces de estudiantes o postulaciones a un servicio externo no agrega una función necesaria y expondría datos personales. Las URLs se ingresan manualmente. Para el criterio de tres puntos de p. 9, se implementó un enriquecimiento propio real: conteo SQL de oportunidades abiertas con fecha de cierre entre hoy y los siguientes siete días, inclusive. No se simula una API.
