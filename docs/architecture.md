# Arquitectura técnica

## Resumen

JobStart es una aplicación monolítica renderizada en servidor, implementada con PHP nativo y SQLite mediante PDO. `public/index.php` valida solicitudes y roles, `app/domain.php` concentra validaciones y reglas de negocio, `app/database.php` inicializa y migra el esquema, `app/security.php` gestiona sesión/CSRF/escape/permisos y `app/views.php` genera HTML en español. Las vistas usan clases Tailwind CSS Browser CDN 4.3.5, Google Font Plus Jakarta Sans, una hoja CSS pequeña y JavaScript nativo.

El servidor de desarrollo escucha en `127.0.0.1:8001`. `public/router.php` entrega activos estáticos y envía las demás rutas a `public/index.php`. El código de servidor y los datos SQLite viven fuera de la carpeta pública.

## Archivos principales

```text
app/
  bootstrap.php       Zona horaria PHP/SQLite, sesión, conexión e inicialización demo
  database.php        PDO, versión de esquema, migración y transacciones
  domain.php          Validaciones, filtros, autorización y operaciones
  security.php        Escape HTML, CSRF, sesión, roles y redirecciones
  seed.php            Carga de datos sintéticos solo en una base vacía
  views.php           HTML semántico en español con utilidades Tailwind
database/
  schema.sql          Esquema SQLite canónico, versión 2
  seed.sql            Cuentas y datos ficticios de demostración
public/
  index.php           Acciones HTTP y enrutamiento de páginas
  router.php          Enrutador del servidor local
  assets/app.css      Reglas globales y navegación adaptable mínima
  assets/app.js       Menú móvil, confirmaciones y contadores
storage/              Base local ignorada por Git
tests/integration.php Pruebas HTTP, SQLite, permisos y concurrencia
docs/                 Requisitos, historias, pruebas y evidencia
```

## Modelo relacional

```mermaid
erDiagram
    USERS ||--o| STUDENT_PROFILES : tiene
    USERS ||--o{ STUDENT_SKILLS : desarrolla
    USERS ||--o{ PROFESSIONAL_LINKS : comparte
    USERS ||--o{ PORTFOLIO_PROJECTS : crea
    USERS ||--o| PUBLISHER_PROFILES : representa
    USERS ||--o{ OPPORTUNITIES : publica
    USERS ||--o{ APPLICATIONS : envia
    OPPORTUNITIES ||--o{ APPLICATIONS : recibe

    USERS {
      int id PK
      text name
      text email UK
      text password_hash
      text role
    }
    STUDENT_PROFILES {
      int user_id PK,FK
      text bio
    }
    STUDENT_SKILLS {
      int id PK
      int user_id FK
      text name
    }
    PROFESSIONAL_LINKS {
      int id PK
      int user_id FK
      text label
      text url
    }
    PUBLISHER_PROFILES {
      int user_id PK,FK
      text organization
      text website
    }
    PORTFOLIO_PROJECTS {
      int id PK
      int user_id FK
      text title
      text summary
      text url
    }
    OPPORTUNITIES {
      int id PK
      int owner_id FK
      text title
      text organization
      text category
      text opportunity_type
      text technologies
      text location
      text modality
      text closes_on
      text status
    }
    APPLICATIONS {
      int id PK
      int student_id FK
      int opportunity_id FK
      text status
      text cover_letter
    }
```

`database/schema.sql` es la fuente de verdad de una instalación limpia y define `PRAGMA user_version = 2`. La migración desde la versión 1 agrega tipo y tecnologías, quita `salary_range` y asigna etiquetas al conjunto sintético conocido. `database/seed.sql` fija seis cuentas ficticias y oportunidades con cierres relativos al día de la carga.

Todas las tablas con propiedad de usuario tienen claves foráneas con cascada. Las oportunidades limitan modalidad, tipo y estado. Las postulaciones limitan estado y tienen `UNIQUE(student_id, opportunity_id)`. Las conexiones habilitan `PRAGMA foreign_keys = ON`; los datos de entrada se consultan mediante parámetros PDO.

## Transacciones y reglas de estado

`transaction()` comienza, confirma y revierte usando comandos SQLite coherentes (`BEGIN`/`BEGIN IMMEDIATE`, `COMMIT`, `ROLLBACK`) mediante la misma conexión PDO. No combina `exec('BEGIN')` con `$pdo->commit()`.

La solicitud de interés verifica dentro de una transacción inmediata que la oportunidad sigue abierta y no ha vencido; la restricción única cubre solicitudes simultáneas. Una aplicación solo pasa de `pending` a `accepted` o `rejected`, una vez. Una oportunidad cerrada o eliminada deja de aceptar solicitudes. La eliminación de una publicación es lógica y conserva las postulaciones; eliminar la cuenta de estudiante elimina sus datos relacionados mediante cascada.

El catálogo valida y combina palabra clave, modalidad, tecnología, tipo y cierre máximo. El indicador de cierres próximos cuenta oportunidades abiertas cuya fecha cae entre hoy y los siguientes siete días, inclusive.

## Seguridad y límites de confianza

- Contraseñas con `password_hash()` y `password_verify()`.
- Regeneración de sesión al iniciar; cookies HttpOnly, SameSite=Lax y Secure en HTTPS.
- Token CSRF en cada formulario POST.
- Autorización por rol y propietario en el servidor para oportunidades y aplicaciones.
- Validación en servidor de nombres, longitudes, correos, enlaces HTTP/HTTPS, fechas, tipos y estados.
- Escape contextual con `htmlspecialchars()` en textos y atributos HTML.
- PDO con consultas preparadas, claves foráneas, transacciones y restricciones SQL.

La administración puede gestionar globalmente publicaciones y aplicaciones. Una persona publicadora solo gestiona sus oportunidades. Una persona estudiante solo edita su propio perfil, proyectos y postulaciones.

## Dependencias de presentación y API

La guía oficial pide Tailwind y Google Fonts, por lo que el navegador solicita los estilos Tailwind CSS Browser CDN 4.3.5 y la fuente Plus Jakarta Sans. Son recursos de presentación. No se llama a una API externa ni se envían perfiles o postulaciones a terceros: el MVP se cubre con reglas locales y SQLite. La justificación y el enriquecimiento funcional interno están en el [README](../README.md) y la [trazabilidad de rúbrica](rubric-review.md).

## Runtime verificado

La app configura `America/Mexico_City` para PHP y `TZ` antes de abrir PDO; SQLite usa `localtime` para las mismas reglas de fecha de negocio. La suite fuerza un host UTC y comprueba que seed, filtro, elegibilidad y estadística siguen usando la fecha local. La suite y la instalación limpia se ejecutaron con PHP 8.6.0 (Homebrew), `pdo_sqlite` y SQLite 3.54.1. Una reauditoría académica independiente reportó éxito con PHP 8.3.6, sin registro bruto disponible aquí; esa versión no está instalada localmente. No se afirma ejecución en otros runtimes. La migración requiere SQLite 3.35 o posterior por `ALTER TABLE ... DROP COLUMN`.
