# Entrega de revisión 2

**Proyecto:** JobStart  
**Equipo e integrantes:** Proyecto individual (1 integrante); nombre y matrícula: —  
**Revisión/fecha:** Semana 2 – 26 nov 2026 (material preparado antes de la fecha; revisión no realizada)  
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)  
**Rama de integración:** develop  
**URL de demostración:** No disponible; aplicación local en http://127.0.0.1:3000

## 1. Objetivo de esta entrega

Preparar la revisión de persistencia, operaciones de escritura/lectura, permisos, estados de postulaciones y validaciones. Este documento se preparó por anticipado. No afirma que la revisión del 26 de noviembre ya se haya realizado.

## 2. Funcionalidades implementadas

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil, habilidades y enlaces del estudiante. | Responsable único | — (perfil en commit base; evidencia en feature) | [PR #1](https://github.com/Amsket/JobStart/pull/1) (test T-13 y evidencia; funcionalidad en commit base) | Implementado localmente; el control por sesión está probado en T-13 |
| HU-04 [#9](https://github.com/Amsket/JobStart/issues/9) | CRUD de proyectos propios con URL de repositorio/evidencia. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; prueba automatizada |
| HU-05 [#11](https://github.com/Amsket/JobStart/issues/11) | Envío de interés a una oportunidad vigente. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; prueba manual M-02 documentada |
| HU-06 [#5](https://github.com/Amsket/JobStart/issues/5) | Consulta de postulaciones y sus estados. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; aceptación automatizada |
| HU-07 [#4](https://github.com/Amsket/JobStart/issues/4) | CRUD de oportunidades para publicadores. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; autorización parcial probada |
| HU-08 [#6](https://github.com/Amsket/JobStart/issues/6) | Cierre y resolución de postulaciones. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; rechazo debe añadirse a pruebas |
| HU-09 [#12](https://github.com/Amsket/JobStart/issues/12) | Administración de oportunidades. | Responsable único | Incluido en el commit base local | — (sin PR histórico) | Implementado; falta caso automatizado explícito |

## 3. Instrucciones para ejecutar

Desde la carpeta JobStart, con Node.js 22.5 o posterior y npm 10 o posterior:

1. Ejecutar npm install.
2. Ejecutar npm run css.
3. Ejecutar npm start.
4. Abrir http://127.0.0.1:3000.

El esquema se instala en SQLite al primer inicio. La base persistente queda en data/jobstart.sqlite; no la elimines al probar persistencia tras reiniciar.

## 4. Modelo de datos y cambios en esta revisión

SQLite almacena usuarios, perfiles, habilidades, proyectos, oportunidades, habilidades requeridas y postulaciones. Las claves foráneas y la unicidad de oportunidad/estudiante están en [MODELO_DATOS.md](MODELO_DATOS.md) y [schema.sql](../database/schema.sql). No se modificó el esquema en esta revisión.

## 5. Matriz de pruebas

Resultados automatizados actuales: T-01 a T-13 aprobadas en local. La matriz está en [PRUEBAS.md](PRUEBAS.md); evidencia visual del recorrido está en [evidencias](evidencias/). Se registraron seis comprobaciones manuales parciales (M-01 a M-06); aún faltan aceptación/rechazo de publicador y validación visual de URL.

| ID | Acción | Resultado esperado | Resultado actual | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| R2-T01 | Enviar una postulación, detener y reiniciar el servidor con la misma ruta SQLite, iniciar sesión y consultarla. | La postulación y estado persisten. | La postulación y mensaje pendiente reaparecieron tras el reinicio. Perfil semilla también cargó tras reinicio; no se editó el perfil en esta prueba. | [Registro manual](evidencias/pruebas-manuales-2026-11-19.md), [captura](evidencias/07-postulacion-pendiente-persistida.png) | Verificada para postulación |
| R2-T02 | Crear y editar un proyecto propio. | Los cambios se conservan y el proyecto se puede consultar. | Aprobada en API. | [T-03](evidencias/pruebas-2026-11-19.txt) | Verificada en API |
| R2-T03 | Publicador crea/edita oportunidad propia. | Se conserva el cambio. | Aprobada en API. | [T-07](evidencias/pruebas-2026-11-19.txt) | Verificada en API |
| R2-T04 | Publicador modifica oportunidad ajena. | Se rechaza por permiso. | Aprobada en API. | [T-08](evidencias/pruebas-2026-11-19.txt) | Verificada en API |
| R2-T05 | Estudiante intenta publicar oportunidad. | Se rechaza por rol. | Aprobada en API. | [T-04](evidencias/pruebas-2026-11-19.txt) | Verificada en API |
| R2-T06 | Usuario intenta cambiar el perfil de otra cuenta. | La sesión solo modifica su propio perfil. | Aprobada en T-13; el API deriva el dueño de la sesión y no acepta ID objetivo. | [Salida T-13](evidencias/pruebas-13-2026-11-19.txt) | Verificada en API |
| R2-T07 | Enviar postulación repetida y a oportunidad vencida. | Rechazar ambos casos sin duplicar filas. | Aprobadas en API. | [T-05 y T-06](evidencias/pruebas-2026-11-19.txt) | Verificada en API |
| R2-T08 | Transitar una postulación por pendiente, aceptada y rechazada. | Mostrar y persistir los tres estados. | Pendiente observada en browser tras reinicio; aceptada probada en API; rechazada no verificada. | [Registro manual](evidencias/pruebas-manuales-2026-11-19.md), [T-09](evidencias/pruebas-13-2026-11-19.txt) | Parcial |
| R2-T09 | Guardar enlaces inválidos y fechas imposibles. | Mostrar validación y no persistir entradas incorrectas. | Fecha imposible cubierta por T-10; los casos de URL requieren prueba específica. | [T-10](evidencias/pruebas-2026-11-19.txt) | Parcial |

## 6. GitHub: commits, Issues, PR y release

- Repositorio: [Amsket/JobStart](https://github.com/Amsket/JobStart).
- Issues de historias: [HU-01](https://github.com/Amsket/JobStart/issues/3), [HU-02](https://github.com/Amsket/JobStart/issues/8), [HU-03](https://github.com/Amsket/JobStart/issues/2), [HU-04](https://github.com/Amsket/JobStart/issues/9), [HU-05](https://github.com/Amsket/JobStart/issues/11), [HU-06](https://github.com/Amsket/JobStart/issues/5), [HU-07](https://github.com/Amsket/JobStart/issues/4), [HU-08](https://github.com/Amsket/JobStart/issues/6), [HU-09](https://github.com/Amsket/JobStart/issues/12).
- PR de evidencias [#1](https://github.com/Amsket/JobStart/pull/1): consultar estado y resultado de revisión en GitHub.
- Issues de revisiones: [Review 2](https://github.com/Amsket/JobStart/issues/7), [entrega final](https://github.com/Amsket/JobStart/issues/10).
- Commits, PR adicionales y release: pendientes; no se atribuyen contribuciones retroactivas.

## 7. Problemas conocidos, pendientes y riesgos

- El curso permite PHP + SQLite, JavaScript + Firebase o PHP + SQLite + API externa. Esta implementación usa JavaScript de navegador, Node.js con servidor HTTP propio y SQLite. No usa PHP ni Firebase y, aunque no usa Express ni otro framework, la opción Node.js + SQLite no coincide literalmente con los stacks permitidos. Esto puede afectar la evaluación de cumplimiento tecnológico. Requiere decisión docente antes de una migración importante.
- Hay registro manual de restart persistence, duplicate UI state y empty catalog state. Falta prueba manual de rechazo de postulaciones y validación de URL.
- El suite actual cubre vencimiento, duplicado, acceso de publicador, CSRF y propiedad entre dos estudiantes (T-13). Faltan escenarios específicos de URL inválida y rol administrador.
- Proyecto individual: no existe otro integrante para hacer revisión. Se publica revisión técnica asistida por IA y el estado del PR se verifica en GitHub.
- No se inventan responsables ni integrantes; quedan pendientes.

## 8. Participación por integrante

| Integrante | Actividades realizadas | Evidencia |
| --- | --- | --- |
| — (responsable único; matrícula sin proporcionar) | Desarrollo base y evidencia de pruebas documentada | [Commit base](https://github.com/Amsket/JobStart/commit/5160bb1) · [PR #1](https://github.com/Amsket/JobStart/pull/1) |

## 9. Guion de demostración

Usa el [guion de demostración](GUIA_DEMO.md) como base. Para esta revisión, mostrar guardar/recargar el perfil, CRUD de proyecto y oportunidad, rechazo de permisos, envío de postulación y estados. Registrar la ejecución manual solo después de realizarla.
