# JobStart PHP

Plataforma universitaria en español para conectar estudiantes con prácticas y oportunidades profesionales. Implementada desde cero con PHP nativo, PDO SQLite, HTML5, CSS y JavaScript sin dependencias externas.

## Requisitos

- PHP 8.1 o posterior.
- Extensiones `PDO`, `pdo_sqlite`, `session` y `mbstring`.
- No requiere Node.js, npm, Composer, framework ni servicio externo.

La implementación se verificó con PHP 8.6.0 y SQLite 3.54.1.

## Inicio local

Desde la raíz del repositorio:

```sh
php -S 127.0.0.1:8001 -t public public/router.php
```

Abre <http://127.0.0.1:8001>. En la primera solicitud se crea `storage/jobstart.sqlite` y se cargan cuentas y datos ficticios locales. La carpeta de datos está excluida de Git.

Si el comando `php` no está en tu `PATH` en macOS con Homebrew, prueba:

```sh
/opt/homebrew/bin/php -S 127.0.0.1:8001 -t public public/router.php
```

Para iniciar con otra base, define `JOBSTART_DB=/ruta/a/jobstart.sqlite` antes del comando. No hay conexión a una API ni envío de correo.

## Cuentas locales de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudiante | `ana@jobstart.local` | `Estudiante2026!` |
| Estudiante | `mateo@jobstart.local` | `Estudiante2026!` |
| Empresa | `mariana@jobstart.local` | `Empresa2026!` |
| Empresa | `diego@jobstart.local` | `Empresa2026!` |
| Administración | `admin@jobstart.local` | `Admin2026Seguro!` |

Todas las cuentas y vacantes son ficticias. El registro público crea únicamente cuentas de estudiante; los roles de empresa y administración son controlados por el sistema.

## Funciones

- Estudiantes: registro, inicio y cierre de sesión, perfil, habilidades, enlaces, portafolio, búsqueda y filtros, postulación y seguimiento.
- Empresas: publicación, edición, cierre y eliminación lógica de oportunidades propias; revisión de postulaciones y perfiles; decisión de aceptación o rechazo.
- Administración: gestión global de oportunidades y postulaciones.
- Seguridad: hashes de contraseña, regeneración de sesión, protección CSRF, validación en servidor, escape HTML, consultas preparadas, claves foráneas, transacciones, unicidad de postulaciones y autorización por rol y propiedad.

## Pruebas

```sh
php tests/integration.php
```

La suite crea una base temporal, inicia su servidor de prueba en un puerto local aleatorio, ejecuta pruebas HTTP y elimina la base temporal al terminar. No usa ni modifica la base de demostración del puerto 8001. Para una comprobación rápida de sintaxis:

```sh
find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l
```

Resultados y cobertura planeada: [`docs/test-matrix.md`](docs/test-matrix.md) y [`docs/test-results.md`](docs/test-results.md).

## Documentación académica

- Arquitectura y relaciones: [`docs/architecture.md`](docs/architecture.md)
- Historias de usuario: [`docs/user-stories.md`](docs/user-stories.md)
- Pruebas funcionales y de seguridad: [`docs/test-matrix.md`](docs/test-matrix.md)
- Recorrido de demostración: [`docs/demo-guide.md`](docs/demo-guide.md)
- Revisión de la rúbrica disponible: [`docs/rubric-review.md`](docs/rubric-review.md)
- Flujo de ramas y propuesta de pull request: [`docs/development-workflow.md`](docs/development-workflow.md)
- Evidencia visual: [`docs/evidence/`](docs/evidence/)

## Reiniciar la demostración

Detén el servidor y elimina `storage/jobstart.sqlite`, `storage/jobstart.sqlite-wal` y `storage/jobstart.sqlite-shm`. La siguiente visita crea una base nueva con los datos de demostración. No ejecutes ese paso sobre una base que quieras conservar.
