<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

function route_home_for_role(?array $user): string
{
    return match ($user['role'] ?? '') {
        'admin' => 'admin',
        'publisher' => 'publicador',
        default => 'inicio',
    };
}

function posted_int(string $key): ?int
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
    return $value && $value > 0 ? (int)$value : null;
}

function get_int(string $key): ?int
{
    $value = filter_var($_GET[$key] ?? null, FILTER_VALIDATE_INT);
    return $value && $value > 0 ? (int)$value : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $user = current_user();
    $back = safe_return_route((string)($_POST['return_to'] ?? ''), route_home_for_role($user));
    try {
        switch ($action) {
            case 'register':
                if ($user) {
                    throw new DomainError('Cierra tu sesión antes de crear otra cuenta.');
                }
                $password = post_string('password', 200);
                if ($password !== post_string('password_confirmation', 200)) {
                    throw new DomainError('Las contraseñas no coinciden.');
                }
                $id = register_student(post_string('name', 100), post_string('email', 190), $password);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                flash('success', 'Tu perfil de estudiante ya está listo.');
                redirect('perfil');

            case 'login':
                if ($user) {
                    throw new DomainError('Ya hay una sesión activa.');
                }
                $authenticated = authenticate(post_string('email', 190), post_string('password', 200));
                if (!$authenticated) {
                    throw new DomainError('El correo o la contraseña no son correctos.');
                }
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$authenticated['id'];
                flash('success', 'Sesión iniciada.');
                redirect(route_home_for_role($authenticated));

            case 'logout':
                $_SESSION = [];
                if (ini_get('session.use_cookies')) {
                    $params = session_get_cookie_params();
                    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
                }
                session_destroy();
                redirect('inicio');

            case 'update_profile':
                $user = require_role('student');
                update_student_profile((int)$user['id'], post_string('name', 100), post_string('bio', 1200), post_string('skills', 1000), [
                    'linkedin' => post_string('linkedin', 300),
                    'portfolio' => post_string('portfolio', 300),
                    'github' => post_string('github', 300),
                ]);
                flash('success', 'Perfil actualizado.');
                redirect('perfil');

            case 'delete_account':
                $user = require_role('student');
                delete_student_account((int)$user['id']);
                $_SESSION = [];
                session_regenerate_id(true);
                flash('success', 'Tu cuenta y perfil fueron eliminados.');
                redirect('inicio');

            case 'save_publisher_profile':
                $user = require_role('publisher');
                update_publisher_profile((int)$user['id'], post_string('organization', 120), post_string('website', 300));
                flash('success', 'Perfil de organización actualizado.');
                redirect('organizacion');

            case 'save_project':
                $user = require_role('student');
                $projectId = posted_int('project_id');
                save_project((int)$user['id'], $projectId, post_string('title', 100), post_string('summary', 700), post_string('url', 300));
                flash('success', $projectId ? 'Proyecto actualizado.' : 'Proyecto agregado a tu portafolio.');
                redirect('proyectos');

            case 'delete_project':
                $user = require_role('student');
                $projectId = posted_int('project_id');
                if (!$projectId) {
                    throw new DomainError('Selecciona un proyecto válido.');
                }
                delete_project((int)$user['id'], $projectId);
                flash('success', 'Proyecto eliminado.');
                redirect('proyectos');

            case 'apply':
                $user = require_role('student');
                $opportunityId = posted_int('opportunity_id');
                if (!$opportunityId) {
                    throw new DomainError('Selecciona una oportunidad válida.');
                }
                submit_application((int)$user['id'], $opportunityId, post_string('cover_letter', 1500));
                flash('success', 'Postulación enviada. Puedes consultar su estado en Mis postulaciones.');
                redirect('mis-postulaciones');

            case 'save_opportunity':
                $user = require_role('publisher', 'admin');
                $opportunityId = posted_int('opportunity_id');
                $savedId = save_opportunity($user, $opportunityId, [
                    'title' => post_string('title', 120),
                    'organization' => post_string('organization', 120),
                    'category' => post_string('category', 60),
                    'opportunity_type' => post_string('opportunity_type', 30),
                    'technologies' => post_string('technologies', 500),
                    'location' => post_string('location', 100),
                    'modality' => post_string('modality', 20),
                    'description' => post_string('description', 5000),
                    'requirements' => post_string('requirements', 3000),
                    'closes_on' => post_string('closes_on', 10),
                    'owner_id' => post_string('owner_id', 10),
                ]);
                flash('success', $opportunityId ? 'Oportunidad actualizada.' : 'Oportunidad publicada.');
                redirect($user['role'] === 'admin' ? 'admin' : 'publicador', ['saved' => $savedId]);

            case 'opportunity_state':
                $user = require_role('publisher', 'admin');
                $opportunityId = posted_int('opportunity_id');
                if (!$opportunityId) {
                    throw new DomainError('Selecciona una oportunidad válida.');
                }
                update_opportunity_state($user, $opportunityId, post_string('state_action', 20));
                flash('success', post_string('state_action', 20) === 'close' ? 'Oportunidad cerrada.' : 'Oportunidad eliminada.');
                redirect($user['role'] === 'admin' ? 'admin' : 'publicador');

            case 'application_status':
                $user = require_role('publisher', 'admin');
                $applicationId = posted_int('application_id');
                if (!$applicationId) {
                    throw new DomainError('Selecciona una postulación válida.');
                }
                change_application_status($user, $applicationId, post_string('status', 20));
                flash('success', 'Estado de la postulación actualizado.');
                $opportunityId = filter_var($_POST['opportunity_id'] ?? null, FILTER_VALIDATE_INT);
                if ($user['role'] === 'admin') {
                    redirect('admin');
                }
                redirect('postulaciones-recibidas', ['id' => max(0, (int)$opportunityId)]);

            default:
                throw new DomainError('La acción solicitada no existe.');
        }
    } catch (DomainError $error) {
        flash('error', $error->getMessage());
        redirect($back);
    } catch (PDOException $error) {
        error_log('JobStart database error: ' . $error->getMessage());
        flash('error', 'No se pudo guardar la información. Revisa los datos e inténtalo de nuevo.');
        redirect($back);
    } catch (Throwable $error) {
        error_log('JobStart request error: ' . $error->getMessage());
        http_response_code(500);
        render('error', ['title' => 'Ocurrió un problema', 'message' => 'La solicitud no pudo completarse. Inténtalo de nuevo.']);
    }
}

