<?php
declare(strict_types=1);

const PHP_BIN = PHP_BINARY;
putenv('TZ=UTC');
date_default_timezone_set('America/Mexico_City');

$portProbe = stream_socket_server('tcp://127.0.0.1:0', $portErrno, $portError);
if ($portProbe === false) {
    throw new RuntimeException('No se pudo reservar un puerto local para la suite: ' . $portError);
}
$portAddress = stream_socket_get_name($portProbe, false);
fclose($portProbe);
if (!is_string($portAddress) || !preg_match('/:(\d+)$/', $portAddress, $portMatch)) {
    throw new RuntimeException('No se pudo determinar el puerto local para la suite.');
}
$serverPort = (int)$portMatch[1];
define('BASE_URL', 'http://127.0.0.1:' . $serverPort);

final class BrowserSession
{
    private string $cookie = '';
    private string $token = '';

    public function get(string $path, int $timeoutSeconds = 8): array
    {
        return $this->request('GET', $path, [], $timeoutSeconds);
    }

    public function post(array $fields, bool $withCsrf = true): array
    {
        if ($withCsrf) {
            if ($this->token === '') {
                $this->get('/?r=inicio');
            }
            $fields = ['_csrf' => $this->token] + $fields;
        }
        return $this->request('POST', '/', $fields);
    }

    public function cookieHeader(): string
    {
        return $this->cookie;
    }

    public function token(): string
    {
        return $this->token;
    }

    private function request(string $method, string $path, array $fields = [], int $timeoutSeconds = 8): array
    {
        $headers = ['Accept: text/html'];
        if ($this->cookie !== '') {
            $headers[] = 'Cookie: ' . $this->cookie;
        }
        $options = ['method' => $method, 'header' => implode("\r\n", $headers), 'ignore_errors' => true, 'timeout' => $timeoutSeconds, 'follow_location' => 0, 'max_redirects' => 0];
        if ($method === 'POST') {
            $options['header'] .= "\r\nContent-Type: application/x-www-form-urlencoded";
            $options['content'] = http_build_query($fields);
        }
        $context = stream_context_create(['http' => $options]);
        $body = @file_get_contents(BASE_URL . $path, false, $context);
        $responseHeaders = $http_response_header ?? [];
        $status = 0;
        foreach ($responseHeaders as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $match)) {
                $status = (int)$match[1];
                break;
            }
        }
        foreach ($responseHeaders as $header) {
            if (stripos($header, 'Set-Cookie: PHPSESSID=') === 0 && preg_match('/PHPSESSID=([^;]+)/', $header, $match)) {
                $this->cookie = 'PHPSESSID=' . $match[1];
            }
        }
        foreach ($responseHeaders as $header) {
            if (stripos($header, 'Location:') === 0) {
                $location = trim(substr($header, 9));
                break;
            }
        }
        if ($method === 'GET' && is_string($body)
            && preg_match('/name="_csrf" value="([a-f0-9]{64})"/', $body, $match)) {
            $this->token = $match[1];
        }
        return ['status' => $status, 'headers' => $responseHeaders, 'body' => is_string($body) ? $body : '', 'location' => $location ?? ''];
    }
}

$passed = 0;
$failed = 0;
$failures = [];
function check(bool $condition, string $description): void
{
    global $passed, $failed, $failures;
    if ($condition) {
        $passed++;
        echo "PASS  $description\n";
    } else {
        $failed++;
        $failures[] = $description;
        echo "FAIL  $description\n";
    }
}

function expect_status(array $response, int $status, string $description): void
{
    $detail = $response['status'] === $status ? '' : '; destino=' . ($response['location'] ?: 'ninguno');
    check($response['status'] === $status, $description . ' (HTTP ' . $response['status'] . ', esperado ' . $status . $detail . ')');
}

function expect_flash(BrowserSession $browser, array $response, string $message, string $description): array
{
    $page = $browser->get($response['location'] ?: '/?r=inicio');
    check(str_contains($page['body'], $message), $description);
    return $page;
}

function login_as(BrowserSession $browser, string $email, string $password): array
{
    $browser->get('/?r=login');
    return $browser->post(['action' => 'login', 'email' => $email, 'password' => $password]);
}

function wait_for_http_success(string $path, int $timeoutMilliseconds, string $phase): array
{
    global $serverLog;

    $deadline = hrtime(true) + ($timeoutMilliseconds * 1_000_000);
    $attempts = 0;
    $lastStatus = 0;
    do {
        $attempts++;
        $response = (new BrowserSession())->get($path, 1);
        $lastStatus = $response['status'];
        if ($lastStatus >= 200 && $lastStatus < 300) {
            return $response;
        }
        if (hrtime(true) >= $deadline) {
            break;
        }
        usleep(50000);
    } while (hrtime(true) < $deadline);

    throw new RuntimeException(sprintf(
        '%s no alcanzó una respuesta HTTP 2xx en %d ms tras %d intentos (último estado %d). Log: %s',
        $phase,
        $timeoutMilliseconds,
        $attempts,
        $lastStatus,
        $serverLog
    ));
}

