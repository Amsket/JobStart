# JobStart 1.0.0 - release final de PHP y SQLite

## Identificación

- Proyecto: JobStart
- Curso: Aplicaciones de Internet
- Repositorio: <https://github.com/Amsket/JobStart>
- Rama estable: `master`
- Tag: `v1.0.0`
- Commit de la aplicación verificada: `154cad75b21fe87dc49fbfc557600fa1cb711aab`
- Tecnología: PHP nativo, PDO, SQLite, HTML, CSS y JavaScript de navegador
- Proyecto individual; no se atribuyen revisores ni calificación docente.

## Funcionalidad

Estudiantes crean su perfil y portafolio, encuentran y filtran oportunidades, envían postulaciones y consultan sus estados. Publicadores administran sus propias oportunidades y revisan candidatos. Administración gestiona globalmente las publicaciones y postulaciones.

## Seguridad e integridad

La aplicación utiliza hash de contraseñas, sesiones, tokens CSRF, consultas PDO preparadas, validación y escape HTML del lado del servidor, autorización por rol y propiedad, transacciones, claves foráneas y restricción única de postulaciones.

## Verificación

- `env TZ=UTC php tests/integration.php`: 208 aprobadas, 0 fallidas.
- PHP lint: 10 archivos sin errores.
- Inicialización y persistencia SQLite: `integrity_check=ok`.
- Ciclo de navegador verificado para estudiante, publicador y administración.
- Verificación negativa de rol: solicitud estudiantil al panel de administración rechazada con HTTP 403.
- Assets esenciales locales verificados con solicitudes externas bloqueadas.
- Evidencia detallada: `docs/evidence/final-tag/` y `docs/evidence/responsive/`.

## Instalación y demo

Requisitos: PHP con PDO SQLite, `mbstring` y sesiones; SQLite 3.35 o posterior para migraciones; navegador moderno.

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Abre <http://127.0.0.1:8001>. Las cuentas sintéticas y contraseñas están en `README.md`.

## Alcance

JobStart es una aplicación académica local. No se hicieron pruebas de carga ni una auditoría formal de accesibilidad, y no se declara despliegue de producción ni evaluación docente.
