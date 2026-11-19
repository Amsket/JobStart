INSERT OR IGNORE INTO usuarios (id, nombre, correo, clave_hash, rol) VALUES
('demo-estudiante', 'Ana López', 'alumno@jobstart.test', 'scrypt$am9ic3RhcnQtZXN0dWRpYW50ZS0yMDI2$5a171b3ffad365c184c44eb425e85c7334f0c961d2d5182aa8cf49a2063835b57aec125d89eae3c9534833edee1490aed52b65e9056b5108c7b65d413ff404af', 'estudiante'),
('demo-publicador', 'Luis Reyes', 'publicador@jobstart.test', 'scrypt$am9ic3RhcnQtcHVibGljYWRvci0yMDI2$45154567619ca2ae1d56cb120233a3c4a1b3d927a224f1f9e424f89abfb14f0c5b788eb42bcb4bbc7a684f3e1443b62cb9fe96e74882beacfb92dbbdc56d3ea4', 'publicador'),
('demo-administrador', 'Equipo JobStart', 'admin@jobstart.test', 'scrypt$am9ic3RhcnQtYWRtaW4tMjAyNg==$99f8c885eb011f012133c953689a0d26a840f41dd0a8301298dd9de4779d9f3cce4ea0a40b0d00f0a5d4f3d29bd4ffea595ac19e90d3c1bbba5acabeaf6104ac', 'administrador');

INSERT OR IGNORE INTO perfiles (usuario_id, biografia, github_url, portafolio_url, linkedin_url) VALUES
('demo-estudiante', 'Estudiante de sistemas. Me interesa resolver problemas del campus con datos y herramientas web.', 'https://github.com/', '', 'https://www.linkedin.com/'),
('demo-publicador', 'Coordino retos breves y proyectos académicos con organizaciones locales.', '', '', '');

INSERT OR IGNORE INTO habilidades (usuario_id, nombre) VALUES
('demo-estudiante', 'JavaScript'),
('demo-estudiante', 'SQLite'),
('demo-estudiante', 'Figma'),
('demo-estudiante', 'Python');

INSERT OR IGNORE INTO proyectos (id, usuario_id, titulo, descripcion, tecnologias, repositorio_url, evidencia_url) VALUES
('proyecto-demo-mapa', 'demo-estudiante', 'Mapa de espacios para estudiar', 'Prototipo para ubicar espacios tranquilos del campus y compartir horarios de uso.', 'JavaScript, Leaflet', 'https://github.com/', ''),
('proyecto-demo-residuos', 'demo-estudiante', 'Panel de residuos del campus', 'Tablero pequeño para comparar la separación de residuos por edificio.', 'SQLite, Chart.js', '', 'https://example.com/');

INSERT OR IGNORE INTO oportunidades (id, publicador_id, titulo, organizacion, tipo, modalidad, descripcion, fecha_cierre) VALUES
('oportunidad-datos-verdes', 'demo-publicador', 'Visualiza los datos del campus', 'Laboratorio de Innovación UG', 'Reto corto', 'Híbrido', 'Construye una vista clara para explorar registros públicos de consumo de agua y energía. El alcance es una entrega de dos semanas con acompañamiento académico.', date('now', 'localtime', '+12 days')),
('oportunidad-web-accesible', 'demo-publicador', 'Revisión de accesibilidad web', 'Colectivo Aula Abierta', 'Proyecto universitario', 'Remoto', 'Revisa un sitio informativo con criterios de accesibilidad y entrega una lista priorizada de mejoras. No requiere experiencia profesional previa.', date('now', 'localtime', '+16 days')),
('oportunidad-investigacion', 'demo-publicador', 'Apoyo para laboratorio de energía solar', 'Laboratorio de Energía UG', 'Práctica académica', 'Presencial', 'Ayuda a ordenar y documentar mediciones de paneles solares para un proyecto de investigación estudiantil.', date('now', 'localtime', '+22 days')),
('oportunidad-mapa-cultural', 'demo-publicador', 'Mapa digital de espacios culturales', 'Red Cultural Universitaria', 'Reto corto', 'Híbrido', 'Diseña un mapa sencillo con información cultural validada por el equipo. La actividad incluye entrevistas breves y una demo al cierre.', date('now', 'localtime', '+25 days')),
('oportunidad-guia-datos', 'demo-publicador', 'Guía visual para datos abiertos', 'Observatorio Universitario', 'Voluntariado', 'Remoto', 'Convierte un conjunto de datos abierto en una guía visual útil para estudiantes. El trabajo se organiza en tareas pequeñas y revisiones semanales.', date('now', 'localtime', '+29 days'));

INSERT OR IGNORE INTO oportunidad_habilidades (oportunidad_id, nombre) VALUES
('oportunidad-datos-verdes', 'JavaScript'),
('oportunidad-datos-verdes', 'SQLite'),
('oportunidad-datos-verdes', 'Visualización'),
('oportunidad-web-accesible', 'HTML'),
('oportunidad-web-accesible', 'CSS'),
('oportunidad-web-accesible', 'Accesibilidad'),
('oportunidad-investigacion', 'Python'),
('oportunidad-investigacion', 'Análisis de datos'),
('oportunidad-mapa-cultural', 'JavaScript'),
('oportunidad-mapa-cultural', 'Mapas'),
('oportunidad-mapa-cultural', 'Diseño'),
('oportunidad-guia-datos', 'Figma'),
('oportunidad-guia-datos', 'Comunicación visual'),
('oportunidad-guia-datos', 'Datos abiertos');
