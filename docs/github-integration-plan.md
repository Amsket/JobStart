# Integración y estado de GitHub

## Base y preservación histórica

El repositorio privado Amsket/JobStart conserva master y la etiqueta histórica v1.0.0. Revisión 2 se integró solo en develop mediante PR; no se reescribió ni se publicó encima de la release. La implementación PHP independiente no se publicó como repositorio separado ni se empujó su master.

## PR #28 — Migración PHP + SQLite

- URL: https://github.com/Amsket/JobStart/pull/28
- Rama: feature/rev2-php-sqlite-foundation, creada desde origin/develop f82da5efa95020dc79a91759ed4d1dfdcfc1321b.
- Head: fc70baa65afd21f9e4c0516d55a2b1213a0fd330.
- Integración: merge commit b3c21e398dba96260bd90371e442f192165cc54e.
- Resultado: PR mergeado en develop el 25/11/2026, hora local de Ciudad de México.
- Contenido: runtime PHP, PDO/SQLite, roles, SQL canónico, filtros, suite, documentación inicial y retiro del servidor/manifests Node del árbol activo.
- Revisión: GitHub no reportó protección ni status checks requeridos. No se registró review humano; no se afirma una.

## PR #29 — Evidencia académica

- URL: https://github.com/Amsket/JobStart/pull/29
- Rama: feature/rev2-academic-evidence, creada en un worktree nuevo desde el commit b3c21e398dba96260bd90371e442f192165cc54e de develop.
- Contenido: plantilla completa con faltantes identificados, matriz de trazabilidad, evidencia de clean clone y actualización de las guías.
- No cambia el runtime PHP ni SQLite. La verificación de código se conserva en el test-run de la rama y en la clonación limpia documentada.
- La revisión y el estado de integración se muestran en GitHub; no se afirma aprobación humana.

## Issues

Issues #7, #8 y #13 están abiertos. Sus cuerpos mencionan el trabajo Firebase previo. La decisión del titular selecciona PHP como entrega oficial; los comentarios de actualización incluirán los PR #28 y #29 y límites de evidencia. Los PR Firebase #25, #26 y #27 quedan sin modificar ni cerrar; no son parte de la versión activa.

- #7: https://github.com/Amsket/JobStart/issues/7
- #8: https://github.com/Amsket/JobStart/issues/8
- #13: https://github.com/Amsket/JobStart/issues/13

## Política de trabajo observada

Toda rama de cambio nace de develop actualizado y se integra mediante PR. No se hacen commits directos a develop/master ni pushes forzados. master solo recibirá una versión final mediante PR desde release/*. No se crea release para Revisión 2. La interpretación del próximo tag se resolverá con el profesor, sin mover v1.0.0.