$route = is_string($_GET['r'] ?? null) ? $_GET['r'] : 'inicio';
try {
    switch ($route) {
        case 'inicio':
        case 'oportunidades':
            $query = '';
            $modality = '';
            $technology = '';
            $type = '';
            $closesBefore = '';
            try {
                $query = query_string('q', 80);
                $modality = query_string('modality', 20);
                $technology = query_string('technology', 50);
                $type = query_string('type', 30);
                $closesBefore = query_string('closes_before', 10);
                $opportunities = search_opportunities($query, $modality, $technology, $type, $closesBefore);
                $filterError = '';
            } catch (DomainError $error) {
                $opportunities = [];
                $filterError = $error->getMessage();
            }
            render('home', [
                'title' => 'Oportunidades para comenzar',
                'opportunities' => $opportunities,
                'query' => $query,
                'modality' => $modality,
                'technology' => $technology,
                'type' => $type,
                'closes_before' => $closesBefore,
                'technologies' => available_opportunity_technologies(),
                'filter_error' => $filterError,
                'stats' => home_statistics(),
            ]);
            break;

        case 'registro':
            if (current_user()) {
                redirect(route_home_for_role(current_user()));
            }
            render('register', ['title' => 'Crear cuenta']);
            break;

        case 'login':
            if (current_user()) {
                redirect(route_home_for_role(current_user()));
            }
            render('login', ['title' => 'Iniciar sesión']);
            break;

        case 'perfil':
            $user = require_role('student');
            render('profile', ['title' => 'Perfil profesional', 'profile' => profile_for((int)$user['id'])]);
            break;

        case 'proyectos':
            $user = require_role('student');
            $editId = get_int('edit');
            $editing = null;
            if ($editId) {
                foreach (projects_for((int)$user['id']) as $project) {
                    if ((int)$project['id'] === $editId) {
                        $editing = $project;
                        break;
                    }
                }
                if (!$editing) {
                    http_response_code(404);
                    render('error', ['title' => 'Proyecto no encontrado', 'message' => 'El proyecto solicitado no está disponible.']);
                    break;
                }
            }
            render('projects', ['title' => 'Portafolio', 'projects' => projects_for((int)$user['id']), 'editing' => $editing]);
            break;

        case 'detalle':
            $id = get_int('id');
            $opportunity = $id ? opportunity_for($id) : null;
            if (!$opportunity) {
                http_response_code(404);
                render('error', ['title' => 'Oportunidad no disponible', 'message' => 'La vacante pudo cerrar o ya no existe.']);
                break;
            }
            $applied = current_user() && current_user()['role'] === 'student'
                ? student_application_for_opportunity((int)current_user()['id'], $id)
                : null;
            render('detail', ['title' => $opportunity['title'], 'opportunity' => $opportunity, 'application' => $applied]);
            break;

        case 'mis-postulaciones':
            $user = require_role('student');
            render('my_applications', ['title' => 'Mis postulaciones', 'applications' => applications_for_student((int)$user['id'])]);
            break;

        case 'publicador':
            $user = require_role('publisher');
            render('publisher', ['title' => 'Panel de empresa', 'opportunities' => opportunities_owned_by((int)$user['id'])]);
            break;

        case 'organizacion':
            $user = require_role('publisher');
            render('publisher_profile', ['title' => 'Perfil de organización', 'profile' => publisher_profile_for((int)$user['id'])]);
            break;

        case 'oportunidad-form':
            $user = require_role('publisher', 'admin');
            $id = get_int('id');
            $opportunity = $id ? opportunity_for_admin($id) : null;
            if ($id && (!$opportunity || $opportunity['status'] === 'deleted' || !actor_can_manage_opportunity($user, $opportunity))) {
                http_response_code(404);
                render('error', ['title' => 'Oportunidad no disponible', 'message' => 'No tienes acceso a esta oportunidad.']);
                break;
            }
            render('opportunity_form', [
                'title' => $id ? 'Editar oportunidad' : 'Publicar oportunidad',
                'opportunity' => $opportunity,
                'publishers' => $user['role'] === 'admin' ? publishers_for_admin() : [],
                'admin' => $user['role'] === 'admin',
                'organization' => $user['role'] === 'publisher' ? publisher_organization_for((int)$user['id']) : '',
            ]);
            break;

        case 'postulaciones-recibidas':
            $user = require_role('publisher', 'admin');
            $id = get_int('id');
            if (!$id) {
                throw new DomainError('Selecciona una oportunidad válida.');
            }
            $result = applications_for_opportunity($user, $id);
            render('received_applications', ['title' => 'Postulaciones recibidas', 'opportunity' => $result['opportunity'], 'applications' => $result['applications']]);
            break;

        case 'postulante':
            $user = require_role('publisher', 'admin');
            $id = get_int('id');
            if (!$id) {
                throw new DomainError('Selecciona una postulación válida.');
            }
            render('applicant', ['title' => 'Perfil de postulante', 'application' => applicant_profile_for($user, $id)]);
            break;

        case 'admin':
            $user = require_role('admin');
            render('admin', ['title' => 'Administración', 'opportunities' => all_opportunities(), 'applications' => admin_applications(), 'publishers' => publishers_for_admin()]);
            break;

        default:
            http_response_code(404);
            render('error', ['title' => 'Página no encontrada', 'message' => 'La dirección solicitada no existe.']);
    }
} catch (DomainError $error) {
    flash('error', $error->getMessage());
    redirect(route_home_for_role(current_user()));
} catch (Throwable $error) {
    error_log('JobStart page error: ' . $error->getMessage());
    http_response_code(500);
    render('error', ['title' => 'Ocurrió un problema', 'message' => 'No se pudo cargar esta página. Inténtalo de nuevo.']);
}
