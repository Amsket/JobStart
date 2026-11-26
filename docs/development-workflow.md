# Flujo de desarrollo

## Ramas

- develop: integración de cambios de la revisión.
- feature/*: trabajo acotado creado desde develop actualizado y propuesto mediante PR hacia develop.
- release/*: preparación de una versión final mediante PR hacia master.
- master: se conserva la línea histórica; no recibe commits directos.

## Revisión 2 observada

PR #28 integró PHP + SQLite en develop con merge commit b3c21e398dba96260bd90371e442f192165cc54e. La rama feature/rev2-academic-evidence se creó desde ese commit para documentar la clonación publicada y cerrar la trazabilidad académica. Los enlaces se registrarán después de que GitHub genere el PR.

El repositorio no exige checks ni review para develop al momento de esta inspección. La ausencia de revisión humana queda declarada; no se atribuyen aprobaciones a la asistencia automatizada. La autoría de los commits existentes se conserva.
