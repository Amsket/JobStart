# Compatibilidad tecnológica

## Auditoría del árbol activo — 25 de noviembre de 2026

| Criterio de la guía | Resultado observado |
| --- | --- |
| HTML5 | Interfaz en `public/index.html`. |
| Tailwind y Google Fonts | Tailwind CSS 4 Browser Play CDN y Plus Jakarta Sans desde Google Fonts, conforme a las páginas 6 y 34. El Play CDN está destinado al desarrollo; esta entrega se ejecuta localmente y no se presenta como despliegue de producción. |
| JavaScript | Módulos ES nativos en `public/assets/app.js` y `public/assets/firebase.js`; sin framework ni compilación. |
| Firebase | SDK oficial 13.4.0 desde `www.gstatic.com`; Firebase App, Authentication Email/Password y Cloud Firestore en el sandbox `jobstart-cddb5`. |
| Persistencia y autorización | Datos persistentes en Firestore; las reglas publicadas fueron sometidas a 26 aserciones históricas y una prueba de expiración adicional. No todas las respuestas individuales de esa corrida están archivadas. |
| Tecnologías prohibidas | Ningún runtime Node.js, npm, framework, bundler, SQLite, Firebase CLI, Analytics ni servidor de aplicación en el árbol activo. Los archivos de esa implementación anterior se retiraron del árbol de trabajo, no de los commits históricos. |
| Servidor local | Python `http.server` se usa solamente para servir archivos estáticos de `public/` durante pruebas. |
| Costos | Firebase Console mostró el plan Spark; no se habilitó facturación ni Analytics. |

La revisión recorrió archivos visibles y ocultos del árbol activo, imports, manifiestos y referencias de dependencias. `.git` conserva el historial previo Node.js/SQLite y el tag `v1.0.0`; no se reescribió ni movió esa historia. Los artefactos del 19 de noviembre están identificados como evidencia histórica y no prueban la versión Firebase.

## Resultados y límites

La matriz [PRUEBAS.md](PRUEBAS.md) contiene 23 casos. El estado actual documentado es 20 aprobados, 2 parciales y 1 no verificado; F-01 y F-02 no se marcan aprobados porque los registros previos se contradicen y esta ronda no pudo reejecutar el ingreso de credenciales. F-12 fue una carrera entre dos pestañas de la misma sesión, no dos cuentas independientes. F-13 fue denegado por Firestore Rules usando la hora del servidor. F-21 es emulación de escritorio/móvil, no un teléfono físico. F-22 cubre clases representativas, no todas las combinaciones. F-23 incluye una recarga con cero mensajes en Console tras ajustar CSP, pero no tiene HAR ni auditoría completa de solicitudes.

La guía oficial de 34 páginas se revisó directamente. Las páginas 6, 30–34 establecen el stack, entregables, plantilla, API opcional y limitaciones del CDN. La implementación usa GitHub API solo como enlace manual opcional: no consume una API externa. La matriz interna de publicador aporta estadísticas reales derivadas de Firestore. Ningún resultado de esta auditoría equivale a una calificación o aceptación docente.
