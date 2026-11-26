# Inventario de evidencia

Los registros de consola se conservan íntegros. Las salidas fallidas por mutación se identifican como tales y no se presentan como ejecuciones válidas de la aplicación.

| Archivo | Contenido |
| --- | --- |
| runtime-check-2026-11-25.txt | Runtime PHP 8.6.0 y extensiones observadas localmente. |
| php-lint-2026-11-25-final.txt y php-lint-target-branch-2026-11-25.txt | Lint PHP local y de la rama feature de GitHub. |
| test-run-2026-11-25-repeat-1.txt a repeat-5.txt | Cinco corridas consecutivas en PHP 8.6.0; 208 aprobadas y 0 fallidas en cada una. |
| test-run-target-branch-1-2026-11-25.txt a test-run-target-branch-5-2026-11-25.txt | Cinco corridas en la rama feature preparada desde el develop remoto; 208 aprobadas y 0 fallidas en cada una. |
| test-run-clean-clone-develop-pr28-2026-11-25.txt | Suite 208/0 desde clon limpio de develop tras PR #28, commit b3c21e398dba96260bd90371e442f192165cc54e. |
| test-run-clean-clone-final-develop-2026-11-25.txt y clean-clone-final-check-2026-11-25.txt | Clon limpio de develop tras PR #29, commit 26053c87c4bbb26f9cea39c6326bc2afa5cc9f34; suite 208/0, SQL y seed presentes, PHP 8.6.0/PDO SQLite, CDN 200, sin Node y checkout limpio. |
| test-run-final-verification-branch-2026-11-25.txt y php-lint-final-verification-branch-2026-11-25.txt | Suite 208/0 y lint sin errores en feature/rev2-final-verification, creada desde develop 26053c8. |
| test-run-academic-evidence-branch-2026-11-25.txt y php-lint-academic-evidence-branch-2026-11-25.txt | 208/0 y lint de la rama documental creada desde el develop integrado. |
| test-run-academic-evidence-final-2026-11-25.txt y php-lint-academic-evidence-final-2026-11-25.txt | Repetición final después de actualizar enlaces de PR; 208/0 y lint limpio. |
| clean-clone-check-pr28-2026-11-25.txt | Hash, runtime, SQL, Tailwind CDN, ausencia de Node y estado limpio del clon. |
| test-run-migration-branch-2026-11-25.txt | Corrida previa al endurecimiento de validaciones; 155 aprobadas, 0 fallidas. |
| test-run-2026-11-25-final.txt | Copia del registro completo de la primera corrida aprobada del checkout PHP independiente. |
| test-run-password-mutation-2026-11-25.txt | Prueba de sensibilidad: al quitar temporalmente el mínimo de contraseña, fallan el mensaje y la ausencia de fila. El código fue restaurado. |
| test-run-2026-11-25-remediation.txt | Ejecución histórica anterior de 155 checks; conservada como antecedente, no es el resultado actual. |
| test-run-clean-checkout-2026-11-25.txt | Clonación limpia anterior con 155 checks; antecedente de una revisión previa. |
| test-run-develop-checkout-2026-11-25.txt | develop local anterior con 155 checks; antecedente de una revisión previa. |
| test-run-2026-11-25.txt | Suite histórica con 106 checks, anterior a las remediaciones. |

La reauditoría académica informó PHP 8.3.6 exitoso, pero no se recibió su registro bruto. Las capturas genuinas de escritorio/móvil se mostraron durante la revisión y no están guardadas como archivos de imagen aquí. Los registros de medidas y recorridos manuales no sustituyen esas imágenes.

## Evidencia manual

El archivo manual-tests-revision-2.md conserva doce recorridos con resultados observados, incluyendo cuatro casos negativos y mediciones responsive. La evidencia de UI se describe mediante las acciones, direcciones locales y observaciones registradas; no se inventan capturas descargables.
