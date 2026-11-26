# Resultados de pruebas

## Entornos y compatibilidad

- Ejecución local reproducida: PHP 8.6.0 de Homebrew, PDO SQLite, mbstring, sesiones y SQLite 3.54.1.
- Reauditoría independiente reportada por el usuario: ejecución exitosa en PHP 8.3.6. Su registro bruto no está disponible aquí; no se presenta como una reproducción local.
- Zona de negocio y presentación: America/Mexico_City. La suite inicia con TZ=UTC y confirma las reglas de fecha locales.
- La aplicación manual usa una base aislada; la suite HTTP crea servidor y base de prueba propios.

## Suite automatizada — 25/11/2026

Cinco corridas consecutivas en el checkout PHP independiente completaron **208 aprobadas, 0 fallidas** cada una. La misma versión se transfirió a la rama feature creada desde el develop remoto y volvió a completar cinco corridas con **208 aprobadas, 0 fallidas** cada una. Los registros de ambas series están en evidence/test-run-2026-11-25-repeat-1.txt a repeat-5.txt y evidence/test-run-target-branch-1-2026-11-25.txt a target-branch-5-2026-11-25.txt.

La suite verifica instalación vacía, schema.sql y seed.sql, integridad, transacciones y rollback, migración, autenticación, sesión, CSRF, validaciones y mensajes, valores SQLite, roles, filtros, seguridad, operaciones de portafolio y oportunidades, estados y transiciones, rechazo de oportunidades cerradas o vencidas, aplicaciones duplicadas, concurrencia y persistencia tras reiniciar el servidor.

La disponibilidad se comprueba mediante solicitudes HTTP reales. Al iniciar y después de reiniciar el servidor, la suite consulta hasta obtener HTTP 2xx o vencer el límite explícito de diez segundos; en caso de agotar el límite, reporta los intentos, último estado y archivo de registro del servidor. No se usa una espera fija como sustituto de disponibilidad.

### Pruebas de regresión añadidas

- Una oportunidad cerrada con fecha futura rechaza una postulación; el mensaje esperado se compara y la fila permanece ausente.
- El enlace javascript://x/%0aalert(1) se rechaza en perfil de organización; el sitio persistido no cambia.
- Un estudiante no elimina un proyecto ajeno; se comparan mensaje, propietario, título, resumen y enlace antes/después.
- Entradas demasiado largas para búsqueda, biografía, habilidades, enlaces, proyectos, organización, publicaciones y carta de interés se rechazan con límites explícitos y sin escrituras parciales.
- Las validaciones de registro comparan el texto mostrado y la ausencia de la cuenta en SQLite.

### Sensibilidad de la prueba de contraseña

Como prueba controlada, se quitó temporalmente el límite mínimo de contraseña y se ejecutó la suite: **206 aprobadas, 2 fallidas**. Fallaron la comparación del mensaje requerido y la comprobación de que no se creara la cuenta. La regla original se restauró antes de guardar este resultado. El registro de esa ejecución deliberadamente fallida está en evidence/test-run-password-mutation-2026-11-25.txt. No forma parte de las corridas aprobadas.

## Verificación de código y clonación

El lint PHP local está en evidence/php-lint-2026-11-25-final.txt y el de las ramas feature en evidence/php-lint-target-branch-2026-11-25.txt y evidence/php-lint-final-verification-branch-2026-11-25.txt. Después de integrar PR #29, se clonó develop en limpio al commit 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34. La instalación/seed y la suite dieron 208 aprobadas, 0 fallidas. El log y comprobaciones de runtime, SQL, CDN, ausencia de Node y estado limpio están en evidence/test-run-clean-clone-final-develop-2026-11-25.txt y evidence/clean-clone-final-check-2026-11-25.txt. El PHP activo coincide con la versión integrada en PR #28; PR #29 y PR #30 cambian documentación y evidencia, no el runtime.

## Pruebas manuales y diseño responsive

Se documentan doce recorridos manuales con ID, acción, resultado esperado, resultado obtenido, evidencia y estado; cuatro son casos negativos. Los recorridos incluyen las tres funciones de usuario y sus permisos. La página se midió a 1280×900, 768×900 y 390×844; la anchura de documento fue 1265, 753 y 375 px, respectivamente, sin desbordamiento horizontal.

Las capturas del navegador fueron auténticas y se mostraron durante la revisión visual, pero no se exportaron como archivos de imagen. Por ello, no se afirman archivos PNG/JPEG dentro del repositorio. Tampoco se incluye un registro bruto de PHP 8.3.6; ese resultado se distingue como reporte independiente.

## Límites

La suite es de integración funcional, no prueba de carga ni auditoría formal de accesibilidad. La concurrencia comprueba que una carrera sobre la misma oportunidad mantiene una sola postulación. Tailwind Browser CDN 4.3.5 y Google Fonts necesitan conexión para renderizar la capa visual; la lógica de dominio y persistencia corre localmente.
