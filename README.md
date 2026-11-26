# JobStart

JobStart conecta portafolios estudiantiles con microoportunidades académicas. El MVP permite explorar y filtrar convocatorias, mantener un perfil y proyectos propios, enviar una sola postulación por oportunidad, y resolver solicitudes desde los roles de publicador o administrador. No incluye contratación ni pagos.

## Tecnologías

- HTML5 y JavaScript nativo en módulos ES.
- Tailwind CSS 4 por Play CDN para utilidades de presentación y Google Fonts Plus Jakarta Sans.
- Firebase Authentication y Cloud Firestore con el SDK oficial por CDN.
- CSS propio limitado a componentes y detalles visuales de JobStart.

No hay framework de frontend/backend, Node.js, npm, bundler, SQLite, Firebase CLI, Analytics ni servidor de aplicación. El servidor Python indicado abajo es solo para entregar archivos estáticos durante desarrollo.

## Inicio local

Requisitos: Python 3 para el servidor estático y un navegador moderno.

1. Clona el repositorio y entra a su carpeta.
2. Configura Authentication, Firestore, las reglas y los índices según [docs/FIREBASE_SETUP.md](docs/FIREBASE_SETUP.md).
3. Desde la raíz ejecuta:

   ```sh
   python3 -m http.server 8000 --bind 127.0.0.1 --directory public
   ```

4. Abre `http://localhost:8000`. Si usas `http://127.0.0.1:8000`, autoriza también ese dominio en Firebase Authentication.

No hay secretos administrativos en el cliente. `public/assets/firebase-config.js` contiene la configuración pública de la Web App; el acceso a datos se controla mediante Firestore Security Rules.

## Persistencia y seguridad

Auth administra las identidades. Firestore conserva perfiles, proyectos, oportunidades y postulaciones. Las reglas limitan escrituras por rol y propietario, validan esquemas y fechas de cierre, requieren que la postulación y su contador se escriban atómicamente, y rechazan duplicados.

La fecha se valida con `request.time` de Firestore. La acción **Eliminar perfil y proyectos** elimina el documento propio del perfil y sus proyectos. Conserva Authentication, el documento de identidad/rol y los snapshots históricos de postulaciones. Guardar el perfil crea de nuevo el documento.

No se consume una API externa: GitHub API es opcional en la ficha JobStart y los enlaces se ingresan manualmente. Para los puntos de enriquecimiento propio, el panel de publicador calcula desde Firestore el total de convocatorias, intereses recibidos y promedio de intereses por convocatoria; no usa valores simulados.

## Documentos y evidencias

- [Configuración Firebase y fixtures sintéticas](docs/FIREBASE_SETUP.md)
- [Modelo de datos](docs/MODELO_DATOS.md)
- [Matriz de pruebas](docs/PRUEBAS.md)
- [Guion de demostración](docs/GUIA_DEMO.md)
- [Resultados QA Firebase](docs/evidencias/qa-firebase-resultados-2026-11-25.md)

La entrega de revisión 2 usa [Amsket/JobStart](https://github.com/Amsket/JobStart). El release histórico `v1.0.0` conserva la implementación Node.js/SQLite de la revisión 1; la migración Firebase se entrega por PRs `feature/*` hacia `develop`, sin mover ni reemplazar ese tag.

## Demostración

Usa cuentas de sandbox sintéticas. Las credenciales de demostración se mantienen en un archivo privado fuera del repositorio y se entregan por separado. No uses cuentas personales ni publiques contraseñas.
