# Flujo de GitHub

## Estado actualizado

La raíz Git es esta carpeta. El repositorio padre y su remoto no se modificaron. El repositorio privado está en [Amsket/JobStart](https://github.com/Amsket/JobStart), con origin apuntando a ese URL.

- master y develop parten del commit local 5160bb1, chore: iniciar repositorio JobStart.
- feature/evidencias-revision-1 se creó desde develop para esta entrega y está publicada.
- master es la rama predeterminada de GitHub. Las tres ramas locales están publicadas.
- PR #1 se integró en develop mediante merge commit ad18f58; no se registró revisión de otro integrante.
- PR #14 de pruebas se integró mediante merge commit fd14c5a. Su descripción declara autoevaluación asistida; no se atribuye aprobación humana.
- PR #15 reúne la verificación browser y la documentación de evidencias finales; el estado de integración está en [GitHub](https://github.com/Amsket/JobStart/pull/15).
- El proyecto tiene una persona; no existe revisión de otro integrante. La autoevaluación asistida no se atribuye a una persona revisora.
- El release `v1.0.0` queda condicionado a las pruebas, la revisión del diff y el registro de la excepción académica del stack Node.js + SQLite.

## Ramas de la guía

- master: versión estable.
- develop: rama de integración.
- feature/*: desarrollo de una funcionalidad o entrega.
- release/*: preparación de una versión para integrar a master.

El código original de HU-01 a HU-09 quedó en el commit inicial local; no se inventaron ramas ni PR para ese trabajo previo. La rama feature/evidencias-revision-1 contiene el material y la automatización de capturas para la primera revisión.

## Publicación y revisión individual

Los pasos iniciales ya se realizaron. Se trata de un proyecto académico individual (1 integrante). La guía exige que revise otro integrante solo cuando el equipo tenga más de una persona. Puede documentarse una auditoría asistida por IA sin presentarla como aprobación humana independiente; el autor realiza la integración legítima del PR. No usar el remoto del directorio padre.

## Release

Iniciar release/1.0.0 después de cerrar los criterios de aceptación y pasar pruebas. La compatibilidad tecnológica está documentada por separado y queda para consulta con el instructor. Después: feature/* → develop → release/1.0.0 → master, y sincronizar release/1.0.0 de regreso a develop mediante PR.
