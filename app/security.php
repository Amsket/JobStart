<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_user(): ?array
{
    $id = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $statement = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $statement->execute([$id]);
        $user = $statement->fetch() ?: null;
        if (!$user) {
            unset($_SESSION['user_id']);
        }
        return $user;
    }
    return null;
}

function require_role(string ...$roles): array
{
    $user = current_user();
    if (!$user) {
        flash('error', 'Inicia sesión para continuar.');
        redirect('login');
    }
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        render('forbidden', ['title' => 'Acceso restringido']);
        exit;
    }
    return $user;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        render('error', ['title' => 'Sesión vencida', 'message' => 'Actualiza la página e inténtalo de nuevo.']);
        exit;
    }
}

function flash(string $kind, string $message): void
{
    $_SESSION['flash'][] = ['kind' => $kind, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($messages) ? $messages : [];
}

function redirect(string $route, array $query = []): never
{
    $parameters = ['r' => $route] + $query;
    header('Location: /?' . http_build_query($parameters), true, 303);
    exit;
}

function render(string $view, array $data = []): void
{
    $GLOBALS['page_view'] = $view;
    $GLOBALS['page_data'] = $data;
    require dirname(__DIR__) . '/app/views.php';
}

function input_label(string $key): string
{
    return [
        'name' => 'nombre completo',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'password_confirmation' => 'confirmación de contraseña',
        'bio' => 'biografía',
        'skills' => 'habilidades',
        'linkedin' => 'enlace de LinkedIn',
        'portfolio' => 'enlace de portafolio',
        'github' => 'enlace de GitHub',
        'organization' => 'organización',
        'website' => 'sitio web de la organización',
        'title' => 'título',
        'summary' => 'resumen del proyecto',
        'url' => 'enlace del proyecto',
        'cover_letter' => 'carta de interés',
        'category' => 'área',
        'opportunity_type' => 'tipo de oportunidad',
        'technologies' => 'tecnologías y habilidades',
        'location' => 'ubicación',
        'modality' => 'modalidad',
        'description' => 'descripción de oportunidad',
        'requirements' => 'requisitos',
        'closes_on' => 'fecha de cierre',
        'owner_id' => 'organización responsable',
        'state_action' => 'acción',
        'status' => 'estado',
        'q' => 'búsqueda',
        'technology' => 'tecnología',
        'type' => 'tipo de oportunidad',
        'closes_before' => 'fecha de cierre',
    ][$key] ?? 'solicitud';
}

function post_string(string $key, int $max = 5000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        throw new DomainError('El campo «' . input_label($key) . '» debe contener texto.');
    }
    $value = trim($value);
    if (mb_strlen($value, 'UTF-8') > $max) {
        throw new DomainError('El campo «' . input_label($key) . '» no puede superar ' . $max . ' caracteres.');
    }
    return $value;
}

function query_string(string $key, int $max): string
{
    $value = $_GET[$key] ?? '';
    if (!is_string($value)) {
        throw new DomainError('El filtro «' . input_label($key) . '» debe contener texto.');
    }
    $value = trim($value);
    if (mb_strlen($value, 'UTF-8') > $max) {
        throw new DomainError('El filtro «' . input_label($key) . '» no puede superar ' . $max . ' caracteres.');
    }
    return $value;
}

function valid_http_url(string $url): bool
{
    if ($url === '') {
        return true;
    }
    if (preg_match('/[\x00-\x20\x7f]/', $url) === 1) {
        return false;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['host'])) {
        return false;
    }
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    return in_array($scheme, ['http', 'https'], true);
}

function safe_return_route(string $candidate, string $fallback): string
{
    $allowed = ['inicio', 'perfil', 'proyectos', 'mis-postulaciones', 'publicador', 'admin', 'oportunidades'];
    return in_array($candidate, $allowed, true) ? $candidate : $fallback;
}

function actor_can_manage_opportunity(array $actor, array $opportunity): bool
{
    return $actor['role'] === 'admin'
        || ($actor['role'] === 'publisher' && (int)$opportunity['owner_id'] === (int)$actor['id']);
}