function database(string $path): PDO
{
    $pdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

function opportunity_fields(string $title, string $organization, string $closesOn, array $extra = []): array
{
    return array_merge([
        'title' => $title,
        'organization' => $organization,
        'category' => 'Tecnología',
        'opportunity_type' => 'proyecto',
        'technologies' => 'PHP, SQL',
        'location' => 'Guanajuato, Gto.',
        'modality' => 'hibrido',
        'description' => 'Participa en un proyecto de aprendizaje acompañado por profesionales del equipo.',
        'requirements' => 'Interés en aprender y disponibilidad de medio tiempo.',
        'closes_on' => $closesOn,
    ], $extra);
}

function post_simultaneously(array $requests): array
{
    $processes = [];
    foreach ($requests as [$cookie, $token, $opportunityId, $label]) {
        $fields = http_build_query([
            '_csrf' => $token,
            'action' => 'apply',
            'opportunity_id' => $opportunityId,
            'cover_letter' => $label,
        ]);
        $requestScript = '$context = stream_context_create(["http" => ["method" => "POST", "header" => "Content-Type: application/x-www-form-urlencoded\\r\\nCookie: " . $argv[2], "content" => $argv[3], "ignore_errors" => true, "timeout" => 8, "follow_location" => 0, "max_redirects" => 0]]); $body = @file_get_contents($argv[1], false, $context); if (!is_string($body)) { exit(2); } echo implode("\\n", $http_response_header ?? []) . "\\n" . $body;';
        $command = [PHP_BIN, '-r', $requestScript, BASE_URL . '/', $cookie, $fields];
        $pipes = [];
        $processes[] = [proc_open($command, [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes), $pipes];
    }
    $outputs = [];
    foreach ($processes as [$process, $pipes]) {
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($process);
        $outputs[] = ['stdout' => $stdout, 'stderr' => $stderr, 'exit' => $exit];
    }
    return $outputs;
}

$dbPath = sys_get_temp_dir() . '/jobstart-integration-' . bin2hex(random_bytes(5)) . '.sqlite';
$serverLog = sys_get_temp_dir() . '/jobstart-server-' . bin2hex(random_bytes(5)) . '.log';
$server = null;
$serverPipes = [];
try {
    if (!is_executable(PHP_BIN)) {
        throw new RuntimeException('No se encontró PHP en ' . PHP_BIN . '.');
    }
    $root = dirname(__DIR__);
    $command = ['/usr/bin/env', 'JOBSTART_DB=' . $dbPath, 'PHP_CLI_SERVER_WORKERS=4', PHP_BIN, '-S', '127.0.0.1:' . $serverPort, '-t', $root . '/public', $root . '/public/router.php'];
    $server = proc_open($command, [0 => ['file', '/dev/null', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $serverPipes, $root);
    if (!is_resource($server)) {
        throw new RuntimeException('No se pudo iniciar el servidor de pruebas.');
    }
    $initialReady = wait_for_http_success('/?r=inicio', 10000, 'Servidor inicial');
    expect_status($initialReady, 200, 'El servidor inicial responde HTTP 200 tras la comprobación de disponibilidad');

    $anonymous = new BrowserSession();
    $home = $anonymous->get('/');
    expect_status($home, 200, 'Inicio público carga desde una base vacía');
    check(str_contains($home['body'], 'Tu carrera empieza aquí') && str_contains($home['body'], 'Práctica de desarrollo web'), 'La base de demostración contiene publicaciones ficticias visibles');
    check(str_contains($home['body'], 'Cierres en los próximos 7 días') && preg_match('/data-stat="closing-soon">1</', $home['body']) === 1, 'El indicador de próximos cierres refleja la regla de siete días');
    $pdo = database($dbPath);
    check($pdo->query('SELECT closes_on FROM opportunities WHERE id = 4')->fetchColumn() === date('Y-m-d', strtotime('+6 days')), 'La semilla usa el día de Ciudad de México aunque el host inicie en UTC');
    check((int)$pdo->query('PRAGMA user_version')->fetchColumn() === 2, 'La instalación limpia aplica el esquema versión 2');
    check((int)$pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('student', 'publisher', 'admin')")->fetchColumn() === 6, 'La semilla crea seis cuentas ficticias con roles válidos');
    check($pdo->query('PRAGMA integrity_check')->fetchColumn() === 'ok', 'La base recién creada supera integrity_check');
    $opportunityColumns = array_column($pdo->query('PRAGMA table_info(opportunities)')->fetchAll(), 'name');
    check(in_array('opportunity_type', $opportunityColumns, true) && in_array('technologies', $opportunityColumns, true) && !in_array('salary_range', $opportunityColumns, true), 'El esquema incluye filtros y no almacena compensación');
    putenv('JOBSTART_DB=' . $dbPath);
    require_once $root . '/app/database.php';
    $rollbackTitle = 'Fila que debe revertirse';
    try {
        transaction(function (PDO $connection) use ($rollbackTitle): void {
            $connection->prepare('INSERT INTO portfolio_projects (user_id, title, summary) VALUES (1, ?, ?)')->execute([$rollbackTitle, 'Registro temporal para comprobar rollback.']);
            throw new RuntimeException('rollback-probe');
        });
        check(false, 'La excepción de prueba no interrumpe la transacción');
    } catch (RuntimeException $error) {
        check($error->getMessage() === 'rollback-probe', 'La transacción vuelve a propagar la excepción original');
    }
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects WHERE title = ' . $pdo->quote($rollbackTitle))->fetchColumn() === 0, 'Rollback elimina el cambio parcial');
    $legacyPath = sys_get_temp_dir() . '/jobstart-legacy-' . bin2hex(random_bytes(4)) . '.sqlite';
    $legacy = database($legacyPath);
    $legacy->exec("CREATE TABLE opportunities (id INTEGER PRIMARY KEY, title TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'open', closes_on TEXT NOT NULL, category TEXT NOT NULL, salary_range TEXT NOT NULL DEFAULT ''); INSERT INTO opportunities (title, closes_on, category) VALUES ('Practicante de desarrollo PHP', '2099-01-01', 'Tecnología'); PRAGMA user_version = 1");
    create_schema($legacy);
    $legacyColumns = array_column($legacy->query('PRAGMA table_info(opportunities)')->fetchAll(), 'name');
    check((int)$legacy->query('PRAGMA user_version')->fetchColumn() === 2 && in_array('technologies', $legacyColumns, true) && !in_array('salary_range', $legacyColumns, true), 'La migración 1 a 2 agrega filtros y quita compensación');
    check($legacy->query('SELECT opportunity_type FROM opportunities WHERE id = 1')->fetchColumn() === 'practica' && $legacy->query('SELECT technologies FROM opportunities WHERE id = 1')->fetchColumn() === 'PHP, SQL, SQLite', 'La migración conserva y enriquece la oportunidad ficticia conocida');
    unset($legacy);
    @unlink($legacyPath);
    putenv('JOBSTART_DB');
    $homeHeaders = implode("\n", $home['headers']);
    check(str_contains(strtolower($homeHeaders), 'httponly') && str_contains(strtolower($homeHeaders), 'samesite=lax'), 'La cookie de sesión incluye HttpOnly y SameSite');

    expect_status($anonymous->get('/?r=login'), 200, 'Formulario de inicio de sesión carga');
    expect_status($anonymous->get('/?r=registro'), 200, 'Formulario de registro carga');
    $detail = $anonymous->get('/?r=detalle&id=1');
    expect_status($detail, 200, 'Detalle de oportunidad abierta carga');
    check(str_contains($detail['body'], 'Requisitos y experiencia'), 'Detalle presenta descripción y requisitos');
    expect_status($anonymous->get('/?r=detalle&id=7'), 404, 'Detalle de oportunidad cerrada no es público');

    $badCsrf = new BrowserSession();
    expect_status($badCsrf->post(['action' => 'login', 'email' => 'ana@jobstart.local', 'password' => 'Estudiante2026!'], false), 419, 'POST sin token CSRF se rechaza');

    $inject = $anonymous->get('/?r=inicio&q=' . rawurlencode("' OR 1=1 --"));
    expect_status($inject, 200, 'Búsqueda con cadena de SQL injection responde sin error');
    check(!str_contains($inject['body'], 'Práctica de desarrollo web'), 'La búsqueda maliciosa se trata como texto y no amplía resultados');
    $filter = $anonymous->get('/?r=inicio&modality=remoto');
    expect_status($filter, 200, 'Filtro de modalidad carga');
    check(str_contains($filter['body'], 'Proyecto de investigación de datos') && !str_contains($filter['body'], 'Proyecto de diseño de producto'), 'Filtro remoto limita los resultados');
    $technologyFilter = $anonymous->get('/?r=inicio&technology=SQLite');
    check(str_contains($technologyFilter['body'], 'Práctica de desarrollo web') && !str_contains($technologyFilter['body'], 'Proyecto de investigación de datos'), 'Filtro de tecnología encuentra etiquetas completas');
    $typeFilter = $anonymous->get('/?r=inicio&type=servicio_social');
    check(str_contains($typeFilter['body'], 'Servicio social en comunicación digital') && !str_contains($typeFilter['body'], 'Práctica de desarrollo web'), 'Filtro de tipo limita las oportunidades');
    $closingFilter = $anonymous->get('/?r=inicio&closes_before=' . rawurlencode(date('Y-m-d', strtotime('+15 days'))));
    check(str_contains($closingFilter['body'], 'Servicio social en comunicación digital') && !str_contains($closingFilter['body'], 'Práctica de desarrollo web'), 'Filtro de fecha límite muestra cierres hasta la fecha elegida');
    $badClosingFilter = $anonymous->get('/?r=inicio&closes_before=2026-02-30');
    check(str_contains($badClosingFilter['body'], 'El filtro de fecha debe ser una fecha válida.') && !str_contains($badClosingFilter['body'], 'Práctica de desarrollo web'), 'Fecha de filtro imposible muestra validación y no resultados');
    $longSearch = $anonymous->get('/?r=inicio&q=' . rawurlencode(str_repeat('x', 81)));
    expect_status($longSearch, 200, 'Búsqueda mayor al límite conserva respuesta de catálogo');
    check(str_contains($longSearch['body'], 'El filtro «búsqueda» no puede superar 80 caracteres.') && !str_contains($longSearch['body'], 'Práctica de desarrollo web'), 'Búsqueda de 81 caracteres se rechaza explícitamente y no se trunca');
    $longTechnology = $anonymous->get('/?r=inicio&technology=' . rawurlencode(str_repeat('t', 51)));
    check(str_contains($longTechnology['body'], 'El filtro «tecnología» no puede superar 50 caracteres.'), 'Filtro de tecnología de 51 caracteres se rechaza con mensaje');

    $student = new BrowserSession();
    $oldSession = '';
    $studentLoginPage = $student->get('/?r=login');
    foreach ($studentLoginPage['headers'] as $header) {
        if (preg_match('/PHPSESSID=([^;]+)/', $header, $match)) $oldSession = $match[1];
    }
    $badLogin = $student->post(['action' => 'login', 'email' => 'ana@jobstart.local', 'password' => 'incorrecta']);
    expect_status($badLogin, 303, 'Contraseña incorrecta redirige sin iniciar sesión');
    $badLoginPage = expect_flash($student, $badLogin, 'El correo o la contraseña no son correctos.', 'El error de acceso informa el motivo esperado');
    expect_status($badLoginPage, 200, 'La página de error de acceso carga');
    check(str_contains($student->get('/?r=login')['body'], 'Iniciar sesión'), 'Formulario de sesión vuelve a estar disponible');
    $studentLogin = login_as($student, 'ana@jobstart.local', 'Estudiante2026!');
    expect_status($studentLogin, 303, 'Estudiante inicia sesión');
    check($student->cookieHeader() !== '' && !str_contains($student->cookieHeader(), $oldSession), 'El ID de sesión cambia al autenticarse');
    expect_status($student->get('/?r=perfil'), 200, 'Estudiante accede a su perfil');
    expect_status($student->get('/?r=proyectos'), 200, 'Estudiante accede a su portafolio');
    expect_status($student->get('/?r=mis-postulaciones'), 200, 'Estudiante accede a sus postulaciones');
    expect_status($student->get('/?r=publicador'), 403, 'Estudiante no entra al panel de empresa');
    expect_status($student->get('/?r=admin'), 403, 'Estudiante no entra a administración');
    expect_status($student->get('/?r=organizacion'), 403, 'Estudiante no edita el perfil de organización');

    $profileBeforeOversize = $pdo->query('SELECT u.name, p.bio FROM users u JOIN student_profiles p ON p.user_id = u.id WHERE u.id = 1')->fetch();
    $longBio = $student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => str_repeat('b', 1201), 'skills' => 'PHP, SQL', 'linkedin' => '', 'portfolio' => '', 'github' => '']);
    expect_status($longBio, 303, 'Biografía mayor al límite se rechaza en el servidor');
    expect_flash($student, $longBio, 'El campo «biografía» no puede superar 1200 caracteres.', 'Biografía excesiva explica el límite exacto');
    $profileAfterOversize = $pdo->query('SELECT u.name, p.bio FROM users u JOIN student_profiles p ON p.user_id = u.id WHERE u.id = 1')->fetch();
    check($profileAfterOversize === $profileBeforeOversize, 'Biografía excesiva no modifica nombre ni perfil guardado');
    $skillsBeforeOversize = (int)$pdo->query('SELECT COUNT(*) FROM student_skills WHERE user_id = 1')->fetchColumn();
    $longSkills = $student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => 'Texto que no debe guardarse.', 'skills' => str_repeat('s', 1001), 'linkedin' => '', 'portfolio' => '', 'github' => '']);
    expect_status($longSkills, 303, 'Lista de habilidades mayor al límite se rechaza');
    expect_flash($student, $longSkills, 'El campo «habilidades» no puede superar 1000 caracteres.', 'Habilidades excesivas muestran el límite requerido');
    check($pdo->query('SELECT bio FROM student_profiles WHERE user_id = 1')->fetchColumn() === $profileBeforeOversize['bio'] && (int)$pdo->query('SELECT COUNT(*) FROM student_skills WHERE user_id = 1')->fetchColumn() === $skillsBeforeOversize, 'Habilidades excesivas no guardan parcialmente el perfil');
    $longProfileUrl = $student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => 'Texto que no debe guardarse.', 'skills' => 'PHP', 'linkedin' => 'https://example.test/' . str_repeat('l', 281), 'portfolio' => '', 'github' => '']);
    expect_status($longProfileUrl, 303, 'Enlace profesional mayor al límite se rechaza');
    expect_flash($student, $longProfileUrl, 'El campo «enlace de LinkedIn» no puede superar 300 caracteres.', 'Enlace profesional excesivo muestra el límite requerido');
    check($pdo->query('SELECT bio FROM student_profiles WHERE user_id = 1')->fetchColumn() === $profileBeforeOversize['bio'], 'Enlace profesional excesivo no guarda parcialmente el perfil');

    $xssBio = "<script>window.bad=1</script>";
    $student->get('/?r=perfil');
    $badLink = $student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => 'Texto seguro', 'skills' => 'PHP', 'linkedin' => 'javascript:alert(1)', 'portfolio' => '', 'github' => '']);
    expect_status($badLink, 303, 'Enlace javascript se rechaza en el servidor');
    expect_flash($student, $badLink, 'Los enlaces deben ser direcciones web que comiencen con http:// o https://.', 'Enlace inválido muestra la validación específica');
    check($pdo->query("SELECT bio FROM student_profiles WHERE user_id = 1")->fetchColumn() === 'Estudiante con interés en aprender y aportar en proyectos reales.', 'Enlace inválido no guarda parcialmente otros cambios del perfil');
    check(!str_contains($student->get('/?r=perfil')['body'], 'javascript:alert'), 'El enlace con esquema peligroso no se conserva');
    $student->get('/?r=perfil');
    expect_status($student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => $xssBio, 'skills' => 'PHP, SQL, Accesibilidad', 'linkedin' => 'https://www.linkedin.com/in/ana', 'portfolio' => 'https://ana.example', 'github' => 'https://github.com/ana']), 303, 'Perfil guarda datos profesionales válidos');
    $profile = $student->get('/?r=perfil');
    check(str_contains($profile['body'], '&lt;script&gt;window.bad=1&lt;/script&gt;') && !str_contains($profile['body'], '<script>window.bad=1'), 'Biografía se escapa frente a XSS almacenado');
    check(str_contains($profile['body'], 'Accesibilidad') && str_contains($profile['body'], 'linkedin.com/in/ana'), 'Habilidades y enlaces se guardan y presentan');
    check($pdo->query('SELECT name FROM users WHERE id = 1')->fetchColumn() === 'Ana Lucía Ramírez' && $pdo->query('SELECT bio FROM student_profiles WHERE user_id = 1')->fetchColumn() === $xssBio && $pdo->query("SELECT COUNT(*) FROM student_skills WHERE user_id = 1 AND name = 'Accesibilidad'")->fetchColumn() == 1, 'Perfil, habilidades y enlaces quedan guardados en sus tablas');

    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'title' => '<img src=x onerror=alert(1)>', 'summary' => 'Proyecto de prueba para validar el escape de contenido HTML.']), 303, 'Proyecto se crea');
    $projectsPage = $student->get('/?r=proyectos');
    check(str_contains($projectsPage['body'], '&lt;img src=x onerror=alert(1)&gt;') && !str_contains($projectsPage['body'], '<img src=x onerror=alert(1)>'), 'Título de proyecto se escapa frente a XSS');
    $pdo = database($dbPath);
    $ownedProject = (int)$pdo->query("SELECT id FROM portfolio_projects WHERE user_id = (SELECT id FROM users WHERE email = 'ana@jobstart.local') ORDER BY id DESC LIMIT 1")->fetchColumn();
    $foreignProject = (int)$pdo->query("SELECT id FROM portfolio_projects WHERE user_id = (SELECT id FROM users WHERE email = 'sofia@jobstart.local') LIMIT 1")->fetchColumn();
    $projectCountBeforeOversize = (int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn();
    $longProjectTitle = $student->post(['action' => 'save_project', 'title' => str_repeat('P', 101), 'summary' => 'Proyecto para rechazar un título mayor que el máximo permitido.']);
    expect_status($longProjectTitle, 303, 'Título de proyecto mayor al límite se rechaza');
    expect_flash($student, $longProjectTitle, 'El campo «título» no puede superar 100 caracteres.', 'Título excesivo muestra el límite requerido');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn() === $projectCountBeforeOversize, 'Título excesivo no crea ni modifica proyectos');
    $longProjectSummary = $student->post(['action' => 'save_project', 'title' => 'Resumen extenso', 'summary' => str_repeat('R', 701)]);
    expect_status($longProjectSummary, 303, 'Resumen de proyecto mayor al límite se rechaza');
    expect_flash($student, $longProjectSummary, 'El campo «resumen del proyecto» no puede superar 700 caracteres.', 'Resumen excesivo muestra el límite requerido');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn() === $projectCountBeforeOversize, 'Resumen excesivo no crea proyecto');
    $longProjectUrl = $student->post(['action' => 'save_project', 'title' => 'Enlace excesivo', 'summary' => 'Proyecto para verificar el límite del enlace externo.', 'url' => 'https://example.test/' . str_repeat('u', 290)]);
    expect_status($longProjectUrl, 303, 'Enlace de proyecto mayor a 300 caracteres se rechaza');
    expect_flash($student, $longProjectUrl, 'El campo «enlace del proyecto» no puede superar 300 caracteres.', 'Enlace excesivo muestra el límite requerido');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn() === $projectCountBeforeOversize, 'Enlace excesivo no crea proyecto');
    $unsafeProjectUrl = $student->post(['action' => 'save_project', 'title' => 'Enlace no seguro', 'summary' => 'Proyecto para comprobar el rechazo de esquemas ejecutables.', 'url' => 'javascript://x/%0aalert(1)']);
    expect_status($unsafeProjectUrl, 303, 'Esquema javascript con salto codificado se rechaza en portafolio');
    expect_flash($student, $unsafeProjectUrl, 'Agrega una dirección web válida para el proyecto.', 'Enlace javascript con salto codificado informa el rechazo');
    check((int)$pdo->query("SELECT COUNT(*) FROM portfolio_projects WHERE title = 'Enlace no seguro'")->fetchColumn() === 0, 'Enlace javascript con salto codificado no crea proyecto');
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'project_id' => $ownedProject, 'title' => 'Proyecto actualizado', 'summary' => 'Resumen actualizado que describe la aportación realizada.', 'url' => 'https://ana.example/proyecto']), 303, 'Proyecto propio se edita');
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'project_id' => $foreignProject, 'title' => 'Cambio ajeno', 'summary' => 'Este intento no debe cambiar un proyecto de otra cuenta.']), 303, 'La modificación de proyecto ajeno se rechaza sin revelar su contenido');
    check($pdo->query('SELECT title FROM portfolio_projects WHERE id = ' . $foreignProject)->fetchColumn() === 'Guía de accesibilidad', 'Proyecto ajeno permanece intacto');
    $foreignProjectBeforeDelete = $pdo->query('SELECT user_id, title, summary, url FROM portfolio_projects WHERE id = ' . $foreignProject)->fetch();
    $deleteForeignProject = $student->post(['action' => 'delete_project', 'project_id' => $foreignProject]);
    expect_status($deleteForeignProject, 303, 'Estudiante no elimina un proyecto ajeno');
    expect_flash($student, $deleteForeignProject, 'El proyecto no existe o no te pertenece.', 'El borrado de proyecto ajeno muestra la restricción de propiedad');
    $foreignProjectAfterDelete = $pdo->query('SELECT user_id, title, summary, url FROM portfolio_projects WHERE id = ' . $foreignProject)->fetch();
    check($foreignProjectAfterDelete === $foreignProjectBeforeDelete, 'Proyecto ajeno y su propietario permanecen sin cambios después del borrado denegado');
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'delete_project', 'project_id' => $ownedProject]), 303, 'Proyecto propio se elimina');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects WHERE id = ' . $ownedProject)->fetchColumn() === 0, 'El borrado de proyecto se refleja en SQLite');
    $student->get('/?r=proyectos');
    $student->post(['action' => 'save_project', 'title' => 'Mapa de experiencia', 'summary' => 'Análisis de flujos para simplificar el acceso a servicios universitarios.', 'url' => 'https://ana.example/mapa']);

    $applicationsBefore = (int)$pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    $student->get('/?r=detalle&id=1');
    $duplicate = $student->post(['action' => 'apply', 'opportunity_id' => 1, 'cover_letter' => 'Envío duplicado.']);
    expect_status($duplicate, 303, 'Postulación duplicada se rechaza con mensaje y redirección');
    expect_flash($student, $duplicate, 'Ya enviaste una postulación a esta oportunidad.', 'Postulación duplicada muestra el motivo esperado');
    check((int)$pdo->query("SELECT COUNT(*) FROM applications WHERE student_id = (SELECT id FROM users WHERE email = 'ana@jobstart.local') AND opportunity_id = 1")->fetchColumn() === 1, 'La restricción UNIQUE conserva una sola postulación');

    $publisher = new BrowserSession();
    expect_status(login_as($publisher, 'mariana@jobstart.local', 'Empresa2026!'), 303, 'Empresa inicia sesión');
    expect_status($publisher->get('/?r=publicador'), 200, 'Empresa abre su panel');
    expect_status($publisher->get('/?r=oportunidad-form'), 200, 'Formulario de nueva oportunidad precarga la organización');
    check(str_contains($publisher->get('/?r=oportunidad-form')['body'], 'value="Nube Norte"'), 'La empresa se precarga en el formulario de publicación');
    expect_status($publisher->get('/?r=organizacion'), 200, 'Publicador abre su perfil de organización');
    $organizationBeforeOversize = $pdo->query('SELECT organization, website FROM publisher_profiles WHERE user_id = 4')->fetch();
    $longOrganization = $publisher->post(['action' => 'save_publisher_profile', 'organization' => str_repeat('O', 121), 'website' => 'https://nubenorte.example']);
    expect_status($longOrganization, 303, 'Nombre de organización mayor al límite se rechaza');
    expect_flash($publisher, $longOrganization, 'El campo «organización» no puede superar 120 caracteres.', 'Organización excesiva muestra el límite requerido');
    check($pdo->query('SELECT organization, website FROM publisher_profiles WHERE user_id = 4')->fetch() === $organizationBeforeOversize, 'Organización excesiva no modifica nombre ni sitio persistidos');
    $longWebsite = $publisher->post(['action' => 'save_publisher_profile', 'organization' => 'Nube Norte', 'website' => 'https://example.test/' . str_repeat('w', 281)]);
    expect_status($longWebsite, 303, 'Sitio de organización mayor a 300 caracteres se rechaza');
    expect_flash($publisher, $longWebsite, 'El campo «sitio web de la organización» no puede superar 300 caracteres.', 'Sitio excesivo muestra el límite requerido');
    check($pdo->query('SELECT organization, website FROM publisher_profiles WHERE user_id = 4')->fetch() === $organizationBeforeOversize, 'Sitio excesivo no modifica el perfil guardado');
    $badOrg = $publisher->post(['action' => 'save_publisher_profile', 'organization' => 'Nube Norte', 'website' => 'javascript:alert(1)']);
    expect_status($badOrg, 303, 'Sitio web inseguro de la organización se rechaza');
    expect_flash($publisher, $badOrg, 'El sitio de la organización debe ser una dirección web válida.', 'El perfil de organización informa la validación del sitio web');
    check($pdo->query('SELECT website FROM publisher_profiles WHERE user_id = 4')->fetchColumn() === 'https://nubenorte.example', 'Sitio web inválido no modifica el perfil guardado');
    $badEncodedOrgUrl = $publisher->post(['action' => 'save_publisher_profile', 'organization' => 'Nube Norte', 'website' => 'javascript://x/%0aalert(1)']);
    expect_status($badEncodedOrgUrl, 303, 'Esquema javascript con salto codificado se rechaza para la organización');
    expect_flash($publisher, $badEncodedOrgUrl, 'El sitio de la organización debe ser una dirección web válida.', 'URL javascript codificada muestra el error de seguridad');
    check($pdo->query('SELECT website FROM publisher_profiles WHERE user_id = 4')->fetchColumn() === 'https://nubenorte.example', 'URL javascript codificada no cambia el sitio de la organización');
    $goodOrg = $publisher->post(['action' => 'save_publisher_profile', 'organization' => 'Nube Norte', 'website' => 'https://nubenorte.example/equipo']);
    expect_status($goodOrg, 303, 'Publicador actualiza su perfil de organización');
    check($pdo->query('SELECT website FROM publisher_profiles WHERE user_id = 4')->fetchColumn() === 'https://nubenorte.example/equipo', 'El perfil de organización guarda el sitio válido');
    $publisher->post(['action' => 'save_publisher_profile', 'organization' => 'Nube Norte', 'website' => 'https://nubenorte.example']);
    expect_status($publisher->get('/?r=admin'), 403, 'Empresa no entra a administración');
    $newOpportunityTitle = 'Práctica de producto digital';
    $oversizedDescription = $publisher->post(['action' => 'save_opportunity'] + opportunity_fields('Descripción excesiva', 'Nube Norte', date('Y-m-d', strtotime('+20 days')), ['description' => str_repeat('d', 5001)]));
    expect_status($oversizedDescription, 303, 'Descripción de oportunidad mayor al límite se rechaza');
    expect_flash($publisher, $oversizedDescription, 'El campo «descripción de oportunidad» no puede superar 5000 caracteres.', 'Descripción excesiva muestra el límite requerido');
    check((int)$pdo->query("SELECT COUNT(*) FROM opportunities WHERE title = 'Descripción excesiva'")->fetchColumn() === 0, 'Descripción excesiva no crea publicación');
    $oversizedTechnologies = $publisher->post(['action' => 'save_opportunity'] + opportunity_fields('Tecnologías excesivas', 'Nube Norte', date('Y-m-d', strtotime('+20 days')), ['technologies' => str_repeat('x', 501)]));
    expect_status($oversizedTechnologies, 303, 'Lista de tecnologías mayor al límite se rechaza');
    expect_flash($publisher, $oversizedTechnologies, 'El campo «tecnologías y habilidades» no puede superar 500 caracteres.', 'Tecnologías excesivas muestran el límite requerido');
    check((int)$pdo->query("SELECT COUNT(*) FROM opportunities WHERE title = 'Tecnologías excesivas'")->fetchColumn() === 0, 'Tecnologías excesivas no crean publicación');
    $invalidOpportunity = $publisher->post(['action' => 'save_opportunity'] + opportunity_fields('Fecha fuera de formato', 'Nube Norte', '2026-02-30'));
    expect_status($invalidOpportunity, 303, 'Fecha imposible de publicación se rechaza');
    expect_flash($publisher, $invalidOpportunity, 'La fecha límite debe ser hoy o una fecha futura válida.', 'La fecha inválida muestra el mensaje de regla esperado');
    check((int)$pdo->query("SELECT COUNT(*) FROM opportunities WHERE title = 'Fecha fuera de formato'")->fetchColumn() === 0, 'La fecha inválida no crea oportunidad');
    $publisher->get('/?r=oportunidad-form');
    expect_status($publisher->post(['action' => 'save_opportunity'] + opportunity_fields($newOpportunityTitle, 'Nube Norte', date('Y-m-d', strtotime('+25 days')))), 303, 'Empresa publica una oportunidad');
    $newOpportunity = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Práctica de producto digital'")->fetchColumn();
    check($newOpportunity > 0, 'Publicación de empresa se persiste');
    check($pdo->query('SELECT opportunity_type FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'proyecto' && $pdo->query('SELECT technologies FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'PHP, SQL', 'Tipo y tecnologías de oportunidad se persisten');
    $publisher->get('/?r=oportunidad-form&id=' . $newOpportunity);
    expect_status($publisher->post(['action' => 'save_opportunity', 'opportunity_id' => $newOpportunity] + opportunity_fields('Práctica de producto digital editada', 'Nube Norte', date('Y-m-d', strtotime('+27 days')), ['opportunity_type' => 'practica', 'technologies' => 'PHP, SQLite'])), 303, 'Empresa edita su oportunidad');
    check($pdo->query('SELECT title FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'Práctica de producto digital editada', 'Edición propia queda en SQLite');
    check($pdo->query('SELECT opportunity_type FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'practica' && $pdo->query('SELECT technologies FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'PHP, SQLite', 'Edición actualiza tipo y tecnologías reales');

    $student->get('/?r=detalle&id=' . $newOpportunity);
    $oversizedLetter = $student->post(['action' => 'apply', 'opportunity_id' => $newOpportunity, 'cover_letter' => str_repeat('c', 1501)]);
    expect_status($oversizedLetter, 303, 'Carta de interés mayor al límite se rechaza');
    expect_flash($student, $oversizedLetter, 'El campo «carta de interés» no puede superar 1500 caracteres.', 'Carta excesiva muestra el límite requerido');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE opportunity_id = ' . $newOpportunity)->fetchColumn() === 0, 'Carta excesiva no crea postulación');
    expect_status($student->post(['action' => 'apply', 'opportunity_id' => $newOpportunity, 'cover_letter' => 'Me interesa colaborar en el producto y aportar con investigación de usuarios.']), 303, 'Estudiante envía postulación a una oportunidad propia de la empresa');
    expect_status($student->get('/?r=mis-postulaciones'), 200, 'Estado nuevo aparece en seguimiento');
    check(str_contains($student->get('/?r=mis-postulaciones')['body'], 'Práctica de producto digital editada'), 'Seguimiento muestra título y estado de la oportunidad');
    $newApplicationId = (int)$pdo->query('SELECT id FROM applications WHERE opportunity_id = ' . $newOpportunity)->fetchColumn();
    $pdo->prepare('UPDATE applications SET created_at = ? WHERE id = ?')->execute(['2026-11-26 03:05:00', $newApplicationId]);
    $received = $publisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity);
    expect_status($received, 200, 'Empresa ve candidaturas de su oportunidad');
    check(str_contains($received['body'], 'Ana Lucía Ramírez'), 'Empresa puede identificar a la persona postulante');
    check(str_contains($received['body'], 'Enviada 25/11/2026'), 'La fecha UTC se muestra en el día local de Ciudad de México');
    expect_status($publisher->get('/?r=postulante&id=' . $newApplicationId), 200, 'Empresa abre perfil y portafolio del postulante');
    check(str_contains($publisher->get('/?r=postulante&id=' . $newApplicationId)['body'], 'Mapa de experiencia'), 'Inspección muestra proyectos profesionales');
    $publisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity);
    expect_status($publisher->post(['action' => 'application_status', 'application_id' => $newApplicationId, 'opportunity_id' => $newOpportunity, 'status' => 'accepted']), 303, 'Empresa acepta una postulación pendiente');
    expect_status($publisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity), 200, 'Estado aceptado aparece en candidaturas');
    $publisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity);
    expect_status($publisher->post(['action' => 'application_status', 'application_id' => $newApplicationId, 'opportunity_id' => $newOpportunity, 'status' => 'rejected']), 303, 'Transición posterior desde aceptada se rechaza');
    check($pdo->query('SELECT status FROM applications WHERE id = ' . $newApplicationId)->fetchColumn() === 'accepted', 'Estado terminal aceptada no cambia');

    $otherPublisher = new BrowserSession();
    expect_status(login_as($otherPublisher, 'diego@jobstart.local', 'Empresa2026!'), 303, 'Segunda empresa inicia sesión');
    expect_status($otherPublisher->get('/?r=publicador'), 200, 'Segunda empresa accede a su panel');
    expect_status($otherPublisher->get('/?r=admin'), 403, 'Segunda empresa no entra a administración');
    expect_status($otherPublisher->get('/?r=oportunidad-form&id=' . $newOpportunity), 404, 'Empresa no puede abrir el editor de otra empresa');
    $otherPublisher->get('/?r=oportunidad-form&id=1');
    expect_status($otherPublisher->post(['action' => 'save_opportunity', 'opportunity_id' => 1] + opportunity_fields('Intento de edición cruzada', 'Nube Norte', date('Y-m-d', strtotime('+20 days')))), 303, 'POST de edición de vacante ajena se rechaza');
    check($pdo->query('SELECT title FROM opportunities WHERE id = 1')->fetchColumn() === 'Práctica de desarrollo web', 'Oportunidad de otra empresa permanece intacta');
    $otherPublisher->post(['action' => 'opportunity_state', 'opportunity_id' => $newOpportunity, 'state_action' => 'delete']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'open', 'Empresa no puede cerrar o eliminar una vacante ajena');
    expect_status($otherPublisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity), 303, 'Empresa no recibe datos de candidaturas ajenas');

    $closedPost = $student->post(['action' => 'apply', 'opportunity_id' => 7, 'cover_letter' => 'Intento sobre oportunidad cerrada.']);
    expect_status($closedPost, 303, 'Solicitud a oportunidad cerrada se rechaza en el servidor');
    expect_flash($student, $closedPost, 'Esta oportunidad ya no recibe postulaciones.', 'Oportunidad cerrada informa por qué no acepta interés');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE student_id = (SELECT id FROM users WHERE email = \'ana@jobstart.local\') AND opportunity_id = 7')->fetchColumn() === 0, 'No se crea solicitud para vacante cerrada');
    $expiredDate = date('Y-m-d', strtotime('-1 day'));
    $pdo->prepare("INSERT INTO opportunities (owner_id, title, organization, category, location, modality, description, closes_on) VALUES (4, 'Muestra vencida', 'Nube Norte', 'Tecnología', 'León, Gto.', 'remoto', 'Oportunidad vencida para verificar fecha límite en el servidor.', ?)")->execute([$expiredDate]);
    $expiredId = (int)$pdo->lastInsertId();
    expect_status($student->get('/?r=detalle&id=' . $expiredId), 404, 'Oportunidad vencida desaparece del catálogo');
    $expiredPost = $student->post(['action' => 'apply', 'opportunity_id' => $expiredId, 'cover_letter' => 'Intento fuera de fecha.']);
    expect_status($expiredPost, 303, 'Postulación directa a oportunidad vencida se rechaza');
    expect_flash($student, $expiredPost, 'Esta oportunidad ya no recibe postulaciones.', 'Oportunidad vencida informa el rechazo esperado');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE opportunity_id = ' . $expiredId)->fetchColumn() === 0, 'No se crea solicitud vencida');

    $publisher->get('/?r=postulaciones-recibidas&id=1');
    expect_status($publisher->post(['action' => 'application_status', 'application_id' => 1, 'opportunity_id' => 1, 'status' => 'accepted']), 303, 'Empresa acepta candidatura de oportunidad propia');
    $publisher->get('/?r=postulaciones-recibidas&id=1');
    $invalidStatus = $publisher->post(['action' => 'application_status', 'application_id' => 1, 'opportunity_id' => 1, 'status' => 'cancelled']);
    expect_status($invalidStatus, 303, 'Estado de aplicación inválido se rechaza');
    expect_flash($publisher, $invalidStatus, 'La acción solicitada no está permitida.', 'Estado inválido muestra el mensaje de regla de negocio');
    check($pdo->query('SELECT status FROM applications WHERE id = 1')->fetchColumn() === 'accepted', 'Estado inválido no modifica candidatura');
    check($pdo->query('SELECT status FROM applications WHERE id = 2')->fetchColumn() === 'accepted', 'Decisiones de candidaturas de otra organización no se ven afectadas');
    expect_status($student->get('/?r=postulante&id=1'), 403, 'Estudiante no inspecciona perfil de postulante');

    $publisher->get('/?r=oportunidad-form');
    $publisher->post(['action' => 'save_opportunity'] + opportunity_fields('Vacante para cerrar', 'Nube Norte', date('Y-m-d', strtotime('+14 days'))));
    $closeId = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Vacante para cerrar'")->fetchColumn();
    $publisher->post(['action' => 'opportunity_state', 'opportunity_id' => $closeId, 'state_action' => 'close']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $closeId)->fetchColumn() === 'closed', 'Empresa cierra una oportunidad propia');
    $closedFuture = $pdo->query('SELECT status, closes_on FROM opportunities WHERE id = ' . $closeId)->fetch();
    check($closedFuture['status'] === 'closed' && $closedFuture['closes_on'] > date('Y-m-d'), 'La regla se prueba en una oportunidad cerrada cuya fecha límite aún es futura');
    $closedFuturePost = $student->post(['action' => 'apply', 'opportunity_id' => $closeId, 'cover_letter' => 'Intento sobre oportunidad cerrada con fecha futura.']);
    expect_status($closedFuturePost, 303, 'Postulación a oportunidad cerrada y aún vigente se rechaza');
    expect_flash($student, $closedFuturePost, 'Esta oportunidad ya no recibe postulaciones.', 'Oportunidad cerrada con fecha futura muestra el mensaje esperado');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE opportunity_id = ' . $closeId)->fetchColumn() === 0 && $pdo->query('SELECT status FROM opportunities WHERE id = ' . $closeId)->fetchColumn() === 'closed', 'Rechazo por cierre conserva estado futuro y no crea postulación');
    $publisher->post(['action' => 'opportunity_state', 'opportunity_id' => $closeId, 'state_action' => 'close']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $closeId)->fetchColumn() === 'closed', 'Cerrar una vacante cerrada no cambia su estado');
    $publisher->post(['action' => 'opportunity_state', 'opportunity_id' => 3, 'state_action' => 'delete']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = 3')->fetchColumn() === 'deleted', 'Empresa elimina lógicamente una vacante propia');
    check($pdo->query('SELECT status FROM applications WHERE id = 3')->fetchColumn() === 'rejected', 'El borrado lógico conserva historial de postulaciones');

    $mateo = new BrowserSession();
    expect_status(login_as($mateo, 'mateo@jobstart.local', 'Estudiante2026!'), 303, 'Segundo estudiante inicia sesión');
    $mateo->get('/?r=detalle&id=4');
    expect_status($mateo->post(['action' => 'apply', 'opportunity_id' => 4, 'cover_letter' => 'Me interesa el trabajo con datos abiertos y proyectos comunitarios.']), 303, 'Estudiante envía postulación a una vacante de la segunda empresa');
    $mateoApplicationId = (int)$pdo->query("SELECT id FROM applications WHERE student_id = (SELECT id FROM users WHERE email = 'mateo@jobstart.local') AND opportunity_id = 4")->fetchColumn();

    $admin = new BrowserSession();
    expect_status(login_as($admin, 'admin@jobstart.local', 'Admin2026Seguro!'), 303, 'Administración inicia sesión');
    expect_status($admin->get('/?r=admin'), 200, 'Administración ve oportunidades y postulaciones globales');
    expect_status($admin->get('/?r=oportunidad-form'), 200, 'Administración abre formulario de creación global');
    $admin->get('/?r=oportunidad-form');
    expect_status($admin->post(['action' => 'save_opportunity'] + opportunity_fields('Analista junior de comunidad', 'Laboratorio Cívico', date('Y-m-d', strtotime('+23 days')), ['owner_id' => 5])), 303, 'Administración crea una oportunidad para empresa elegida');
    $adminCreated = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Analista junior de comunidad'")->fetchColumn();
    check((int)$pdo->query('SELECT owner_id FROM opportunities WHERE id = ' . $adminCreated)->fetchColumn() === 5, 'Oportunidad global queda asignada a la publicadora elegida');
    $admin->get('/?r=oportunidad-form&id=2');
    expect_status($admin->post(['action' => 'save_opportunity', 'opportunity_id' => 2] + opportunity_fields('Asistente de investigación editada', 'Laboratorio Cívico', date('Y-m-d', strtotime('+26 days')))), 303, 'Administración edita publicación de cualquier empresa');
    check($pdo->query('SELECT title FROM opportunities WHERE id = 2')->fetchColumn() === 'Asistente de investigación editada', 'Edición global se guarda');
    $admin->get('/?r=admin');
    expect_status($admin->post(['action' => 'application_status', 'application_id' => $mateoApplicationId, 'opportunity_id' => 4, 'status' => 'rejected']), 303, 'Administración resuelve una postulación de cualquier empresa');
    check($pdo->query('SELECT status FROM applications WHERE id = ' . $mateoApplicationId)->fetchColumn() === 'rejected', 'Decisión administrativa global se guarda');
    $admin->post(['action' => 'opportunity_state', 'opportunity_id' => $adminCreated, 'state_action' => 'close']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $adminCreated)->fetchColumn() === 'closed', 'Administración cierra una vacante global');
    $admin->post(['action' => 'opportunity_state', 'opportunity_id' => 2, 'state_action' => 'delete']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = 2')->fetchColumn() === 'deleted', 'Administración elimina globalmente sin borrar historial');
    check($pdo->query('SELECT status FROM applications WHERE id = 2')->fetchColumn() === 'accepted', 'El historial permanece después de borrar la publicación');

    $forged = new BrowserSession();
    $forged->get('/?r=registro');
    $forgedEmail = 'cuenta-' . bin2hex(random_bytes(3)) . '@jobstart.local';
    $oversizedRegister = new BrowserSession();
    $oversizedRegister->get('/?r=registro');
    $oversizedEmail = 'oversized-' . bin2hex(random_bytes(3)) . '@jobstart.local';
    $oversizedName = $oversizedRegister->post(['action' => 'register', 'name' => str_repeat('N', 101), 'email' => $oversizedEmail, 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'RegistroSeguro2026!']);
    expect_status($oversizedName, 303, 'Registro con nombre mayor al límite se rechaza');
    expect_flash($oversizedRegister, $oversizedName, 'El campo «nombre completo» no puede superar 100 caracteres.', 'Nombre excesivo muestra el límite requerido');
    check((int)$pdo->query('SELECT COUNT(*) FROM users WHERE email = ' . $pdo->quote($oversizedEmail))->fetchColumn() === 0, 'Nombre excesivo no crea cuenta');
    expect_status($forged->post(['action' => 'register', 'name' => '<script>alert(1)</script>', 'email' => $forgedEmail, 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'RegistroSeguro2026!', 'role' => 'admin']), 303, 'Registro acepta cuenta válida e ignora rol enviado por el cliente');
    check($pdo->query('SELECT role FROM users WHERE email = ' . $pdo->quote($forgedEmail))->fetchColumn() === 'student', 'El usuario no puede elevar su rol al registrarse');
    check(str_contains($forged->get('/?r=perfil')['body'], '&lt;script&gt;alert(1)&lt;/script&gt;'), 'Nombre de registro también se escapa al renderizar');
    $forged->get('/?r=perfil');
    $invalidProfile = $forged->post(['action' => 'update_profile', 'name' => 'X', 'bio' => '', 'skills' => '', 'linkedin' => '', 'portfolio' => '', 'github' => '']);
    expect_status($invalidProfile, 303, 'Nombre demasiado corto se rechaza en el servidor');
    expect_flash($forged, $invalidProfile, 'El nombre debe tener entre 2 y 100 caracteres.', 'Perfil inválido muestra el mensaje específico');
    check($pdo->query('SELECT name FROM users WHERE email = ' . $pdo->quote($forgedEmail))->fetchColumn() === '<script>alert(1)</script>', 'Perfil inválido no cambia el nombre guardado');

    $duplicateRegistration = new BrowserSession();
    $duplicateRegistration->get('/?r=registro');
    $duplicateEmail = $duplicateRegistration->post(['action' => 'register', 'name' => 'Otra cuenta', 'email' => 'ana@jobstart.local', 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'RegistroSeguro2026!']);
    expect_status($duplicateEmail, 303, 'Correo duplicado se rechaza');
    expect_flash($duplicateRegistration, $duplicateEmail, 'Ya existe una cuenta con ese correo.', 'Correo duplicado muestra la validación específica');
    check((int)$pdo->query("SELECT COUNT(*) FROM users WHERE email = 'ana@jobstart.local'")->fetchColumn() === 1, 'Registro duplicado no agrega otra cuenta');
    $shortPassword = new BrowserSession();
    $shortPassword->get('/?r=registro');
    $shortEmail = 'short-' . bin2hex(random_bytes(3)) . '@jobstart.local';
    $shortPasswordResult = $shortPassword->post(['action' => 'register', 'name' => 'Cuenta temporal', 'email' => $shortEmail, 'password' => 'corta', 'password_confirmation' => 'corta']);
    expect_status($shortPasswordResult, 303, 'Contraseña corta se rechaza en el servidor');
    expect_flash($shortPassword, $shortPasswordResult, 'La contraseña debe tener al menos 12 caracteres.', 'Contraseña corta muestra la regla mínima esperada');
    check((int)$pdo->query('SELECT COUNT(*) FROM users WHERE email = ' . $pdo->quote($shortEmail))->fetchColumn() === 0, 'Contraseña corta no crea cuenta en la base');

    $mismatch = new BrowserSession();
    $mismatch->get('/?r=registro');
    $mismatchEmail = 'mismatch-' . bin2hex(random_bytes(3)) . '@jobstart.local';
    $mismatchResult = $mismatch->post(['action' => 'register', 'name' => 'Contraseña distinta', 'email' => $mismatchEmail, 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'OtraClave2026!']);
    expect_status($mismatchResult, 303, 'Confirmación de contraseña distinta se rechaza');
    expect_flash($mismatch, $mismatchResult, 'Las contraseñas no coinciden.', 'La confirmación distinta muestra su motivo');
    check((int)$pdo->query('SELECT COUNT(*) FROM users WHERE email = ' . $pdo->quote($mismatchEmail))->fetchColumn() === 0, 'Confirmación distinta no crea cuenta');

    $concurrentTitle = 'Práctica con envío concurrente';
    $publisher->get('/?r=oportunidad-form');
    $publisher->post(['action' => 'save_opportunity'] + opportunity_fields($concurrentTitle, 'Nube Norte', date('Y-m-d', strtotime('+28 days'))));
    $concurrentId = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Práctica con envío concurrente'")->fetchColumn();
    $student->get('/?r=detalle&id=' . $concurrentId);
    $studentTwo = new BrowserSession();
    login_as($studentTwo, 'ana@jobstart.local', 'Estudiante2026!');
    $studentTwo->get('/?r=detalle&id=' . $concurrentId);
    $simultaneous = post_simultaneously([
        [$student->cookieHeader(), $student->token(), $concurrentId, 'Solicitud concurrente A'],
        [$studentTwo->cookieHeader(), $studentTwo->token(), $concurrentId, 'Solicitud concurrente B'],
    ]);
    check(count($simultaneous) === 2 && $simultaneous[0]['exit'] === 0 && $simultaneous[1]['exit'] === 0, 'Dos solicitudes HTTP concurrentes completan su respuesta');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE opportunity_id = ' . $concurrentId)->fetchColumn() === 1, 'Dos solicitudes simultáneas producen una única fila de postulación');

    $forged->get('/?r=perfil');
    $forgedProject = $forged->post(['action' => 'save_project', 'title' => 'Proyecto para borrar cuenta', 'summary' => 'Proyecto temporal que debe eliminarse con la cuenta.']);
    expect_status($forgedProject, 303, 'Cuenta temporal crea un proyecto para verificar borrado');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects WHERE user_id = (SELECT id FROM users WHERE email = ' . $pdo->quote($forgedEmail) . ')')->fetchColumn() === 1, 'Proyecto temporal está persistido antes de borrar cuenta');
    $deleteAccount = $forged->post(['action' => 'delete_account']);
    expect_status($deleteAccount, 303, 'Estudiante elimina su perfil y cuenta');
    $deletedNotice = $forged->get($deleteAccount['location']);
    check(str_contains($deletedNotice['body'], 'Tu cuenta y perfil fueron eliminados.'), 'El borrado muestra confirmación de resultado');
    check((int)$pdo->query('SELECT COUNT(*) FROM users WHERE email = ' . $pdo->quote($forgedEmail))->fetchColumn() === 0 && (int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects WHERE title = ' . $pdo->quote('Proyecto para borrar cuenta'))->fetchColumn() === 0, 'Borrar perfil elimina la cuenta y sus proyectos vinculados');

    $beforeRestart = (int)$pdo->query('SELECT COUNT(*) FROM opportunities')->fetchColumn();
    proc_terminate($server);
    proc_close($server);
    $server = null;
    $restart = proc_open($command, [0 => ['file', '/dev/null', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $serverPipes, $root);
    if (!is_resource($restart)) {
        throw new RuntimeException('No se pudo reiniciar el servidor para verificar persistencia.');
    }
    $server = $restart;
    $afterRestart = wait_for_http_success('/?r=inicio', 10000, 'Servidor reiniciado');
    expect_status($afterRestart, 200, 'Servidor reiniciado vuelve a cargar la aplicación');
    check((int)$pdo->query('SELECT COUNT(*) FROM opportunities')->fetchColumn() === $beforeRestart, 'Oportunidades persisten tras reiniciar el proceso PHP');
    check(str_contains($afterRestart['body'], 'Tu carrera empieza aquí'), 'Contenido renderizado permanece disponible tras reinicio');

    $student->get('/?r=perfil');
    expect_status($student->post(['action' => 'logout']), 303, 'Cierre de sesión se ejecuta mediante POST');
    expect_status($student->get('/?r=perfil'), 303, 'La sesión cerrada ya no accede al perfil privado');

    echo "\nResultado: $passed aprobadas, $failed fallidas.\n";
} catch (Throwable $error) {
    $failed++;
    $failures[] = 'Excepción de la suite: ' . $error->getMessage();
    fwrite(STDERR, "ERROR: " . $error->getMessage() . "\n");
    if (is_file($serverLog)) {
        fwrite(STDERR, "Servidor: " . file_get_contents($serverLog) . "\n");
    }
} finally {
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    foreach ([$dbPath, $dbPath . '-wal', $dbPath . '-shm', $serverLog] as $file) {
        if (is_file($file)) @unlink($file);
    }
}

if ($failed > 0) {
    echo "\nFallidas:\n - " . implode("\n - ", $failures) . "\n";
    exit(1);
}
