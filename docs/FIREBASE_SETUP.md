# Configuración reproducible de Firebase

## Proyecto sandbox

La implementación de revisión 2 se comprobó en el proyecto Firebase `jobstart-cddb5`, con Authentication Email/Password y Cloud Firestore en el plan Spark. No se habilitó facturación ni Analytics. La app solo inicializa Firebase App, Authentication y Firestore.

`public/assets/firebase-config.js` contiene la configuración de la Web App. La API key de Firebase Web identifica el proyecto y no es una credencial administrativa; jamás agregar una cuenta de servicio o clave privada al cliente.

## Configuración inicial en Console

1. Crea un proyecto Firebase de prueba y registra una Web App.
2. Copia su objeto `firebaseConfig` a `public/assets/firebase-config.js`, conservando las exportaciones ES existentes.
3. En **Authentication → Sign-in method**, habilita **Email/Password**.
4. En **Authentication → Settings → Authorized domains**, agrega por separado `localhost` y `127.0.0.1` si se usarán ambas URLs.
5. Crea Cloud Firestore en la región elegida. No selecciones reglas abiertas.
6. Publica manualmente las reglas de [`../firestore.rules`](../firestore.rules) desde la pestaña **Reglas**. Revisa el resultado de publicación y la hora activa.
7. Configura los índices compuestos y la exención de campo desde [`../firestore.indexes.json`](../firestore.indexes.json), usando la pestaña **Índices**. Espera a que cada índice muestre estado habilitado.
8. No actives Analytics, Cloud Storage, extensiones, billing ni Firebase CLI; no los usa la aplicación.
9. Sirve `public/` con Python como servidor de archivos estáticos:

   ```sh
   python3 -m http.server 8000 --bind 127.0.0.1 --directory public
   ```

10. Visita `http://localhost:8000`. Si cambias a `http://127.0.0.1:8000`, verifica ese dominio por separado en Authentication.

El CSP limita `script-src` a `self`, Firebase `www.gstatic.com`, Tailwind `cdn.jsdelivr.net` y el script de Auth `apis.google.com`; `connect-src` permite Firebase/Google APIs, `www.gstatic.com` y el source map CDN; `frame-src` solo permite `self` y `jobstart-cddb5.firebaseapp.com`; `style-src` permite Google Fonts y `unsafe-inline`, requerido por Tailwind Browser. No permite `unsafe-eval`. La política se verificó en una recarga: Console mostró 0 mensajes. Tailwind Browser Play CDN es para desarrollo, de acuerdo con la página 34 de la guía; esta app se prueba localmente, no se declara lista para producción pública.

## Usuarios y roles de demostración

Authentication contiene usuarios sintéticos de sandbox. El 25 de noviembre se añadieron dos identidades dedicadas con direcciones reservadas `example.com`: Clara del Valle para `publicador` e Ivo Calder para `administrador`. Sus documentos `usuarios/{uid}` con campos `nombre` y `rol` se confirmaron en Console. Sus contraseñas aleatorias y UIDs están en un archivo local privado fuera del repositorio, modo `600`; no se incluyen en este documento ni en capturas públicas. El inicio de sesión en la app con esas dos nuevas identidades no se probó en esta ronda.

Una nota QA anterior afirma que las identidades estudiantiles Alma Castañeda y Noé Ramírez cubrieron registro/recuperación, pero el cierre de la misma ronda contradice la existencia de un registro positivo independiente y de una cuenta Auth incompleta aislada. Por eso F-01 es parcial y F-02 no verificado; no use esos casos para afirmar prueba completa.

El registro desde la app siempre crea un estudiante. Los roles `publicador` y `administrador` se asignan manualmente a `usuarios/{uid}` desde una consola confiable. Nunca otorgues esos roles a usuarios que no sean sandbox. Guarda credenciales de demostración únicamente en un gestor privado o en un archivo local con permisos `600`, fuera de la carpeta del proyecto; no se incluyen aquí. La cuenta de administrador es solo de demostración, no una cuenta de producción ni un secreto de servidor. El archivo seguro local es entregado por separado al responsable; no se sube a GitHub.

## Recrear datos sintéticos

Para una base limpia, crea cuentas con nombres inventados y correos reservados `example.com`; usa contraseñas únicas y fuertes y guárdalas fuera de Git. Para cada UID que vaya a registrar una cuenta administrativamente, crea:

