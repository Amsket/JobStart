# JobStart

Plataforma universitaria en español para conectar estudiantes con prácticas, proyectos, servicio social y voluntariado. La aplicación usa PHP nativo, SQLite mediante PDO, HTML5, clases de utilidad Tailwind CSS, CSS propio mínimo y JavaScript nativo.

## Requisitos y versiones verificadas

- PHP 8.3.6: la reauditoría académica independiente reportó una ejecución exitosa. No se recibió su registro de consola y esa versión no está instalada en esta máquina.
- PHP 8.6.0: verificación local reproducida; PDO SQLite, mbstring, sesiones y demás extensiones requeridas disponibles.
- SQLite 3.35 o posterior para migrar el esquema histórico; navegador moderno.
- Tailwind CSS Browser 4.3.5 está incluido localmente. Plus Jakarta Sans se solicita a Google Fonts si hay conexión; sin ella se usa la tipografía sans-serif del sistema.

La compatibilidad observada se limita a esas dos verificaciones: PHP 8.3.6 está reportado independientemente y PHP 8.6.0 se ejecutó localmente. No se afirma haber probado otras versiones. El código no necesita Node.js, npm, Composer, frameworks, compilación ni dependencias de servidor.

## Instalación e inicio

Desde la raíz de una clonación limpia, ejecuta:

```sh
php -S 127.0.0.1:8001 -t public public/router.php
```

Abre http://127.0.0.1:8001. La primera solicitud crea la base SQLite, aplica database/schema.sql y carga database/seed.sql únicamente si la base está vacía. La aplicación no elimina ni reinicia bases con datos existentes. Tailwind y la aplicación funcionan sin Internet; la fuente web es opcional.

Para aislar la base:

```sh
JOBSTART_DB=/ruta/local/jobstart.sqlite php -S 127.0.0.1:8001 -t public public/router.php
```

Para preparar la demostración sintética de forma repetible y mantenerla separada de la base habitual:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Ese reinicio solo toca `storage/demo.sqlite`; consulta [`emergency-recovery.md`](docs/emergency-recovery.md) antes de restablecer datos.

Para ejecutar la verificación automatizada:

```sh
env TZ=UTC php tests/integration.php
find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l
```

La suite crea su propio servidor HTTP y archivos temporales, verifica una respuesta HTTP 2xx al iniciar y tras reiniciar el proceso, y falla explícitamente si el servidor no está listo dentro del límite configurado. No utiliza la base de demostración del puerto 8001.

## Cuentas ficticias

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudiante | ana@jobstart.local | Estudiante2026! |
| Estudiante | mateo@jobstart.local | Estudiante2026! |
| Estudiante | sofia@jobstart.local | Estudiante2026! |
| Publicador | mariana@jobstart.local | Empresa2026! |
| Publicador | diego@jobstart.local | Empresa2026! |
| Administración | admin@jobstart.local | Admin2026Seguro! |

Los datos de demostración son sintéticos. El registro público solo crea cuentas estudiantiles; los roles de publicador y administración no pueden elegirse desde el navegador.

## Funcionalidades

- Estudiantes: registro, autenticación, cierre de sesión, perfil editable, biografía, habilidades, enlaces, portafolio con operaciones completas, catálogo y filtros, postulación única y seguimiento de estados pendiente, aceptada y rechazada.
- Publicadores: perfil de organización, gestión de sus publicaciones, inspección de perfiles y portafolios y decisión sobre postulaciones propias.
- Administración: gestión global de oportunidades y postulaciones.
- Reglas: enlaces HTTP/HTTPS validados, fecha y campos validados en el servidor, entradas excesivas rechazadas con mensaje explícito, propiedad comprobada, protección CSRF, transacciones, sin solicitudes duplicadas ni postulaciones para oportunidades cerradas o vencidas.
- Enriquecimiento propio: una estadística cuenta oportunidades abiertas que cierran hoy o durante los siguientes siete días; se calcula con SQLite.

No incluye contratación, nómina, salarios ni pagos.

## Presentación y ausencia de API externa

