# Resultados QA Firebase — 25 de noviembre de 2026

Proyecto sandbox `jobstart-cddb5`, plan Spark; aplicación servida desde `public/` por Python `http.server` (solo estático). Se verificaron Firebase Authentication, Firestore, reglas publicadas e índices en Console. No se habilitó facturación ni Analytics. Los datos de perfil/proyecto son sintéticos en español; correos, contraseñas e identificadores de cuentas no se publican.

## F-01 y F-02 — no cerrados en esta revisión

Una nota previa afirma que una cuenta sintética completó registro desde la app y otra completó recuperación desde una cuenta Auth sin documentos. El archivo de cierre del mismo día señala que no hay un registro positivo independiente ni se aisló la cuenta de recuperación; además, las capturas citadas por esas notas no existen en el árbol actual o fueron retiradas por mostrar nombres inadecuados. Como no se pudo volver a introducir la contraseña nueva en el navegador bajo la política de Computer Use, esta entrega clasifica F-01 como **parcial** y F-02 como **no verificado**. No se presenta la nota histórica como evidencia concluyente.

## F-03 y F-04 — CRUD de perfil y proyectos

El flujo de perfil fue observado en la app y en Firestore Console: eliminar el perfil quitó el documento `perfiles/{uid}` y los proyectos propios; se conservaron Authentication, el documento `usuarios/{uid}` con rol y los snapshots de postulaciones. Al guardar de nuevo, el perfil volvió a aparecer. CRUD de proyectos propios se había ejercitado en la corrida manual. La comprobación de borrado se hizo sobre fixture de QA y está documentada sin datos de identidad.

## F-12 — carrera y contador

Dos pestañas de Chrome con la misma sesión de estudiante enviaron mensajes válidos a la misma oportunidad. Una operación confirmó y la otra fue rechazada como duplicada. Firestore conservó una postulación y contador `1`. Esto demuestra el comportamiento observado para duplicados de la misma identidad en dos pestañas; no es una carrera de dos cuentas independientes ni un ensayo de carga concurrente.

## F-13 — oportunidad vencida

Se usó una fixture independiente, sin historial y con fecha de cierre anterior a la hora del servicio. La app indicó que estaba cerrada y no ofreció el formulario. Un batch directo autenticado con postulación sintácticamente válida e incremento correlacionado recibió `permission-denied`; no apareció postulación y el contador quedó en cero. No se cambió una oportunidad con historial.

## F-21 — vista adaptable

El registro anterior midió `scrollWidth` de 390 px en una emulación Chrome 390×844 y 1425 px de ancho útil en escritorio 1440×900 por scrollbar, sin overflow horizontal. En esta ronda se vio el catálogo en emulación móvil 390×844. No se probó teléfono físico ni se exportó PNG portable de esas vistas.

## F-22 — límites, red y sesión entre pestañas

- Envío de proyecto vacío: validación HTML detuvo el envío.
- Biografía de 500 caracteres y URL GitHub mayor de 2048: mensajes de límite; no se guardó el valor inválido.
- URL inválida, credenciales inválidas y envío duplicado fueron rechazados en pruebas registradas.
- Offline mostró un aviso de desconexión; al recuperar red, se confirmó una escritura posterior.
- La sincronización de sesión entre pestañas propagó login y logout en la corrida reportada.

La cobertura de entradas y fallas es representativa, no exhaustiva.

## F-23 — retest de CSP y carga

Antes del ajuste, Console registró bloqueos CSP para source maps de Firebase/Tailwind y el iframe de autenticación; además se habían visto dos respuestas HTTP 400 de solicitudes Firestore `TYPE=terminate` al cerrar el canal. Se añadieron orígenes específicos a `connect-src`, `script-src` y `frame-src`. En la recarga posterior, el catálogo se dibujó en emulación 390×844 y DevTools mostró **0 mensajes** en Console; la verificación de runtime confirmó Tailwind activo y la fuente Plus Jakarta Sans disponible. En esa recarga no se repitieron los bloqueos CSP ni se observó el 400. No se guardó HAR y no se auditó cada solicitud o flujo.

## Defectos atendidos en la ronda

1. CSP bloqueaba recursos de depuración/source-map y el iframe Firebase Auth: se agregaron únicamente `cdn.jsdelivr.net` y `www.gstatic.com` a `connect-src`, `apis.google.com` a `script-src` y el dominio específico `jobstart-cddb5.firebaseapp.com` a `frame-src`. Se recargó la app y Console quedó en 0 mensajes.
2. README describía el borrado del perfil como vaciado de campos: se corrigió para reflejar eliminación del documento propio y proyectos, conservando cuenta/rol/snapshots.
3. Los resultados de F-01/F-02 estaban en conflicto y apuntaban a capturas ausentes: se rebajó el estado en vez de repetir una afirmación no comprobada.
4. Capturas locales que exponían identidades no permitidas se excluyeron del árbol publicable. No se afirma que existan capturas portables nuevas de responsive o Firestore.

## Roles de demostración

Se crearon dos identidades sintéticas nuevas en Authentication (`example.com`) y los documentos `usuarios/{uid}` correspondientes con nombres ficticios y roles `publicador`/`administrador`. Los campos `nombre` y `rol` se confirmaron en Firebase Console. Las contraseñas y UIDs están en un archivo local privado con permisos `600`, fuera del repositorio. No se inició sesión en la app con esas nuevas credenciales en esta ronda.

## Reglas, conteo y límites

El registro anterior de Rules informa 26/26 aserciones por actor (anónimo 1, estudiante 12, publicador 10, administrador 3), además de la denegación F-13. El registro fuente conserva el resultado por grupo, no los cuerpos/respuestas individuales completos. La regla de eliminación del perfil fue incorporada y probada en un flujo de propietario después de esa corrida; no se volvió a ejecutar toda la suite de 26 aserciones contra el hash actual. Véase [vectores reproducibles](seguridad-firestore-2026-11-25.md).

No se afirma evaluación docente, publicación web, HAR completo, dispositivo físico ni cobertura de cada permutación. Las capturas del 19 de noviembre son del runtime histórico Node.js/SQLite y no se presentan como evidencia Firebase. La única captura PNG Firebase que se retiene es el formulario de publicador sin datos de cuenta.
