# Matriz de pruebas

Las pruebas automatizadas de la API se ejecutan con npm test. Cada ejecución crea una base SQLite temporal y la elimina al terminar, por lo que no cambia los datos locales de demostración.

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

La ejecución automatizada del 19 nov 2026 terminó con 16 pruebas aprobadas y 0 fallidas. Su salida está en [pruebas-16-2026-11-19.txt](evidencias/pruebas-16-2026-11-19.txt). Las salidas previas se conservan para trazabilidad.

Las pruebas adicionales T-14 a T-16 atienden [Issue #13](https://github.com/Amsket/JobStart/issues/13), además de los criterios de [HU-03](https://github.com/Amsket/JobStart/issues/2) y [HU-09](https://github.com/Amsket/JobStart/issues/12).

## Evidencia manual en navegador

Los resultados manuales, datos aislados y límites de cada comprobación están en [pruebas-manuales-finales-2026-11-19.md](evidencias/pruebas-manuales-finales-2026-11-19.md). Allí se enlazan capturas de persistencia tras reinicio, acciones del publicador, los tres estados estudiantiles, validación de URL de perfil y repositorio, duplicado, vistas vacías y navegación móvil. Los casos de oportunidad vencida y permisos cruzados se comprobaron en las pruebas automatizadas de API; no se reportan capturas de esos casos.
