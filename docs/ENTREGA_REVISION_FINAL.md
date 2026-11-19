# Entrega de revisión final

**Proyecto:** JobStart  
**Equipo e integrantes:** Proyecto individual (1 integrante); nombre y matrícula: —  
**Revisión/fecha:** Semana 3 – 3 dic 2026 (material preparado anticipadamente; evaluación no realizada)  
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)  
**Rama de integración:** develop  
**URL de demostración:** No disponible; ejecución local

## 1. Proyecto, equipo, fecha y repositorio

Proyecto individual de una persona. Nombre y matrícula: —. Revisión final: Semana 3 – 3 dic 2026, fecha futura respecto de esta preparación. Repositorio privado: [Amsket/JobStart](https://github.com/Amsket/JobStart). Rama de integración: `develop`. Demo pública: no disponible; ejecución local.

## 2. Objetivo

Documentar la verificación técnica y preparar los materiales para la revisión final del 3 dic 2026. El release técnico v1.0.0 está publicado; la evaluación futura y la decisión docente sobre compatibilidad tecnológica no se presentan como ocurridas.

## 3. Funcionalidades y trazabilidad

Las historias HU-01 a HU-09 están registradas como Issues en GitHub y descritas en [HISTORIAS_USUARIO.md](HISTORIAS_USUARIO.md). El código funcional está en el commit base. Las ramas feature y PR deben reflejar cambios verificables; no se atribuyen ramas históricas al código preexistente.

| Historia/Issue | Descripción | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-01 [#3](https://github.com/Amsket/JobStart/issues/3) | Catálogo de oportunidades y cierre. | — (responsable único) | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-02 [#8](https://github.com/Amsket/JobStart/issues/8) | Búsqueda por habilidad y filtros. | — (responsable único) | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil y enlaces estudiantiles. | — (responsable único) | — (evidencia en feature/evidencias-revision-1) | [PR #1](https://github.com/Amsket/JobStart/pull/1) (evidencia; funcionalidad en commit base) | Implementada en commit base; T-13 comprueba el aislamiento |
| HU-04 [#9](https://github.com/Amsket/JobStart/issues/9) | Proyectos y evidencia. | — (responsable único) | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-05 [#11](https://github.com/Amsket/JobStart/issues/11) | Postulación con mensaje. | — (responsable único) | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-06 [#5](https://github.com/Amsket/JobStart/issues/5) | Seguimiento del estado. | — (responsable único) | feature/evidencias-finales | [PR #15](https://github.com/Amsket/JobStart/pull/15) (evidencia, no implementación) | Implementada; tres estados observados en browser |
| HU-07 [#4](https://github.com/Amsket/JobStart/issues/4) | Gestión de oportunidades del publicador. | — (responsable único) | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-08 [#6](https://github.com/Amsket/JobStart/issues/6) | Cierre y resolución de postulaciones. | — (responsable único) | feature/validaciones-pruebas | [PR #14](https://github.com/Amsket/JobStart/pull/14) (cobertura de rechazo) | Implementada; aceptación y rechazo comprobados |
| HU-09 [#12](https://github.com/Amsket/JobStart/issues/12) | Gestión administrativa. | — (responsable único) | feature/validaciones-pruebas | [PR #14](https://github.com/Amsket/JobStart/pull/14) (cobertura de permisos) | Implementada; permiso admin probado en API |

## 4. Instalación y ejecución

Requisito: Node.js 22.5 o posterior y npm 10 o posterior.

1. Clonar el repositorio: git clone https://github.com/Amsket/JobStart.git
2. Entrar a la carpeta: cd JobStart
3. Instalar dependencias: npm install
4. Compilar CSS: npm run css
5. Ejecutar pruebas: npm test
6. Iniciar aplicación: npm start
7. Abrir http://127.0.0.1:3000.

La primera ejecución crea data/jobstart.sqlite aplicando [schema.sql](../database/schema.sql) y [seed.sql](../database/seed.sql). Las cuentas de demostración sintéticas están en [README.md](../README.md).

## 5. Modelo de datos y cambios

El modelo implementado está en [MODELO_DATOS.md](MODELO_DATOS.md), con definición ejecutable en [database/schema.sql](../database/schema.sql) y registros sintéticos en [database/seed.sql](../database/seed.sql). No se debe versionar la base SQLite local.

## 6. Matriz de pruebas

Estado comprobado hasta el 19 nov 2026: T-01 a T-16 automatizadas aprobadas. La evaluación del 3 de diciembre es futura; los resultados browser y sus límites están en [este registro](evidencias/pruebas-manuales-finales-2026-11-19.md).

| ID | Acción | Resultado esperado | Resultado actual | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| F-T01 | Leer catálogo y filtrar por JavaScript. | Solo resultados coincidentes y vigentes. | Automatizado y capturado en navegador. | [Catálogo](evidencias/01-catalogo.png), [búsqueda](evidencias/02-busqueda.png) | Verificado |
| F-T02 | Editar perfil/proyecto, reiniciar servidor con la misma ruta SQLite y consultar tras iniciar sesión de nuevo. | Datos persisten en SQLite. | Biografía editada y proyecto sintético reaparecieron tras restart real. | [Registro manual](evidencias/pruebas-manuales-finales-2026-11-19.md), [antes](evidencias/10-perfil-proyecto-antes-reinicio.png), [después](evidencias/13-perfil-proyecto-despues-reinicio.png) | Verificado |
| F-T03 | Usuario A intenta modificar perfil de usuario B. | B conserva sus datos. | Automatizado en T-13 usando dos sesiones. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) | Verificado en API |
| F-T04 | Enviar solicitud a una convocatoria vencida. | Rechazo y cero filas nuevas. | Automatizado en T-06. | [Salida de 16 pruebas](evidencias/pruebas-16-2026-11-19.txt) | Verificado en API |
| F-T05 | Enviar solicitudes duplicadas. | Una sola postulación por pareja usuario/oportunidad. | T-05 y restricción SQLite; browser mostró el mensaje de envío previo. | [schema](../database/schema.sql), [captura duplicado](evidencias/06-postulacion-duplicada.png), [salida](evidencias/pruebas-16-2026-11-19.txt) | Verificado en API/UI |
| F-T06 | Probar estado pendiente, aceptado y rechazado. | Los tres valores se muestran en seguimiento. | Se capturó una vista simultánea con los tres estados tras acciones en la interfaz del publicador. | [Registro manual](evidencias/pruebas-manuales-finales-2026-11-19.md), [estados](evidencias/16-seguimiento-tres-estados.png), [panel](evidencias/15-panel-estados-resueltos.png) | Verificado en browser |
| F-T07 | Guardar URL inválida de perfil/repositorio y fecha imposible. | El formulario/API rechaza entradas incorrectas. | URL de perfil rechazada con mensaje; el navegador no aceptó URL mal formada de repositorio; T-15 y T-10 verifican servidor/API. | [URL perfil](evidencias/17-url-invalida-rechazada.png), [URL repositorio](evidencias/20-repositorio-invalido-rechazado.png), [salida de pruebas](evidencias/pruebas-16-2026-11-19.txt) | Verificado |
| F-T08 | Revisar navegación responsive y estado vacío. | Navegación utilizable y mensaje cuando no hay datos. | Se navegó a Mi perfil en viewport emulado 390×844; se capturaron búsqueda y postulaciones vacías. | [Navegación móvil](evidencias/18-navegacion-movil.png), [búsqueda vacía](evidencias/05-catalogo-sin-resultados.png), [postulaciones vacías](evidencias/19-postulaciones-vacias.png) | Verificado en Chrome emulado |

### Evidencia visual

![Perfil y proyecto tras reiniciar el servidor](evidencias/13-perfil-proyecto-despues-reinicio.png)

![Seguimiento con los tres estados](evidencias/16-seguimiento-tres-estados.png)

![Validación de URL no permitida](evidencias/17-url-invalida-rechazada.png)

![Validación del campo de repositorio](evidencias/20-repositorio-invalido-rechazado.png)

![Estado vacío de postulaciones](evidencias/19-postulaciones-vacias.png)

## 7. GitHub: commits, Issues, PR y release

- Repositorio privado: [Amsket/JobStart](https://github.com/Amsket/JobStart).
- Issues HU: #2 a #12 según su mapeo en la [entrega de revisión 2](ENTREGA_REVISION_2.md).
- PR #1, #14 y [#15](https://github.com/Amsket/JobStart/pull/15) están integrados en `develop`; el release [PR #16](https://github.com/Amsket/JobStart/pull/16) está integrado en `master`.
- No existe aprobación humana de pares; es un proyecto individual. La autoevaluación asistida no se presenta como aprobación independiente.
- La etiqueta anotada [v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) y el release están publicados en el commit `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`. La sincronización hacia `develop` se integró mediante [PR #17](https://github.com/Amsket/JobStart/pull/17), merge commit `4cceb8b10763141071ab5ca0fb57e87ea909877e`.
- El proyecto tiene un solo integrante; no se atribuye aprobación a otra persona. La auditoría técnica asistida por IA está documentada en el PR.

## 8. Problemas, pendientes y riesgos

- **Compatibilidad de tecnología:** la guía enumera PHP + SQLite, JavaScript + Firebase, o PHP + SQLite + API externa. El proyecto usa JavaScript de navegador, Node.js con HTTP integrado y SQLite. No usa PHP, Firebase, API externa ni Express. Node.js + SQLite no coincide con las opciones enumeradas, por lo que existe riesgo de incumplir la restricción. No se hizo una migración mayor sin autorización.
- Perfil y proyecto sintético persistieron tras restart en una base SQLite aislada.
- T-14 a T-16 agregan cobertura automatizada de rechazo, URL con esquema no permitido y permiso de administrador. No hay captura de interfaz para vencimiento o edición ajena; esos casos se verifican en la API.
- La navegación móvil se comprobó en Chrome con viewport emulado, no en un dispositivo físico.
- La revisión final está fechada para el futuro y este documento es preparación, no constancia de evaluación.
- Proyecto individual; nombre y matrícula no proporcionados (—). No se inventan otros integrantes ni contribuciones.
- La excepción académica Node.js + SQLite sigue a la espera de decisión del instructor. El release técnico no equivale a aprobación académica ni afirma cumplimiento literal del stack permitido.
- La evaluación del 3 dic 2026 es futura; este documento es preparación y evidencia técnica, no constancia de evaluación.

## 9. Participación por integrante

| Integrante | Aportación realizada | Commits/Issues/PR |
| --- | --- | --- |
| — (responsable único; matrícula —) | Trabajo individual verificable en el historial disponible; no se atribuye retrospectivamente autoría de commits sin datos de autor confirmados. | [Commit base](https://github.com/Amsket/JobStart/commit/5160bb1) · [PR #1](https://github.com/Amsket/JobStart/pull/1) · [PR #14](https://github.com/Amsket/JobStart/pull/14) · [PR #15](https://github.com/Amsket/JobStart/pull/15) · [PR #16](https://github.com/Amsket/JobStart/pull/16) · [PR #17](https://github.com/Amsket/JobStart/pull/17) |

## 10. Guion de demostración (8–10 minutos)

1. 0:00–1:00: problema, objetivo y límite del MVP.
2. 1:00–2:00: catálogo, búsqueda por tecnología y filtros.
3. 2:00–3:00: detalle y fecha de cierre.
4. 3:00–4:30: iniciar sesión como estudiante; editar perfil y abrir proyectos.
5. 4:30–6:00: postular, ver estado y demostrar los permisos con dos cuentas.
6. 6:00–7:30: publicador crea/edita/cierra oportunidad y resuelve una postulación.
7. 7:30–8:30: mostrar rechazo de vencida y duplicado, mensajes y estado vacío.
8. 8:30–10:00: esquema SQLite, pruebas, restricciones tecnológicas y pendientes.

Ejecutar npm start y abrir http://127.0.0.1:3000 antes de iniciar. Usar únicamente las cuentas y datos sintéticos del README.
