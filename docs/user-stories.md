# Historias de usuario y aceptación

Las siguientes historias cubren los flujos obligatorios del MVP de las páginas 30–31 de la guía oficial y las correcciones de la revisión 2. Cada criterio describe un resultado que puede comprobarse en la aplicación o en SQLite.

## Estudiantes

### US-E01 — Crear una cuenta

Como estudiante, quiero registrarme para crear un perfil propio.

- Aceptación: se acepta nombre de 2–100 caracteres, correo válido y contraseña de al menos 12 caracteres confirmada.
- Aceptación: un correo duplicado, contraseña corta o confirmación distinta muestra el mensaje correspondiente y no crea una fila.
- Aceptación: el rol siempre es `student`, aunque el cliente envíe otro.

### US-E02 — Administrar mi perfil

Como estudiante, quiero mantener mi biografía, habilidades y enlaces para presentar mi experiencia.

- Aceptación: puedo leer y actualizar nombre, biografía, hasta 12 habilidades y enlaces de LinkedIn, portafolio y GitHub.
- Aceptación: solo se guardan enlaces HTTP/HTTPS; un enlace inválido no guarda parcialmente los demás campos.
- Aceptación: los datos se muestran escapados en HTML.

### US-E03 — Eliminar mi perfil

Como estudiante, quiero poder eliminar mi perfil y cuenta.

- Aceptación: un POST autenticado y protegido por CSRF elimina solo mi cuenta estudiante y los datos vinculados.
- Aceptación: otras cuentas no pueden ejecutar el borrado; después de eliminar, la sesión deja de acceder al perfil.

### US-E04 — Mantener mi portafolio

Como estudiante, quiero agregar, editar y eliminar proyectos.

- Aceptación: cada proyecto valida título, resumen y enlace opcional HTTP/HTTPS.
- Aceptación: no puedo modificar ni eliminar un proyecto de otra cuenta.
- Aceptación: los cambios aparecen en SQLite y en mi lista.

### US-E05 — Buscar oportunidades

Como estudiante, quiero buscar y filtrar oportunidades según lo que puedo aportar.

- Aceptación: la búsqueda acepta texto y filtros por modalidad, tecnología/habilidad, tipo y fecha de cierre máxima.
- Aceptación: los filtros se combinan; la fecha inválida se explica y no lista oportunidades.
- Aceptación: una búsqueda con SQL como texto no amplía ni altera el catálogo.

### US-E06 — Expresar interés y consultar estados

Como estudiante, quiero expresar interés una sola vez y revisar la decisión.

- Aceptación: una oportunidad abierta con fecha vigente recibe una solicitud y el estado inicial es `pending`.
- Aceptación: una segunda solicitud, una oportunidad cerrada o una vencida no crea una fila y muestra el motivo.
- Aceptación: puedo leer los estados pendiente, aceptada y rechazada de mis solicitudes.

## Publicadores

### US-P01 — Mantener el perfil de organización

Como publicador, quiero editar el nombre y sitio web de mi organización.

- Aceptación: el formulario solo actualiza el perfil asociado a mi cuenta.
- Aceptación: nombre y sitio web se validan en el servidor; enlaces inseguros no cambian datos existentes.

### US-P02 — Administrar oportunidades propias

Como publicador, quiero crear, editar, cerrar y eliminar lógicamente mis oportunidades.

- Aceptación: cada oportunidad guarda organización, área, tipo, tecnologías/habilidades, ubicación, modalidad, descripción, requisitos y fecha límite.
- Aceptación: fecha y tipo inválidos impiden la escritura; compensaciones y pagos no forman parte del formulario ni del esquema.
- Aceptación: no puedo editar, cerrar, eliminar ni ver postulaciones de otra organización.
- Aceptación: cerrar o eliminar impide nuevas solicitudes y el borrado lógico conserva el historial.

### US-P03 — Revisar y resolver postulaciones

Como publicador, quiero inspeccionar perfiles y tomar una decisión sobre mis oportunidades.

- Aceptación: solo veo las solicitudes de oportunidades que me pertenecen.
- Aceptación: puedo abrir el perfil, habilidades, enlaces y portafolio del estudiante.
- Aceptación: una solicitud `pending` puede pasar una sola vez a `accepted` o `rejected`; los estados terminales no cambian.

## Administración

### US-A01 — Gestionar oportunidades globales

Como administradora, quiero gestionar oportunidades de todas las organizaciones.

- Aceptación: puedo crear, editar, cerrar y eliminar lógicamente una publicación sin ser su propietaria.
- Aceptación: al crear, puedo asignar una cuenta publicadora válida; no se puede asignar un rol estudiante.

### US-A02 — Gestionar postulaciones globales

Como administradora, quiero consultar postulaciones de todas las organizaciones.

- Aceptación: veo cada estudiante, oportunidad, organización y estado.
- Aceptación: puedo resolver solicitudes pendientes con las mismas transiciones válidas que un publicador.
- Aceptación: cambiar el estado conserva el registro original y respeta las reglas de una sola decisión.

## Enriquecimiento interno

### US-I01 — Identificar cierres próximos

Como visitante, quiero conocer cuántas oportunidades abiertas cierran pronto.

- Aceptación: el indicador cuenta oportunidades con cierre entre hoy y los próximos siete días, inclusive.
- Aceptación: el valor se calcula desde SQLite; no usa una API ni datos simulados del navegador.