- `usuarios/{uid}`: `nombre` (string), `rol` (`estudiante`, `publicador` o `administrador`) y `creadoEn` (timestamp).
- Para estudiante, `perfiles/{uid}` con `biografia: ""`, `habilidades: []`, `githubUrl: ""`, `portafolioUrl: ""`, `linkedinUrl: ""`, `actualizadoEn` (timestamp).

El registro abierto crea `usuarios/{uid}` y `perfiles/{uid}` como estudiante mediante un lote. Los documentos generados por la app usan `nombre`, `rol`, `creadoEn` (timestamp) en usuarios y los campos iniciales descritos arriba en perfil. En las cuentas elevadas creadas manualmente en Console, el cliente solo necesita los campos `nombre` y `rol` para resolver el acceso; añadir `creadoEn` es recomendado para uniformidad pero no fue posible con el formulario Console usado en esta ronda. Si Authentication se creó pero el lote inicial no terminó, la pantalla de recuperación busca completar los documentos faltantes; ese flujo sigue sin revalidación concluyente (F-02). El estudiante puede eliminar su propio documento de perfil y proyectos propios; Authentication, rol y snapshots se conservan. Guardar el perfil vuelve a crear el documento.

1. Inicia sesión como estudiante y guarda perfil y proyectos en español con datos inventados (por ejemplo, un proyecto de mapa de transporte accesible).
2. Inicia sesión como publicador y crea oportunidades con organizaciones ficticias, habilidades, modalidad y una fecha futura.
3. Desde estudiantes distintos, envía mensajes de interés válidos. El documento se guarda en `oportunidades/{id}/postulaciones/{uid}`.
4. Desde el publicador, acepta una postulación y rechaza otra para demostrar estados diferentes.
5. Para probar expiración, crea una oportunidad independiente de QA con fecha anterior y contador cero. No cambies la fecha ni el historial de una convocatoria con postulaciones.
6. Para la carrera concurrente, usa una oportunidad desechable nueva y dos sesiones autenticadas; confirma que un solo documento y un solo incremento se guardan.
7. Al terminar, conserva las fixtures necesarias para revisar; elimina datos remotos solo con autorización explícita.

No importes la antigua semilla SQLite ni uses nombres, correos o perfiles reales. El conjunto sandbox observado para esta revisión tenía seis oportunidades (incluida una fixture vencida y otra de concurrencia) y cinco postulaciones; el conjunto exacto puede variar después de la demo.

## Modelo de negocio aplicado por las reglas

- Una postulación requiere rol estudiante, perfil existente, mensaje de 25–700 caracteres, estado inicial `pendiente`, snapshot válido y oportunidad `publicada` con `fechaCierre > request.time`.
- El documento de postulación usa el UID como ID. La misma persona no puede postular dos veces a la misma oportunidad.
- Crear la postulación y aumentar `totalPostulaciones` en uno debe ocurrir en el mismo lote/batch. No se permite cambiar el contador por separado.
- Solo el publicador propietario o administrador puede editar/cerrar; administrar no elimina una oportunidad con historial. La fecha límite utiliza hora de servidor y no puede evitarse cambiando el reloj del navegador.
- El snapshot del postulante permite hasta ocho proyectos y exige exactamente los cuatro campos permitidos por proyecto (`titulo`, `tecnologias`, `repositorioUrl`, `evidenciaUrl`), con límites de texto y URL HTTP/HTTPS. Los proyectos son históricos: borrar el perfil no reescribe solicitudes anteriores.

## API externa y enriquecimiento

La ficha JobStart marca GitHub API como opcional. No se llama porque el MVP solo necesita capturar enlaces de repositorio manualmente; no descarga metadatos ni depende de una API de terceros. No hay clave, cuota o flujo que falle cuando GitHub está fuera de línea. El panel de publicador aporta enriquecimiento funcional propio con tres estadísticas calculadas en tiempo real a partir de sus oportunidades Firestore: convocatorias publicadas, suma de postulaciones recibidas y promedio por convocatoria. Cero oportunidades produce `0.0`; no se usan datos simulados.

## Verificación y evidencia

La matriz `PRUEBAS.md` lista los 23 casos. Las pruebas de permisos descritas en `evidencias/seguridad-firestore-2026-11-25.md` usan Authentication y reglas publicadas, no solo controles visuales. Los resultados, cuentas usadas y limitaciones se documentan en `evidencias/qa-firebase-resultados-2026-11-25.md`. Esta configuración es de sandbox; la autorización de cada instalación debe probarse antes de una demo.
