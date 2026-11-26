<?php
declare(strict_types=1);

final class DomainError extends RuntimeException {}

function register_student(string $name, string $email, string $password): int
{
    $name = trim($name);
    $email = mb_strtolower(trim($email), 'UTF-8');
    if (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 100) {
        throw new DomainError('Escribe un nombre de entre 2 y 100 caracteres.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        throw new DomainError('Escribe un correo electrónico válido.');
    }
    if (strlen($password) < 12 || strlen($password) > 200) {
        throw new DomainError('La contraseña debe tener al menos 12 caracteres.');
    }

    try {
        return transaction(function (PDO $pdo) use ($name, $email, $password): int {
            $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, \'student\')');
            $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $id = (int)$pdo->lastInsertId();
            $pdo->prepare('INSERT INTO student_profiles (user_id) VALUES (?)')->execute([$id]);
            return $id;
        });
    } catch (PDOException $error) {
        if (str_contains(strtolower($error->getMessage()), 'unique')) {
            throw new DomainError('Ya existe una cuenta con ese correo.');
        }
        throw $error;
    }
}

function authenticate(string $email, string $password): ?array
{
    $statement = db()->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = ? COLLATE NOCASE');
    $statement->execute([mb_strtolower(trim($email), 'UTF-8')]);
    $user = $statement->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $user['id'],
        ]);
    }
    unset($user['password_hash']);
    return $user;
}

function profile_for(int $userId): array
{
    $statement = db()->prepare(<<<'SQL'
SELECT u.id, u.name, u.email, p.bio
FROM users u JOIN student_profiles p ON p.user_id = u.id WHERE u.id = ?
SQL);
    $statement->execute([$userId]);
    $profile = $statement->fetch();
    if (!$profile) {
        throw new DomainError('No se encontró el perfil.');
    }
    $skills = db()->prepare('SELECT name FROM student_skills WHERE user_id = ? ORDER BY name COLLATE NOCASE');
    $skills->execute([$userId]);
    $profile['skills'] = array_column($skills->fetchAll(), 'name');
    $links = db()->prepare('SELECT label, url FROM professional_links WHERE user_id = ? ORDER BY label');
    $links->execute([$userId]);
    $profile['links'] = $links->fetchAll();
    return $profile;
}

function publisher_organization_for(int $userId): string
{
    $statement = db()->prepare('SELECT organization FROM publisher_profiles WHERE user_id = ?');
    $statement->execute([$userId]);
    return (string)($statement->fetchColumn() ?: '');
}

function publisher_profile_for(int $userId): array
{
    $statement = db()->prepare('SELECT organization, website FROM publisher_profiles WHERE user_id = ?');
    $statement->execute([$userId]);
    $profile = $statement->fetch();
    if (!$profile) {
        throw new DomainError('No se encontró el perfil de la organización.');
    }
    return $profile;
}

function update_publisher_profile(int $userId, string $organization, string $website): void
{
    $organization = trim($organization);
    $website = trim($website);
    if (mb_strlen($organization, 'UTF-8') < 2 || mb_strlen($organization, 'UTF-8') > 120) {
        throw new DomainError('El nombre de la organización debe tener entre 2 y 120 caracteres.');
    }
    if (!valid_http_url($website) || strlen($website) > 300) {
        throw new DomainError('El sitio de la organización debe ser una dirección web válida.');
    }
    $statement = db()->prepare("SELECT id FROM users WHERE id = ? AND role = 'publisher'");
    $statement->execute([$userId]);
    if (!$statement->fetchColumn()) {
        throw new DomainError('La cuenta no puede editar un perfil de organización.');
    }
    db()->prepare('UPDATE publisher_profiles SET organization = ?, website = ? WHERE user_id = ?')
        ->execute([$organization, $website, $userId]);
}

