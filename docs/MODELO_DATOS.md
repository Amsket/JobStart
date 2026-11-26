# Modelo de datos Firebase

Cloud Firestore guarda los datos activos; Firebase Authentication provee el UID. Las colecciones del proyecto son:

| Ruta | Datos | Acceso |
| --- | --- | --- |
| usuarios/{uid} | nombre, rol, creadoEn | Usuario propio; rol no editable desde cliente. |
| perfiles/{uid} | biografia, habilidades, githubUrl, portafolioUrl, linkedinUrl, actualizadoEn | Lectura y edición privada por el estudiante propietario. |
| proyectos/{id} | usuarioId, título, descripción, tecnologías, enlaces, timestamps | CRUD del propietario estudiante. |
| oportunidades/{id} | publicadorId, organización, título, tipo, modalidad, descripción, fechaCierre, habilidades, estado, totalPostulaciones | Público si publicada; escritura de propietario o admin. |
| oportunidades/{id}/postulaciones/{uid} | estudianteId, publicadorId, mensaje, estado, snapshots de postulante/oportunidad y timestamps | Estudiante, dueño publicador o admin según reglas. |

Los estados de oportunidad son publicada/cerrada. Los de postulación son pendiente/aceptada/rechazada. La fecha de cierre se compara con request.time de Firestore.

Al aplicar, un lote crea el documento de postulación identificado por el UID y aumenta el contador exactamente una vez. Las reglas exigen el lote y rechazan duplicados. Las oportunidades con historial no se eliminan. Los datos del perfil se copian como snapshot al postular.

El registro abierto asigna estudiante. Authentication y Firestore no forman una transacción única: si falla la inicialización de perfil/rol, el siguiente inicio intenta completar documentos ausentes sin reemplazar los existentes. El comportamiento de recuperación tras un lote incompleto no está verificado de nuevo en esta entrega (F-02).

## Datos de QA

El contenido del sandbox cambia con las pruebas. Las identidades visibles de demostración y las oportunidades/perfiles están redactadas con nombres ficticios en español; no se importó el seed histórico SQLite. Dos cuentas de demostración adicionales (publicador y administrador) se crearon el 25 de noviembre; sus documentos de rol se verificaron en Console, pero no se probó su inicio de sesión desde la app. Véase [configuración y acceso seguro](FIREBASE_SETUP.md). No se mantiene un conteo fijo porque los fixtures de QA se crean y eliminan según el caso.

## Índices

firestore.indexes.json enumera los seis índices compuestos y la exención de postulaciones.creadaEn configurados en Firebase Console. El esquema activo depende de firestore.rules, publicado en el proyecto.
