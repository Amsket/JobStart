# Entrega de revisión 2 — plantilla de la guía oficial

**Proyecto:** JobStart
**Equipo e integrantes:** Proyecto individual. Nombre y matrícula: completar por el estudiante; no se inventan datos.
**Revisión/fecha:** Revisión 2, programada para el 26 de noviembre de 2026. Sin calificación docente registrada.
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)
**Rama de integración:** `develop`
**URL de demostración:** `http://localhost:8000` (solo local; sin hosting público).

La implementación de entrega elegida es Firebase. La guía oficial de 34 páginas se revisó directamente; el proyecto cumple el stack de la variante Firebase y conserva Tailwind/Google Fonts. El tag histórico `v1.0.0` permanece sin cambios porque apunta a Node.js/SQLite. La rúbrica pide release/PR a `master`, reintegración a `develop` y tag `v1.0.0`; esa parte se deja pendiente de aclaración docente para evitar mover o reemplazar un tag existente.

## 1. Objetivo de esta entrega

Conectar portafolios estudiantiles con microoportunidades académicas mediante catálogo, filtros, perfiles/proyectos y postulaciones persistidas. Firebase Authentication identifica cada cuenta; Cloud Firestore Rules valida roles, propiedad, fechas y transacciones de aplicación.

## 2. Funcionalidades implementadas

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado observado |
| --- | --- | --- | --- | --- | --- |
| HU-01 / Issues #3, #8 | Explorar, buscar y filtrar por texto, habilidad, tipo y fecha. | Individual; completar nombre/matrícula. | `feature/firebase-runtime` | [PR #27](https://github.com/Amsket/JobStart/pull/27) | F-06 ejecutado según matriz; PR abierto. |
| HU-02 / Issues #2, #9 | Perfil propio y CRUD de proyectos, incluidos enlaces. | Individual; completar nombre/matrícula. | `feature/firebase-runtime` | [PR #27](https://github.com/Amsket/JobStart/pull/27) | F-03/F-04; borrar y recrear perfil fue confirmado en UI y Console; PR abierto. |
| HU-03 / Issues #4, #12 | Publicador gestiona oportunidades propias; administrador gestiona globalmente. | Individual; completar nombre/matrícula. | `feature/firebase-runtime`, `feature/firestore-security` | [PR #27](https://github.com/Amsket/JobStart/pull/27), [PR #26](https://github.com/Amsket/JobStart/pull/26) | F-07–F-10/F-20; nuevas identidades dedicadas creadas y roles visibles en Console; no se probó su login en la app. |
| HU-04 / Issues #5, #6, #11 | Enviar aplicación, impedir duplicados/vencidas, conservar snapshots y resolver estado. | Individual; completar nombre/matrícula. | `feature/firebase-runtime`, `feature/firestore-security` | [PR #27](https://github.com/Amsket/JobStart/pull/27), [PR #26](https://github.com/Amsket/JobStart/pull/26) | F-11–F-17 y F-13; F-12 fue dos pestañas de la misma identidad. |

## 3. Instrucciones para ejecutar

1. Se requiere un navegador moderno y un proyecto Firebase Spark. No se requiere Node.js, npm, bundler ni servidor de aplicación.
2. Configura Firebase Authentication Email/Password, Cloud Firestore, `public/assets/firebase-config.js`, reglas e índices según [FIREBASE_SETUP.md](FIREBASE_SETUP.md).
3. Autoriza `localhost` y `127.0.0.1` por separado si se usan ambos; abre `http://localhost:8000`.
4. Sirve `public/` desde la raíz del repositorio: `python3 -m http.server 8000 --bind 127.0.0.1 --directory public`.
5. Mantén las credenciales privadas fuera del repo y de la proyección. El archivo de este host se encuentra en un directorio privado con permisos `600`; la guía no copia sus valores.

## 4. Modelo de datos y cambios

| Ruta | Datos principales | Regla de negocio |
| --- | --- | --- |
| `usuarios/{uid}` | nombre y rol; el registro añade `creadoEn` | El registro público solo asigna estudiante; el cliente no edita rol. |
| `perfiles/{uid}` | biografía, habilidades y enlaces HTTP/HTTPS | El estudiante titular lee/edita/borra su documento. Borrarlo no elimina Auth, rol ni snapshots. Guardar lo recrea. |
| `proyectos/{id}` | propietario, descripción, tecnologías y enlaces | CRUD privado del propietario; el snapshot conserva los datos al postular. |
| `oportunidades/{id}` | publicador, organización, contenido, cierre, estado y contador | El propietario/admin gestiona; `request.time` define vencimiento; historial impide borrar. |
| `oportunidades/{id}/postulaciones/{uid}` | estado, mensaje, snapshot y fechas | UID determinista impide duplicado. Crear postulación e incrementar el contador exactamente una vez ocurre en batch validado por Rules. |

Estados de oportunidad: publicada/cerrada. Estados de postulación: pendiente/aceptada/rechazada. La fecha vencida no se evita manipulando el reloj del navegador. Los snapshots admiten hasta ocho proyectos y validan campos, tipos, longitudes y URLs.

