# Guion de demostración — 8 a 10 minutos

Usa la instalación del README y la base sintética. El demo debe realizar una escritura real, recargar la página, confirmar persistencia y enseñar un error validado. No uses datos personales reales.

| Tiempo | Recorrido |
| --- | --- |
| 0:00–0:45 | Explicar problema y alcance: portafolios, oportunidades formativas e interés estudiantil; sin contratación, contratos, nómina ni pagos. Mencionar PHP/PDO/SQLite, Tailwind local y fuente web opcional. |
| 0:45–2:00 | Abrir catálogo; demostrar búsqueda y combinar modalidad, tecnología, tipo y fecha. Explicar el indicador SQLite de cierres próximos en siete días. |
| 2:00–3:15 | Iniciar como `ana@jobstart.local`; editar biografía, habilidades o enlace; guardar y recargar. |
| 3:15–4:15 | Crear y editar un proyecto de portafolio; señalar el contenido persistido y el enlace seguro. |
| 4:15–5:00 | Abrir una oportunidad ajena, enviar interés y mostrar “Pendiente” en Mis postulaciones. |
| 5:00–6:15 | Cambiar a `mariana@jobstart.local`; abrir perfil de organización, crear/editar oportunidad propia, revisar el perfil y portafolio de la persona postulante. |
| 6:15–7:15 | Resolver una solicitud Pendiente como publicador; mostrar estado y transición terminal. |
| 7:15–8:15 | Cambiar a `admin@jobstart.local`; mostrar gestión global y resolver una solicitud de otra organización. |
| 8:15–9:15 | Reproducir un negativo: `javascript:` como sitio web, contraseña corta o detalle de oportunidad cerrada/vencida. Mostrar el mensaje y que no hubo cambio de datos. |
| 9:15–10:00 | Mostrar schema, seed, suite, registro de defectos y estado de PR/Issues con las limitaciones indicadas. |

## Cuentas sintéticas

Las seis cuentas de ejemplo y contraseñas están en [README](../README.md). El registro público solo crea estudiantes. Cambia de rol cerrando sesión; no afirmes aprobación de otro equipo si no existe.

## Preparar un estado determinista

Detén el servidor y ejecuta `php scripts/reset-demo.php`. Reinicia usando `JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php`. El reinicio solo toca ese archivo de demostración fijo, ignora cualquier `JOBSTART_DB` heredado y rechaza enlaces simbólicos. La base ordinaria `storage/jobstart.sqlite` no se elimina.

El 2 de diciembre de 2026 se archivaron capturas auténticas de login, perfil, portafolio, catálogo, filtros, detalle, postulación, seguimiento, publicador, revisión de candidaturas y administración. Veinte rutas se comprobaron en cuatro viewports; las mediciones no mostraron overflow. El tag `v1.0.0` se aceptó desde un clon limpio de GitHub y se recorrió crear oportunidad→postular→aceptar→seguimiento después de reiniciar el servidor. Evidencia y SHA están en [`release-verification.md`](release-verification.md), `evidence/final-tag/` y `evidence/responsive/`.