La implementación usa Tailwind CSS Browser 4.3.5 desde `public/assets/tailwind-browser-4.3.5.js`, con licencia MIT incluida en `public/assets/TAILWIND-LICENSE.txt`. No necesita descargar el compilador al abrir la aplicación. La fuente Plus Jakarta Sans se solicita a Google Fonts como mejora visual; las fuentes de sistema sirven de alternativa local. Las cuentas, perfiles, publicaciones y postulaciones se procesan localmente.

No se consume una API externa porque las operaciones centrales no la necesitan. Los enlaces profesionales se capturan manualmente; enviar perfiles o postulaciones a un tercero no aporta una función esencial y expondría datos personales. La estadística calculada desde SQLite satisface el criterio de enriquecimiento sin simular una API.

## Resultados y límites de evidencia

En la verificación histórica del 25 de noviembre de 2026, PHP 8.6.0 completó cinco corridas consecutivas: 208 aprobadas y cero fallidas en cada corrida. La prueba de sensibilidad a la validación de contraseña quitó temporalmente la regla, produjo dos fallos esperados y se restauró la implementación; la aceptación desde clonación local limpia se documenta en `docs/release-verification.md`; aún no se pudo clonar la URL remota de entrega. La reauditoría independiente reportó PHP 8.3.6 exitoso, sin registro bruto disponible en este repositorio.

La entrega de Revisión 2 registró 12 recorridos manuales históricos. En esta comprobación se hicieron nuevos recorridos por navegador y se archivaron capturas auténticas en `docs/evidence/screenshots/`. El catálogo se revisó a 1440×900, 1280×800, 768×1024 y 390×844, sin desbordamiento horizontal. Las otras pantallas se capturaron en desktop; la inspección móvil de todas ellas sigue pendiente.

La suite se volvió a ejecutar el 2 de diciembre de 2026 después de los cambios de soporte offline; el registro actual, PHP lint y runtime están en `docs/evidence/`. Los recorridos de navegador nuevos y sus límites están en `docs/test-matrix.md`. Con solicitudes HTTPS bloqueadas, el catálogo y el menú siguieron funcionando; Google Fonts fue la única solicitud externa y recibió 503.

## Release actual

El repositorio canónico es [Amsket/JobStart](https://github.com/Amsket/JobStart). El PHP está en proceso de integración mediante ramas y PR; `master` y `v1.0.0` aún apuntan al release Node histórico hasta completar el flujo académico autorizado. El tag original se conserva como `legacy-node-v1.0.0`. El estado publicado se actualizará aquí después de la aceptación desde un clon remoto limpio; consulta [la verificación de release](docs/release-verification.md) y [el informe final](docs/ENTREGA_REVISION_FINAL.md).

## Documentación académica

- Arquitectura y modelo relacional: docs/architecture.md
- Historias y criterios de aceptación: docs/user-stories.md
- Matriz automatizada: docs/test-matrix.md
- Casos manuales: docs/manual-tests-revision-2.md
- Trazabilidad histórica de Revisión 2: docs/rubric-review.md
- Trazabilidad de requisitos basada en la guía oficial: docs/requirements-traceability.md
- Informe de entrega: docs/ENTREGA_REVISION_FINAL.md
- Final technical delivery report (English, PDF): [output/pdf/ENTREGA_REVISION_FINAL.pdf](output/pdf/ENTREGA_REVISION_FINAL.pdf)
- Revisión de seguridad: docs/security-review.md
- Matriz de pruebas del lanzamiento: docs/test-matrix.md
- Resultados: docs/test-results.md
- Guion de demostración: docs/demo-guide.md
- Resolución de defectos: docs/defect-resolution-log.md
- Integración GitHub: docs/github-integration-plan.md
- Evidencia de pruebas: docs/evidence/README.md
- Flujo de ramas y PR: docs/development-workflow.md
- Manual de usuario: docs/user-manual.md
- Defensa técnica: docs/technical-defense.md
- Recuperación de demostración: docs/emergency-recovery.md
- Estado de publicación: docs/release-verification.md
- Verificación responsive completa: docs/responsive-verification.md