function update_student_profile(int $userId, string $name, string $bio, string $skillsText, array $linkValues): void
{
    $name = trim($name);
    $bio = trim($bio);
    if (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 100) {
        throw new DomainError('El nombre debe tener entre 2 y 100 caracteres.');
    }
    if (mb_strlen($bio, 'UTF-8') > 1200) {
        throw new DomainError('La biografía no puede superar 1,200 caracteres.');
    }
    $skills = [];
    foreach (explode(',', $skillsText) as $skill) {
        $skill = trim($skill);
        if ($skill !== '') {
            if (mb_strlen($skill, 'UTF-8') > 50) {
                throw new DomainError('Cada habilidad puede tener hasta 50 caracteres.');
            }
            $skills[mb_strtolower($skill, 'UTF-8')] = $skill;
        }
    }
    if (count($skills) > 12) {
        throw new DomainError('Agrega hasta 12 habilidades.');
    }

    $links = [];
    foreach (['LinkedIn' => 'linkedin', 'Portafolio' => 'portfolio', 'GitHub' => 'github'] as $label => $key) {
        $url = trim((string)($linkValues[$key] ?? ''));
        if (!valid_http_url($url)) {
            throw new DomainError('Los enlaces deben ser direcciones web que comiencen con http:// o https://.');
        }
        if (strlen($url) > 300) {
            throw new DomainError('Un enlace supera el máximo de 300 caracteres.');
        }
        if ($url !== '') {
            $links[] = [$label, $url];
        }
    }

    transaction(function (PDO $pdo) use ($userId, $name, $bio, $skills, $links): void {
        $pdo->prepare('UPDATE users SET name = ? WHERE id = ? AND role = \'student\'')->execute([$name, $userId]);
        $pdo->prepare('UPDATE student_profiles SET bio = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?')->execute([$bio, $userId]);
        $pdo->prepare('DELETE FROM student_skills WHERE user_id = ?')->execute([$userId]);
        $skillInsert = $pdo->prepare('INSERT INTO student_skills (user_id, name) VALUES (?, ?)');
        foreach ($skills as $skill) {
            $skillInsert->execute([$userId, $skill]);
        }
        $pdo->prepare('DELETE FROM professional_links WHERE user_id = ?')->execute([$userId]);
        $linkInsert = $pdo->prepare('INSERT INTO professional_links (user_id, label, url) VALUES (?, ?, ?)');
        foreach ($links as [$label, $url]) {
            $linkInsert->execute([$userId, $label, $url]);
        }
    });
}

function delete_student_account(int $userId): void
{
    transaction(function (PDO $pdo) use ($userId): void {
        $statement = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $statement->execute([$userId]);
        if ($statement->rowCount() !== 1) {
            throw new DomainError('La cuenta de estudiante no existe o no puede eliminarse.');
        }
    });
}

function projects_for(int $userId): array
{
    $statement = db()->prepare('SELECT * FROM portfolio_projects WHERE user_id = ? ORDER BY created_at DESC, id DESC');
    $statement->execute([$userId]);
    return $statement->fetchAll();
}

function save_project(int $userId, ?int $projectId, string $title, string $summary, string $url): void
{
    $title = trim($title);
    $summary = trim($summary);
    $url = trim($url);
    if (mb_strlen($title, 'UTF-8') < 2 || mb_strlen($title, 'UTF-8') > 100) {
        throw new DomainError('El título del proyecto debe tener entre 2 y 100 caracteres.');
    }
    if (mb_strlen($summary, 'UTF-8') < 2 || mb_strlen($summary, 'UTF-8') > 700) {
        throw new DomainError('La descripción debe tener entre 2 y 700 caracteres.');
    }
    if (!valid_http_url($url) || strlen($url) > 300) {
        throw new DomainError('Agrega una dirección web válida para el proyecto.');
    }
    if ($projectId !== null) {
        $statement = db()->prepare('UPDATE portfolio_projects SET title = ?, summary = ?, url = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?');
        $statement->execute([$title, $summary, $url, $projectId, $userId]);
        if ($statement->rowCount() !== 1) {
            throw new DomainError('El proyecto no existe o no te pertenece.');
        }
        return;
    }
    db()->prepare('INSERT INTO portfolio_projects (user_id, title, summary, url) VALUES (?, ?, ?, ?)')->execute([$userId, $title, $summary, $url]);
}

function delete_project(int $userId, int $projectId): void
{
    $statement = db()->prepare('DELETE FROM portfolio_projects WHERE id = ? AND user_id = ?');
    $statement->execute([$projectId, $userId]);
    if ($statement->rowCount() !== 1) {
        throw new DomainError('El proyecto no existe o no te pertenece.');
    }
}

