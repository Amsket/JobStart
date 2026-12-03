> **Documento histórico — Matriz histórica de pruebas.** Conservado como registro de su revisión original. Los estados de repositorio, tag y release que aparecen aquí son históricos y pueden ser anteriores a la publicación PHP `v1.0.0`. Consulta [current PHP delivery report](../../../docs/ENTREGA_REVISION_FINAL.md), [PHP release verification](../../../docs/release-verification.md) y [PHP release notes](../../../docs/RELEASE_1.0.0.md) para el estado actual.

# Matriz de pruebas

Ejecuta `npm test` para correr las pruebas de API. Cada ejecución usa y elimina una base SQLite temporal; los datos locales de demostración no cambian.

| ID | Acción | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| T-01 | Abrir el catálogo público. | Se muestran oportunidades abiertas de la semilla. | Aprobada |
| T-02 | Registrar una cuenta y guardar el perfil. | El perfil conserva los cambios al volver a consultarlo. | Aprobada |
| T-03 | Crear, editar y eliminar un proyecto propio. | El proyecto refleja los cambios y desaparece al eliminarlo. | Aprobada |
| T-04 | Intentar publicar una oportunidad con una cuenta de estudiante. | La operación se rechaza con permiso denegado. | Aprobada |
| T-05 | Postular dos veces a la misma oportunidad. | La primera queda pendiente y la segunda se rechaza. | Aprobada |
| T-06 | Postular a una oportunidad vencida. | La operación se rechaza y no crea una fila. | Aprobada |
| T-07 | Crear y editar una oportunidad como su publicador. | Los cambios quedan guardados. | Aprobada |
| T-08 | Editar una oportunidad de otra persona. | La operación se rechaza con permiso denegado. | Aprobada |
| T-09 | Cambiar una postulación pendiente a aceptada. | El estado actualizado se conserva en SQLite. | Aprobada |
| T-10 | Crear una convocatoria con una fecha imposible. | La fecha se rechaza con un mensaje de validación. | Aprobada |
| T-11 | Enviar un cambio sin token CSRF. | El servidor rechaza la petición. | Aprobada |
| T-12 | Borrar los datos del perfil propio. | Se eliminan el perfil, las habilidades y los proyectos; la cuenta permanece. | Aprobada |
| T-13 | Intentar cambiar el perfil de otra cuenta autenticada. | Solo se actualiza el perfil asociado a la sesión actual. | Aprobada; cubre API con dos sesiones |
| T-14 | El publicador rechaza una postulación pendiente. | El estudiante consulta el estado rechazado. | Aprobada |
| T-15 | Guardar una URL de perfil con esquema javascript:. | Se rechaza con HTTP 400 y mensaje de esquema permitido. | Aprobada |
| T-16 | Administrador edita convocatoria de otro publicador. | El cambio se guarda con rol administrador. | Aprobada |

El 19 nov 2026 pasaron las 16 pruebas, sin fallos. La [salida](evidencias/pruebas-16-2026-11-19.txt) y las ejecuciones anteriores se conservan.

Las pruebas adicionales T-14 a T-16 atienden [Issue #13](https://github.com/Amsket/JobStart/issues/13), además de los criterios de [HU-03](https://github.com/Amsket/JobStart/issues/2) y [HU-09](https://github.com/Amsket/JobStart/issues/12).

## Evidencia manual en navegador

El [registro manual](evidencias/pruebas-manuales-finales-2026-11-19.md) incluye los resultados, límites y capturas de persistencia tras reinicio, acciones del publicador, tres estados, validación de enlaces, duplicados, estados vacíos y navegación móvil. Vencimiento y permisos cruzados se probaron en la API; no hay capturas de interfaz para esos casos.
