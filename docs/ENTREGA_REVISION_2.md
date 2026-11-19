# Entrega de revisión 2

**Proyecto:** JobStart  
**Equipo e integrantes:** Proyecto individual (1 integrante); nombre y matrícula: —  
**Revisión/fecha:** Semana 2 – 26 nov 2026 (material preparado antes de la fecha; revisión no realizada)  
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)  
**Rama de integración:** develop  
**URL de demostración:** No disponible; aplicación local en http://127.0.0.1:3000

## 1. Proyecto, equipo, fecha y repositorio

Proyecto individual de una persona. Nombre y matrícula: —. Revisión de semana 2: 26 nov 2026, fecha futura respecto de esta preparación. Repositorio privado: [Amsket/JobStart](https://github.com/Amsket/JobStart). Rama de integración: `develop`. Demo pública: no disponible; ejecución local.

## 2. Objetivo de esta entrega

Preparar la revisión de persistencia, operaciones de escritura/lectura, permisos, estados de postulaciones y validaciones. Este documento se preparó por anticipado. No afirma que la revisión del 26 de noviembre ya se haya realizado.

## 3. Funcionalidades implementadas

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil, habilidades y enlaces del estudiante. | — (responsable único) | — (perfil en commit base; evidencia en feature) | [PR #1](https://github.com/Amsket/JobStart/pull/1) (evidencia; funcionalidad en commit base) | Implementado; el control por sesión está probado en T-13 |
| HU-04 [#9](https://github.com/Amsket/JobStart/issues/9) | CRUD de proyectos propios con URL de repositorio/evidencia. | — (responsable único) | Incluido en el commit base | — (sin PR histórico) | Implementado; prueba automatizada y browser |
| HU-05 [#11](https://github.com/Amsket/JobStart/issues/11) | Envío de interés a una oportunidad vigente. | — (responsable único) | Incluido en el commit base | — (sin PR histórico) | Implementado; flujo browser documentado |
| HU-06 [#5](https://github.com/Amsket/JobStart/issues/5) | Consulta de postulaciones y sus estados. | — (responsable único) | feature/evidencias-finales | [PR #15](https://github.com/Amsket/JobStart/pull/15) (capturas; funcionalidad en commit base) | Implementado; estados visibles en browser |
| HU-07 [#4](https://github.com/Amsket/JobStart/issues/4) | CRUD de oportunidades para publicadores. | — (responsable único) | Incluido en el commit base | — (sin PR histórico) | Implementado; autorización cubierta por pruebas |
| HU-08 [#6](https://github.com/Amsket/JobStart/issues/6) | Cierre y resolución de postulaciones. | — (responsable único) | Incluido en el commit base local | [PR #14](https://github.com/Amsket/JobStart/pull/14) (cobertura de rechazo) | Implementado; rechazo cubierto en T-14 y en browser |
| HU-09 [#12](https://github.com/Amsket/JobStart/issues/12) | Administración de oportunidades. | — (responsable único) | Incluido en el commit base local | [PR #14](https://github.com/Amsket/JobStart/pull/14) (cobertura admin) | Implementado; permiso cubierto en T-16 |

## 4. Instrucciones para ejecutar

Desde la carpeta JobStart, con Node.js 22.5 o posterior y npm 10 o posterior:

1. Ejecutar npm install.
2. Ejecutar npm run css.
3. Ejecutar npm start.
4. Abrir http://127.0.0.1:3000.

El esquema se instala en SQLite al primer inicio. La base persistente queda en data/jobstart.sqlite; no la elimines al probar persistencia tras reiniciar.

## 5. Modelo de datos y cambios en esta revisión

SQLite almacena usuarios, perfiles, habilidades, proyectos, oportunidades, habilidades requeridas y postulaciones. Las claves foráneas y la unicidad de oportunidad/estudiante están en [MODELO_DATOS.md](MODELO_DATOS.md) y [schema.sql](../database/schema.sql). No se modificó el esquema en esta revisión.

## 6. Matriz de pruebas

Resultados automatizados actuales: T-01 a T-16 aprobadas. La matriz está en [PRUEBAS.md](PRUEBAS.md); resultados browser y límites están en [pruebas manuales](evidencias/pruebas-manuales-finales-2026-11-19.md).

| ID | Acción | Resultado esperado | Resultado actual | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| R2-T01 | Editar perfil/proyecto y enviar postulación; detener y reiniciar el servidor con la misma ruta SQLite. | Los cambios y la postulación persisten. | Perfil, proyecto y postulación se conservaron tras restart real en la misma base aislada. | [Registro manual](evidencias/pruebas-manuales-finales-2026-11-19.md), [antes](evidencias/10-perfil-proyecto-antes-reinicio.png), [después](evidencias/13-perfil-proyecto-despues-reinicio.png), [postulación](evidencias/07-postulacion-pendiente-persistida.png) | Verificada |
| R2-T02 | Crear y editar un proyecto propio. | Los cambios se conservan y el proyecto se puede consultar. | Aprobada en API y en flujo browser. | [T-03](evidencias/pruebas-16-2026-11-19.txt), [proyecto](evidencias/10-perfil-proyecto-antes-reinicio.png) | Verificada |
| R2-T03 | Publicador crea/edita oportunidad propia. | Se conserva el cambio. | Aprobada en API. | [T-07](evidencias/pruebas-16-2026-11-19.txt) | Verificada en API |
| R2-T04 | Publicador modifica oportunidad ajena. | Se rechaza por permiso. | Aprobada en API. | [T-08](evidencias/pruebas-16-2026-11-19.txt) | Verificada en API |
| R2-T05 | Estudiante intenta publicar oportunidad. | Se rechaza por rol. | Aprobada en API. | [T-04](evidencias/pruebas-16-2026-11-19.txt) | Verificada en API |
| R2-T06 | Usuario intenta cambiar el perfil de otra cuenta. | La sesión solo modifica su propio perfil. | Aprobada en T-13; el API deriva el dueño de la sesión y no acepta ID objetivo. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) | Verificada en API |
| R2-T07 | Enviar postulación repetida y a oportunidad vencida. | Rechazar ambos casos sin duplicar filas. | Aprobadas en API; duplicado también se observó en la interfaz. | [T-05 y T-06](evidencias/pruebas-16-2026-11-19.txt), [duplicado](evidencias/06-postulacion-duplicada.png) | Verificada |
| R2-T08 | Transitar una postulación por pendiente, aceptada y rechazada. | Mostrar y persistir los tres estados. | Los tres estados se mostraron simultáneamente; el publicador aceptó y rechazó desde la interfaz. | [Registro manual](evidencias/pruebas-manuales-finales-2026-11-19.md), [tres estados](evidencias/16-seguimiento-tres-estados.png), [panel](evidencias/15-panel-estados-resueltos.png), [T-14](evidencias/pruebas-16-2026-11-19.txt) | Verificada |
| R2-T09 | Guardar enlaces inválidos y fechas imposibles. | Mostrar validación y no persistir entradas incorrectas. | Perfil rechazó esquema no permitido; campo de repositorio rechazó URL mal formada en browser; T-15 verifica HTTP 400; T-10 cubre fecha imposible. | [URL perfil](evidencias/17-url-invalida-rechazada.png), [URL repositorio](evidencias/20-repositorio-invalido-rechazado.png), [T-10/T-15](evidencias/pruebas-16-2026-11-19.txt) | Verificada |

## 7. GitHub: commits, Issues, PR y release

- Repositorio: [Amsket/JobStart](https://github.com/Amsket/JobStart).
- PR #1 y PR #14 están integrados en develop. La cobertura de pruebas adicional está en [PR #14](https://github.com/Amsket/JobStart/pull/14); su autoevaluación asistida no representa revisión humana independiente.
- Issues de historias: [HU-01](https://github.com/Amsket/JobStart/issues/3), [HU-02](https://github.com/Amsket/JobStart/issues/8), [HU-03](https://github.com/Amsket/JobStart/issues/2), [HU-04](https://github.com/Amsket/JobStart/issues/9), [HU-05](https://github.com/Amsket/JobStart/issues/11), [HU-06](https://github.com/Amsket/JobStart/issues/5), [HU-07](https://github.com/Amsket/JobStart/issues/4), [HU-08](https://github.com/Amsket/JobStart/issues/6), [HU-09](https://github.com/Amsket/JobStart/issues/12).
- PR #1 y PR #14 están integrados en develop. [PR #14](https://github.com/Amsket/JobStart/pull/14) añade cobertura automatizada; no se registra aprobación humana.
- Issues de revisiones: [Review 2](https://github.com/Amsket/JobStart/issues/7), [entrega final](https://github.com/Amsket/JobStart/issues/10).
- PR #15 documenta estas capturas y la matriz actualizada; PR #16 integró el paquete técnico v1.0.0 en master y el tag está publicado. La compatibilidad académica del stack sigue pendiente de decisión docente.

## 8. Problemas conocidos, pendientes y riesgos

- El curso permite PHP + SQLite, JavaScript + Firebase o PHP + SQLite + API externa. Esta implementación usa JavaScript de navegador, Node.js con servidor HTTP propio y SQLite. No usa PHP ni Firebase y, aunque no usa Express ni otro framework, la opción Node.js + SQLite no coincide literalmente con los stacks permitidos. Esto puede afectar la evaluación de cumplimiento tecnológico. Requiere decisión docente antes de una migración importante.
- Se verificó persistencia tras reinicio para perfil, proyecto y postulación; también aceptación/rechazo, duplicado y estados vacíos. En Chrome emulado a 390×844 se abrió Mi perfil desde la navegación móvil.
- El suite cubre vencimiento, duplicado, acceso de publicador, CSRF, aislamiento entre estudiantes, URL con esquema no permitido, rechazo y permiso admin (T-06, T-08, T-13 a T-16).
- Proyecto individual: no existe otro integrante para hacer revisión de pares. La autoevaluación asistida se identifica como tal, no como aprobación humana.
- Evaluación de semana 2 pendiente hasta el 26 nov 2026; estos materiales se prepararon el 19 nov.

## 9. Participación por integrante

| Integrante | Actividades realizadas | Evidencia |
| --- | --- | --- |
| — (responsable único; matrícula —) | Trabajo individual verificable en el historial; no se infieren aportaciones anteriores a los commits disponibles. | [Commit base](https://github.com/Amsket/JobStart/commit/5160bb1) · [PR #1](https://github.com/Amsket/JobStart/pull/1) · [PR #14](https://github.com/Amsket/JobStart/pull/14) · [PR #15](https://github.com/Amsket/JobStart/pull/15) · [PR #16](https://github.com/Amsket/JobStart/pull/16) |

## 10. Guion de demostración

Usa el [guion de demostración](GUIA_DEMO.md) como base. Para esta revisión, mostrar guardar/recargar el perfil, CRUD de proyecto y oportunidad, rechazo de permisos, envío de postulación y estados. Registrar la ejecución manual solo después de realizarla.