function search_opportunities(string $query = '', string $modality = '', string $technology = '', string $type = '', string $closesBefore = ''): array
{
    $query = trim($query);
    $technology = trim($technology);
    if (mb_strlen($query, 'UTF-8') > 80) {
        throw new DomainError('El filtro «búsqueda» no puede superar 80 caracteres.');
    }
    if (mb_strlen($technology, 'UTF-8') > 50) {
        throw new DomainError('El filtro «tecnología» no puede superar 50 caracteres.');
    }
    if ($modality !== '' && !in_array($modality, ['remoto', 'hibrido', 'presencial'], true)) {
        throw new DomainError('Selecciona una modalidad válida.');
    }
    if ($type !== '' && !in_array($type, ['practica', 'proyecto', 'servicio_social', 'voluntariado'], true)) {
        throw new DomainError('Selecciona un tipo de oportunidad válido.');
    }
    if ($closesBefore !== '') {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $closesBefore);
        if (!$date || $date->format('Y-m-d') !== $closesBefore) {
            throw new DomainError('El filtro de fecha debe ser una fecha válida.');
        }
    }
    $sql = <<<'SQL'
SELECT o.*, u.name AS publisher_name, pp.organization AS publisher_organization,
       (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id) AS applicant_count
FROM opportunities o
JOIN users u ON u.id = o.owner_id
LEFT JOIN publisher_profiles pp ON pp.user_id = u.id
WHERE o.status = 'open' AND o.closes_on >= date('now', 'localtime')
SQL;
    $parameters = [];
    if ($query !== '') {
        $sql .= " AND (o.title LIKE ? ESCAPE '\\' OR o.organization LIKE ? ESCAPE '\\' OR o.category LIKE ? ESCAPE '\\' OR o.description LIKE ? ESCAPE '\\' OR o.technologies LIKE ? ESCAPE '\\')";
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);
        $like = '%' . $escaped . '%';
        array_push($parameters, $like, $like, $like, $like, $like);
    }
    if ($modality !== '') {
        $sql .= ' AND o.modality = ?';
        $parameters[] = $modality;
    }
    if ($technology !== '') {
        $normalized = mb_strtolower(str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $technology), 'UTF-8');
        $sql .= " AND (',' || lower(replace(o.technologies, ', ', ',')) || ',') LIKE ? ESCAPE '\\'";
        $parameters[] = '%,' . $normalized . ',%';
    }
    if ($type !== '') {
        $sql .= ' AND o.opportunity_type = ?';
        $parameters[] = $type;
    }
    if ($closesBefore !== '') {
        $sql .= ' AND o.closes_on <= ?';
        $parameters[] = $closesBefore;
    }
    $sql .= ' ORDER BY CASE o.modality WHEN \'remoto\' THEN 0 ELSE 1 END, o.closes_on ASC, o.created_at DESC';
    $statement = db()->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetchAll();
}

function available_opportunity_technologies(): array
{
    $rows = db()->query("SELECT technologies FROM opportunities WHERE status = 'open' AND closes_on >= date('now', 'localtime')")->fetchAll();
    $values = [];
    foreach ($rows as $row) {
        foreach (explode(',', (string)$row['technologies']) as $technology) {
            $technology = trim($technology);
            if ($technology !== '') {
                $values[mb_strtolower($technology, 'UTF-8')] = $technology;
            }
        }
    }
    natcasesort($values);
    return array_values($values);
}

function opportunity_for(int $id, bool $includeHidden = false): ?array
{
    $sql = <<<'SQL'
SELECT o.*, u.name AS publisher_name, pp.organization AS publisher_organization
FROM opportunities o JOIN users u ON u.id = o.owner_id
LEFT JOIN publisher_profiles pp ON pp.user_id = u.id WHERE o.id = ?
SQL;
    if (!$includeHidden) {
        $sql .= " AND o.status = 'open' AND o.closes_on >= date('now', 'localtime')";
    }
    $statement = db()->prepare($sql);
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
}

function opportunities_owned_by(int $userId): array
{
    $statement = db()->prepare(<<<'SQL'
SELECT o.*, (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id) AS applicant_count
FROM opportunities o WHERE o.owner_id = ? AND o.status <> 'deleted'
ORDER BY o.created_at DESC, o.id DESC
SQL);
    $statement->execute([$userId]);
    return $statement->fetchAll();
}

