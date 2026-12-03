> **Documento histórico — Revisión 2.** Conservado como registro de su revisión original. Los estados de repositorio, tag y release que aparecen aquí son históricos y pueden ser anteriores a la publicación PHP `v1.0.0`. Consulta [`docs/ENTREGA_REVISION_FINAL.md`](ENTREGA_REVISION_FINAL.md), [`docs/release-verification.md`](release-verification.md) y [`docs/RELEASE_1.0.0.md`](RELEASE_1.0.0.md) para el estado actual.

# Plantilla de entrega — Revisión 2

> Documento histórico de 25–26 de noviembre de 2026. No describe por sí solo la release final del 2 de diciembre. Ver `ENTREGA_REVISION_FINAL.md` y `release-verification.md` para el estado actual.

Plantilla completada con los campos de las páginas 32–33 de la guía oficial. Los enlaces a PR/issues indican lo que existe o queda autorizado localmente; no se presentan enlaces futuros como artefactos publicados.

**Proyecto:** JobStart-PHP — remediación PHP + SQLite para JobStart

**Equipo e integrantes:** Proyecto individual según los registros históricos visibles de GitHub. Titular estudiante: Karlos Demian Flores Pineda; matrícula: completar por el titular, porque no aparece confirmada en este repositorio. Codex/Moon participó como asistencia de IA para implementación, pruebas y documentación; no es integrante humano. No se registró revisión humana independiente en esta remediación.

**Revisión / fecha:** Revisión 2 / 26 de noviembre de 2026

