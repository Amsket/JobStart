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

Las capturas y los resultados están en [docs/evidencias](docs/evidencias/) y en el [registro manual](docs/evidencias/pruebas-manuales-finales-2026-11-19.md). Playwright necesita Google Chrome y un servidor local; sus modos de estados y lista vacía usan `JOBSTART_CAPTURE_STATES=1` o `JOBSTART_CAPTURE_EMPTY=1` con una base sintética indicada por `JOBSTART_DB_PATH`.

El repositorio privado es [Amsket/JobStart](https://github.com/Amsket/JobStart); `master` es la rama predeterminada. Los PR #1, #14 y #15 se integraron en `develop`; el PR de release [#16](https://github.com/Amsket/JobStart/pull/16) se integró en `master`, y [v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) está publicado. La sincronización de regreso a `develop` se integró mediante [PR #17](https://github.com/Amsket/JobStart/pull/17). Falta confirmar con el instructor si acepta Node.js + SQLite. Las revisiones del 26 de noviembre y 3 de diciembre aún no se realizan; el release no implica aprobación docente.
