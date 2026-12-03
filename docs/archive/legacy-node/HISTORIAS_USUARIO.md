# Historias de usuario y alcance

## Objetivo

Dar a estudiantes un lugar para presentar lo que saben hacer y encontrar retos académicos breves con una fecha de cierre clara.

## Historias

| ID | Historia | Criterio de aceptación |
| --- | --- | --- |
| HU-01 | Como visitante, quiero explorar oportunidades abiertas para encontrar una actividad que me interese. | El catálogo muestra título, organización, tipo, modalidad y fecha de cierre. |
| HU-02 | Como estudiante, quiero buscar por tecnología o habilidad para filtrar oportunidades relacionadas con lo que sé. | La búsqueda acepta texto y los filtros por tipo y fecha reducen los resultados. |
| HU-03 | Como estudiante, quiero guardar una biografía, habilidades y enlaces para presentar mi perfil. | El perfil persiste después de actualizar la página y solo su dueño puede editarlo. |
| HU-04 | Como estudiante, quiero publicar proyectos y evidencias para mostrar experiencia propia. | Puedo agregar, editar y eliminar proyectos con enlaces validados. |
| HU-05 | Como estudiante, quiero enviar mi interés en una oportunidad para que el publicador lo revise. | La postulación queda pendiente, requiere un mensaje y no se duplica. |
| HU-06 | Como estudiante, quiero revisar el estado de mis postulaciones para saber si siguen pendientes. | El panel muestra pendiente, aceptada o rechazada junto con la oportunidad. |
| HU-07 | Como publicador, quiero crear y actualizar oportunidades para mantener la convocatoria correcta. | Solo puedo cambiar las convocatorias que publiqué; la fecha y los enlaces se validan. |
| HU-08 | Como publicador, quiero cerrar una convocatoria y resolver intereses recibidos. | Puedo aceptar o rechazar postulaciones; una oportunidad cerrada no recibe nuevas. |
| HU-09 | Como administrador, quiero administrar convocatorias para apoyar la revisión del catálogo. | El rol de administrador puede editar y cerrar convocatorias de cualquier publicador. |

## Límites

- No hay contratación, pagos, nómina ni integración con correo institucional.
- No se extraen datos de repositorios; los enlaces se escriben manualmente.
- No se incluyen datos personales reales en la semilla.
- Las cuentas de publicación de demostración se crean por semilla, mientras que el registro abierto es solo para estudiantes.

## Orden de trabajo

1. Navegación del catálogo, búsqueda y detalle.
2. Esquema SQLite y datos de demostración.
3. Registro, acceso y perfil estudiantil.
4. Proyectos, evidencias y postulaciones.
5. Publicación, edición y seguimiento de convocatorias.
6. Permisos, validaciones, documentación y pruebas.