La API GitHub REST es opcional en la ficha del proyecto; no se llama porque los enlaces se pueden introducir manualmente y el MVP no necesita metadatos. El enriquecimiento propio es un resumen del publicador (oportunidades publicadas, suma de postulaciones y promedio), calculado desde documentos Firestore, sin datos simulados.

## 5. Evidencia de pruebas

| ID | Acción | Resultado esperado | Resultado obtenido | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| F-03/F-04 | Borrar/recrear perfil y mantener CRUD de proyectos. | La regla conserva identidad/rol/snapshots; cambios propios persisten. | UI confirmó borrado; Console mostró el perfil ausente y luego recreado al guardar. | [Registro QA](evidencias/qa-firebase-resultados-2026-11-25.md#f-03-y-f-04-perfil-y-proyectos). | Aprobado |
| F-12 | Dos pestañas postulan a la misma oportunidad desde la misma sesión. | Una postulación y un incremento. | Una aceptada, una duplicada; total 1. No equivale a dos cuentas concurrentes. | [Cierre QA](evidencias/cierre-qa-2026-11-25.md#f-12-carrera-de-aplicaciones-y-contador). | Aprobado |
| F-13 | Postular a fixture vencida, también con intento directo. | UI cerrada y Rules deniega batch con contador. | `permission-denied`, sin documento nuevo, contador 0. | [Cierre QA](evidencias/cierre-qa-2026-11-25.md#f-13-oportunidad-vencida). | Aprobado |
| F-18/F-19 | Intentar autoelevar rol y acceder a perfil ajeno. | Firestore Rules deniega. | Corrida histórica reporta denegación; respuestas individuales incompletas. | [Vectores Rules](evidencias/seguridad-firestore-2026-11-25.md). | Aprobado con evidencia agregada |
| F-21 | Emular 1440×900 y 390×844. | Sin overflow horizontal. | Métricas documentadas no muestran overflow; no hubo dispositivo físico ni PNG portable. | [Registro](evidencias/cierre-qa-2026-11-25.md#f-21-responsive). | Aprobado en emulación |
| F-23 | Recargar y revisar CSP/Console. | UI y SDK cargan sin errores de política. | Después de CSP específico, UI presente y Console en 0 mensajes; sin HAR ni auditoría total de red. | [Retest](evidencias/qa-firebase-resultados-2026-11-25.md#f-23-csp-y-recarga). | Parcial |

La matriz completa de 23 casos está en [PRUEBAS.md](PRUEBAS.md): 20 aprobados, 2 parciales y 1 no verificado. F-01 queda parcial y F-02 no verificado debido a contradicción entre notas previas y a que no se repitió el ingreso de nuevas credenciales.

## 6. GitHub: commits, PR, issues y release

Hay tres PRs abiertos distintos hacia `develop`: [#27](https://github.com/Amsket/JobStart/pull/27) runtime (commit `90c2142`), [#26](https://github.com/Amsket/JobStart/pull/26) Rules/índices (commit `1a99084`) y [#25](https://github.com/Amsket/JobStart/pull/25) documentación/evidencia (commit `bfcf70d`). No hay revisiones humanas registradas. La guía pide dos PRs nuevos integrados para Review 2; mientras sigan abiertos, ese criterio está pendiente.

El tag histórico `v1.0.0` no se mueve. La guía final pide release en `master`, reintegración a `develop` y tag, pero la versión existente debe aclararse con el profesor antes de publicar ese hito.

## 7. Problemas conocidos, pendientes y riesgos

- F-01 parcial y F-02 no verificado; requiere prueba manual de inicio/registro con una credencial de sandbox.
- No se probó el login en app de los dos nuevos roles dedicados; solo se verificó sus documentos de rol en Firebase Console.
- La corrida de 26 aserciones Firestore Rules conserva totales por grupo, no resultados individuales; se hizo un caso adicional de vencimiento. El flujo nuevo de borrar perfil se probó por separado, sin repetir las 26.
- F-12 fue la misma cuenta en dos pestañas, no dos clientes independientes.
- Responsive es emulación de Chrome; no hay captura PNG portable nueva ni prueba física. No se guardó HAR.
- El Play CDN está autorizado por la guía para desarrollo; no se afirma optimización de producción.
- El release/tag final y la integración a `master` quedan pendientes de aclaración docente; no se modificó `v1.0.0`.

## 8. Participación por integrante

| Integrante | Aportación | Evidencia |
| --- | --- | --- |
| Proyecto individual; nombre/matrícula por completar | Implementación, pruebas y documentación. Asistencia de IA declarada según los registros reales; no se atribuyen revisiones humanas no ocurridas. | Historial y PRs enlazados en la sección 6 cuando existan. |

## 9. Guion de demostración (8–10 minutos)

Consulta [GUIA_DEMO.md](GUIA_DEMO.md). El recorrido propuesto enseña la arquitectura Firebase, búsqueda/filtros, perfil y proyecto persistidos, postulación/estados, rechazo de vencidas, herramientas de publicador/admin, restricciones directas, responsive y limitaciones de QA. No se muestran credenciales, correos de cuentas personales ni UIDs.
