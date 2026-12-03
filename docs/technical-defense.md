# Guía de defensa técnica

Las respuestas describen la implementación del tag `v1.0.0` y se contrastaron con la guía académica suministrada.

## ¿Por qué PHP?

Se eligió PHP nativo para entregar una aplicación de servidor sencilla, compatible con la arquitectura acordada. Las rutas procesan formularios y generan HTML directamente; no requiere un framework ni un empaquetador.

## ¿Por qué SQLite?

SQLite mantiene el proyecto reproducible en un solo archivo y evita configurar un servidor de base de datos para la demostración. PDO ofrece parámetros, transacciones y un contrato simple. Para concurrencia o múltiples instancias en producción sería necesario evaluar PostgreSQL u otro servidor.

## ¿Cómo se relacionan los datos?

`users` tiene perfiles uno-a-uno para estudiante o publicador. Habilidades, enlaces, proyectos y oportunidades guardan el propietario como clave foránea. `applications` enlaza estudiantes con oportunidades; `UNIQUE(student_id, opportunity_id)` evita repetición y cada tabla relacionada usa claves foráneas.

## ¿Cómo autentica?

Las contraseñas se guardan con `password_hash()` y se comparan con `password_verify()`. Al iniciar sesión se regenera el identificador de sesión. Cookie: HttpOnly y SameSite=Lax; Secure se activa cuando el request usa HTTPS.

## ¿Cómo limita cada rol y propietario?

`public/index.php` valida la ruta y los handlers llaman permisos server-side en la capa de dominio. El publicador debe ser dueño de la publicación; los datos de aplicación solo se muestran al dueño o a administración. Un identificador manipulado no concede el recurso.

## ¿Qué protege CSRF y SQL?

Todos los formularios POST incluyen un token que el servidor compara. PDO usa consultas preparadas con `ATTR_EMULATE_PREPARES` desactivado; los valores de filtros no se concatenan como SQL.

## ¿Cómo se evitan XSS, duplicados y solicitudes vencidas?

Los valores que vuelven al HTML pasan por `htmlspecialchars()`. URLs externas se limitan a HTTP/HTTPS. La postulación revisa estado y fecha dentro de una transacción inmediata y además existe una restricción única. La suite prueba peticiones directas y solicitudes concurrentes.

## ¿Cómo se validan datos?

Las reglas se verifican en servidor aunque el formulario también ofrezca límites HTML. El esquema añade `CHECK`, claves foráneas, `UNIQUE` e índices; los errores de dominio regresan a la pantalla con un mensaje explícito.

## ¿Cómo se demuestra persistencia?

La ruta `JOBSTART_DB` selecciona una base SQLite. Se puede detener el servidor y volverlo a iniciar con la misma ruta; las filas se conservan. La suite automatizada repite este ciclo en una base temporal.

## ¿Qué cubre la prueba?

La suite `tests/integration.php` inicia un servidor PHP, hace peticiones HTTP como cada rol, consulta SQLite, ejecuta negativas y pruebas concurrentes, y reinicia el proceso. El 2 de diciembre de 2026 pasó 208 verificaciones con PHP 8.6.0 / SQLite 3.54.1; esto no demuestra compatibilidad con todos los entornos ni equivale a revisión humana.

## ¿Cómo se ramifica y libera?

El flujo de release se completó en el repositorio canónico `Amsket/JobStart`: PR #31 integró la línea PHP a `develop`, PR #32 avanzó la rama existente `release/1.0.0` mediante un merge normal, y PR #33 integró esa rama a `master`. El `v1.0.0` Node original se conserva con el nombre `legacy-node-v1.0.0`; el nuevo tag anotado `v1.0.0` apunta al commit PHP probado en master. La corrección fue autorizada y se documenta en el release y en `docs/release-verification.md`.

## Límites y mejoras posibles

La aplicación no gestiona contratación, pagos, mensajes ni recuperación de contraseña. Para exponerla en Internet se necesitarían HTTPS, protección contra fuerza bruta, monitoreo y una base apropiada para varias instancias. No se deben presentar esas mejoras futuras como funcionalidades ya construidas.
