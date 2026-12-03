# Inventario de evidencia

Los registros de consola se conservan íntegros. Las salidas fallidas por mutación se identifican como tales y no se presentan como ejecuciones válidas de la aplicación.

| Archivo | Contenido |
| --- | --- |
| runtime-check-2026-11-25.txt | Runtime PHP 8.6.0 y extensiones observadas localmente. |
| php-lint-2026-11-25-final.txt | Lint de todos los archivos PHP de aplicación y pruebas posterior a la remediación. |
| test-run-2026-11-25-repeat-1.txt a repeat-5.txt | Cinco corridas consecutivas en PHP 8.6.0; 208 aprobadas y 0 fallidas en cada una. |
| test-run-2026-11-25-final.txt | Copia del registro completo de la primera corrida aprobada de esta serie. |
| test-run-password-mutation-2026-11-25.txt | Prueba de sensibilidad: al quitar temporalmente el mínimo de contraseña, fallan el mensaje y la ausencia de fila. El código fue restaurado. |
| test-run-2026-11-25-remediation.txt | Ejecución histórica anterior de 155 checks; conservada como antecedente, no es el resultado actual. |
| test-run-clean-checkout-2026-11-25.txt | Clonación limpia anterior con 155 checks; antecedente de una revisión previa. |
| test-run-develop-checkout-2026-11-25.txt | develop local anterior con 155 checks; antecedente de una revisión previa. |
| test-run-2026-11-25.txt | Suite histórica con 106 checks, anterior a las remediaciones. |
| test-run-2026-12-02-final.txt | Corrida de lanzamiento actual en PHP 8.6.0 / SQLite 3.54.1; 208 checks. |
| php-lint-2026-12-02-final.txt | Lint PHP sobre app, public, tests y scripts. |
| runtime-check-2026-12-02.txt | Versiones y entorno local registrados para esta verificación. |
| demo-reset-2026-12-02.txt | Base demo aislada, comparación de cuentas/oportunidades, rechazo de symlink y preservación de los archivos ajenos. |
| offline-browser-2026-12-02.txt | Prueba Playwright con solicitudes HTTPS bloqueadas; recursos locales, estilos, menú y petición opcional de fuente. |
| clean-clone-2026-12-02.txt | Clon local separado del SHA candidato; reset demo, ciclo publicador→estudiante→publicador→estudiante, administración, login, offline, integridad SQLite, suite y PHP lint. |
| browser-workflow-2026-12-02.md | Resumen de los recorridos manuales frescos, resultados y enlaces a capturas auténticas. |

La reauditoría académica informó PHP 8.3.6 exitoso, pero no se recibió su registro bruto. Las capturas PNG auténticas del navegador del 2 de diciembre están en `screenshots/`. Incluyen login, catálogo, detalle, postulación, perfil, portafolio, paneles, candidatura, rechazo 403, cuatro tamaños del catálogo y un login desde clon limpio. La cobertura móvil/tablet de las vistas distintas del catálogo sigue pendiente.

## Evidencia manual

El archivo `manual-tests-revision-2.md` conserva doce recorridos históricos, incluyendo cuatro casos negativos y mediciones responsive. `screenshots/` contiene las capturas nuevas enlazadas en el informe de recorridos. Sus nombres indican pantalla y viewport; no se editaron para simular estados.


## Final-release evidence (December 2, 2026)

- `test-run-2026-12-02-integration.txt` and `php-lint-2026-12-02-integration.txt`: fresh integration-branch run from the canonical remote develop baseline.
- `responsive/`: 80 role/screen/viewport checks, 81 authentic full-page screenshots including the mobile navigation interaction, and raw metrics.
- `screenshots/`: authentic application acceptance captures from the isolated PHP demonstration database.
- Final remote clean-clone evidence will be appended after publication.
