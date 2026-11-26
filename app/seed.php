<?php
declare(strict_types=1);

function seed_demo_data(): void
{
    if ((int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
        return;
    }

    transaction(function (PDO $pdo): void {
        $users = [
            ['Ana Lucía Ramírez', 'ana@jobstart.local', 'Estudiante2026!', 'student'],
            ['Mateo Ruiz', 'mateo@jobstart.local', 'Estudiante2026!', 'student'],
            ['Sofía Hernández', 'sofia@jobstart.local', 'Estudiante2026!', 'student'],
            ['Mariana Torres', 'mariana@jobstart.local', 'Empresa2026!', 'publisher'],
            ['Diego Salgado', 'diego@jobstart.local', 'Empresa2026!', 'publisher'],
            ['Administración JobStart', 'admin@jobstart.local', 'Admin2026Seguro!', 'admin'],
        ];
        $insertUser = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $ids = [];
        foreach ($users as [$name, $email, $password, $role]) {
            $insertUser->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            $ids[$email] = (int)$pdo->lastInsertId();
            if ($role === 'student') {
                $pdo->prepare('INSERT INTO student_profiles (user_id, bio) VALUES (?, ?)')->execute([$ids[$email], 'Estudiante con interés en aprender y aportar en proyectos reales.']);
            }
        }
        $pdo->prepare('INSERT INTO publisher_profiles (user_id, organization, website) VALUES (?, ?, ?)')
            ->execute([$ids['mariana@jobstart.local'], 'Nube Norte', 'https://nubenorte.example']);
        $pdo->prepare('INSERT INTO publisher_profiles (user_id, organization, website) VALUES (?, ?, ?)')
            ->execute([$ids['diego@jobstart.local'], 'Laboratorio Cívico', 'https://civico.example']);

        $skills = [
            'ana@jobstart.local' => ['PHP', 'SQL', 'Diseño de interfaces'],
            'mateo@jobstart.local' => ['Comunicación', 'Investigación', 'Excel'],
            'sofia@jobstart.local' => ['JavaScript', 'Accesibilidad', 'CSS'],
        ];
        $insertSkill = $pdo->prepare('INSERT INTO student_skills (user_id, name) VALUES (?, ?)');
        foreach ($skills as $email => $values) {
            foreach ($values as $value) {
                $insertSkill->execute([$ids[$email], $value]);
            }
        }
        $links = $pdo->prepare('INSERT INTO professional_links (user_id, label, url) VALUES (?, ?, ?)');
        $links->execute([$ids['ana@jobstart.local'], 'GitHub', 'https://github.com/example']);
        $links->execute([$ids['mateo@jobstart.local'], 'LinkedIn', 'https://www.linkedin.com/in/example']);
        $projects = $pdo->prepare('INSERT INTO portfolio_projects (user_id, title, summary, url) VALUES (?, ?, ?, ?)');
        $projects->execute([$ids['ana@jobstart.local'], 'Panel de inventario', 'Prototipo para registrar entradas, salidas y alertas de existencias.', 'https://github.com/example/inventario']);
        $projects->execute([$ids['sofia@jobstart.local'], 'Guía de accesibilidad', 'Revisión de contraste, navegación por teclado y textos alternativos.', '']);

        $opportunities = [
            [$ids['mariana@jobstart.local'], 'Practicante de desarrollo PHP', 'Nube Norte', 'Tecnología', 'Guanajuato, Gto.', 'hibrido', 'Apoya al equipo en mejoras para una plataforma web usada por pequeñas empresas. Trabajarás con PHP, consultas SQL y revisiones de código junto a una persona mentora.', 'PHP básico, fundamentos de bases de datos y disponibilidad de 20 horas por semana.', '$6,500–$8,000 MXN al mes', date('Y-m-d', strtotime('+18 days'))],
            [$ids['diego@jobstart.local'], 'Asistente de investigación de datos', 'Laboratorio Cívico', 'Investigación', 'Remoto · México', 'remoto', 'Organiza bases de datos abiertas y ayuda a convertir hallazgos en informes claros para proyectos comunitarios. El equipo ofrece acompañamiento durante todo el semestre.', 'Manejo de hojas de cálculo, atención al detalle y comunicación escrita.', 'Apoyo mensual de $5,000 MXN', date('Y-m-d', strtotime('+24 days'))],
            [$ids['mariana@jobstart.local'], 'Diseñador de producto junior', 'Nube Norte', 'Diseño', 'León, Gto.', 'presencial', 'Colabora en flujos sencillos para productos digitales. Participarás en entrevistas, prototipos y pruebas de usabilidad con el equipo de producto.', 'Portafolio con al menos un proyecto de interfaz y disponibilidad para asistir a León.', '$7,000 MXN al mes', date('Y-m-d', strtotime('+30 days'))],
            [$ids['diego@jobstart.local'], 'Practicante de comunicación digital', 'Laboratorio Cívico', 'Comunicación', 'Remoto · México', 'remoto', 'Apoya la planeación de contenidos y la difusión de actividades para organizaciones civiles. Tendrás libertad para proponer formatos y medir su alcance.', 'Redacción clara, organización y curiosidad por temas sociales.', 'Apoyo mensual de $4,500 MXN', date('Y-m-d', strtotime('+12 days'))],
            [$ids['mariana@jobstart.local'], 'Analista de operaciones estudiantil', 'Nube Norte', 'Operaciones', 'Guanajuato, Gto.', 'hibrido', 'Ayuda a documentar procesos internos y proponer ajustes que hagan más sencillo el trabajo del equipo. La posición es compatible con horarios de clase.', 'Orden, pensamiento analítico y conocimientos de hojas de cálculo.', 'A convenir', date('Y-m-d', strtotime('+21 days'))],
            [$ids['diego@jobstart.local'], 'Colaborador de proyectos ambientales', 'Laboratorio Cívico', 'Sustentabilidad', 'Irapuato, Gto.', 'presencial', 'Participa en la captura de información de campo y en el seguimiento de iniciativas locales de restauración ambiental con asesoría del equipo técnico.', 'Interés en sustentabilidad y posibilidad de realizar visitas de campo.', 'Apoyo para transporte', date('Y-m-d', strtotime('+16 days'))],
        ];
        $insertOpportunity = $pdo->prepare(<<<'SQL'
INSERT INTO opportunities (owner_id, title, organization, category, location, modality, description, requirements, salary_range, closes_on)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL);
        foreach ($opportunities as $opportunity) {
            $insertOpportunity->execute($opportunity);
        }
        $pdo->prepare("INSERT INTO opportunities (owner_id, title, organization, category, location, modality, description, closes_on, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'closed')")
            ->execute([$ids['diego@jobstart.local'], 'Vacante cerrada de muestra', 'Laboratorio Cívico', 'Investigación', 'Celaya, Gto.', 'presencial', 'Esta oportunidad cerrada permite comprobar los estados de publicación en la cuenta de empresa.', date('Y-m-d', strtotime('-2 days'))]);
        $application = $pdo->prepare('INSERT INTO applications (student_id, opportunity_id, cover_letter, status) VALUES (?, ?, ?, ?)');
        $application->execute([$ids['ana@jobstart.local'], 1, 'Me interesa aprender del equipo y ya desarrollé un prototipo con PHP y SQLite.', 'pending']);
        $application->execute([$ids['mateo@jobstart.local'], 2, 'Tengo experiencia organizando información y redactando hallazgos.', 'accepted']);
        $application->execute([$ids['sofia@jobstart.local'], 3, 'Comparto algunos proyectos de interfaz en mi portafolio.', 'rejected']);
    });
}
