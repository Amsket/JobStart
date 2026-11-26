# Registro histórico del release v1.0.0

Este documento registra el release publicado el 19 de noviembre de 2026. No describe la migración Firebase de `feature/firebase-migration` y no se modificó el tag.

**Proyecto:** JobStart<br>
**Equipo:** Individual; nombre y matrícula: —<br>
**Rama fuente:** `release/1.0.0`, creada desde `develop`<br>
**Commit destino del tag:** `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`<br>
**Tag y release:** [v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0)

## Integración

- PR de release [#16](https://github.com/Amsket/JobStart/pull/16) integrado en `master`.
- PR de sincronización [#17](https://github.com/Amsket/JobStart/pull/17) integrado en `develop`.
- El tag anotado `v1.0.0` sigue apuntando al commit `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`.

## Arquitectura publicada

El código de ese release usaba JavaScript en navegador, un servidor HTTP integrado de Node.js, SQLite y CSS generado con Tailwind. No usaba PHP, Firebase ni Express. Esa arquitectura recibió 0/25 en la primera evaluación; se informó que el uso de Node.js fue el motivo. El release técnico no acredita cumplimiento académico.

## Evidencia histórica

En la preparación del release se informó que `npm ci`, `npm run css` y `npm test` se ejecutaron; la salida de pruebas del 19 de noviembre registra 16 aprobadas y 0 fallidas. También se registró persistencia de SQLite tras reiniciar y las pruebas de interfaz descritas en [`pruebas-manuales-finales-2026-11-19.md`](evidencias/pruebas-manuales-finales-2026-11-19.md). Estas evidencias son únicamente de la versión publicada anterior.

## Estado actual — 26 de noviembre de 2026

La implementación Firebase seleccionada para la entrega se prepara en tres ramas `feature/*` con destino `develop` y Issues #22, #24 y #23. La matriz vigente informa 20 casos aprobados, 2 parciales y 1 no verificado; véase [el plan y estado GitHub](FLUJO_GITHUB.md). `master` y el tag existente `v1.0.0` siguen sin cambios.

La guía del curso pide un release final en `master`, pero `v1.0.0` ya identifica este runtime Node.js/SQLite. No se debe mover ni reemplazar ese tag hasta recibir una instrucción del profesor sobre la versión Firebase. Este documento conserva el registro histórico y no afirma que Firebase esté publicada ni integrada.
