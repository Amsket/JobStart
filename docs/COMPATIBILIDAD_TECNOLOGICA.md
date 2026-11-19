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

## Decisión y pendiente académico

El proyecto se conserva con Node.js + SQLite. La verificación funcional y técnica se documenta por separado; crear el release no significa que este stack cumpla literalmente las opciones enumeradas ni que el instructor haya aprobado la excepción. La persona autora debe solicitar al instructor confirmación. Si se exige cumplimiento literal, hará falta autorización y una migración planificada a PHP + SQLite antes de afirmar cumplimiento académico.
