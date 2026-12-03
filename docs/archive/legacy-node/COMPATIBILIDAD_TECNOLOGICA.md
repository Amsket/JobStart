> **Documento histórico — Revisión tecnológica del release Node.** Conservado como registro de su revisión original. Los estados de repositorio, tag y release que aparecen aquí son históricos y pueden ser anteriores a la publicación PHP `v1.0.0`. Consulta [current PHP delivery report](../../../docs/ENTREGA_REVISION_FINAL.md), [PHP release verification](../../../docs/release-verification.md) y [PHP release notes](../../../docs/RELEASE_1.0.0.md) para el estado actual.

# Evaluación de compatibilidad tecnológica

## Implementación auditada

- Interfaz: JavaScript sin framework y CSS compilado con Tailwind.
- Servidor: Node.js con el módulo HTTP integrado; no usa Express.
- Persistencia: SQLite mediante node:sqlite.
- Integración externa: ninguna.

La guía de la materia permite PHP + SQLite, JavaScript + Firebase o PHP + SQLite + API externa. Node.js + SQLite no aparece entre esas opciones, aunque la aplicación cubra los flujos funcionales. Hay que confirmar con el instructor si acepta esta diferencia.

## Rutas posibles

| Ruta | Cambios | Riesgo |
| --- | --- | --- |
| PHP + SQLite | Reescribir el servidor HTTP/API y persistencia; conservar esquema SQL, semilla, UI y flujos de navegador. | Menor conceptual porque mantiene datos/modelo, pero alto esfuerzo y riesgo de defectos por reimplementación. |
| JavaScript + Firebase | Sustituir servidor y SQLite por Firebase Auth/Firestore, reglas de seguridad, migración de seed y adaptar todas las operaciones y pruebas. | Alto: cambia persistencia, permisos, configuración, credenciales y modo de pruebas; puede introducir dependencia externa. |
| PHP + SQLite + API | Requiere además una API externa real y justificada. | No recomendado: no se necesita API para enlaces manuales y agrega complejidad innecesaria. |

## Recomendación

Para acercarse a la lista con menos cambios de arquitectura, PHP + SQLite parece la ruta más directa: se conservarían la interfaz, el modelo, los datos semilla y las reglas, y se reescribiría el servidor. Sigue siendo una reescritura importante. No se inició mientras falta la decisión del instructor.

## Decisión y pendiente académico

El proyecto conserva Node.js + SQLite. El release v1.0.0 acredita una versión técnica; no demuestra que el stack cumpla la lista ni que el instructor haya aceptado la excepción. Falta consultar al instructor. Si exige cumplimiento literal, se necesitará autorización para planear la migración a PHP + SQLite.