function all_opportunities(): array
{
    return db()->query(<<<'SQL'
SELECT o.*, u.name AS publisher_name,
       (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id) AS applicant_count
FROM opportunities o JOIN users u ON u.id = o.owner_id WHERE o.status <> 'deleted'
ORDER BY o.created_at DESC, o.id DESC
SQL)->fetchAll();
}

function publishers_for_admin(): array
{
    return db()->query("SELECT id, name, email FROM users WHERE role = 'publisher' ORDER BY name")->fetchAll();
}

function save_opportunity(array $actor, ?int $id, array $input): int
{
    if (!in_array($actor['role'], ['publisher', 'admin'], true)) {
        throw new DomainError('Tu cuenta no puede publicar oportunidades.');
    }
    $title = trim((string)($input['title'] ?? ''));
    $organization = trim((string)($input['organization'] ?? ''));
    $category = trim((string)($input['category'] ?? ''));
    $type = (string)($input['opportunity_type'] ?? '');
    $technologiesText = trim((string)($input['technologies'] ?? ''));
    $technologies = [];
    foreach (explode(',', $technologiesText) as $technology) {
        $technology = trim($technology);
        if ($technology === '') {
            continue;
        }
        if (mb_strlen($technology, 'UTF-8') > 50) {
            throw new DomainError('Cada tecnología o habilidad puede tener hasta 50 caracteres.');
        }
        $technologies[mb_strtolower($technology, 'UTF-8')] = $technology;
    }
    if (count($technologies) > 10 || strlen(implode(', ', $technologies)) > 500) {
        throw new DomainError('Agrega hasta 10 tecnologías, con un máximo total de 500 caracteres.');
    }
    $location = trim((string)($input['location'] ?? ''));
    $modality = (string)($input['modality'] ?? '');
    $description = trim((string)($input['description'] ?? ''));
    $requirements = trim((string)($input['requirements'] ?? ''));
    $closesOn = (string)($input['closes_on'] ?? '');
    $today = date('Y-m-d');
    if (mb_strlen($title, 'UTF-8') < 5 || mb_strlen($title, 'UTF-8') > 120
        || mb_strlen($organization, 'UTF-8') < 2 || mb_strlen($organization, 'UTF-8') > 120
        || mb_strlen($category, 'UTF-8') < 2 || mb_strlen($category, 'UTF-8') > 60
        || mb_strlen($location, 'UTF-8') < 2 || mb_strlen($location, 'UTF-8') > 100) {
        throw new DomainError('Revisa los campos de título, empresa, área y ubicación.');
    }
    if (!in_array($modality, ['remoto', 'hibrido', 'presencial'], true)) {
        throw new DomainError('Selecciona una modalidad válida.');
    }
    if (!in_array($type, ['practica', 'proyecto', 'servicio_social', 'voluntariado'], true)) {
        throw new DomainError('Selecciona un tipo de oportunidad válido.');
    }
    if (mb_strlen($description, 'UTF-8') < 30 || mb_strlen($description, 'UTF-8') > 5000
        || mb_strlen($requirements, 'UTF-8') > 3000) {
        throw new DomainError('La descripción debe tener entre 30 y 5,000 caracteres; revisa también los requisitos.');
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $closesOn);
    $existing = $id !== null ? opportunity_for_admin($id) : null;
    $preservingPastDeadline = $existing && $closesOn === $existing['closes_on'];
    if (!$date || $date->format('Y-m-d') !== $closesOn || ($closesOn < $today && !$preservingPastDeadline)) {
        throw new DomainError('La fecha límite debe ser hoy o una fecha futura válida.');
    }

    if ($id !== null) {
        if (!$existing || $existing['status'] === 'deleted' || !actor_can_manage_opportunity($actor, $existing)) {
            throw new DomainError('La oportunidad no existe o no tienes permiso para editarla.');
        }
        $statement = db()->prepare(<<<'SQL'
UPDATE opportunities SET title = ?, organization = ?, category = ?, opportunity_type = ?, technologies = ?, location = ?, modality = ?,
description = ?, requirements = ?, closes_on = ?, updated_at = CURRENT_TIMESTAMP
WHERE id = ? AND status <> 'deleted'
SQL);
        $statement->execute([$title, $organization, $category, $type, implode(', ', $technologies), $location, $modality, $description, $requirements, $closesOn, $id]);
        return $id;
    }
    $owner = (int)$actor['id'];
    if ($actor['role'] === 'admin' && isset($input['owner_id']) && (int)$input['owner_id'] > 0) {
        $statement = db()->prepare("SELECT id FROM users WHERE id = ? AND role = 'publisher'");
        $statement->execute([(int)$input['owner_id']]);
        if (!$statement->fetchColumn()) {
            throw new DomainError('Selecciona una cuenta publicadora válida.');
        }
        $owner = (int)$input['owner_id'];
    }
    $statement = db()->prepare(<<<'SQL'
INSERT INTO opportunities (owner_id, title, organization, category, opportunity_type, technologies, location, modality, description, requirements, closes_on)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
SQL);
    $statement->execute([$owner, $title, $organization, $category, $type, implode(', ', $technologies), $location, $modality, $description, $requirements, $closesOn]);
    return (int)db()->lastInsertId();
}

