# Flujo de GitHub

## Estado al 19 de noviembre de 2026

JobStart ya tiene un repositorio Git propio dentro de esta carpeta. Se comprobó la raíz con git rev-parse --show-toplevel; apunta a JobStart y el remoto del directorio padre no se modificó.

- master y develop parten del commit local 77beadf, chore: iniciar repositorio JobStart.
- feature/evidencias-revision-1 se creó desde develop para esta entrega.
- gh auth status funciona, pero todavía no se confirmó la URL del repositorio GitHub.
- No se creó un repositorio remoto, no se agregó origin y no se han enviado commits.
- El primer pull request hacia develop y el release siguen pendientes.

## Ramas de la guía

- master: versión estable.
- develop: rama de integración.
- feature/*: desarrollo de una funcionalidad o entrega.
- release/*: preparación de una versión para integrar a master.

El código original de HU-01 a HU-09 quedó en el commit inicial local; no se inventaron ramas ni PR para ese trabajo previo. La rama feature/evidencias-revision-1 contiene el material y la automatización de capturas para la primera revisión.

## Publicación pendiente

Cuando se confirme el nombre y la visibilidad del repositorio, si aún no existe se puede crear con GitHub CLI desde esta carpeta:

    gh repo create OWNER/JobStart --source . --remote origin

Si el repositorio ya existe, agrega la URL confirmada:

    git remote add origin URL_DEL_REPOSITORIO

Después publica las ramas locales:

    git push -u origin master
    git push -u origin develop
    git push -u origin feature/evidencias-revision-1

Abre el primer PR desde feature/evidencias-revision-1 hacia develop:

    gh pr create --base develop --head feature/evidencias-revision-1 --title "docs: evidencias de la revision 1" --body "Agrega las capturas del catálogo, la búsqueda por JavaScript, el detalle y el perfil de estudiante. Incluye la plantilla de entrega de Semana 1, la automatización de capturas y la actualización del estado de GitHub. No modifica el comportamiento de la aplicación."

No uses el remoto del directorio padre: pertenece a otro proyecto.

## Release

Al cerrar la versión, crea release/número desde develop. Integra esa rama a master mediante pull request, etiqueta el commit integrado y devuelve los cambios del release a develop mediante otro pull request, según la guía del curso. Todavía no se ha realizado ninguna de esas acciones.
