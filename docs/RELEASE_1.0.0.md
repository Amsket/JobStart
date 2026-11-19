# JobStart v1.0.0 — notas de release

**Proyecto:** JobStart  
**Equipo:** individual; una persona  
**Nombre y matrícula:** —  
**Versión:** 1.0.0  
**Rama fuente:** `release/1.0.0`, creada desde `develop`  
**Fecha de preparación:** 19 nov 2026  
**Evaluación docente:** no realizada; las fechas de revisión del 26 nov y 3 dic son futuras.

## Publicación

- PR de release a `master`: [#16](https://github.com/Amsket/JobStart/pull/16), integrado.
- Commit de `master` y destino del tag anotado: `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`.
- Tag: [`v1.0.0`](https://github.com/Amsket/JobStart/releases/tag/v1.0.0).
- PR de sincronización `release/1.0.0` → `develop`: [#17](https://github.com/Amsket/JobStart/pull/17), integrado mediante merge commit `4cceb8b10763141071ab5ca0fb57e87ea909877e`.

## Alcance

Este release reúne la aplicación local y su paquete de documentación. Incluye catálogo y filtros de oportunidades, perfiles con habilidades y enlaces, proyectos, postulación y seguimiento de estados, administración de oportunidades, validaciones y permisos.

La aplicación usa JavaScript de navegador, Node.js con HTTP integrado y SQLite. No usa PHP, Firebase, Express ni API externa. La compatibilidad con las alternativas tecnológicas enumeradas por el curso sigue pendiente de confirmación del instructor. Publicar este artefacto técnico no afirma cumplimiento académico de esa restricción.

## Verificación ejecutada

- `npm ci`: dependencias instaladas; auditoría npm informó 0 vulnerabilidades.
- `npm run css`: compilación completada. El artefacto generado localmente se restauró y no se incorporó al release porque no era un cambio de producto.
- `npm test`: 16 aprobadas, 0 fallidas; salida en [evidencia automatizada](evidencias/pruebas-16-2026-11-19.txt).
- Persistencia de perfil y proyecto confirmada después de detener y reiniciar el servidor con la misma base SQLite temporal.
- Se comprobaron en Chrome aceptación y rechazo de postulaciones, la vista estudiantil con tres estados, URL de perfil inválida, URL de repositorio mal formada, duplicado, estados vacíos y navegación móvil a 390×844.
- Los casos de oportunidad vencida, edición entre cuentas y permiso administrador están cubiertos por pruebas de API; no se adjunta captura browser de esos casos.
- El registro y las capturas están en [evidencia manual](evidencias/pruebas-manuales-finales-2026-11-19.md).

## Instalación y ejecución local

1. Instalar Node.js 22.5 o posterior y npm 10 o posterior.
2. Ejecutar `npm install`.
3. Ejecutar `npm run css`.
4. Ejecutar `npm test`.
5. Ejecutar `npm start` y abrir `http://127.0.0.1:3000`.

El primer inicio crea `data/jobstart.sqlite` usando el esquema y los datos de demostración sintéticos. No publiques esa base local.

## Pendientes

- Solicitar al instructor una decisión sobre la compatibilidad de Node.js + SQLite; véase [evaluación tecnológica](COMPATIBILIDAD_TECNOLOGICA.md).
- Las revisiones académicas del 26 nov y 3 dic aún no han ocurrido.
- El producto está preparado para demostración local. No está endurecido para despliegue público: requiere HTTPS, sesiones compartidas, recuperación de contraseña y política de privacidad.
- Proyecto individual: no hay revisor humano de pares. Se documenta autoevaluación asistida sin atribuir aprobación a otra persona.
