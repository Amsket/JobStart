# Entrega de revisión final — plantilla oficial

**Proyecto:** JobStart
**Equipo e integrantes:** Proyecto individual; nombre y matrícula por completar por el estudiante.
**Revisión/fecha:** Revisión final programada para el 3 de diciembre de 2026; sin resultado docente registrado.
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)
**Rama de integración:** `develop` (PRs Firebase preparados; todavía no integrados hasta aprobación).
**URL de demostración:** `http://localhost:8000` (local; no publicado).

## 1. Objetivo de esta entrega

Entregar JobStart con HTML5, Tailwind, Google Fonts, JavaScript nativo, Firebase Authentication y Cloud Firestore Security Rules. La persistencia real y los límites de acceso son parte del producto, no datos estáticos.

## 2. Funcionalidades implementadas

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-01 / #3, #8 | Catálogo, búsqueda y filtros. | Individual; completar identidad académica. | `feature/firebase-runtime` | [PR #27](https://github.com/Amsket/JobStart/pull/27) | F-06 aprobado según matriz; PR abierto. |
| HU-02 / #2, #9 | Perfil y proyectos propios. | Individual; completar identidad académica. | `feature/firebase-runtime` | [PR #27](https://github.com/Amsket/JobStart/pull/27) | F-03/F-04 aprobado, incluido borrado/recreación de perfil; PR abierto. |
| HU-03 / #4, #12 | Oportunidades de publicador y gestión admin. | Individual; completar identidad académica. | `feature/firebase-runtime`, `feature/firestore-security` | [PR #27](https://github.com/Amsket/JobStart/pull/27), [PR #26](https://github.com/Amsket/JobStart/pull/26) | Flujos reportados; las nuevas credenciales de rol aún requieren login de verificación. |
| HU-04 / #5, #6, #11 | Postulaciones, snapshots, estados, duplicados y vencimiento. | Individual; completar identidad académica. | `feature/firebase-runtime`, `feature/firestore-security` | [PR #27](https://github.com/Amsket/JobStart/pull/27), [PR #26](https://github.com/Amsket/JobStart/pull/26) | 20 casos completos; matriz y límites en PRUEBAS.md. |

## 3. Instrucciones para ejecutar

Usa `docs/FIREBASE_SETUP.md`: configura Web App/Auth/Firestore, dominios `localhost` y `127.0.0.1` según proceda, reglas e índices. Sirve `public/` con `python3 -m http.server 8000 --bind 127.0.0.1 --directory public` y abre `http://localhost:8000`. Python es solo servidor de archivos estáticos. Las credenciales seguras de demostración no están dentro del repo.

## 4. Modelo de datos y cambios

`usuarios/{uid}` asigna rol; `perfiles/{uid}` y `proyectos/{id}` son privados para su dueño; `oportunidades/{id}` aplica propiedad, contador y fecha límite del servidor; `oportunidades/{id}/postulaciones/{uid}` conserva snapshot. La fecha de cierre se compara contra `request.time`. El ID de postulación por UID y el batch que liga aplicación y contador evitan duplicados e incrementos aislados. Firestore Rules valida las formas, límites, snapshot de máximo ocho proyectos y enlaces HTTP/HTTPS.

No se consume API externa porque GitHub API es opcional y el MVP solo persiste enlaces manuales. Como estadística propia, el panel de publicador calcula convocatorias publicadas, suma de postulaciones y promedio real desde Firestore.

## 5. Evidencia de pruebas

La matriz detallada usa las seis columnas de página 32 y contiene 23 casos: 20 aprobados, 2 parciales y 1 no verificado. Para el criterio final de página 29 se seleccionan al menos ocho pruebas, incluidas tres negativas: manipulación de rol (F-18), lectura/escritura cruzada (F-19) y lote de oportunidad vencida (F-13), junto con CRUD/persistencia, postulación y estados. El reporte de Rules preserva conteos 26/26 por grupos, pero no logs individuales completos. No se afirma cobertura exhaustiva ni 23/23.

Consulta [PRUEBAS.md](PRUEBAS.md), [resultados](evidencias/qa-firebase-resultados-2026-11-25.md) y [vectores de Rules](evidencias/seguridad-firestore-2026-11-25.md). Hay una captura Firebase PNG de publicador en el árbol; F-03/F-04, F-12/F-13, responsive y CSP tienen notas Markdown, no PNG portátil. Las capturas de 19-nov solo corresponden a la versión Node.js/SQLite histórica.

## 6. GitHub: commits, PR, issues y release

Hay tres PRs abiertos hacia `develop`: [#27](https://github.com/Amsket/JobStart/pull/27) runtime, [#26](https://github.com/Amsket/JobStart/pull/26) Rules/índices y [#25](https://github.com/Amsket/JobStart/pull/25) documentación/QA. No hay revisiones humanas registradas. La rúbrica de Review 2 requiere al menos dos PRs integrados; mientras estén abiertos, el criterio permanece pendiente. Detalle de ramas, commits e Issues: [FLUJO_GITHUB.md](FLUJO_GITHUB.md).

La guía final menciona `release/1.0.0`, PR a `master`, reintegración a `develop` y tag `v1.0.0`. El tag existente conserva el runtime histórico; no se sustituirá hasta aclaración con el profesor.

## 7. Problemas conocidos, pendientes y riesgos

- F-01 está parcial; F-02 no está verificado por una contradicción en los registros y falta de repetición con credenciales.
- Las dos nuevas cuentas dedicadas publicador/admin tienen roles visibles en Console, pero no se inició sesión con ellas en la app.
- La suite base 26/26 de Rules se reportó antes de añadir la eliminación propia del perfil; esa ruta se probó separadamente, sin repetir la suite completa.
- F-12 usa la misma cuenta en dos pestañas. No se realizó una carrera entre usuarios independientes.
- Responsive se verificó con emulación, no en un teléfono real; no se guardó HAR ni PNG portátil de esa revisión.
- Tailwind Play CDN es solo desarrollo; no existe publicación de producción.
- El lanzamiento final/etiquetado requiere clarificación del tag existente y autorización de la ruta de release.

## 8. Participación por integrante

| Integrante | Aportación | Evidencia |
| --- | --- | --- |
| Proyecto individual; nombre/matrícula por completar | Código, QA y documentos. Ayuda de IA se declara como apoyo; no se atribuyen revisores humanos no verificados. | Commits/PR enlazados en [FLUJO_GITHUB.md](FLUJO_GITHUB.md). |

## 9. Guion de demostración (8–10 minutos)

Sigue [GUIA_DEMO.md](GUIA_DEMO.md): stack/configuración; catálogo y filtros; perfil/proyecto; postulación y estados; vencimiento y rechazo de reglas; roles publicador/admin; estadística interna; emulación y limitaciones. Al menos ocho pruebas, con tres negativas, deben mostrarse contra la versión Firebase.
