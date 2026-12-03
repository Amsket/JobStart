# JobStart

Plataforma web en español para que estudiantes presenten su perfil y portafolio, encuentren oportunidades formativas y consulten el estado de sus postulaciones. Publicadores administran sus oportunidades y revisan candidaturas; administración gestiona el catálogo global.

## Tecnología y requisitos

- PHP 8.x con PDO SQLite, `mbstring` y sesiones.
- SQLite 3.35 o posterior para ejecutar la migración del esquema.
- Navegador moderno.
- PHP 8.6.0 y SQLite 3.54.1 se verificaron en la aceptación final. También existe un reporte independiente de PHP 8.3.6, sin registro bruto disponible.
- Tailwind CSS Browser 4.3.5 se sirve desde los activos locales del proyecto. Google Fonts es opcional y tiene alternativa tipográfica local.

## Instalación y ejecución

Clona la rama estable y entra al directorio:

```sh
git clone --branch master --single-branch https://github.com/Amsket/JobStart.git
cd JobStart
php -S 127.0.0.1:8001 -t public public/router.php
```

Abre <http://127.0.0.1:8001>. En la primera solicitud se inicializa SQLite y se carga la semilla sintética solo si la base está vacía. Por defecto, la aplicación usa `storage/jobstart.sqlite`.

Para iniciar la demo aislada con cuentas, publicaciones y postulaciones sintéticas:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

El restablecimiento solo modifica `storage/demo.sqlite`. No elimina la base de datos habitual.

## Cuentas de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudiante | ana@jobstart.local | Estudiante2026! |
| Estudiante | mateo@jobstart.local | Estudiante2026! |
| Estudiante | sofia@jobstart.local | Estudiante2026! |
| Publicador | mariana@jobstart.local | Empresa2026! |
| Publicador | diego@jobstart.local | Empresa2026! |
| Administración | admin@jobstart.local | Admin2026Seguro! |

Todas las cuentas y registros de ejemplo son ficticios. El registro abierto crea únicamente cuentas estudiantiles.

## Funcionalidades

- Registro, autenticación y edición del perfil estudiantil con biografía, habilidades y enlaces profesionales.
- Portafolio con creación, edición, eliminación y enlaces de evidencia.
- Catálogo con búsqueda y filtros de tecnología, tipo, modalidad y fecha.
- Postulaciones únicas y seguimiento de estados pendiente, aceptada y rechazada.
- Administración de oportunidades por publicadores con control de propiedad.
- Gestión global de oportunidades y postulaciones por administración.
- Validación en servidor, control de sesiones, CSRF, consultas PDO preparadas, escape HTML, transacciones y restricciones SQLite.

JobStart no realiza contratación, pagos, nómina ni gestión de salarios.

## Pruebas

Ejecuta la suite de integración y la validación de sintaxis desde la raíz:

```sh
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

La suite crea su propia base y servidor temporal; no usa la base de demostración.

## Organización del repositorio

- `app/`: seguridad, acceso a datos, reglas de negocio y vistas.
- `public/`: punto de entrada, enrutador y activos del navegador.
- `database/`: esquema y semilla SQLite.
- `scripts/`: restablecimiento acotado de la demo.
- `tests/`: suite de integración.
- `docs/`: arquitectura, manual, requisitos, pruebas, seguridad, entrega y guías de presentación.
- `output/pdf/`: informe académico final.

## Documentación

- [Arquitectura y modelo de datos](docs/architecture.md)
- [Manual de usuario](docs/user-manual.md)
- [Trazabilidad de requisitos](docs/requirements-traceability.md)
- [Revisión de seguridad](docs/security-review.md)
- [Matriz y resultados de pruebas](docs/test-matrix.md), [resultados](docs/test-results.md)
- [Guion de demostración](docs/demo-guide.md), [defensa técnica](docs/technical-defense.md) y [recuperación](docs/emergency-recovery.md)
- [Verificación de release](docs/release-verification.md)
- [Índice de evidencia](docs/evidence/README.md)
- [Informe técnico final](docs/ENTREGA_REVISION_FINAL.md)
- [Informe académico PDF](output/pdf/ENTREGA_REVISION_FINAL.pdf)

## Release actual

La rama estable es `master`; el release `v1.0.0` corresponde a la aplicación PHP verificada. Consulta [las notas de release](docs/RELEASE_1.0.0.md) y [la verificación del repositorio](docs/release-verification.md).

## Alcance y limitaciones

La aplicación está preparada para ejecución local y demostración académica. No se ha desplegado como servicio público ni se han realizado pruebas de carga o una auditoría formal de accesibilidad. Las oportunidades, perfiles y postulaciones de la semilla son sintéticos.
