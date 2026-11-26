# Guion de demostración — JobStart Firebase

Duración: 8–10 minutos, según la plantilla oficial. Usa solo identidades sintéticas de sandbox. Las contraseñas están fuera del repositorio en un archivo local privado con permisos `600`. Comprueba antes de la exposición que cada sesión abre la vista esperada; el login de las dos cuentas nuevas con rol elevado aún no está verificado desde la app.

## Secuencia

| Tiempo | Acción | Qué demostrar |
| --- | --- | --- |
| 0:00–1:00 | Presenta objetivo, arquitectura y plan Spark. | HTML5 + Tailwind/Google Fonts, módulos JS nativos, Firebase Auth/Firestore; Python solo sirve estáticos. No hay billing, Analytics ni backend propio. |
| 1:00–2:00 | Catálogo. Busca una habilidad, filtra y provoca un resultado vacío. | Consulta Firestore y estado vacío. |
| 2:00–3:15 | Sesión estudiante. Abre perfil y proyecto, edita y recarga. | Persistencia real; muestra perfil/proyecto, sin UIDs/correos. |
| 3:15–4:15 | Envía interés en oportunidad abierta y abre seguimiento. | Estado pendiente, snapshot y contador. Evita postular en la fixture que se conservará para QA si no hace falta. |
| 4:15–5:00 | Muestra estados aceptada/rechazada ya registrados. | Los cambios se guardan y los estudiantes ven solo su postulación. |
| 5:00–5:50 | Abre oportunidad vencida y explica el intento directo denegado. | `request.time` en Firestore Rules, sin cambio del contador. |
| 5:50–6:40 | Sesión publicador. Revisa su oportunidad, publica/cierra y muestra resolución. | Propiedad y estados. Verifica esta sesión antes de la exposición, porque aún no se probó con la nueva cuenta. |
| 6:40–7:20 | Sesión administrador. Enseña gestión global. | No mostrar información de usuarios que no sea necesaria; nuevo login de demo debe verificarse previamente. |
| 7:20–8:10 | Presenta estadística propia y caso de duplicado/carrera. | Estadística derivada de Firestore; dos pestañas de la misma sesión dieron un registro y contador 1 (no presentarlo como prueba de dos clientes independientes). |
| 8:10–9:00 | Emulación 390×844 y actualización offline/online. | En esta revisión se observó emulación; no es prueba de dispositivo físico. |
| 9:00–10:00 | Resume matriz de 23 pruebas y riesgos. | 20 aprobados, 2 parciales, 1 no verificado; menciona las tres pruebas negativas seleccionadas para la evaluación final. |

## Preparación

1. Seguir [FIREBASE_SETUP.md](FIREBASE_SETUP.md), iniciar el servidor Python estático y abrir `http://localhost:8000`.
2. Verificar Auth/Firestore y cada rol sin dejar la consola de datos abierta durante la proyección.
3. Preparar F-13 vencida y F-12 sin editar/eliminar sus historiales.
4. Tener las credenciales en privado; no mostrar contraseñas, correos Auth, UID, tokens ni la consola personal.
5. Usar solo la captura Firebase del panel de publicación que se conserva en `evidencias/`. Las capturas del 19 de noviembre son históricas del runtime Node.js/SQLite y no son evidencia de Firebase.
6. No decir que F-01/F-02 pasaron: F-01 parcial y F-02 no verificado. La suite publicada de Rules conserva resultados agregados; el archivo de seguridad describe casos reproducibles y gaps.

La demostración no equivale a evaluación docente ni a despliegue público. El tag histórico `v1.0.0` no se mueve hasta la aclaración docente.