function opportunity_for_admin(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM opportunities WHERE id = ?');
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
}

function update_opportunity_state(array $actor, int $id, string $action): void
{
    $opportunity = opportunity_for_admin($id);
    if (!$opportunity || !actor_can_manage_opportunity($actor, $opportunity)) {
        throw new DomainError('La oportunidad no existe o no tienes permiso para cambiarla.');
    }
    if ($action === 'close') {
        $statement = db()->prepare("UPDATE opportunities SET status = 'closed', updated_at = CURRENT_TIMESTAMP WHERE id = ? AND status = 'open'");
        $statement->execute([$id]);
        if ($statement->rowCount() !== 1) {
            throw new DomainError('Solo se puede cerrar una oportunidad que sigue abierta.');
        }
        return;
    }
    if ($action === 'delete') {
        $statement = db()->prepare("UPDATE opportunities SET status = 'deleted', updated_at = CURRENT_TIMESTAMP WHERE id = ? AND status <> 'deleted'");
        $statement->execute([$id]);
        if ($statement->rowCount() !== 1) {
            throw new DomainError('La oportunidad ya fue eliminada.');
        }
        return;
    }
    throw new DomainError('Acción de oportunidad no válida.');
}

function submit_application(int $studentId, int $opportunityId, string $coverLetter): void
{
    $coverLetter = trim($coverLetter);
    if (mb_strlen($coverLetter, 'UTF-8') > 1500) {
        throw new DomainError('La carta no puede superar 1,500 caracteres.');
    }
    try {
        transaction(function (PDO $pdo) use ($studentId, $opportunityId, $coverLetter): void {
            $opportunity = $pdo->prepare("SELECT id FROM opportunities WHERE id = ? AND status = 'open' AND closes_on >= date('now', 'localtime')");
            $opportunity->execute([$opportunityId]);
            if (!$opportunity->fetchColumn()) {
                throw new DomainError('Esta oportunidad ya no recibe postulaciones.');
            }
            $statement = $pdo->prepare('INSERT INTO applications (student_id, opportunity_id, cover_letter) VALUES (?, ?, ?)');
            $statement->execute([$studentId, $opportunityId, $coverLetter]);
        }, true);
    } catch (PDOException $error) {
        if (str_contains(strtolower($error->getMessage()), 'unique')) {
            throw new DomainError('Ya enviaste una postulación a esta oportunidad.');
        }
        throw $error;
    }
}

function applications_for_student(int $studentId): array
{
    $statement = db()->prepare(<<<'SQL'
SELECT a.*, o.title, o.organization, o.location, o.modality, o.closes_on, o.status AS opportunity_status
FROM applications a JOIN opportunities o ON o.id = a.opportunity_id
WHERE a.student_id = ? ORDER BY a.created_at DESC, a.id DESC
SQL);
    $statement->execute([$studentId]);
    return $statement->fetchAll();
}

