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

La reauditoría académica informó PHP 8.3.6 exitoso, pero no se recibió su registro bruto. Las capturas genuinas de escritorio/móvil se mostraron durante la revisión y no están guardadas como archivos de imagen aquí.

## Evidencia manual

El archivo manual-tests-revision-2.md conserva doce recorridos con resultados observados, incluyendo cuatro casos negativos y mediciones responsive. La evidencia de UI se describe mediante las acciones, direcciones locales y observaciones registradas; no se inventan capturas descargables.
