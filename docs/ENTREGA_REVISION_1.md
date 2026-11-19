# Entrega de revisión 1

**Proyecto:** JobStart<br>
**Equipo e integrantes:** Proyecto individual (1 integrante); nombre y matrícula: —<br>
**Revisión/fecha:** Semana 1 – 19 nov 2026<br>
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)<br>
**Rama de integración:** develop

## 1. Proyecto, equipo, fecha y repositorio

Proyecto individual de una persona. Nombre y matrícula: —. Fecha: Semana 1 – 19 nov 2026. Repositorio privado: [Amsket/JobStart](https://github.com/Amsket/JobStart). Rama de integración: `develop`. Demo pública: no disponible; se ejecuta localmente.

## 2. Objetivo de esta entrega

Presentar el MVP local de JobStart para la revisión de la Semana 1: explorar oportunidades académicas breves, mostrar perfiles y proyectos estudiantiles, y documentar el modelo de datos, las pruebas y el recorrido de demostración.

## 3. Funcionalidades implementadas

Las historias se describen en [HISTORIAS_USUARIO.md](HISTORIAS_USUARIO.md). La versión local incluye las funcionalidades siguientes. El código base quedó en el commit inicial local; no se reconstruyeron ramas feature ni PR históricos para esas historias.

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-01 | Catálogo público de oportunidades abiertas con organización, tipo, modalidad y fecha de cierre. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-02 | Búsqueda por tecnología o habilidad y filtros por tipo y fecha. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil estudiantil con biografía, habilidades y enlaces, editable por su titular. | — (responsable único) | No separada; commit inicial local | [PR #1](https://github.com/Amsket/JobStart/pull/1) (test T-13 y evidencia; funcionalidad en commit base) | Implementada localmente; T-13 cubre aislamiento entre cuentas |
| HU-04 | Alta, edición y eliminación de proyectos propios con enlaces validados. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-05 | Postulación con mensaje, estado pendiente y control de duplicados. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-06 | Consulta del estado de postulaciones del estudiante. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-07 | Creación y actualización de oportunidades por su publicador. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-08 | Cierre de convocatorias y aceptación o rechazo de postulaciones. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |
| HU-09 | Administración de convocatorias por el rol administrador. | — (responsable único) | No separada; commit inicial local | — (sin PR histórico) | Implementada localmente |

## 4. Instrucciones para ejecutar

Se requiere Node.js 22.5 o posterior y npm 10 o posterior. Desde la carpeta del proyecto:

1. Instalar dependencias:

       npm install

2. Compilar los estilos:

       npm run css

3. Iniciar el servidor:

       npm start

4. Abrir http://127.0.0.1:3000.

La base local se crea en data/jobstart.sqlite usando database/schema.sql y database/seed.sql en la primera ejecución. Las cuentas de demostración están en [README.md](../README.md). La guía completa de ejecución está también en ese archivo.

## 5. Modelo de datos y cambios en esta revisión

El modelo relacional usa SQLite para usuarios, perfiles, habilidades, proyectos, oportunidades, habilidades requeridas y postulaciones. Incluye restricciones de unicidad, relaciones y reglas de borrado descritas en [MODELO_DATOS.md](MODELO_DATOS.md). La base local data/jobstart.sqlite se excluye de Git.

En esta revisión se agregaron capturas de recorrido, una plantilla de entrega y un comando reproducible para capturar las pantallas. No se modificó el comportamiento de la aplicación.

## 6. Evidencia de pruebas

La matriz T-01 a T-16 está en [PRUEBAS.md](PRUEBAS.md). La salida actual está en [pruebas-16-2026-11-19.txt](evidencias/pruebas-16-2026-11-19.txt). Las acciones browser verificadas y sus límites están en [pruebas-manuales-finales-2026-11-19.md](evidencias/pruebas-manuales-finales-2026-11-19.md).

| ID | Acción | Resultado esperado | Resultado | Evidencia |
| --- | --- | --- | --- | --- |
| T-01 | Abrir el catálogo público. | Se muestran oportunidades abiertas de la semilla. | Aprobada | [Catálogo](evidencias/01-catalogo.png) · [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-02 | Registrar una cuenta y guardar el perfil. | El perfil conserva los cambios al volver a consultarlo. | Aprobada | [Vista de perfil](evidencias/04-perfil.png) · [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-03 | Crear, editar y eliminar un proyecto propio. | El proyecto refleja los cambios y desaparece al eliminarlo. | Aprobada | [Vista de proyectos](evidencias/04-perfil.png) · [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-04 | Intentar publicar una oportunidad con una cuenta de estudiante. | La operación se rechaza con permiso denegado. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt); prueba automatizada de API |
| T-05 | Postular dos veces a la misma oportunidad. | La primera queda pendiente y la segunda se rechaza. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt); prueba automatizada y captura de interfaz |
| T-06 | Postular a una oportunidad vencida. | La operación se rechaza y no crea una fila. | Aprobada en API | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-07 | Crear y editar una oportunidad como su publicador. | Los cambios quedan guardados. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt); prueba automatizada de API |
| T-08 | Editar una oportunidad de otra persona. | La operación se rechaza con permiso denegado. | Aprobada en API | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-09 | Cambiar una postulación pendiente a aceptada. | El estado actualizado se conserva en SQLite. | Aprobada en API y browser | [panel](evidencias/15-panel-estados-resueltos.png) · [estados](evidencias/16-seguimiento-tres-estados.png) · [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-10 | Crear una convocatoria con una fecha imposible. | La fecha se rechaza con un mensaje de validación. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-11 | Enviar un cambio sin token CSRF. | El servidor rechaza la petición. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-12 | Borrar los datos del perfil propio. | Se eliminan el perfil, las habilidades y los proyectos; la cuenta permanece. | Aprobada | [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-13 | Manipular el ID de destino en la edición de perfil desde una segunda sesión. | El perfil ajeno permanece intacto; la sesión edita solo el propio. | Aprobada en API | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) |
| T-14 | El publicador rechaza una postulación pendiente. | El estudiante consulta el estado rechazado. | Aprobada en API y flujo browser. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) · [Panel](evidencias/15-panel-estados-resueltos.png) · [seguimiento](evidencias/16-seguimiento-tres-estados.png) |
| T-15 | Guardar una URL de perfil con esquema javascript:. | El servidor la rechaza con HTTP 400 y mensaje de validación. | Aprobada en API y browser. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) · [captura](evidencias/17-url-invalida-rechazada.png) |
| T-16 | Administrador edita convocatoria de otro publicador. | El cambio se guarda con rol administrador. | Aprobada en API. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) |

