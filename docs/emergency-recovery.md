# Recuperación rápida para la demostración

## Inicio normal

Desde la raíz del clon:

```sh
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Abre `http://127.0.0.1:8001`. La base de demostración es sintética y está separada de cualquier ruta de datos personal.

## Reiniciar solo la demo

Detén el servidor con Ctrl+C y ejecuta:

```sh
php scripts/reset-demo.php
```

El script tiene una ruta fija: `storage/demo.sqlite`. No lee ni borra la variable `JOBSTART_DB`, la base habitual `storage/jobstart.sqlite` ni rutas externas. Rechaza enlaces simbólicos y otros tipos de archivo. Reinicia el servidor con el comando anterior.

## Sin Internet

La hoja de estilo Tailwind se sirve desde `public/assets/tailwind-browser-4.3.5.js`; las vistas, formularios, base de datos y JavaScript local no requieren red. Google Fonts es opcional y la página usa una fuente de sistema como alternativa. La prueba específica de bloqueo de red queda pendiente de registro.

## Puerto ocupado

Usa, por ejemplo, el puerto 8012, tanto al iniciar como al abrir el navegador:

```sh
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8012 -t public public/router.php
```

## Si se interrumpe una acción

Regresa al catálogo; la aplicación conserva cada operación confirmada en SQLite. Si la base muestra datos de una sesión anterior, detén el servidor y ejecuta el reinicio fijo de arriba. No borres carpetas completas ni archivos SQLite fuera de `storage/demo.sqlite`.
