# Entrega de revisión 1

**Proyecto:** JobStart<br>
**Equipo e integrantes:** Proyecto individual, 1 integrante; nombre y matrícula: —<br>
**Revisión/fecha:** Semana 1 – 19 nov 2026 (evaluación realizada; resultado informado: 0/25)<br>
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)<br>
**Rama de integración de esa entrega:** `develop`<br>
**Demostración:** No se publicó una URL pública.

> Este documento conserva el estado de la primera entrega y las notas de migración disponibles al prepararlo el 19 de noviembre de 2026. Para el estado Firebase actualizado, consulta [Entrega de revisión 2](ENTREGA_REVISION_2.md) y [PRUEBAS](PRUEBAS.md).

## 1. Proyecto, equipo, fecha y repositorio

JobStart es un proyecto individual. El resultado de la primera evaluación fue 0/25; se informó que el uso de Node.js causó el incumplimiento tecnológico. El documento original de la rúbrica no está disponible en el repositorio ni en la ruta de Descargas revisada, así que falta verificar el criterio exacto con el instructor.

## 2. Objetivo de esta entrega

La primera entrega presentó el MVP de catálogo, perfiles, proyectos y postulaciones. El resultado no acreditó la evaluación. La rama actual `feature/firebase-migration` reemplaza la arquitectura Node.js/SQLite por el stack Firebase indicado, pero todavía no se ha ejecutado con un proyecto Firebase real.

## 3. Funcionalidades implementadas

