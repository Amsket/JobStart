# Flujo de GitHub

El proyecto está preparado para un repositorio propio. La carpeta superior ya tiene un remoto para otro trabajo, así que JobStart no debe enviarse a ese remoto. Crea un repositorio de GitHub independiente y usa su URL al configurar origin.

El flujo solicitado por la guía es:

- master para la versión estable.
- develop para integrar funcionalidades.
- feature/nombre para cada cambio.
- release/1.0.0 para estabilizar la versión final.

Desde la carpeta JobStart, después de crear el repositorio vacío en GitHub:

    git init -b master
    git add .
    git commit -m "chore: iniciar JobStart"
    git remote add origin URL_DEL_REPOSITORIO
    git push -u origin master
    git branch develop
    git push -u origin develop

Para cada funcionalidad, crea la rama desde develop, publica los cambios y abre un pull request hacia develop:

    git switch develop
    git pull origin develop
    git switch -c feature/perfiles-estudiantiles
    git add .
    git commit -m "feat: agregar perfiles estudiantiles"
    git push -u origin feature/perfiles-estudiantiles

Al cerrar la versión, crea release/1.0.0 desde develop. La guía pide integrar esa rama a master mediante pull request, etiquetar el commit integrado como v1.0.0 y devolver los cambios del release a develop mediante otro pull request.

La creación del repositorio, los pull requests y la etiqueta remota no se han realizado desde este workspace.
