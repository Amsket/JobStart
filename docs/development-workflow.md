# Flujo de ramas y pull requests

## Reglas de entrega

- `master` conserva la línea de producción y recibe entregas solo desde una rama `release/*` por pull request.
- `develop` integra funciones terminadas.
- Cada rama `feature/*` se crea desde `develop` y se integra mediante un PR con objetivo, archivos, pruebas y límites conocidos.
- Una release usa una rama `release/*` creada desde `develop`; el PR de release apunta a `master`. La sincronización a `develop`, si se requieren cambios de release, también se hace mediante PR y no reescribiendo historia.
- Los commits locales son normales, descriptivos y verificables. No se simulan revisiones ni participación humana.

## Estado de esta copia

Este repositorio PHP no tiene remoto configurado. Se creó con ramas locales `master` y `develop`; el trabajo de remediación está en `feature/php-transaction-schema`. No hay PR remoto ni despliegue. Para el estado y el plan del repositorio original, consulta [github-integration-plan.md](github-integration-plan.md).

## Revisión antes de integrar

Antes de fusionar un PR deben pasar PHP lint, la suite de integración, pruebas manuales aplicables, `git diff --check` y revisión de los documentos afectados. El autor registra los resultados reales. Una revisión técnica de IA se identifica como tal; no sustituye una aprobación de otra persona.
