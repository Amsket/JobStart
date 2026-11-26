# JobStart

Plataforma universitaria en español para conectar estudiantes con prácticas, proyectos, servicio social y voluntariado. La aplicación usa PHP nativo, SQLite mediante PDO, HTML5, clases de utilidad Tailwind CSS, CSS propio mínimo y JavaScript nativo.

## Requisitos y versiones verificadas

- PHP 8.3.6: la reauditoría académica independiente reportó una ejecución exitosa. No se recibió su registro de consola y esa versión no está instalada en esta máquina.
- PHP 8.6.0: verificación local reproducida; PDO SQLite, mbstring, sesiones y demás extensiones requeridas disponibles.
- SQLite 3.35 o posterior para migrar el esquema histórico, y un navegador con conexión a Internet para los estilos Tailwind y Google Fonts.
- Tailwind CSS Browser CDN fijado a la versión 4.3.5 y fuente Google Plus Jakarta Sans.

La compatibilidad observada se limita a esas dos verificaciones: PHP 8.3.6 está reportado independientemente y PHP 8.6.0 se ejecutó localmente. No se afirma haber probado otras versiones. El código no necesita Node.js, npm, Composer, frameworks, compilación ni dependencias de servidor.

## Instalación e inicio

Desde la raíz de una clonación limpia, ejecuta:

\`\`\`sh
php -S 127.0.0.1:8001 -t public public/router.php
\`\`\`

Abre http://127.0.0.1:8001. La primera solicitud crea la base SQLite, aplica database/schema.sql y carga database/seed.sql únicamente si la base está vacía. La aplicación no elimina ni reinicia bases con datos existentes.

Para aislar la base:

\`\`\`sh
JOBSTART_DB=/ruta/local/jobstart.sqlite php -S 127.0.0.1:8001 -t public public/router.php
\`\`\`

Para ejecutar la verificación automatizada:

\`\`\`sh
env TZ=UTC php tests/integration.php
find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l
\`\`\`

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

La guía académica requiere Tailwind y Google Fonts. La interfaz solicita Tailwind CSS Browser CDN 4.3.5 y Plus Jakarta Sans. El CDN y la fuente solo apoyan la presentación y requieren Internet; cuentas, perfiles, publicaciones y postulaciones se procesan localmente.

No se consume una API externa porque las operaciones centrales no la necesitan. Los enlaces profesionales se capturan manualmente; enviar perfiles o postulaciones a un tercero no aporta una función esencial y expondría datos personales. La estadística calculada desde SQLite satisface el criterio de enriquecimiento sin simular una API.

## Resultados y límites de evidencia

En PHP 8.6.0 se ejecutaron cinco corridas consecutivas de la suite: 208 aprobadas y cero fallidas en cada corrida. La rama de integración publicada se probó desde una clonación limpia al commit 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34: 208 aprobadas, 0 fallidas. La verificación posterior de documentación no altera el código ejecutable. La prueba de sensibilidad a contraseña quitó temporalmente la regla, produjo dos fallos esperados y se restauró la implementación. La reauditoría independiente reportó PHP 8.3.6 exitoso, sin registro bruto disponible en este repositorio.

Se registraron 12 recorridos manuales en el formato de la página 32, incluidos casos negativos. La inspección responsive midió 1280×900, 768×900 y 390×844 sin desbordamiento horizontal. Las capturas de navegador fueron auténticas, pero no están archivadas como archivos de imagen en el repositorio; no se presentan imágenes sustitutas como evidencia.

## Documentación académica

- Arquitectura y modelo relacional: docs/architecture.md
- Historias y criterios de aceptación: docs/user-stories.md
- Matriz automatizada: docs/test-matrix.md
- Casos manuales: docs/manual-tests-revision-2.md
- Trazabilidad oficial: docs/rubric-review.md
- Plantilla de entrega: docs/ENTREGA_REVISION_2.md
- Guion de demostración: docs/demo-guide.md
- Resolución de defectos: docs/defect-resolution-log.md
- Integración GitHub: docs/github-integration-plan.md
- Evidencia de pruebas: docs/evidence/README.md
- Flujo de ramas y PR: docs/development-workflow.md
