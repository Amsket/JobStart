# Flujo de GitHub

## Estado actualizado

La raíz Git es esta carpeta. El repositorio padre y su remoto no se modificaron. El repositorio privado está en [Amsket/JobStart](https://github.com/Amsket/JobStart), con origin apuntando a ese URL.

- master conserva el commit base 5160bb1; `develop` integra los cambios aprobados por PR.
- `feature/evidencias-revision-1`, `feature/validaciones-pruebas` y `feature/evidencias-finales` están publicadas.
- master es la rama predeterminada de GitHub. `release/1.0.0` se creó desde `develop` para preparar el release.
- PR #1 se integró en develop mediante merge commit ad18f58; no se registró revisión de otro integrante.
- PR #14 de pruebas se integró mediante merge commit fd14c5a. Su descripción declara autoevaluación asistida; no se atribuye aprobación humana.
- PR #15 integró la verificación browser y la documentación de evidencias finales en `develop` mediante merge commit e163d61.
- El proyecto tiene una persona; no existe revisión de otro integrante. La autoevaluación asistida no se atribuye a una persona revisora.
- Las pruebas automatizadas y las verificaciones manuales están documentadas; el release PR aún no se abrió.

## Ramas de la guía

- master: versión estable.
- develop: rama de integración.
- feature/*: desarrollo de una funcionalidad o entrega.
- release/*: preparación de una versión para integrar a master.

El código original de HU-01 a HU-09 quedó en el commit inicial local; no se inventaron ramas ni PR para ese trabajo previo. La rama feature/evidencias-revision-1 contiene el material y la automatización de capturas para la primera revisión.

## Publicación y revisión individual

Los pasos iniciales ya se realizaron. Se trata de un proyecto académico individual (1 integrante). La guía exige que revise otro integrante solo cuando el equipo tenga más de una persona. Puede documentarse una auditoría asistida por IA sin presentarla como aprobación humana independiente; el autor realiza la integración legítima del PR. No usar el remoto del directorio padre.

## Release

`release/1.0.0` parte de `develop` después de las verificaciones. Antes de integrar a `master`, revisar el diff y las notas en [RELEASE_1.0.0.md](RELEASE_1.0.0.md). La excepción académica de Node.js + SQLite queda pendiente de respuesta del instructor y el release no afirmará cumplimiento de esa restricción. El orden es `feature/* → develop → release/1.0.0 → master`; después, abrir el PR de sincronización `release/1.0.0 → develop`.
