# Evaluación de compatibilidad tecnológica

## Implementación auditada

- Interfaz: JavaScript sin framework y CSS compilado con Tailwind.
- Servidor: Node.js con el módulo HTTP integrado; no usa Express.
- Persistencia: SQLite mediante node:sqlite.
- Integración externa: ninguna.

La guía de la materia enumera PHP + SQLite, JavaScript + Firebase, o PHP + SQLite + API externa. El stack actual Node.js + SQLite no coincide literalmente con las opciones. Es un riesgo académico aunque la aplicación satisfaga los flujos funcionales.

## Rutas posibles

| Ruta | Cambios | Riesgo |
| --- | --- | --- |
| PHP + SQLite | Reescribir el servidor HTTP/API y persistencia; conservar esquema SQL, semilla, UI y flujos de navegador. | Menor conceptual porque mantiene datos/modelo, pero alto esfuerzo y riesgo de defectos por reimplementación. |
| JavaScript + Firebase | Sustituir servidor y SQLite por Firebase Auth/Firestore, reglas de seguridad, migración de seed y adaptar todas las operaciones y pruebas. | Alto: cambia persistencia, permisos, configuración, credenciales y modo de pruebas; puede introducir dependencia externa. |
| PHP + SQLite + API | Requiere además una API externa real y justificada. | No recomendado: no se necesita API para enlaces manuales y agrega complejidad innecesaria. |

## Recomendación

La opción de menor riesgo para cumplir literalmente la lista parece PHP + SQLite: reutilizar HTML/CSS/JavaScript, modelo relacional, semilla y reglas de negocio como especificación, y migrar solo la capa de servidor. Esto sigue siendo una reescritura mayor, no un ajuste pequeño. No se inició sin autorización explícita y aclaración del criterio del docente.

## Bloqueo

Solicitar al docente confirmación de si Node.js + SQLite es aceptable. Si no, autorizar una migración a PHP + SQLite y definir entorno de PHP antes de empezar. No publicar v1.0.0 hasta resolverlo.
