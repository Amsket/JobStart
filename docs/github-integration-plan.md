# Estado y plan de integración en GitHub

> Plan histórico de Revisión 2. Sus permisos y destinos se deben releer contra `release-verification.md`; este plan no documenta una publicación final.

## Decisión técnica

La migración se puede integrar de forma legítima en `Amsket/JobStart` con nuevas ramas que nazcan del `develop` remoto y PR normales hacia `develop`. Los commits previos permanecen en la historia y `master` no se toca durante Revisión 2. Eso conserva la evidencia histórica y no requiere `push --force`, rebase de historia publicada, cambio de `master` ni mover tags.

La release histórica `v1.0.0` ya existe en el repositorio original, sobre `master`. Por eso no es posible recrear honestamente la misma etiqueta para la versión PHP sin mover/reescribir esa evidencia. Para Revisión 2 no se requiere una release: integrar solo los PR feature a `develop`. Antes de Revisión 3 debe resolverse con el curso si se acepta una nueva versión `v2.0.0` en el repo original o si `JobStart-PHP` será el repositorio canónico para su propio `v1.0.0`. No se alterará la etiqueta histórica.

## Estado revisado — 25/11/2026

| Elemento | Estado observado |
| --- | --- |
| `Amsket/JobStart` | Repositorio privado existente; no recibió cambios durante esta remediación |
| `develop` remoto | `f82da5efa95020dc79a91759ed4d1dfdcfc1321b` |
| `master` remoto | `e11bd1f4187244fa0fed46d1450b4caec9fa03d2` |
| `v1.0.0` | Existe y apunta al release histórico de `master`; se preserva |
| PR #21 | El PR histórico de documentación está integrado en `develop` |
| Issues existentes | #7 Rev 2/evidencia; #8 filtros; #13 validación, rechazo, URL y administración; siguen abiertos/no editados por esta tarea |
| Checkout local original | El directorio `JobStart` tiene cambios no confirmados de una tarea anterior. No se limpió, cambió de rama ni usó como origen de trabajo |
| `JobStart-PHP` | Repo Git local independiente y sin remote GitHub; `develop` integra localmente `feature/rev2-php-sqlite-foundation` (`8a959f9`) y `feature/rev2-filters-and-evidence` (`19f4b00`); `master` sigue en `25ac1d7`; también se conserva `feature/php-transaction-schema` |
| Publicación de remediación | No hay rama remota, PR, comentario, Issue actualizado, review, merge ni release creada |

## Secuencia propuesta para Revisión 2

Operaciones que sí publicarían estado remoto: necesitan autorización explícita antes de empezar.

| Paso | Rama (siempre creada desde `develop` actualizado) | PR y contenido | Issue/evidencia |
| --- | --- | --- | --- |
| 1 | `feature/rev2-php-sqlite-foundation` | `feat: migrate JobStart to PHP and SQLite` hacia `develop`; aplicación PHP, sesión/CSRF, PDO, schema/seed, migración y transacciones coherentes; base instalable y primer grupo de checks | #13; enlazar salida de instalación, rollback, migración y permisos |
| 2 | Después de integrar PR 1, crear worktree nuevo desde `develop`: `feature/rev2-filters-and-evidence` | `feat: complete Revision 2 filters and academic evidence` hacia `develop`; filtros, perfiles, estados, métrica SQL, suite corregida, manuales y docs | #8 para filtros, #7 para resultados/evidencia, #13 para validaciones/permisos |
| 3 | Tras los merges, actualizar los tres Issues sin cerrar los que aún requieran evidencia; anotar lo observado y los límites | Comentario breve con enlaces reales a PR y salida verificable; nada de reseñas o autores inventados | #7, #8, #13 |

La implementación actual tiene commits fuente en el repo PHP independiente y una secuencia local de dos merges que no son publicaciones. Después de autorización, el trabajo debe trasladarse como cambios de archivos a un worktree limpio del original `origin/develop`, porque los repositorios tienen historias diferentes; el PR de la aplicación debe mantener un punto de instalación y pruebas claro. No se usará el checkout original sucio ni se hará un commit directo a `develop`.

## Release posterior para Revisión 3

1. Mantener `master` sin commits directos.
2. Cuando el recorrido final esté estabilizado, crear `release/*` desde `develop` y abrir PR hacia `master`.
3. No mover `v1.0.0`; el original ya la tiene. Acordar con el titular/curso si se etiqueta `v2.0.0` en `Amsket/JobStart` o se usa el repo separado `JobStart-PHP` para `release/1.0.0` y `v1.0.0`.
4. Tras el merge de release, integrar los arreglos a `develop` mediante PR; no reescribir la línea histórica.

## Reviews y participación

La historia histórica describe trabajo individual. No se identifica una persona revisora independiente de esta remediación. La guía pide review de otra persona cuando el equipo tiene más de un integrante; no se atribuirá una review humana inexistente. Si el curso exige participación colaborativa como criterio de puntos, se requiere una review auténtica de un compañero disponible y el nombre/matrícula del titular de la entrega.

## Intervención que falta

Para continuar con GitHub se necesita autorización para crear ramas y hacer push a `Amsket/JobStart`, abrir los dos PR a `develop`, comentar/actualizar Issues #7/#8/#13 y permitir que se integren por PR. El merge a `master`, la elección de tag/repositorio para Revisión 3 y cualquier publicación de release deben autorizarse por separado cuando exista el artefacto revisable.
