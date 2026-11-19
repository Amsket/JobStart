# Modelo de datos

## Entidades

| Tabla | Campos principales | Relación |
| --- | --- | --- |
| usuarios | id, nombre, correo, clave_hash, rol, creado_en | Una cuenta tiene un perfil; los roles son estudiante, publicador o administrador. |
| perfiles | usuario_id, biografia, github_url, portafolio_url, linkedin_url, actualizado_en | Uno a uno con usuarios. |
| habilidades | id, usuario_id, nombre | Muchas habilidades pertenecen a un estudiante. |
| proyectos | id, usuario_id, titulo, descripcion, tecnologias, repositorio_url, evidencia_url | Un estudiante puede publicar varios proyectos. |
| oportunidades | id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre, estado | Un publicador puede crear varias oportunidades. |
| oportunidad_habilidades | oportunidad_id, nombre | Relaciona cada oportunidad con sus tecnologías y habilidades. |
| postulaciones | id, oportunidad_id, estudiante_id, mensaje, estado, creada_en, actualizada_en | Une estudiante y oportunidad; la pareja tiene una restricción única. |

## Relaciones

    usuarios ||--|| perfiles : tiene
    usuarios ||--o{ habilidades : registra
    usuarios ||--o{ proyectos : publica
    usuarios ||--o{ oportunidades : crea
    oportunidades ||--o{ oportunidad_habilidades : requiere
    usuarios ||--o{ postulaciones : envia
    oportunidades ||--o{ postulaciones : recibe

El archivo ejecutable del modelo es database/schema.sql. La semilla usa solo cuentas y ejemplos ficticios y está en database/seed.sql.

## Reglas de integridad

- El correo es único sin distinguir mayúsculas.
- El rol solo puede ser estudiante, publicador o administrador.
- Cada postulante puede interesarse una sola vez por oportunidad.
- Una oportunidad no se puede borrar si tiene postulaciones; se puede cerrar y conservar el historial.
- Las claves foráneas eliminan proyectos y perfiles cuando una cuenta se elimina.