**Repositorio GitHub:** [Amsket/JobStart](https://github.com/Amsket/JobStart), privado. La copia PHP independiente está solo local y aún no se integró ni publicó.

**Rama de integración:** `develop`; `master` recibe una release mediante PR desde `release/*` únicamente.

**URL de demostración (si existe):** <http://127.0.0.1:8001> (solo local; no desplegada).

## 1. Objetivo de esta entrega

Persistir perfiles, portafolios, oportunidades y expresiones de interés; aplicar filtros por tecnología, tipo y fecha; reforzar validaciones y permisos; y corregir la gestión de transacciones para que la instalación y la semilla sean reproducibles.

## 2. Funcionalidades implementadas

| Historia/Issue | Qué hace | Responsable | Rama feature | PR | Estado |
| --- | --- | --- | --- | --- | --- |
| HU-E01–E04 / historias locales | Cuenta, perfil propio y CRUD del portafolio | Titular estudiante define y valida alcance; Codex/Moon (IA) implementó esta remediación | `feature/php-transaction-schema` local; sin push | No creado | Implementado local; suite ejecutada |
| HU-E05 / #8 | Catálogo y filtros por modalidad, tecnología, tipo y fecha | Titular estudiante define y valida alcance; Codex/Moon (IA) implementó esta remediación | `feature/php-transaction-schema` local; sin push | No creado | Implementado local; suite y recorrido ejecutados |
| HU-E06 / historias locales | Interés único y seguimiento de estados | Titular estudiante define y valida alcance; Codex/Moon (IA) implementó esta remediación | `feature/php-transaction-schema` local; sin push | No creado | Implementado local; suite ejecutada |
| HU-P01–P03 / #13 | Perfil de organización, CRUD de oportunidad, inspección de candidatos y decisión terminal | Titular estudiante define y valida alcance; Codex/Moon (IA) implementó esta remediación | `feature/php-transaction-schema` local; sin push | No creado | Implementado local; suite y recorridos ejecutados |
| HU-A01–A02 / #7/#13 | Administración global de oportunidades y postulaciones | Titular estudiante define y valida alcance; Codex/Moon (IA) implementó esta remediación | `feature/php-transaction-schema` local; sin push | No creado | Implementado local; suite y recorrido ejecutados |
| HU-I01 | Indicador SQLite de cierres próximos dentro de siete días | Codex/Moon (IA) implementó; titular de proyecto autorizó el enriquecimiento | `feature/php-transaction-schema` local; sin push | No creado | Implementado y probado en instalación limpia |

Los Issues #7, #8 y #13 existen en el repositorio original, pero no fueron modificados en esta ejecución. Consulta el [plan de integración](github-integration-plan.md).

## 3. Instrucciones para ejecutar (paso a paso)

1. **Requisitos y versiones.** PHP 8.x con `PDO`, `pdo_sqlite`, `mbstring` y sesiones; SQLite 3.35 o posterior para la migración v1→v2. La verificación ejecutada fue PHP 8.6.0 de Homebrew y SQLite 3.54.1; PHP 8.3 no está instalado. Internet solo es necesario para cargar Tailwind Browser CDN y Google Fonts.
2. **Clonar repositorio.** En esta remediación, usa el checkout local `JobStart-PHP`; el árbol PHP no está publicado. Si se autoriza la integración, el destino histórico que conserva la revisión 1 es [Amsket/JobStart](https://github.com/Amsket/JobStart), con ramas feature desde `develop`.
3. **Configurar dependencias/variables (sin secretos reales).** No hay dependencias Composer/npm. Opcional: establece `JOBSTART_DB=/ruta/local/jobstart.sqlite`; sin variable, usa `storage/jobstart.sqlite`. No se requieren secretos.
4. **Inicializar SQLite.** Abre la app una vez: se ejecutan `database/schema.sql` y, si la base está vacía, `database/seed.sql`. No se borran bases preexistentes. Consulta [README](../README.md) para la semilla y contraseñas ficticias.
5. **Ejecutar servidor.** Desde la raíz del checkout PHP: `php -S 127.0.0.1:8001 -t public public/router.php`.
6. **Abrir URL y credenciales demo.** Visita <http://127.0.0.1:8001> y utiliza solo las cuentas `@jobstart.local` descritas en el README.

## 4. Modelo de datos y cambios en esta revisión

El modelo y las relaciones están en [architecture.md](architecture.md) y el SQL canónico en `database/schema.sql`. Esta revisión agrega tipo de oportunidad, etiquetas de tecnología/habilidad, perfil de organización y reglas para los estados de interés; elimina el campo de compensación de la base nueva y su migración; y añade la semilla sintética independiente `database/seed.sql`. Las postulaciones son únicas por estudiante/oportunidad, utilizan claves foráneas y preservan el historial al cerrar/eliminar lógicamente publicaciones.

## 5. Evidencia de pruebas

Se registran 12 pruebas manuales con los seis campos de la plantilla: 12 aprobadas, cuatro negativas y mediciones responsive sin desbordamiento a 1280×900, 768×900 y 390×844. La integración automatizada actual reporta 155 aprobadas y 0 fallidas; el lint de nueve archivos PHP no mostró errores. Resultados y límites en [test-results.md](test-results.md), [manual-tests-revision-2.md](manual-tests-revision-2.md) y `docs/evidence/`.

| ID | Acción | Resultado esperado | Resultado obtenido | Evidencia | Estado |
| --- | --- | --- | --- | --- | --- |
| T-01 | Instalación vacía, esquema, seed, `integrity_check`, transacción y rollback. | Inicializa versión 2, persiste las seis cuentas demo y revierte filas parciales conservando la excepción. | Suite: todos estos checks aprobaron; fila parcial ausente y `integrity_check=ok`. | [`test-run-2026-11-25-remediation.txt`](evidence/test-run-2026-11-25-remediation.txt) | Aprobado |
| T-02 | Intentar registrar una contraseña corta; comparar mensaje y base. **Negativa.** | Mostrar mínimo de 12 caracteres y no crear cuenta. | Mensaje exacto contrastado; no hay fila del correo. | Suite automatizada + caso M-09 | Aprobado |
| T-03 | Como publicador secundario, intentar modificar una oportunidad ajena. **Negativa.** | Denegar la mutación y preservar título, estado y relaciones. | Ruta de edición denegada y POST cruzado sin cambio en SQLite. | Suite automatizada + caso M-11 | Aprobado |
| T-04 | Convertir un timestamp UTC cercano a medianoche a fecha local. | Presentar 03:05 UTC como el día anterior en Ciudad de México. | La UI muestra 25/11/2026 para 26/11/2026 03:05 UTC. | Suite automatizada, check de zona horaria | Aprobado |
| T-05 | Clonar el commit en una carpeta limpia y ejecutar la suite con `TZ=UTC`. | Inicializa archivos temporales y aprueba el conjunto completo sin base previa. | El checkout limpio ejecutó 155 checks; 0 fallidos. | [`test-run-clean-checkout-2026-11-25.txt`](evidence/test-run-clean-checkout-2026-11-25.txt) | Aprobado |
| T-06 | Clonar el `develop` integrado localmente y repetir la suite bajo `TZ=UTC`. | La rama de integración es reproducible desde checkout limpio. | El commit local `19f4b00` ejecutó 155 checks; 0 fallidos. | [`test-run-develop-checkout-2026-11-25.txt`](evidence/test-run-develop-checkout-2026-11-25.txt) | Aprobado |

## 6. GitHub: enlaces de commits, PR, issues y release

- Estado real a 25/11/2026: `develop` del original en `f82da5efa95020dc79a91759ed4d1dfdcfc1321b`; `master` y tag histórico `v1.0.0` en `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`.
- No hay commits remotos de esta remediación, PR nuevos, Issues actualizados ni release nueva. El repositorio independiente `JobStart-PHP` sí tiene un ensayo local de dos integraciones: `feature/rev2-php-sqlite-foundation` se integró en `develop` por `8a959f9`, y `feature/rev2-filters-and-evidence` por `19f4b00`. Son merges locales, no PR de GitHub. `master` local (`25ac1d7`) no se cambió.
- El plan propuesto usa dos PR feature integrados en `develop` y actualiza Issues existentes con evidencia. Revisión 2 no requiere una release. Para la evaluación final, se debe resolver la colisión histórica de `v1.0.0` descrita en el plan; no se mueve esa etiqueta ni se reescribe historia.
- Enlaces y secuencia propuestos: [github-integration-plan.md](github-integration-plan.md). Requiere autorización para operaciones remotas.

## 7. Problemas conocidos, pendientes y riesgos

- No se ejecutó la aplicación en PHP 8.3 ni en PHP 8.1–8.5; solo se confirmó PHP 8.6.0.
- Las pruebas responsive cubrieron 1280×900, 768×900 y 390×844 sin desbordamiento; las capturas fueron mostradas durante la sesión, pero no se exportaron al repositorio.
- Tailwind CDN y Google Fonts necesitan conectividad. La justificación para no consumir una API de dominio está en README y architecture.
- Las ramas, PR, Issues y participación de GitHub de esta remediación están pendientes de autorización y ejecución; no hay aprobación humana independiente registrada.
- Antes de entregar, completar el nombre y matrícula del estudiante responsable y añadir los enlaces reales a commits/PR/Issues una vez publicados.

## 8. Participación por integrante (tarea, commit y evidencia)

La evidencia histórica visible describe un proyecto individual y no registra compañeros ni revisión por pares humana independiente. El titular estudiante Karlos Demian Flores Pineda definió el objetivo, decisiones y límites de la tarea; Codex/Moon aportó con IA en código, pruebas y documentación local. Esa asistencia no se atribuye a una persona estudiante ni se presenta como peer review. La matrícula debe completarla el titular.

## 9. Guion de demostración (8–10 minutos en la revisión final)

Consulta [demo-guide.md](demo-guide.md): catálogo y cuatro filtros; editar perfil y portafolio como estudiante; expresar interés y revisar estado; administrar organización y publicación como publicador; inspeccionar un candidato y resolver una solicitud; mostrar permisos y decisión global de administración; y enseñar persistencia, validez de enlaces y registros de prueba. El guion debe mostrar una escritura real y recargar la página antes de presentar el resultado.
