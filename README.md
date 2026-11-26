# JobStart-PHP

Plataforma universitaria en español para que estudiantes conozcan prácticas, proyectos, servicio social y voluntariado, y para que organizaciones publiquen oportunidades formativas. La aplicación se implementa con PHP nativo, SQLite mediante PDO, HTML5, clases de utilidad Tailwind, CSS propio mínimo y JavaScript nativo.

## Requisitos verificados

- PHP 8.x con `PDO`, `pdo_sqlite`, `mbstring` y sesiones.
- SQLite 3.35 o posterior para que la migración local de esquema pueda quitar la antigua columna de compensación.
- Navegador con conexión a Internet para cargar Tailwind CSS Browser CDN v4 y la familia Google Font Plus Jakarta Sans, requeridos por la guía académica.

La instalación disponible y ejecutada en esta máquina fue PHP 8.6.0 de Homebrew con PDO SQLite y SQLite 3.54.1. No se encontraron binarios de PHP 8.3, 8.4 o 8.5. Por eso, las pruebas de ejecución descritas en este repositorio confirman PHP 8.6.0; no se afirma que se haya ejecutado la suite en PHP 8.1–8.5 ni en PHP 8.3. El código usa sintaxis disponible desde PHP 8.1, pero esa compatibilidad no se ha verificado ejecutando esos intérpretes.

No requiere Node.js, npm, Composer, framework, compilación ni instalación de dependencias de servidor.

## Iniciar en el puerto 8001

Desde la raíz del repositorio:

```sh
php -S 127.0.0.1:8001 -t public public/router.php
```

Abre <http://127.0.0.1:8001>. En la primera solicitud se crea `storage/jobstart.sqlite`, se aplica [`database/schema.sql`](database/schema.sql) y se cargan los datos ficticios desde [`database/seed.sql`](database/seed.sql). Las bases locales no se versionan.

Si `php` no está en el `PATH` de macOS con Homebrew, utiliza:

```sh
/opt/homebrew/bin/php -S 127.0.0.1:8001 -t public public/router.php
```

Para iniciar con una base independiente:

```sh
JOBSTART_DB=/tmp/jobstart-clean.sqlite php -S 127.0.0.1:8001 -t public public/router.php
```

Las bases locales con esquema versión 1 se migran automáticamente a versión 2 en la primera solicitud. La migración conserva las oportunidades, agrega tipo y etiquetas tecnológicas, y elimina la columna de compensación.

## Cuentas ficticias de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudiante | `ana@jobstart.local` | `Estudiante2026!` |
| Estudiante | `mateo@jobstart.local` | `Estudiante2026!` |
| Estudiante | `sofia@jobstart.local` | `Estudiante2026!` |
| Publicador | `mariana@jobstart.local` | `Empresa2026!` |
| Publicador | `diego@jobstart.local` | `Empresa2026!` |
| Administración | `admin@jobstart.local` | `Admin2026Seguro!` |

Son cuentas y oportunidades locales ficticias. El registro público solo permite crear cuentas de estudiante; los roles de publicador y administración no se asignan desde formularios públicos.

## Funcionalidad

- Estudiantes: registro, inicio y cierre de sesión; edición y eliminación autorizada del perfil; biografía, habilidades, enlaces y proyectos; búsqueda y filtros por modalidad, tecnología, tipo y fecha; envío de interés y seguimiento de estados pendiente, aceptada y rechazada.
- Publicadores: perfil de organización; creación, edición, cierre y eliminación lógica de oportunidades propias; revisión de perfiles y portafolios; decisión de aceptar o rechazar postulaciones pendientes.
- Administración: gestión global de oportunidades y postulaciones, conservando su historial.
- Reglas de dominio: no admite aplicaciones duplicadas ni nuevas solicitudes para oportunidades cerradas o vencidas; las decisiones finales de una postulación no se revierten.
- Indicador interno: el catálogo muestra cuántas oportunidades abiertas cierran dentro de los próximos siete días. El cálculo se hace sobre SQLite y ayuda a ordenar la atención de fechas próximas.

El producto no incluye contratación, nómina, pagos ni procesamiento de compensaciones.

## Persistencia e instalación limpia

`app/database.php` aplica el archivo de esquema con una transacción SQLite consistente. `app/seed.php` carga el SQL ficticio solo cuando la base no contiene cuentas. Las restricciones de `database/schema.sql` incluyen claves foráneas, roles, estados y una clave única por estudiante y oportunidad.

Para probar una instalación limpia sin modificar la demostración habitual, define una ruta temporal nueva en `JOBSTART_DB` como en el ejemplo anterior. Para reiniciar una base local existente, primero conserva una copia y después elimina el archivo de SQLite junto con sus archivos `-wal` y `-shm`; al siguiente acceso se aplica el esquema y se cargan los datos demo. No hagas ese reinicio si quieres conservar datos locales.

## Verificación automatizada

```sh
php tests/integration.php
find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l
```

La suite inicia un servidor PHP temporal en un puerto libre y usa una base SQLite temporal. Comprueba inicialización limpia, esquema, migración, rollback, validaciones y mensajes, persistencia de valores, permisos, filtros, seguridad y concurrencia. No usa la base de demostración del puerto 8001. El resultado más reciente se registra en [`docs/test-results.md`](docs/test-results.md), y las salidas originales están en [`docs/evidence/`](docs/evidence/).

## Uso de Tailwind y ausencia de API

La guía oficial requiere Tailwind y Google Fonts; esta implementación carga Tailwind CSS Browser CDN v4 y Plus Jakarta Sans directamente desde sus fuentes oficiales. No se usa una API externa: el flujo central consiste en cuentas locales, oportunidades, perfiles y postulaciones persistidas en SQLite. Una integración externa no es necesaria para esas operaciones y añadiría credenciales, disponibilidad y transmisión de datos fuera del alcance del MVP. Como enriquecimiento funcional interno, el catálogo calcula las oportunidades que cierran en siete días. El CDN y la fuente son recursos de presentación; no procesan las cuentas ni los datos de postulaciones.

## Documentación académica

- [Arquitectura técnica y modelo relacional](docs/architecture.md)
- [Historias de usuario con criterios de aceptación](docs/user-stories.md)
- [Matriz de pruebas automatizadas](docs/test-matrix.md)
- [Pruebas manuales con formato de la página 32](docs/manual-tests-revision-2.md)
- [Revisión y trazabilidad de la rúbrica oficial](docs/rubric-review.md)
- [Plantilla de entrega de revisión 2](docs/ENTREGA_REVISION_2.md)
- [Guion de demostración](docs/demo-guide.md)
- [Registro real de resolución de defectos](docs/defect-resolution-log.md)
- [Estado y plan de integración en GitHub](docs/github-integration-plan.md)
- [Inventario de evidencia de pruebas](docs/evidence/README.md)
- [Flujo de ramas y PR propuesto](docs/development-workflow.md)

## Limitaciones de evidencia

La aplicación se verificó en PHP 8.6.0 únicamente. Las pruebas visuales se describen en la matriz manual. No se afirma que haya capturas PNG/JPEG archivadas: la interfaz de navegador de esta sesión no permitió exportar las capturas al repositorio. No se publicaron ramas, PR, Issues ni releases de GitHub durante esta remediación.
