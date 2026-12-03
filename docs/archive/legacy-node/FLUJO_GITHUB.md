> **Documento histórico — Flujo GitHub histórico.** Conservado como registro de su revisión original. Los estados de repositorio, tag y release que aparecen aquí son históricos y pueden ser anteriores a la publicación PHP `v1.0.0`. Consulta [current PHP delivery report](../../../docs/ENTREGA_REVISION_FINAL.md), [PHP release verification](../../../docs/release-verification.md) y [PHP release notes](../../../docs/RELEASE_1.0.0.md) para el estado actual.

# Flujo de GitHub

## Estado actualizado

La raíz Git de JobStart es esta carpeta y `origin` apunta al [repositorio privado](https://github.com/Amsket/JobStart). El repositorio padre no se modificó.

- master conserva el commit base 5160bb1; `develop` integra los cambios aprobados por PR.
- `feature/evidencias-revision-1`, `feature/validaciones-pruebas` y `feature/evidencias-finales` están publicadas.
- master es la rama predeterminada de GitHub. `release/1.0.0` se creó desde `develop` para preparar el release.
- PR #1 se integró en `develop` con el merge commit `ad18f58`; no tuvo revisión de otro integrante.
- PR #14 añadió pruebas y PR #15 añadió evidencia de navegador; ambos se integraron en `develop`. Sus autoevaluaciones asistidas no equivalen a aprobación humana.
- El proyecto es individual y no tuvo revisión de pares.
- PR #16 se integró en `master` mediante merge commit e11bd1f; `v1.0.0` apunta a ese commit y el [release publicado](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) contiene las notas.
- La sincronización `release/1.0.0` → `develop` se integró mediante [PR #17](https://github.com/Amsket/JobStart/pull/17), merge commit `4cceb8b10763141071ab5ca0fb57e87ea909877e`.

## Ramas de la guía

- master: versión estable.
- develop: rama de integración.
- feature/*: desarrollo de una funcionalidad o entrega.
- release/*: preparación de una versión para integrar a master.

El código original de HU-01 a HU-09 quedó en el commit inicial local; no se inventaron ramas ni PR para ese trabajo previo. La rama feature/evidencias-revision-1 contiene el material y la automatización de capturas para la primera revisión.

## Publicación y revisión individual

El proyecto es individual. La auditoría asistida por IA se identifica como tal y no como aprobación humana. Los PR se integraron sin atribuir revisiones a otra persona.

## Release

`release/1.0.0` partió de `develop`. El [PR #16](https://github.com/Amsket/JobStart/pull/16) se integró en `master`; el tag `v1.0.0` apunta a `e11bd1f4187244fa0fed46d1450b4caec9fa03d2` y el [release está publicado](https://github.com/Amsket/JobStart/releases/tag/v1.0.0). El [PR #17](https://github.com/Amsket/JobStart/pull/17) sincronizó los cambios con `develop`. Falta consultar al instructor sobre Node.js + SQLite; no se afirma que cumpla la restricción tecnológica.
