# Flujo de GitHub

## Estado actualizado

La raíz Git es esta carpeta. El repositorio padre y su remoto no se modificaron. El repositorio privado está en [Amsket/JobStart](https://github.com/Amsket/JobStart), con origin apuntando a ese URL.

- master y develop parten del commit local 5160bb1, chore: iniciar repositorio JobStart.
- feature/evidencias-revision-1 se creó desde develop para esta entrega y está publicada.
- master es la rama predeterminada de GitHub. Las tres ramas locales están publicadas.
- El estado y las revisiones del PR #1 pueden consultarse en https://github.com/Amsket/JobStart/pull/1.
- No hay release branch ni etiqueta v1.0.0; siguen pendientes por criterios de aceptación y revisiones.

## Ramas de la guía

- master: versión estable.
- develop: rama de integración.
- feature/*: desarrollo de una funcionalidad o entrega.
- release/*: preparación de una versión para integrar a master.

El código original de HU-01 a HU-09 quedó en el commit inicial local; no se inventaron ramas ni PR para ese trabajo previo. La rama feature/evidencias-revision-1 contiene el material y la automatización de capturas para la primera revisión.

## Publicación y revisión individual

Los pasos iniciales ya se realizaron. Se trata de un proyecto académico individual (1 integrante). La guía exige que revise otro integrante solo cuando el equipo tenga más de una persona. Puede documentarse una auditoría asistida por IA sin presentarla como aprobación humana independiente; el autor realiza la integración legítima del PR. No usar el remoto del directorio padre.

## Release

No iniciar release/1.0.0 hasta cerrar criterios de aceptación, documentar la revisión técnica de la persona autora y pasar pruebas. La compatibilidad tecnológica está documentada por separado y queda para consulta con el instructor. Después: feature/* → develop → release/1.0.0 → master, y sincronizar release/1.0.0 de regreso a develop mediante PR. Ninguna de esas integraciones o etiquetas se ha realizado.
