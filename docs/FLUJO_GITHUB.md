# Flujo de GitHub y plan de integración

## Estado

Repositorio: [Amsket/JobStart](https://github.com/Amsket/JobStart). Rama base: `develop` en `f82da5efa95020dc79a91759ed4d1dfdcfc1321b`. Se conserva `master` y el tag `v1.0.0` sin moverlo. La implementación Firebase aún no está integrada en `develop`.

El cambio ya está publicado en tres PRs genuinos, cada uno desde una rama `feature/*` hacia `develop`. Los PRs están abiertos y aún no integrados. No hay revisión ni aprobación humana registrada. Los resultados de QA se describen con sus límites: la matriz vigente tiene 20 aprobados, 2 parciales y 1 no verificado; F-01 es parcial y F-02 no verificado.

## PR 1 — Runtime Firebase

- Issue: [#22 Migrar runtime de JobStart a Firebase](https://github.com/Amsket/JobStart/issues/22).
- PR: [#27](https://github.com/Amsket/JobStart/pull/27), commit `90c2142bbada72ec9e1c7b9511e43dc2101b0d0f`.
- Rama: `feature/firebase-runtime` → `develop`.
- Archivos: `public/` y configuración Firebase; `README.md`, `.gitignore`, `docs/FIREBASE_SETUP.md`; retiro de `server.js`, Node/package manifests, SQLite/schema/seed, pruebas y scripts Node, y CSS Tailwind compilado.
- Descripción: migrar la app a HTML5, módulos JavaScript nativos, Firebase Authentication/Firestore y CDN oficial; mantener Tailwind Browser CDN y Google Fonts requeridos por la guía. Python sirve archivos estáticos localmente. Se elimina el runtime Node/SQLite activo sin reescribir la historia Git.
- Evidencia: Chrome cargó el catálogo a 390×844; tras el ajuste CSP, Console mostró cero mensajes. El inicio de sesión de las dos cuentas elevadas creadas en esta ronda no está probado. F-01/F-02 conservan sus estados parciales.
- Revisión: sin revisión humana registrada; requiere revisión de CSP, configuración pública, flujos Auth y despliegue de Rules.

## PR 2 — Reglas e índices Firestore

- Issue: [#24 Revisar Firestore Rules e índices](https://github.com/Amsket/JobStart/issues/24).
- PR: [#26](https://github.com/Amsket/JobStart/pull/26), commit `1a99084ef9b42f7ad5af80c43de635881f181c64`.
- Rama: `feature/firestore-security` → `develop`.
- Archivos: `firestore.rules` y `firestore.indexes.json`.
- Descripción: definir permisos por rol/propiedad y validar esquema de perfil, proyecto, oportunidad y snapshots de postulación; impedir duplicados y escrituras aisladas del contador; validar vencimiento con `request.time`.
- Evidencia: el registro de la sesión previa informa 26 aserciones aprobadas y una comprobación F-13 adicional. La regla propia de eliminación de perfil se publicó después de esa suite y no se repitieron las 26 contra el hash actual. El PR requiere confirmar el diff y ejecutar nuevamente la suite completa antes de cerrar el Issue.
- Revisión: pendiente; no se registran revisiones simuladas.

## PR 3 — Entrega, QA y guía de demostración

- Issue: [#23 Cerrar entrega Firebase con matriz y evidencia](https://github.com/Amsket/JobStart/issues/23), relacionado con los Issues existentes [#7](https://github.com/Amsket/JobStart/issues/7), [#10](https://github.com/Amsket/JobStart/issues/10) y [#13](https://github.com/Amsket/JobStart/issues/13).
- PR: [#25](https://github.com/Amsket/JobStart/pull/25), commits `bfcf70d` (entrega) y `470f3cd` (enlace al PR y estado final); head actual `470f3cd`.
- Rama: `feature/academic-delivery` → `develop`.
- Archivos: plantillas oficiales, matriz `docs/PRUEBAS.md`, compatibilidad, modelo de datos, guía de demostración, flujo GitHub, nota histórica del release y evidencia QA/reglas. Solo se conserva una captura Firebase del formulario de publicador sin identidades; las imágenes locales que podían exponer los nombres del juego de cuentas anterior se excluyeron.
- Descripción: documentar resultados reproducibles y límites, explicar el API opcional, modelo de fecha/contador/duplicados, pasos Firebase, y secuencia de demo. La plantilla no inventa nombre, matrícula, calificación, participación ni revisión docente.
- Evidencia: matriz de 23 casos (20 aprobados, 2 parciales, 1 no verificado); reglas con límite de repetición; captura mobile emulada observada pero no exportada como PNG Firebase; no HAR ni dispositivo físico.
- Revisión: pendiente. No cerrar los Issues hasta integrar de verdad los PRs y obtener revisión legítima.

## Integración y release

Los PRs se publicaron el 26 de noviembre de 2026 y siguen abiertos. Los tres tienen base `develop`; su SHA base fue `f82da5efa95020dc79a91759ed4d1dfdcfc1321b`. No se ha hecho merge ni release y no se ha movido el tag. El orden de integración recomendado es runtime, reglas y documentación; si un merge vuelve obsoleta otra rama, actualizarla y repetir las verificaciones afectadas. No hay revisiones humanas registradas. Los Issues permanecen abiertos hasta revisión e integración reales.

La guía académica pide liberar en `master`, sincronizar `develop` y crear `v1.0.0`, pero el tag histórico ya existe y apunta a la implementación Node/SQLite. No se mueve ni recrea; el release Firebase queda pendiente de instrucción del profesor.
