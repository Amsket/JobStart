# Evidencia manual en navegador — 19 nov 2026

> Evidencia histórica de la aplicación Node.js/SQLite antes de la migración. Estos resultados y capturas no verifican la rama Firebase. La matriz actual está en [../PRUEBAS.md](../PRUEBAS.md).

Las comprobaciones de flujo se realizaron en Google Chrome contra servidores locales y bases SQLite aisladas en `/tmp`. Se usaron únicamente las cuentas semilla y contenido sintético. Las capturas son evidencia del estado observado, no de una evaluación del curso.

| Caso | Resultado observado | Evidencia | Alcance |
| --- | --- | --- | --- |
| Crear perfil/proyecto, detener el servidor y reiniciarlo con el mismo `JOBSTART_DB_PATH`; iniciar sesión otra vez. | La biografía editada y el proyecto sintético siguieron presentes después del reinicio real. | [Antes](10-perfil-proyecto-antes-reinicio.png), [después](13-perfil-proyecto-despues-reinicio.png) | Aprobado |
| Enviar interés y abrir seguimiento. | La interfaz mostró el registro pendiente y su mensaje. | [Postulación pendiente](11-seguimiento-pendiente.png) | Aprobado |
| Resolver postulaciones como publicador. | Mediante dos acciones reales en el panel, una quedó aceptada y otra rechazada. | [Panel del publicador](15-panel-estados-resueltos.png) | Aprobado para ambos cambios |
| Consultar los tres estados como estudiante. | Una vista mostró postulaciones pendientes, aceptadas y rechazadas a la vez. | [Seguimiento de tres estados](16-seguimiento-tres-estados.png) | Aprobado |
| Enviar una URL de perfil con esquema no permitido. | El formulario rechazó `javascript:` y mostró el mensaje de validación. | [URL inválida](17-url-invalida-rechazada.png) | Aprobado en la interfaz |
| Enviar una URL de repositorio mal formada al formulario de proyecto. | El navegador marcó inválido el campo URL y no creó el proyecto. | [Repositorio inválido](20-repositorio-invalido-rechazado.png) | Aprobado mediante validación nativa del formulario |
| Intentar postular dos veces. | La interfaz indicó que el interés ya se había enviado; T-05 también verifica el rechazo en servidor. | [Estado duplicado](06-postulacion-duplicada.png), [salida automatizada](pruebas-16-2026-11-19.txt) | Aprobado |
| Búsqueda sin coincidencias y lista de postulaciones vacía. | El catálogo mostró el mensaje de cero resultados y una cuenta sin solicitudes mostró su estado vacío. | [Catálogo vacío](05-catalogo-sin-resultados.png), [postulaciones vacías](19-postulaciones-vacias.png) | Aprobado |
| Navegación de escritorio y móvil. | Se navegaron los controles visibles de escritorio; en 390×844 se abrió el perfil desde la barra de navegación móvil. | [Catálogo escritorio](09-catalogo-desktop.png), [navegación móvil](18-navegacion-movil.png) | Aprobado para estas vistas; sin prueba en dispositivos físicos |
| Convocatoria vencida, edición de recurso ajeno y permisos de administrador. | Se verificaron mediante T-06, T-08, T-13 y T-16 con bases aisladas en las pruebas automatizadas. | [Salida de 16 pruebas](pruebas-16-2026-11-19.txt) | Verificado en API, sin captura de interfaz |

La interacción móvil se limitó al viewport emulado de Chrome. No se afirma compatibilidad con dispositivos físicos. Las comprobaciones de vencimiento, duplicación a nivel servidor y autorización se sostienen con pruebas automatizadas, no con capturas de navegador.