function applications_for_opportunity(array $actor, int $opportunityId): array
{
    $opportunity = opportunity_for_admin($opportunityId);
    if (!$opportunity || !actor_can_manage_opportunity($actor, $opportunity)) {
        throw new DomainError('No tienes permiso para revisar estas postulaciones.');
    }
    $statement = db()->prepare(<<<'SQL'
SELECT a.*, u.name AS student_name, u.email AS student_email
FROM applications a JOIN users u ON u.id = a.student_id
WHERE a.opportunity_id = ? ORDER BY CASE a.status WHEN 'pending' THEN 0 ELSE 1 END, a.created_at DESC
SQL);
    $statement->execute([$opportunityId]);
    return ['opportunity' => $opportunity, 'applications' => $statement->fetchAll()];
}

function change_application_status(array $actor, int $applicationId, string $newStatus): void
{
    if (!in_array($actor['role'], ['publisher', 'admin'], true) || !in_array($newStatus, ['accepted', 'rejected'], true)) {
        throw new DomainError('La acción solicitada no está permitida.');
    }
    transaction(function (PDO $pdo) use ($actor, $applicationId, $newStatus): void {
        $statement = $pdo->prepare(<<<'SQL'
SELECT a.id, a.status, o.id AS opportunity_id, o.owner_id
FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE a.id = ?
SQL);
        $statement->execute([$applicationId]);
        $application = $statement->fetch();
        if (!$application || !actor_can_manage_opportunity($actor, $application)) {
            throw new DomainError('La postulación no existe o no tienes permiso para revisarla.');
        }
        if ($application['status'] !== 'pending') {
            throw new DomainError('La postulación ya fue resuelta y su estado es definitivo.');
        }
        $update = $pdo->prepare("UPDATE applications SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND status = 'pending'");
        $update->execute([$newStatus, $applicationId]);
        if ($update->rowCount() !== 1) {
            throw new DomainError('La postulación cambió mientras la revisabas. Actualiza la página.');
        }
    });
}

function student_application_for_opportunity(int $studentId, int $opportunityId): ?array
{
    $statement = db()->prepare('SELECT id, status FROM applications WHERE student_id = ? AND opportunity_id = ?');
    $statement->execute([$studentId, $opportunityId]);
    return $statement->fetch() ?: null;
}

function applicant_profile_for(array $actor, int $applicationId): array
{
    if (!in_array($actor['role'], ['publisher', 'admin'], true)) {
        throw new DomainError('Tu cuenta no puede revisar perfiles de postulantes.');
    }
    $statement = db()->prepare(<<<'SQL'
SELECT a.*, o.title AS opportunity_title, o.owner_id, u.id AS student_id, u.name, u.email, p.bio
FROM applications a JOIN opportunities o ON o.id = a.opportunity_id
JOIN users u ON u.id = a.student_id JOIN student_profiles p ON p.user_id = u.id WHERE a.id = ?
SQL);
    $statement->execute([$applicationId]);
    $application = $statement->fetch();
    if (!$application || !actor_can_manage_opportunity($actor, $application)) {
        throw new DomainError('No tienes permiso para revisar este perfil.');
    }
    $profile = profile_for((int)$application['student_id']);
    $application['skills'] = $profile['skills'];
    $application['links'] = $profile['links'];
    $application['projects'] = projects_for((int)$application['student_id']);
    return $application;
}

function admin_applications(): array
{
    return db()->query(<<<'SQL'
SELECT a.*, u.name AS student_name, u.email AS student_email, o.title AS opportunity_title,
       o.organization, o.owner_id
FROM applications a JOIN users u ON u.id = a.student_id
JOIN opportunities o ON o.id = a.opportunity_id
ORDER BY CASE a.status WHEN 'pending' THEN 0 ELSE 1 END, a.created_at DESC
SQL)->fetchAll();
}

function home_statistics(): array
{
    return [
        'opportunities' => (int)db()->query("SELECT COUNT(*) FROM opportunities WHERE status = 'open' AND closes_on >= date('now', 'localtime')")->fetchColumn(),
        'closing_soon' => (int)db()->query("SELECT COUNT(*) FROM opportunities WHERE status = 'open' AND closes_on BETWEEN date('now', 'localtime') AND date('now', 'localtime', '+7 days')")->fetchColumn(),
        'publishers' => (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'publisher'")->fetchColumn(),
        'students' => (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    ];
}
