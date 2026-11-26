# Pruebas manuales en navegador — 19 nov 2026

> Evidencia histórica de la aplicación Node.js/SQLite antes de la migración. Estos resultados y capturas no verifican la rama Firebase. La matriz actual está en [../PRUEBAS.md](../PRUEBAS.md).

Usé una base SQLite separada (`/tmp/jobstart-manual-qa-20261119.sqlite`) y el puerto local 3001. No usé `data/jobstart.sqlite`. Los datos de prueba son sintéticos.

| ID | Acción | Resultado observado | Estado | Evidencia |
| --- | --- | --- | --- | --- |
| M-01 | Abrir el catálogo, buscar JavaScript y abrir una oportunidad de prueba. | Aparecieron dos oportunidades coincidentes. El detalle mostró título, organización, habilidades, fecha de cierre y control para postularse. | Aprobada | [Búsqueda](02-busqueda-manual-aislada.png), [detalle](03-detalle.png) |
| M-02 | Enviar interés como estudiante sintético a “Visualiza los datos del campus”. | La interfaz mostró “Tu interés quedó registrado”. | Aprobada | [Postulación tras reiniciar](07-postulacion-pendiente-persistida.png) |
| M-03 | Detener y reiniciar el servidor con el mismo `JOBSTART_DB_PATH`, volver a iniciar sesión y abrir Mis postulaciones. | La misma postulación, mensaje y estado pendiente aparecieron tras el reinicio. | Aprobada | [Postulación persistida](07-postulacion-pendiente-persistida.png) |
| M-04 | Volver a abrir la oportunidad ya solicitada. | La interfaz mostró “Ya enviaste tu interés” y dirigió al seguimiento; no ofreció enviar otra. | Aprobada | [Duplicado bloqueado](06-postulacion-duplicada.png) |
| M-05 | Buscar un término sin coincidencias. | La interfaz mostró “No encontramos coincidencias” e indicó cambiar o borrar la búsqueda. | Aprobada | [Catálogo sin resultados](05-catalogo-sin-resultados.png) |
| M-06 | Volver a cargar el perfil tras reiniciar e iniciar sesión. | Aparecieron el perfil semilla y sus proyectos. Esto confirma los datos semilla, pero no prueba que una edición del perfil sobreviva al reinicio. | Aprobada, alcance limitado | [Perfil tras reiniciar](08-perfil-tras-reinicio.png) |

Las pruebas automatizadas cubren por separado postulaciones vencidas (T-06), aislamiento entre perfiles (T-13), permisos de publicador (T-04/T-08), CSRF (T-11) y persistencia del estado aceptado (T-09). En esta ejecución no hice una transición manual de estados como publicador. La transición a rechazado y la validación de enlaces aún requerían pruebas dedicadas en ese momento.