### Capturas del recorrido

#### Catálogo

![Catálogo de oportunidades](evidencias/01-catalogo.png)

#### Búsqueda por JavaScript

![Catálogo filtrado por JavaScript](evidencias/02-busqueda.png)

#### Detalle de oportunidad

![Detalle de una oportunidad](evidencias/03-detalle.png)

#### Perfil de estudiante

![Perfil del estudiante de demostración](evidencias/04-perfil.png)

## 7. GitHub: commits, PR, issues y release

- Commit base: [5160bb1](https://github.com/Amsket/JobStart/commit/5160bb1).
- Automatización: [48e3733](https://github.com/Amsket/JobStart/commit/48e3733). Capturas: [1e7c093](https://github.com/Amsket/JobStart/commit/1e7c093).
- Documento de entrega: [f93828f](https://github.com/Amsket/JobStart/commit/f93828f).
- PR hacia develop: [#1](https://github.com/Amsket/JobStart/pull/1) (integrado); [#14](https://github.com/Amsket/JobStart/pull/14) agrega cobertura automatizada; [#15](https://github.com/Amsket/JobStart/pull/15) organiza evidencia final. No se atribuye aprobación humana.
- Issues HU: [#2](https://github.com/Amsket/JobStart/issues/2), [#3](https://github.com/Amsket/JobStart/issues/3), [#4](https://github.com/Amsket/JobStart/issues/4), [#5](https://github.com/Amsket/JobStart/issues/5), [#6](https://github.com/Amsket/JobStart/issues/6), [#8](https://github.com/Amsket/JobStart/issues/8), [#9](https://github.com/Amsket/JobStart/issues/9), [#11](https://github.com/Amsket/JobStart/issues/11), [#12](https://github.com/Amsket/JobStart/issues/12).
- [Release v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) publicado después de verificaciones técnicas; no implica evaluación docente ni aprobación del stack por el instructor.

## 8. Problemas conocidos, pendientes y riesgos

- El repositorio privado está publicado en GitHub; master es la rama predeterminada y master, develop y las ramas feature usadas están publicadas.
- PR #1, #14 y #15 están integrados en develop; PR #16 publicó v1.0.0 en master y PR #17 sincronizó el release de regreso a develop. Las autoevaluaciones asistidas no son aprobación humana independiente.
- Proyecto individual (un responsable); nombre y matrícula sin proporcionar (—). La contribución verificable se enlaza al historial de GitHub.
- La salida automatizada actual cubre T-01 a T-16. Las capturas documentan recorridos browser y no sustituyen las pruebas de API.
- La implementación usa JavaScript de navegador, Node.js HTTP integrado y SQLite; la guía solo enumera PHP + SQLite, JavaScript + Firebase o PHP + SQLite + API externa. No usa Express, pero el stack Node.js + SQLite no está entre las opciones indicadas.
- Node.js puede mostrar un aviso ExperimentalWarning para node:sqlite. Las sesiones son en memoria y se pierden al reiniciar el servidor.
- Antes de publicar en Internet hacen falta HTTPS, almacenamiento de sesiones compartido, recuperación de contraseña y una política de privacidad.

## 9. Participación por integrante

| Integrante | Actividades realizadas | Evidencia/commits |
| --- | --- | --- |
| — (responsable único; matrícula —) | Trabajo individual verificable en el historial disponible; no se atribuye retrospectivamente autoría de commits sin datos de autor confirmados. | [Commit base](https://github.com/Amsket/JobStart/commit/5160bb1) · [PR #1](https://github.com/Amsket/JobStart/pull/1) · [PR #14](https://github.com/Amsket/JobStart/pull/14) · [PR #15](https://github.com/Amsket/JobStart/pull/15) · [PR #16](https://github.com/Amsket/JobStart/pull/16) |

## 10. Guion de demostración

Seguir el [Guion de demostración](GUIA_DEMO.md), con una duración sugerida de 8 a 10 minutos. Incluye el catálogo, una búsqueda por JavaScript, el perfil estudiantil, postulaciones, el panel de publicación y las validaciones.
