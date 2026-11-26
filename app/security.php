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

function post_string(string $key, int $max = 5000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim($value);
    return mb_substr($value, 0, $max, 'UTF-8');
}

function valid_http_url(string $url): bool
{
    if ($url === '') {
        return true;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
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
