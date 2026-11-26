INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Ana Lucía Ramírez', 'ana@jobstart.local', '$2y$12$DWk6yOSOB3nwGABcTLww3eagZM120V1bLwSlAQlvwW4EEYXRv/eza', 'student'),
(2, 'Mateo Ruiz', 'mateo@jobstart.local', '$2y$12$DWk6yOSOB3nwGABcTLww3eagZM120V1bLwSlAQlvwW4EEYXRv/eza', 'student'),
(3, 'Sofía Hernández', 'sofia@jobstart.local', '$2y$12$DWk6yOSOB3nwGABcTLww3eagZM120V1bLwSlAQlvwW4EEYXRv/eza', 'student'),
(4, 'Mariana Torres', 'mariana@jobstart.local', '$2y$12$39UGzGQpo8bhWLc9mkaBYecGU8acME5jsESpjWkev9jrXlHq1fORu', 'publisher'),
(5, 'Diego Salgado', 'diego@jobstart.local', '$2y$12$39UGzGQpo8bhWLc9mkaBYecGU8acME5jsESpjWkev9jrXlHq1fORu', 'publisher'),
(6, 'Administración JobStart', 'admin@jobstart.local', '$2y$12$bMNfeYxROjXXpPxH5GYenumFPJG9Fz2TYyyF.YahINf52QPaqwbJa', 'admin');

INSERT INTO student_profiles (user_id, bio) VALUES
(1, 'Estudiante con interés en aprender y aportar en proyectos reales.'),
(2, 'Me interesa investigar, organizar información y comunicar hallazgos.'),
(3, 'Diseño experiencias digitales accesibles y fáciles de usar.');

INSERT INTO publisher_profiles (user_id, organization, website) VALUES
(4, 'Nube Norte', 'https://nubenorte.example'),
(5, 'Laboratorio Cívico', 'https://civico.example');

INSERT INTO student_skills (user_id, name) VALUES
(1, 'PHP'), (1, 'SQL'), (1, 'Diseño de interfaces'),
(2, 'Comunicación'), (2, 'Investigación'), (2, 'Excel'),
(3, 'JavaScript'), (3, 'Accesibilidad'), (3, 'CSS');

INSERT INTO professional_links (user_id, label, url) VALUES
(1, 'GitHub', 'https://github.com/example'),
(2, 'LinkedIn', 'https://www.linkedin.com/in/example');

INSERT INTO portfolio_projects (user_id, title, summary, url) VALUES
(1, 'Panel de inventario', 'Prototipo para registrar entradas, salidas y alertas de existencias.', 'https://github.com/example/inventario'),
(3, 'Guía de accesibilidad', 'Revisión de contraste, navegación por teclado y textos alternativos.', '');

INSERT INTO opportunities (id, owner_id, title, organization, category, opportunity_type, technologies, location, modality, description, requirements, closes_on) VALUES
(1, 4, 'Práctica de desarrollo web', 'Nube Norte', 'Tecnología', 'practica', 'PHP, SQL, SQLite', 'Guanajuato, Gto.', 'hibrido', 'Colabora con el equipo en mejoras para una plataforma web. Practicarás PHP, consultas SQL y revisiones de código con acompañamiento durante el semestre.', 'PHP básico, fundamentos de bases de datos y disponibilidad de 20 horas por semana.', date('now', 'localtime', '+18 days')),
(2, 5, 'Proyecto de investigación de datos', 'Laboratorio Cívico', 'Investigación', 'proyecto', 'SQL, Excel, Investigación', 'Remoto · México', 'remoto', 'Organiza bases de datos abiertas y ayuda a convertir hallazgos en informes claros para proyectos comunitarios. El equipo ofrece acompañamiento durante todo el semestre.', 'Manejo de hojas de cálculo, atención al detalle y comunicación escrita.', date('now', 'localtime', '+24 days')),
(3, 4, 'Proyecto de diseño de producto', 'Nube Norte', 'Diseño', 'proyecto', 'Figma, UX, Accesibilidad', 'León, Gto.', 'presencial', 'Colabora en flujos sencillos para productos digitales. Participarás en entrevistas, prototipos y pruebas de usabilidad con el equipo de producto.', 'Portafolio con al menos un proyecto de interfaz y disponibilidad para asistir a León.', date('now', 'localtime', '+30 days')),
(4, 5, 'Servicio social en comunicación digital', 'Laboratorio Cívico', 'Comunicación', 'servicio_social', 'Comunicación, Redacción, Redes sociales', 'Remoto · México', 'remoto', 'Apoya la planeación de contenidos y la difusión de actividades para organizaciones civiles. Tendrás libertad para proponer formatos y medir su alcance.', 'Redacción clara, organización y curiosidad por temas sociales.', date('now', 'localtime', '+6 days')),
(5, 4, 'Proyecto de documentación de procesos', 'Nube Norte', 'Operaciones', 'proyecto', 'Excel, Documentación, Análisis', 'Guanajuato, Gto.', 'hibrido', 'Ayuda a documentar procesos internos y proponer ajustes que hagan más sencillo el trabajo del equipo. El proyecto es compatible con horarios de clase.', 'Orden, pensamiento analítico y conocimientos de hojas de cálculo.', date('now', 'localtime', '+21 days')),
(6, 5, 'Voluntariado para proyectos ambientales', 'Laboratorio Cívico', 'Sustentabilidad', 'voluntariado', 'Sustentabilidad, Trabajo de campo, Investigación', 'Irapuato, Gto.', 'presencial', 'Participa en la captura de información de campo y en el seguimiento de iniciativas locales de restauración ambiental con asesoría del equipo técnico.', 'Interés en sustentabilidad y posibilidad de realizar visitas de campo.', date('now', 'localtime', '+16 days')),
(7, 5, 'Oportunidad cerrada de muestra', 'Laboratorio Cívico', 'Investigación', 'proyecto', 'Investigación, SQL', 'Celaya, Gto.', 'presencial', 'Esta oportunidad cerrada permite comprobar el estado de publicación y el historial de solicitudes.', '', date('now', 'localtime', '-2 days'));

UPDATE opportunities SET status = 'closed' WHERE id = 7;

INSERT INTO applications (student_id, opportunity_id, cover_letter, status) VALUES
(1, 1, 'Me interesa aprender del equipo y ya desarrollé un prototipo con PHP y SQLite.', 'pending'),
(2, 2, 'Tengo experiencia organizando información y redactando hallazgos.', 'accepted'),
(3, 3, 'Comparto algunos proyectos de interfaz en mi portafolio.', 'rejected');
