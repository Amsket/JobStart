# JobStart

JobStart reúne perfiles estudiantiles, proyectos con evidencia y oportunidades académicas de corta duración. El producto no incluye contratación, pagos ni procesos de nómina.

## Requisitos

- Node.js 22.5 o posterior, con el módulo node:sqlite.
- npm 10 o posterior para compilar los estilos.
- Un navegador moderno.

La interfaz usa JavaScript sin framework. El servidor usa Node.js con su módulo HTTP integrado y SQLite; no se usa Express, PHP, Firebase ni API externa. Tailwind CSS se compila para las clases de presentación. La guía del curso enumera PHP + SQLite, JavaScript + Firebase o PHP + SQLite + API externa: Node.js + SQLite no coincide literalmente con esas opciones y puede afectar la evaluación. No se hizo una migración mayor sin autorización.

## Instalación

Desde esta carpeta:

    npm install
    npm run css
    npm start

Abre http://127.0.0.1:3000. Para usar otro puerto, define PORT. La base se crea en data/jobstart.sqlite; también puedes indicar otra ruta con JOBSTART_DB_PATH.

La primera ejecución aplica database/schema.sql y carga database/seed.sql. Los registros que agregues después se conservan al reiniciar el servidor.

Node.js 22 muestra un aviso ExperimentalWarning para node:sqlite; el servidor continúa funcionando.

## Cuentas de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudiante | alumno@jobstart.test | Alumno2026! |
| Publicador | publicador@jobstart.test | Publicador2026! |
| Administrador | admin@jobstart.test | AdminJob2026! |

Las cuentas y los datos iniciales son sintéticos y solo sirven para la demostración local. El registro crea cuentas de estudiante. Las cuentas de publicador y administrador se cargan desde la semilla.

## Funciones

- Catálogo público con búsqueda por texto, tecnología o habilidad, tipo y fecha de cierre.
- Detalle de oportunidad con descripción, modalidad, habilidades y fecha límite.
- Perfil de estudiante con biografía, habilidades, enlaces, proyectos y evidencias.
- Postulación con mensaje, estado pendiente/aceptada/rechazada y seguimiento personal.
- Panel de publicación para crear, editar, cerrar o eliminar convocatorias y resolver postulaciones.
- Validación de enlaces, fechas y campos; no permite postulaciones vencidas ni duplicadas.
- Permisos por rol y propiedad; una cuenta de estudiante solo modifica su perfil y sus proyectos.

## Datos y decisiones

El esquema relacional está en database/schema.sql y la semilla sintética en database/seed.sql. El modelo y las historias están descritos en docs/MODELO_DATOS.md y docs/HISTORIAS_USUARIO.md.

No hace falta una API externa para el MVP: los enlaces de proyectos y repositorios se pueden capturar manualmente. La aplicación no solicita ni guarda datos personales reales de otras personas.

## Pruebas

    npm test

La matriz y los resultados están en docs/PRUEBAS.md.

## Seguridad y alcance local

Las contraseñas se guardan con scrypt, las consultas usan parámetros, las operaciones de escritura requieren sesión y token CSRF, y el servidor valida el rol y la propiedad de cada registro. La base de datos queda fuera de la carpeta pública. El servidor escucha solo en 127.0.0.1; la sesión vive en memoria y se debe iniciar sesión otra vez después de reiniciarlo.

Este proyecto está preparado para una demostración local. Antes de publicarlo en Internet habría que añadir HTTPS, almacenamiento de sesiones compartido, recuperación de contraseña y una política de privacidad.

## Recorrido de demostración

El guion de 8 a 10 minutos está en docs/GUIA_DEMO.md. Las credenciales de demostración permiten recorrer los flujos de estudiante y de publicador desde la misma instalación.

Las capturas verificadas están en [docs/evidencias](docs/evidencias/), con los resultados y límites anotados en [el registro manual](docs/evidencias/pruebas-manuales-finales-2026-11-19.md). El script de Playwright requiere Google Chrome y un servidor local activo; para los modos de estados y estado vacío usa `JOBSTART_CAPTURE_STATES=1` o `JOBSTART_CAPTURE_EMPTY=1` y una base de datos sintética aislada (`JOBSTART_DB_PATH`), como se describe en el registro. El repositorio privado es [Amsket/JobStart](https://github.com/Amsket/JobStart); `master` es la rama predeterminada. PR #1, #14 y #15 están integrados en `develop`; el release PR [#16](https://github.com/Amsket/JobStart/pull/16) está integrado en `master`. La etiqueta [v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) fue publicada. La sincronización hacia `develop` se integró mediante [PR #17](https://github.com/Amsket/JobStart/pull/17). La compatibilidad académica de Node.js + SQLite y las evaluaciones futuras siguen pendientes; el release no afirma aprobación docente.
