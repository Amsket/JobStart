# Formato de entrega — Revisión 2

Campos completados con los datos disponibles de la guía de las páginas 32–33 y los registros verificables del proyecto. Los datos ausentes se identifican expresamente.

| Campo | Dato |
| --- | --- |
| Proyecto | JobStart — plataforma universitaria de oportunidades formativas |
| Integrante | Proyecto individual según el historial del repositorio. El perfil propietario de Amsket/JobStart muestra el nombre Karlos Demian Flores Pineda. |
| Matrícula | No proporcionada en los archivos ni en el perfil consultado; pendiente de completar por el titular. |
| Asistencia de IA | Codex, codename Moon, aportó código, pruebas y documentación. No se presenta como estudiante, coautor humano ni revisión por pares. |
| Revisión / fecha | Revisión 2 / evaluación programada para 26/11/2026. Preparación y evidencia fechadas 25/11/2026. |
| Repositorio | [Amsket/JobStart](https://github.com/Amsket/JobStart), privado. |
| Rama de integración | develop. master conserva el release histórico y recibe cambios futuros solo mediante PR desde release/*. |
| Commit integrado de la migración | b3c21e398dba96260bd90371e442f192165cc54e. |
| URL de demostración | http://127.0.0.1:8001, solo local; no está desplegada. |
## 1. Objetivo

Conectar estudiantes con oportunidades de práctica, proyectos, servicio social y voluntariado. Administrar perfiles y portafolios, filtrar convocatorias, permitir expresiones de interés y seguimiento, y entregar una implementación reproducible en PHP y SQLite que cumpla la guía oficial.

## 2. Funcionalidad entregada

| Rol | Funcionalidad |
| --- | --- |
| Estudiante | Registro, login/logout, perfil completo editable, habilidades y enlaces, CRUD de portafolio, catálogo y filtros combinables, postulaciones y estados pendiente/aceptada/rechazada |
| Publicador | Perfil de organización, CRUD y cierre de oportunidades propias, revisión de postulantes y portafolios, aceptación o rechazo terminal |
| Administración | Gestión global autorizada de oportunidades y postulaciones |
| Reglas compartidas | PDO preparado, transacciones, CSRF, hashing, escape HTML, validación, roles/propietarios, unicidad, fechas, enlaces HTTP/HTTPS, rechazo de cierre/vencimiento y entradas largas explícitamente rechazadas |

Criterios de aceptación por historia: [user-stories.md](user-stories.md). Arquitectura y relaciones: [architecture.md](architecture.md). Modelo SQL y datos sintéticos: database/schema.sql y database/seed.sql.

## 3. Instalación e instrucciones de ejecución

Requisitos: PHP 8.x con PDO SQLite, mbstring y sesiones; SQLite 3.35 o posterior para la migración histórica. La reauditoría académica independiente reportó PHP 8.3.6; la verificación local se ejecutó con PHP 8.6.0 y SQLite 3.54.1. El navegador requiere Internet para Tailwind Browser CDN 4.3.5 y Google Fonts. No se requieren Node.js, npm, Composer ni servicios de aplicación.

1. Clonar Amsket/JobStart y cambiar a develop.
2. Desde la raíz, iniciar:

       php -S 127.0.0.1:8001 -t public public/router.php

3. Abrir http://127.0.0.1:8001. La primera solicitud crea SQLite y aplica database/schema.sql y database/seed.sql si no hay datos.
4. Usar las seis cuentas ficticias descritas en README.md.
5. Para una ruta de base separada, definir JOBSTART_DB=/ruta/local/jobstart.sqlite.
6. Ejecutar la suite: env TZ=UTC php tests/integration.php. Para lint: find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l.

La instalación no elimina una base existente. La guía de demostración con pasos por rol está en [demo-guide.md](demo-guide.md).

## 4. Datos, esquema y relaciones

El esquema versionado 2 usa claves foráneas y restricciones de roles, modalidad, tipo y estados. Las tablas principales son users, student_profiles, student_skills, professional_links, publisher_profiles, portfolio_projects, opportunities y applications. Una clave única impide solicitudes duplicadas. El borrado lógico de oportunidades conserva el historial. La migración elimina el campo salario heredado; no se ofrecen contratación, nómina ni pagos.

La relación se muestra en [architecture.md](architecture.md); el SQL canónico y los fixtures sintéticos están en database/schema.sql y database/seed.sql.

## 5. Evidencia de pruebas

La suite de integración registró cinco corridas consecutivas de 208 aprobadas y 0 fallidas en la rama feature y otras cinco corridas de 208/0 en la clonación PHP independiente. El lint cubrió nueve archivos PHP sin errores. La prueba de mutación quitó temporalmente el mínimo de contraseña y ocasionó los dos fallos esperados: mensaje y ausencia de fila; después se restauró el código.

Después de integrar PR #29, se clonó develop en una carpeta limpia al commit 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34 y la suite dio 208/0. El clon inició sin base existente, contenía schema.sql y seed.sql, no tenía manifests ni servidor Node activo y quedó limpio tras la ejecución. Detalles: [test-results.md](test-results.md) e [inventario de evidencia](evidence/README.md).

Hay doce recorridos manuales registrados con el formato ID / Acción / Resultado esperado / Resultado obtenido / Evidencia / Estado, incluidos cuatro negativos. Se documentan filtros, persistencia, roles, operaciones y permisos. Responsive se comprobó en 1280×900, 768×900 y 390×844 sin desbordamiento. Las capturas auténticas se mostraron durante la inspección, pero no quedaron archivadas como imágenes; se declara ausente esa evidencia de imagen.

## 6. GitHub: PR, Issues y release

- PR #28, migración PHP + SQLite, integrado en develop mediante merge commit b3c21e398dba96260bd90371e442f192165cc54e: https://github.com/Amsket/JobStart/pull/28.
- PR #29, matriz de trazabilidad y evidencia de clonación: https://github.com/Amsket/JobStart/pull/29. Rama feature/rev2-academic-evidence creada desde develop después del merge de PR #28.
- PR #30, correcciones finales de compatibilidad, defectos y evidencia de verificación: https://github.com/Amsket/JobStart/pull/30. Rama feature/rev2-final-verification creada desde develop al commit 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34; solo cambia documentación/evidencia.
- Issues #7, #8 y #13 permanecen abiertos para revisión académica. Sus comentarios registran la migración PHP, PR #28–#30 y los resultados verificados, sin atribuir participación a revisores.
- PR #28, #29 y #30 se integraron mediante PR hacia develop. No se registra revisión humana independiente; no había una aprobación obligatoria configurada al momento de integrar.
- master y el tag histórico v1.0.0 no se modifican. No se crea un release para Revisión 2.

## 7. Pendientes y límites de evidencia

- El identificador de matrícula no fue proporcionado.
- PHP 8.3.6 fue reportado por la reauditoría independiente; su log bruto no está en este repositorio. Las pruebas locales son PHP 8.6.0.
- No hay capturas PNG/JPEG archivadas ni revisión humana independiente.
- El repositorio es privado; el titular debe verificar que la persona evaluadora tenga acceso.
- Los PR Firebase anteriores #25–#27 quedan como trabajo remoto histórico abierto y no forman parte de la implementación seleccionada. No se editaron ni cerraron.
- La colisión del tag de release se consultará con el profesor para la evaluación final; no se mueve v1.0.0.

## 8. Responsabilidades registradas

El proyecto se identifica como individual en el historial. El propietario del repositorio definió el objetivo y las restricciones, autorizó la integración y es responsable de revisar y presentar el resultado. Codex/Moon asistió en implementación, pruebas y documentación; los commits de la migración conservan la autoría de Codex donde correspondía. No se atribuye revisión, commit o participación a otra persona.

## 9. Guion de demostración — 8 a 10 minutos

1. Abrir catálogo y aplicar búsqueda, modalidad, tecnología, tipo y fecha.
2. Iniciar como estudiante; editar perfil, enlaces y portafolio.
3. Expresar interés en una oportunidad vigente y revisar su estado.
4. Iniciar como publicador; editar organización, publicar y cerrar una oportunidad propia.
5. Inspeccionar perfil/portafolio de una persona postulante y aceptar o rechazar una solicitud pendiente.
6. Mostrar que un publicador no cambia oportunidades ajenas.
7. Iniciar como administración; modificar una publicación global y resolver una postulación.
8. Recargar, mostrar persistencia, el indicador de cierres próximos y la matriz de pruebas.
