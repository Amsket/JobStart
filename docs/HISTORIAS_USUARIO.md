# Historias de usuario y alcance

## Objetivo

Dar a estudiantes un lugar para mostrar lo que saben hacer y encontrar retos académicos breves con una fecha de cierre clara.

## Historias

| ID | Historia | Criterio de aceptación |
| --- | --- | --- |
| HU-01 | Como visitante, quiero explorar oportunidades abiertas para encontrar una actividad que me interese. | El catálogo muestra título, organización, tipo, modalidad y fecha de cierre. |
| HU-02 | Como estudiante, quiero buscar por tecnología o habilidad y filtrar oportunidades. | La búsqueda de texto y habilidades, el tipo y la fecha reducen los resultados. |
| HU-03 | Como estudiante, quiero guardar una biografía, tecnologías y enlaces en mi perfil. | Firestore conserva el perfil y solo su dueño puede leerlo o editarlo. |
| HU-04 | Como estudiante, quiero publicar proyectos con evidencia. | Puedo agregar, editar y eliminar mis proyectos con enlaces http/https validados. |
| HU-05 | Como estudiante, quiero enviar mi interés en una oportunidad. | La postulación queda pendiente, requiere mensaje y no se duplica. |
| HU-06 | Como estudiante, quiero consultar el estado de mis postulaciones. | Veo pendiente, aceptada o rechazada junto con la oportunidad. |
| HU-07 | Como publicador, quiero crear y actualizar oportunidades. | Solo puedo cambiar mis convocatorias y la fecha se valida. |
| HU-08 | Como publicador, quiero cerrar una oportunidad y resolver intereses. | Puedo aceptar o rechazar solicitudes pendientes; una oportunidad cerrada no recibe más. |
| HU-09 | Como administrador, quiero gestionar oportunidades de cualquier publicador. | El rol de administrador puede editarlas, cerrarlas y consultar sus postulaciones. |

## Límites

- No hay contratación, pagos, nómina ni integración con correo institucional.
- No se extraen datos de repositorios; los enlaces se escriben manualmente.
- Las cuentas de estudiante se registran desde la app; los roles de publicador y administrador se asignan en Firebase Console.
- Los datos de demostración deben ser sintéticos. No se importan los registros de SQLite.
- La búsqueda es local sobre oportunidades leídas desde Firestore; no se integra un buscador externo.

## Tecnología

La rama de migración usa HTML5, CSS nativo, módulos JavaScript del navegador y los SDK oficiales de Firebase Authentication y Cloud Firestore desde CDN. El modelo está en [MODELO_DATOS.md](MODELO_DATOS.md); las reglas y los índices están en [`../firestore.rules`](../firestore.rules) y [`../firestore.indexes.json`](../firestore.indexes.json).

## Orden funcional

1. Configurar Authentication, Firestore, reglas e índices.
2. Probar catálogo, búsqueda, detalle y cierre de oportunidades.
3. Probar registro, recuperación idempotente, perfil y proyectos.
4. Probar postulaciones, duplicados, vencimiento, snapshot y estados.
5. Probar permisos de estudiante, publicador y administrador.
6. Registrar resultados y nuevas capturas en [PRUEBAS.md](PRUEBAS.md).
