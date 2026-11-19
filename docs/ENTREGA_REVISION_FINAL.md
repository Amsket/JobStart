# Entrega de revisión final

**Proyecto:** JobStart  
**Equipo e integrantes:** Proyecto individual (1 integrante); nombre y matrícula: —  
**Revisión/fecha:** Semana 3 – 3 dic 2026 (material preparado anticipadamente; evaluación no realizada)  
**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart)  
**Rama de integración:** develop  
**URL de demostración:** No disponible; ejecución local

## 1. Objetivo

Preparar la lista de comprobación para la entrega final sin afirmar que la evaluación futura, la revisión técnica de un proyecto individual o el release ya ocurrieron.

## 2. Funcionalidades y trazabilidad

Las historias HU-01 a HU-09 están registradas como Issues en GitHub y descritas en [HISTORIAS_USUARIO.md](HISTORIAS_USUARIO.md). El código funcional está en el commit base. Las ramas feature y PR deben reflejar cambios verificables; no se atribuyen ramas históricas al código preexistente.

| Historia/Issue | Descripción | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-01 [#3](https://github.com/Amsket/JobStart/issues/3) | Catálogo de oportunidades y cierre. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-02 [#8](https://github.com/Amsket/JobStart/issues/8) | Búsqueda por habilidad y filtros. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-03 [#2](https://github.com/Amsket/JobStart/issues/2) | Perfil y enlaces estudiantiles. | Responsable único | — (perfil en commit base; evidencia en feature) | [PR #1](https://github.com/Amsket/JobStart/pull/1) (test T-13 y evidencia; funcionalidad en commit base) | Implementada en commit base; PR #1 documenta evidencia |
| HU-04 [#9](https://github.com/Amsket/JobStart/issues/9) | Proyectos y evidencia. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-05 [#11](https://github.com/Amsket/JobStart/issues/11) | Postulación con mensaje. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-06 [#5](https://github.com/Amsket/JobStart/issues/5) | Seguimiento del estado. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-07 [#4](https://github.com/Amsket/JobStart/issues/4) | Gestión de oportunidades del publicador. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente |
| HU-08 [#6](https://github.com/Amsket/JobStart/issues/6) | Cierre y resolución de postulaciones. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente; cobertura parcial |
| HU-09 [#12](https://github.com/Amsket/JobStart/issues/12) | Gestión administrativa. | Responsable único | — (commit base, sin feature separada) | — (sin PR histórico) | Implementada localmente; falta prueba explícita |

## 3. Instalación y ejecución

Requisito: Node.js 22.5 o posterior y npm 10 o posterior.

1. Clonar el repositorio: git clone https://github.com/Amsket/JobStart.git
2. Entrar a la carpeta: cd JobStart
3. Instalar dependencias: npm install
4. Compilar CSS: npm run css
5. Ejecutar pruebas: npm test
6. Iniciar aplicación: npm start
7. Abrir http://127.0.0.1:3000.

La primera ejecución crea data/jobstart.sqlite aplicando [schema.sql](../database/schema.sql) y [seed.sql](../database/seed.sql). Las cuentas de demostración sintéticas están en [README.md](../README.md).

## 4. Modelo de datos y cambios

El modelo implementado está en [MODELO_DATOS.md](MODELO_DATOS.md), con definición ejecutable en [database/schema.sql](../database/schema.sql) y registros sintéticos en [database/seed.sql](../database/seed.sql). No se debe versionar la base SQLite local.

## 5. Matriz de pruebas

Estado comprobado hasta el 19 nov 2026: T-01 a T-13 automatizadas aprobadas. La evaluación final y las pruebas manuales indicadas aquí siguen pendientes.

| ID | Acción | Resultado esperado | Resultado actual | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| F-T01 | Leer catálogo y filtrar por JavaScript. | Solo resultados coincidentes y vigentes. | Automatizado y capturado en navegador. | [Catálogo](evidencias/01-catalogo.png), [búsqueda](evidencias/02-busqueda.png) | Verificado |
| F-T02 | Enviar postulación, reiniciar servidor con la misma ruta SQLite y consultar tras iniciar sesión de nuevo. | Datos persistentes en SQLite. | Postulación, mensaje y estado pendiente reaparecieron; perfil semilla también cargó. No se probó una edición de perfil atravesando restart. | [Registro manual](evidencias/pruebas-manuales-2026-11-19.md), [captura](evidencias/07-postulacion-pendiente-persistida.png) | Verificado parcialmente |
| F-T03 | Usuario A intenta modificar perfil de usuario B. | B conserva sus datos. | Automatizado en T-13 usando dos sesiones. | [Salida T-13](evidencias/pruebas-13-2026-11-19.txt) | Verificado en API |
| F-T04 | Enviar solicitud a una convocatoria vencida. | Rechazo y cero filas nuevas. | Automatizado en T-06. | [salida anterior](evidencias/pruebas-2026-11-19.txt) | Verificado en API |
| F-T05 | Enviar solicitudes duplicadas. | Una sola postulación por pareja usuario/oportunidad. | Automatizado en T-05 y restricción SQLite. | [schema](../database/schema.sql) | Verificado en API/DB |
| F-T06 | Probar estado pendiente, aceptado y rechazado. | Los tres valores persisten y se muestran. | Pendiente observado manualmente; aceptada probada en API; rechazada pendiente. | [Registro manual](evidencias/pruebas-manuales-2026-11-19.md), [T-09](evidencias/pruebas-13-2026-11-19.txt) | Parcial |
| F-T07 | Guardar URLs inválidas y fecha imposible. | Validación visible; no persistir. | Fecha imposible probada; URL inválida pendiente de caso dedicado. | [T-10](evidencias/pruebas-2026-11-19.txt) | Parcial |
| F-T08 | Revisar navegación responsive y estado vacío. | Menú usable y mensaje cuando no hay datos. | Estado vacío de búsqueda confirmado y capturado; responsive aún no probado en viewport pequeño. | [Estado vacío](evidencias/05-catalogo-sin-resultados.png), [registro manual](evidencias/pruebas-manuales-2026-11-19.md) | Parcial |

## 6. GitHub: commits, Issues, PR y release

- Repositorio privado: [Amsket/JobStart](https://github.com/Amsket/JobStart).
- Issues HU: #2 a #12 según su mapeo en la [entrega de revisión 2](ENTREGA_REVISION_2.md).
- PR de revisión 1: [#1](https://github.com/Amsket/JobStart/pull/1) (consultar estado actual); no merge.
- Release y etiqueta v1.0.0: no creadas. Crear solo cuando los requisitos, revisión técnica individual, PRs y pruebas estén completos.
- El proyecto tiene un solo integrante; no se atribuye aprobación a otra persona. La auditoría técnica asistida por IA está documentada en el PR.

## 7. Problemas, pendientes y riesgos

- **Compatibilidad de tecnología:** la guía enumera PHP + SQLite, JavaScript + Firebase, o PHP + SQLite + API externa. El proyecto usa JavaScript de navegador, Node.js con HTTP integrado y SQLite. No usa PHP, Firebase, API externa ni Express. Node.js + SQLite no coincide con las opciones enumeradas, por lo que existe riesgo de incumplir la restricción. No se hizo una migración mayor sin autorización.
- Persistencia de una postulación tras restart ya está documentada; falta repetirla para una edición de perfil y proyecto.
- Faltan casos automatizados específicos para URL malformada, rechazo de postulación, rol administrador y estados vacíos.
- Se documentaron seis acciones browser; faltan pruebas manuales de rechazo/aceptación por publicador y URL inválida, con capturas.
- La revisión final está fechada para el futuro y este documento es preparación, no constancia de evaluación.
- Proyecto individual; nombre y matrícula no proporcionados (—). No se inventan otros integrantes ni contribuciones.
- El release requiere PR a master, merge legítimo, etiqueta v1.0.0 y sincronización por PR a develop.

## 8. Participación por integrante

| Integrante | Aportación realizada | Commits/Issues/PR |
| --- | --- | --- |
| — (responsable único; matrícula sin proporcionar) | Desarrollo base, pruebas y documentación documentadas | [Commit base](https://github.com/Amsket/JobStart/commit/5160bb1) · [PR #1](https://github.com/Amsket/JobStart/pull/1) |

## 9. Guion de demostración (8–10 minutos)

1. 0:00–1:00: problema, objetivo y límite del MVP.
2. 1:00–2:00: catálogo, búsqueda por tecnología y filtros.
3. 2:00–3:00: detalle y fecha de cierre.
4. 3:00–4:30: iniciar sesión como estudiante; editar perfil y abrir proyectos.
5. 4:30–6:00: postular, ver estado y demostrar los permisos con dos cuentas.
6. 6:00–7:30: publicador crea/edita/cierra oportunidad y resuelve una postulación.
7. 7:30–8:30: mostrar rechazo de vencida y duplicado, mensajes y estado vacío.
8. 8:30–10:00: esquema SQLite, pruebas, restricciones tecnológicas y pendientes.

Ejecutar npm start y abrir http://127.0.0.1:3000 antes de iniciar. Usar únicamente las cuentas y datos sintéticos del README.
