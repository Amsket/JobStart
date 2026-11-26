<?php
declare(strict_types=1);

const PHP_BIN = PHP_BINARY;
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

    public function get(string $path): array
    {
        return $this->request('GET', $path);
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

    private function request(string $method, string $path, array $fields = []): array
    {
        $headers = ['Accept: text/html'];
        if ($this->cookie !== '') {
            $headers[] = 'Cookie: ' . $this->cookie;
        }
        $options = ['method' => $method, 'header' => implode("\r\n", $headers), 'ignore_errors' => true, 'timeout' => 8, 'follow_location' => 0, 'max_redirects' => 0];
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

function login_as(BrowserSession $browser, string $email, string $password): array
{
    $browser->get('/?r=login');
    return $browser->post(['action' => 'login', 'email' => $email, 'password' => $password]);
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
        'location' => 'Guanajuato, Gto.',
        'modality' => 'hibrido',
        'description' => 'Participa en un proyecto de aprendizaje acompañado por profesionales del equipo.',
        'requirements' => 'Interés en aprender y disponibilidad de medio tiempo.',
        'salary_range' => 'Apoyo mensual de $5,000 MXN',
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
    $ready = false;
    for ($attempt = 0; $attempt < 100; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $serverPort, $errno, $errstr, 0.1);
        if (is_resource($socket)) {
            fclose($socket);
            $ready = true;
            break;
        }
        usleep(100000);
    }
    if (!$ready) {
        throw new RuntimeException('El servidor no respondió en el puerto 8001. Consulta ' . $serverLog);
    }

    $anonymous = new BrowserSession();
    $home = $anonymous->get('/');
    expect_status($home, 200, 'Inicio público carga desde una base vacía');
    check(str_contains($home['body'], 'Tu carrera empieza aquí') && str_contains($home['body'], 'Practicante de desarrollo PHP'), 'La base de demostración contiene publicaciones ficticias visibles');
    $homeHeaders = implode("\n", $home['headers']);
    check(str_contains(strtolower($homeHeaders), 'httponly') && str_contains(strtolower($homeHeaders), 'samesite=lax'), 'La cookie de sesión incluye HttpOnly y SameSite');

    expect_status($anonymous->get('/?r=login'), 200, 'Formulario de inicio de sesión carga');
    expect_status($anonymous->get('/?r=registro'), 200, 'Formulario de registro carga');
    $detail = $anonymous->get('/?r=detalle&id=1');
    expect_status($detail, 200, 'Detalle de oportunidad abierta carga');
    check(str_contains($detail['body'], 'Lo que buscamos'), 'Detalle presenta descripción y requisitos');
    expect_status($anonymous->get('/?r=detalle&id=7'), 404, 'Detalle de oportunidad cerrada no es público');

    $badCsrf = new BrowserSession();
    expect_status($badCsrf->post(['action' => 'login', 'email' => 'ana@jobstart.local', 'password' => 'Estudiante2026!'], false), 419, 'POST sin token CSRF se rechaza');

    $inject = $anonymous->get('/?r=inicio&q=' . rawurlencode("' OR 1=1 --"));
    expect_status($inject, 200, 'Búsqueda con cadena de SQL injection responde sin error');
    check(!str_contains($inject['body'], 'Practicante de desarrollo PHP'), 'La búsqueda maliciosa se trata como texto y no amplía resultados');
    $filter = $anonymous->get('/?r=inicio&modality=remoto');
    expect_status($filter, 200, 'Filtro de modalidad carga');
    check(str_contains($filter['body'], 'Asistente de investigación de datos') && !str_contains($filter['body'], 'Diseñador de producto junior'), 'Filtro remoto limita los resultados');

    $student = new BrowserSession();
    $oldSession = '';
    $studentLoginPage = $student->get('/?r=login');
    foreach ($studentLoginPage['headers'] as $header) {
        if (preg_match('/PHPSESSID=([^;]+)/', $header, $match)) $oldSession = $match[1];
    }
    $badLogin = $student->post(['action' => 'login', 'email' => 'ana@jobstart.local', 'password' => 'incorrecta']);
    expect_status($badLogin, 303, 'Contraseña incorrecta redirige sin iniciar sesión');
    expect_status($student->get($badLogin['location']), 200, 'Mensaje de error de acceso es legible');
    check(str_contains($student->get('/?r=login')['body'], 'Iniciar sesión'), 'Formulario de sesión vuelve a estar disponible');
    $studentLogin = login_as($student, 'ana@jobstart.local', 'Estudiante2026!');
    expect_status($studentLogin, 303, 'Estudiante inicia sesión');
    check($student->cookieHeader() !== '' && !str_contains($student->cookieHeader(), $oldSession), 'El ID de sesión cambia al autenticarse');
    expect_status($student->get('/?r=perfil'), 200, 'Estudiante accede a su perfil');
    expect_status($student->get('/?r=proyectos'), 200, 'Estudiante accede a su portafolio');
    expect_status($student->get('/?r=mis-postulaciones'), 200, 'Estudiante accede a sus postulaciones');
    expect_status($student->get('/?r=publicador'), 403, 'Estudiante no entra al panel de empresa');
    expect_status($student->get('/?r=admin'), 403, 'Estudiante no entra a administración');

    $xssBio = "<script>window.bad=1</script>";
    $student->get('/?r=perfil');
    $badLink = $student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => 'Texto seguro', 'skills' => 'PHP', 'linkedin' => 'javascript:alert(1)', 'portfolio' => '', 'github' => '']);
    expect_status($badLink, 303, 'Enlace javascript se rechaza en el servidor');
    $student->get($badLink['location']);
    check(!str_contains($student->get('/?r=perfil')['body'], 'javascript:alert'), 'El enlace con esquema peligroso no se conserva');
    $student->get('/?r=perfil');
    expect_status($student->post(['action' => 'update_profile', 'name' => 'Ana Lucía Ramírez', 'bio' => $xssBio, 'skills' => 'PHP, SQL, Accesibilidad', 'linkedin' => 'https://www.linkedin.com/in/ana', 'portfolio' => 'https://ana.example', 'github' => 'https://github.com/ana']), 303, 'Perfil guarda datos profesionales válidos');
    $profile = $student->get('/?r=perfil');
    check(str_contains($profile['body'], '&lt;script&gt;window.bad=1&lt;/script&gt;') && !str_contains($profile['body'], '<script>window.bad=1'), 'Biografía se escapa frente a XSS almacenado');
    check(str_contains($profile['body'], 'Accesibilidad') && str_contains($profile['body'], 'linkedin.com/in/ana'), 'Habilidades y enlaces se guardan y presentan');

    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'title' => '<img src=x onerror=alert(1)>', 'summary' => 'Proyecto de prueba para validar el escape de contenido HTML.']), 303, 'Proyecto se crea');
    $projectsPage = $student->get('/?r=proyectos');
    check(str_contains($projectsPage['body'], '&lt;img src=x onerror=alert(1)&gt;') && !str_contains($projectsPage['body'], '<img src=x onerror=alert(1)>'), 'Título de proyecto se escapa frente a XSS');
    $pdo = database($dbPath);
    $ownedProject = (int)$pdo->query("SELECT id FROM portfolio_projects WHERE user_id = (SELECT id FROM users WHERE email = 'ana@jobstart.local') ORDER BY id DESC LIMIT 1")->fetchColumn();
    $foreignProject = (int)$pdo->query("SELECT id FROM portfolio_projects WHERE user_id = (SELECT id FROM users WHERE email = 'sofia@jobstart.local') LIMIT 1")->fetchColumn();
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'project_id' => $ownedProject, 'title' => 'Proyecto actualizado', 'summary' => 'Resumen actualizado que describe la aportación realizada.', 'url' => 'https://ana.example/proyecto']), 303, 'Proyecto propio se edita');
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'save_project', 'project_id' => $foreignProject, 'title' => 'Cambio ajeno', 'summary' => 'Este intento no debe cambiar un proyecto de otra cuenta.']), 303, 'La modificación de proyecto ajeno se rechaza sin revelar su contenido');
    check($pdo->query('SELECT title FROM portfolio_projects WHERE id = ' . $foreignProject)->fetchColumn() === 'Guía de accesibilidad', 'Proyecto ajeno permanece intacto');
    $student->get('/?r=proyectos');
    expect_status($student->post(['action' => 'delete_project', 'project_id' => $ownedProject]), 303, 'Proyecto propio se elimina');
    check((int)$pdo->query('SELECT COUNT(*) FROM portfolio_projects WHERE id = ' . $ownedProject)->fetchColumn() === 0, 'El borrado de proyecto se refleja en SQLite');
    $student->get('/?r=proyectos');
    $student->post(['action' => 'save_project', 'title' => 'Mapa de experiencia', 'summary' => 'Análisis de flujos para simplificar el acceso a servicios universitarios.', 'url' => 'https://ana.example/mapa']);

    $applicationsBefore = (int)$pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    $student->get('/?r=detalle&id=1');
    $duplicate = $student->post(['action' => 'apply', 'opportunity_id' => 1, 'cover_letter' => 'Envío duplicado.']);
    expect_status($duplicate, 303, 'Postulación duplicada se rechaza con mensaje y redirección');
    check((int)$pdo->query("SELECT COUNT(*) FROM applications WHERE student_id = (SELECT id FROM users WHERE email = 'ana@jobstart.local') AND opportunity_id = 1")->fetchColumn() === 1, 'La restricción UNIQUE conserva una sola postulación');

    $publisher = new BrowserSession();
    expect_status(login_as($publisher, 'mariana@jobstart.local', 'Empresa2026!'), 303, 'Empresa inicia sesión');
    expect_status($publisher->get('/?r=publicador'), 200, 'Empresa abre su panel');
    expect_status($publisher->get('/?r=oportunidad-form'), 200, 'Formulario de nueva oportunidad precarga la organización');
    check(str_contains($publisher->get('/?r=oportunidad-form')['body'], 'value="Nube Norte"'), 'La empresa se precarga en el formulario de publicación');
    expect_status($publisher->get('/?r=admin'), 403, 'Empresa no entra a administración');
    $newOpportunityTitle = 'Práctica de producto digital';
    $publisher->get('/?r=oportunidad-form');
    expect_status($publisher->post(['action' => 'save_opportunity'] + opportunity_fields($newOpportunityTitle, 'Nube Norte', date('Y-m-d', strtotime('+25 days')))), 303, 'Empresa publica una oportunidad');
    $newOpportunity = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Práctica de producto digital'")->fetchColumn();
    check($newOpportunity > 0, 'Publicación de empresa se persiste');
    $publisher->get('/?r=oportunidad-form&id=' . $newOpportunity);
    expect_status($publisher->post(['action' => 'save_opportunity', 'opportunity_id' => $newOpportunity] + opportunity_fields('Práctica de producto digital editada', 'Nube Norte', date('Y-m-d', strtotime('+27 days')))), 303, 'Empresa edita su oportunidad');
    check($pdo->query('SELECT title FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'Práctica de producto digital editada', 'Edición propia queda en SQLite');

    $student->get('/?r=detalle&id=' . $newOpportunity);
    expect_status($student->post(['action' => 'apply', 'opportunity_id' => $newOpportunity, 'cover_letter' => 'Me interesa colaborar en el producto y aportar con investigación de usuarios.']), 303, 'Estudiante envía postulación a una oportunidad propia de la empresa');
    expect_status($student->get('/?r=mis-postulaciones'), 200, 'Estado nuevo aparece en seguimiento');
    check(str_contains($student->get('/?r=mis-postulaciones')['body'], 'Práctica de producto digital editada'), 'Seguimiento muestra título y estado de la oportunidad');
    $newApplicationId = (int)$pdo->query('SELECT id FROM applications WHERE opportunity_id = ' . $newOpportunity)->fetchColumn();
    $received = $publisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity);
    expect_status($received, 200, 'Empresa ve candidaturas de su oportunidad');
    check(str_contains($received['body'], 'Ana Lucía Ramírez'), 'Empresa puede identificar a la persona postulante');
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
    check($pdo->query('SELECT title FROM opportunities WHERE id = 1')->fetchColumn() === 'Practicante de desarrollo PHP', 'Vacante de otra empresa permanece intacta');
    $otherPublisher->post(['action' => 'opportunity_state', 'opportunity_id' => $newOpportunity, 'state_action' => 'delete']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $newOpportunity)->fetchColumn() === 'open', 'Empresa no puede cerrar o eliminar una vacante ajena');
    expect_status($otherPublisher->get('/?r=postulaciones-recibidas&id=' . $newOpportunity), 303, 'Empresa no recibe datos de candidaturas ajenas');

    $closedPost = $student->post(['action' => 'apply', 'opportunity_id' => 7, 'cover_letter' => 'Intento sobre oportunidad cerrada.']);
    expect_status($closedPost, 303, 'Solicitud a oportunidad cerrada se rechaza en el servidor');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE student_id = (SELECT id FROM users WHERE email = \'ana@jobstart.local\') AND opportunity_id = 7')->fetchColumn() === 0, 'No se crea solicitud para vacante cerrada');
    $expiredDate = date('Y-m-d', strtotime('-1 day'));
    $pdo->prepare("INSERT INTO opportunities (owner_id, title, organization, category, location, modality, description, closes_on) VALUES (4, 'Muestra vencida', 'Nube Norte', 'Tecnología', 'León, Gto.', 'remoto', 'Oportunidad vencida para verificar fecha límite en el servidor.', ?)")->execute([$expiredDate]);
    $expiredId = (int)$pdo->lastInsertId();
    expect_status($student->get('/?r=detalle&id=' . $expiredId), 404, 'Oportunidad vencida desaparece del catálogo');
    expect_status($student->post(['action' => 'apply', 'opportunity_id' => $expiredId, 'cover_letter' => 'Intento fuera de fecha.']), 303, 'Postulación directa a vacante vencida se rechaza');
    check((int)$pdo->query('SELECT COUNT(*) FROM applications WHERE opportunity_id = ' . $expiredId)->fetchColumn() === 0, 'No se crea solicitud vencida');

    $publisher->get('/?r=postulaciones-recibidas&id=1');
    expect_status($publisher->post(['action' => 'application_status', 'application_id' => 1, 'opportunity_id' => 1, 'status' => 'accepted']), 303, 'Empresa acepta candidatura de vacante propia');
    $publisher->get('/?r=postulaciones-recibidas&id=1');
    expect_status($publisher->post(['action' => 'application_status', 'application_id' => 1, 'opportunity_id' => 1, 'status' => 'cancelled']), 303, 'Estado de aplicación inválido se rechaza');
    check($pdo->query('SELECT status FROM applications WHERE id = 1')->fetchColumn() === 'accepted', 'Estado inválido no modifica candidatura');
    check($pdo->query('SELECT status FROM applications WHERE id = 2')->fetchColumn() === 'accepted', 'Decisiones de candidaturas de otra organización no se ven afectadas');
    expect_status($student->get('/?r=postulante&id=1'), 403, 'Estudiante no inspecciona perfil de postulante');

    $publisher->get('/?r=oportunidad-form');
    $publisher->post(['action' => 'save_opportunity'] + opportunity_fields('Vacante para cerrar', 'Nube Norte', date('Y-m-d', strtotime('+14 days'))));
    $closeId = (int)$pdo->query("SELECT id FROM opportunities WHERE title = 'Vacante para cerrar'")->fetchColumn();
    $publisher->post(['action' => 'opportunity_state', 'opportunity_id' => $closeId, 'state_action' => 'close']);
    check($pdo->query('SELECT status FROM opportunities WHERE id = ' . $closeId)->fetchColumn() === 'closed', 'Empresa cierra una oportunidad propia');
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
    expect_status($forged->post(['action' => 'register', 'name' => '<script>alert(1)</script>', 'email' => $forgedEmail, 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'RegistroSeguro2026!', 'role' => 'admin']), 303, 'Registro acepta cuenta válida e ignora rol enviado por el cliente');
    check($pdo->query('SELECT role FROM users WHERE email = ' . $pdo->quote($forgedEmail))->fetchColumn() === 'student', 'El usuario no puede elevar su rol al registrarse');
    check(str_contains($forged->get('/?r=perfil')['body'], '&lt;script&gt;alert(1)&lt;/script&gt;'), 'Nombre de registro también se escapa al renderizar');
    $forged->get('/?r=perfil');
    expect_status($forged->post(['action' => 'update_profile', 'name' => 'X', 'bio' => '', 'skills' => '', 'linkedin' => '', 'portfolio' => '', 'github' => '']), 303, 'Nombre demasiado corto se rechaza en el servidor');

    $duplicateRegistration = new BrowserSession();
    $duplicateRegistration->get('/?r=registro');
    expect_status($duplicateRegistration->post(['action' => 'register', 'name' => 'Otra cuenta', 'email' => 'ana@jobstart.local', 'password' => 'RegistroSeguro2026!', 'password_confirmation' => 'RegistroSeguro2026!']), 303, 'Correo duplicado se rechaza');
    $shortPassword = new BrowserSession();
    $shortPassword->get('/?r=registro');
    expect_status($shortPassword->post(['action' => 'register', 'name' => 'Cuenta temporal', 'email' => 'short-' . bin2hex(random_bytes(3)) . '@jobstart.local', 'password' => 'corta', 'password_confirmation' => 'corta']), 303, 'Contraseña corta se rechaza en el servidor');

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

    $beforeRestart = (int)$pdo->query('SELECT COUNT(*) FROM opportunities')->fetchColumn();
    proc_terminate($server);
    proc_close($server);
    $server = null;
    $restart = proc_open($command, [0 => ['file', '/dev/null', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $serverPipes, $root);
    if (!is_resource($restart)) {
        throw new RuntimeException('No se pudo reiniciar el servidor para verificar persistencia.');
    }
    $server = $restart;
    $ready = false;
    for ($attempt = 0; $attempt < 100; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $serverPort, $errno, $errstr, 0.1);
        if (is_resource($socket)) {
            fclose($socket);
            $ready = true;
            break;
        }
        usleep(100000);
    }
    $afterRestart = (new BrowserSession())->get('/?r=inicio');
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
