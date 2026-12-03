> **Historical Node.js README.** This file is retained for archival reference. Its setup, commands, and credentials describe the older Node.js implementation and do not apply to the current PHP release. See the current [project README](../../../README.md).

# JobStart

JobStart reúne perfiles estudiantiles, proyectos con evidencia y oportunidades académicas de corta duración. El producto no incluye contratación, pagos ni procesos de nómina.

## Requisitos

- Node.js 22.5 o posterior, con el módulo node:sqlite.
- npm 10 o posterior para compilar los estilos.
- Un navegador moderno.

No se usa PHP, Firebase ni un framework de frontend o backend. El servidor usa los módulos incluidos en Node.js y SQLite. Tailwind CSS se compila para las clases de presentación.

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

El esquema relacional está en database/schema.sql y la semilla sintética en database/seed.sql. El modelo y las historias están descritos en MODELO_DATOS.md y HISTORIAS_USUARIO.md.

No hace falta una API externa para el MVP: los enlaces de proyectos y repositorios se pueden capturar manualmente. La aplicación no solicita ni guarda datos personales reales de otras personas.

## Pruebas

    npm test

La matriz y los resultados están en PRUEBAS.md.

## Seguridad y alcance local

Las contraseñas se guardan con scrypt, las consultas usan parámetros, las operaciones de escritura requieren sesión y token CSRF, y el servidor valida el rol y la propiedad de cada registro. La base de datos queda fuera de la carpeta pública. El servidor escucha solo en 127.0.0.1; la sesión vive en memoria y se debe iniciar sesión otra vez después de reiniciarlo.

Este proyecto está preparado para una demostración local. Antes de publicarlo en Internet habría que añadir HTTPS, almacenamiento de sesiones compartido, recuperación de contraseña y una política de privacidad.

## Recorrido de demostración

El guion de 8 a 10 minutos está en GUIA_DEMO.md. Las credenciales de demostración permiten recorrer los flujos de estudiante y de publicador desde la misma instalación.

La guía de ramas y pull requests está en FLUJO_GITHUB.md. Aún falta configurar el repositorio propio y crear los pull requests y la etiqueta remota.

## Archived contents

The sibling review, compatibility, demo, test, user-story, and data-model documents and the `evidencias/` directory belong to the original Node.js-era project. They are preserved with their historical links and test results. Do not use them as current PHP setup or verification guidance.
