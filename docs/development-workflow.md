# Flujo de desarrollo

## Ramas

- develop: integración de cambios de la revisión.
- feature/*: trabajo acotado creado desde develop actualizado y propuesto mediante PR hacia develop.
- release/*: preparación de una versión final mediante PR hacia master.
- master: se conserva la línea histórica; no recibe commits directos.

## Revisión 2 observada

PR #28 integró PHP + SQLite en develop con merge commit b3c21e398dba96260bd90371e442f192165cc54e. feature/rev2-academic-evidence se creó desde ese commit y PR #29 integró la matriz académica y la primera evidencia de clonación. Después, feature/rev2-final-verification nació desde develop 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34 para actualizar registros de compatibilidad, Issues y verificación final; su PR #30 es documental y no altera el runtime.

El repositorio no exige checks ni review para develop al momento de esta inspección. La ausencia de revisión humana queda declarada; no se atribuyen aprobaciones a la asistencia automatizada. La autoría de los commits existentes se conserva.