La tabla distingue las funciones que tenía la versión evaluada de la migración que ahora está en curso. Los PR posteriores no se presentan como si hubieran desarrollado funcionalidades preexistentes.

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-01 [#3](https://github.com/Amsket/JobStart/issues/3) | Catálogo de oportunidades con fecha de cierre. | — | Código en versión inicial; migrado en `feature/firebase-migration` | PR #1 documentó evidencia, no implementó esta función | Histórica en v1.0.0; Firebase pendiente de prueba |
| HU-02 [#8](https://github.com/Amsket/JobStart/issues/8) | Búsqueda por texto/habilidad y filtros. | — | Código en versión inicial; migrado en `feature/firebase-migration` | Sin PR histórico de implementación | Código migrado; consulta pendiente de validar |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil con biografía, habilidades y enlaces. | — | Código en versión inicial; migrado en `feature/firebase-migration` | PR #1 añadió prueba/evidencia | Código migrado; Firebase pendiente |
| HU-04 [#9](https://github.com/Amsket/JobStart/issues/9) | Proyectos con enlaces y evidencia. | — | Código en versión inicial; migrado en `feature/firebase-migration` | Sin PR histórico de implementación | Código migrado; Firebase pendiente |
| HU-05 [#11](https://github.com/Amsket/JobStart/issues/11) | Envío de interés y prevención de duplicados. | — | Código en versión inicial; migrado en `feature/firebase-migration` | Sin PR histórico de implementación | Regla y lote escritos; prueba pendiente |
| HU-06 [#5](https://github.com/Amsket/JobStart/issues/5) | Seguimiento de estados. | — | Código en versión inicial; migrado en `feature/firebase-migration` | PR #15 reunió evidencia posterior | Firebase pendiente |
| HU-07 [#4](https://github.com/Amsket/JobStart/issues/4) | Gestión de oportunidades del publicador. | — | Código en versión inicial; migrado en `feature/firebase-migration` | Sin PR histórico de implementación | Código migrado; Firebase pendiente |
| HU-08 [#6](https://github.com/Amsket/JobStart/issues/6) | Cierre y resolución de postulaciones. | — | Código en versión inicial; migrado en `feature/firebase-migration` | PR #14 añadió cobertura posterior | Firebase pendiente |
| HU-09 [#12](https://github.com/Amsket/JobStart/issues/12) | Gestión administrativa. | — | Código en versión inicial; migrado en `feature/firebase-migration` | PR #14 añadió cobertura posterior | Reglas escritas; permisos Firebase pendientes |

## 4. Instrucciones para ejecutar

Para la versión migrada:

1. Sigue los pasos de [FIREBASE_SETUP.md](FIREBASE_SETUP.md) para crear/configurar Authentication y Firestore.
2. Copia la configuración pública de Web App a `public/assets/firebase-config.js`.
3. Publica las reglas y crea los índices desde Firebase Console.
4. Desde la raíz ejecuta `python3 -m http.server 8000 --bind 127.0.0.1 --directory public`.
5. Abre `http://127.0.0.1:8000`.

No hacen falta Node.js, npm ni compilación. La rama todavía no se ha probado con Firebase.

## 5. Modelo de datos y cambios en esta revisión

El modelo propuesto para la migración está en [MODELO_DATOS.md](MODELO_DATOS.md). Firestore usa Authentication UID, colecciones de usuarios, perfiles, proyectos y oportunidades, y postulaciones bajo la oportunidad. El modelo todavía no está publicado en un proyecto real. Los archivos SQLite locales de la versión anterior se archivaron intactos fuera del repositorio; su contenido no se consultó ni migró.

## 6. Evidencia de pruebas

La evaluación original y sus pruebas corresponden a la arquitectura anterior. Sus salidas y capturas se preservan como historial. La matriz Firebase actual está en [PRUEBAS.md](PRUEBAS.md); todas sus pruebas siguen pendientes de configuración.

| ID | Acción | Resultado esperado | Resultado actual | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| H-01 | Abrir catálogo y detalle. | Ver oportunidades y fecha de cierre. | Capturado en la versión anterior. | [Catálogo](evidencias/01-catalogo.png), [detalle](evidencias/03-detalle.png) | Histórico v1.0.0 |
| H-02 | Buscar por JavaScript. | Resultados coincidentes. | Capturado en la versión anterior. | [Búsqueda](evidencias/02-busqueda.png) | Histórico v1.0.0 |
| H-03 | Abrir perfil de estudiante. | Ver biografía, habilidades y proyectos. | Capturado en la versión anterior. | [Perfil](evidencias/04-perfil.png) | Histórico v1.0.0 |
| F-01 | Registrar en Authentication y leer/escribir Firestore. | Registro y persistencia reales. | No ejecutada. | [Matriz Firebase](PRUEBAS.md) | Pendiente |
| F-10 | Intentar modificar una oportunidad ajena. | La regla bloquea la escritura directa. | No ejecutada. | [Matriz Firebase](PRUEBAS.md) | Pendiente |
| F-13 | Intentar postular a oportunidad vencida. | La regla compara contra `request.time` y rechaza. | No ejecutada. | [Matriz Firebase](PRUEBAS.md) | Pendiente |

### Capturas históricas del recorrido v1.0.0

![Catálogo anterior a la migración](evidencias/01-catalogo.png)

![Búsqueda anterior a la migración](evidencias/02-busqueda.png)

![Detalle anterior a la migración](evidencias/03-detalle.png)

![Perfil anterior a la migración](evidencias/04-perfil.png)

## 7. GitHub: commits, PR, issues y release

- Repositorio: [Amsket/JobStart](https://github.com/Amsket/JobStart).
- Commit base histórico: [5160bb1](https://github.com/Amsket/JobStart/commit/5160bb1).
- PR histórico de evidencia: [#1](https://github.com/Amsket/JobStart/pull/1), integrado en `develop`.
- PRs posteriores de pruebas/evidencia: [#14](https://github.com/Amsket/JobStart/pull/14) y [#15](https://github.com/Amsket/JobStart/pull/15), integrados en `develop`.
- Release histórico [v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0), basado en Node.js/SQLite.
- Las Issues HU están enlazadas en la sección 3. La rama `feature/firebase-migration` aún no tiene commit ni PR publicado.

## 8. Problemas conocidos, pendientes y riesgos

- La primera evaluación recibió 0/25; el motivo informado fue Node.js.
- La rúbrica PDF original no está disponible; hay que confirmar el criterio oficial con el instructor.
- Firebase aún no está configurado. Las reglas e índices escritos no se han publicado ni probado.
- Las capturas y resultados anteriores no son evidencia de esta migración.
- El tag `v1.0.0` permanece en la versión anterior. La migración no se integró ni liberó.

## 9. Participación por integrante

| Integrante | Participación | Evidencia |
| --- | --- | --- |
| — (proyecto individual; matrícula —) | La migración se preparó con asistencia de IA. No se atribuyen contribuciones individuales a commits anteriores sin evidencia de autoría. | [Historial de `develop`](https://github.com/Amsket/JobStart/commits/develop); PR históricos listados arriba. |

## 10. Guion de demostración

El [guion](GUIA_DEMO.md) propone un recorrido de 8 a 10 minutos. Presenta como verificado solo lo que tenga un resultado real y evidencia en la matriz actual.
