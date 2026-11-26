<?php
declare(strict_types=1);

$view = $GLOBALS['page_view'] ?? 'error';
$data = $GLOBALS['page_data'] ?? [];
$user = current_user();
$flashes = take_flashes();
$pageTitle = (string)($data['title'] ?? 'JobStart');
$base = static fn(string $route, array $query = []): string => '/?' . http_build_query(['r' => $route] + $query);
$statusLabels = ['pending' => 'En revisión', 'accepted' => 'Aceptada', 'rejected' => 'No seleccionada', 'open' => 'Abierta', 'closed' => 'Cerrada', 'deleted' => 'Eliminada'];
$modalityLabels = ['remoto' => 'Remoto', 'hibrido' => 'Híbrido', 'presencial' => 'Presencial'];
$formatDate = static fn(?string $value): string => $value ? date('d/m/Y', strtotime($value)) : 'Sin fecha';
$profileLink = static function (array $links, string $label): string {
    foreach ($links as $link) {
        if ($link['label'] === $label) return (string)$link['url'];
    }
    return '';
};
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f7f5">
    <title><?= h($pageTitle) ?> · JobStart</title>
    <link rel="stylesheet" href="/assets/app.css">
    <script src="/assets/app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= h($base('inicio')) ?>" aria-label="JobStart, inicio">
            <span class="brand-mark" aria-hidden="true"><span></span><span></span></span>
            <span>JobStart</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menú</button>
        <nav class="main-nav" id="main-nav" aria-label="Navegación principal">
            <a href="<?= h($base('inicio')) ?>">Oportunidades</a>
            <?php if ($user && $user['role'] === 'student'): ?>
                <a href="<?= h($base('perfil')) ?>">Mi perfil</a>
                <a href="<?= h($base('proyectos')) ?>">Portafolio</a>
                <a href="<?= h($base('mis-postulaciones')) ?>">Postulaciones</a>
            <?php elseif ($user && $user['role'] === 'publisher'): ?>
                <a href="<?= h($base('publicador')) ?>">Panel de empresa</a>
            <?php elseif ($user && $user['role'] === 'admin'): ?>
                <a href="<?= h($base('admin')) ?>">Administración</a>
            <?php endif; ?>
            <?php if ($user): ?>
                <span class="nav-user"><?= h($user['name']) ?></span>
                <form method="post" class="nav-logout">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="logout">
                    <button class="text-button" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="<?= h($base('login')) ?>">Iniciar sesión</a>
                <a class="button button-small" href="<?= h($base('registro')) ?>">Crear cuenta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="contenido" class="page-shell">
    <?php foreach ($flashes as $flash): ?>
        <div class="notice notice-<?= h($flash['kind'] ?? 'info') ?>" role="status"><?= h($flash['message'] ?? '') ?></div>
    <?php endforeach; ?>

    <?php switch ($view):
        case 'home': ?>
            <section class="welcome-row">
                <div>
                    <p class="eyebrow">Conecta tu talento con el mundo profesional</p>
                    <h1>Tu carrera empieza aquí.</h1>
                    <p class="intro-copy">Encuentra prácticas y proyectos donde puedas aprender, aportar y dar el siguiente paso.</p>
                </div>
                <div class="welcome-note"><span class="welcome-line"></span><p>Experiencias reales <span>para tu futuro profesional</span></p></div>
            </section>
            <section class="search-panel" aria-labelledby="buscar-titulo">
                <div class="search-heading"><h2 id="buscar-titulo">Explora oportunidades</h2><span><?= (int)$data['stats']['opportunities'] ?> disponibles</span></div>
                <form class="search-form" method="get">
                    <input type="hidden" name="r" value="inicio">
                    <label class="sr-only" for="search-q">Puesto, empresa o área</label>
                    <input id="search-q" name="q" type="search" value="<?= h($data['query'] ?? '') ?>" placeholder="Puesto, empresa o área">
                    <label class="sr-only" for="search-modality">Modalidad</label>
                    <select id="search-modality" name="modality">
                        <option value="">Todas las modalidades</option>
                        <?php foreach ($modalityLabels as $key => $label): ?>
                            <option value="<?= h($key) ?>" <?= ($data['modality'] ?? '') === $key ? 'selected' : '' ?>><?= h($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="button" type="submit">Buscar</button>
                </form>
            </section>
            <section class="opportunity-section" aria-labelledby="opportunities-title">
                <div class="section-heading"><div><p class="eyebrow">Actualizadas por organizaciones locales</p><h2 id="opportunities-title">Oportunidades abiertas</h2></div><span class="muted"><?= count($data['opportunities'] ?? []) ?> resultados</span></div>
                <?php if (empty($data['opportunities'])): ?>
                    <div class="empty-state"><h3>No encontramos oportunidades con esos filtros</h3><p>Prueba con otra palabra o muestra todas las modalidades.</p><a class="text-link" href="<?= h($base('inicio')) ?>">Ver todas las oportunidades</a></div>
                <?php else: ?>
                    <div class="opportunity-list">
                        <?php foreach ($data['opportunities'] as $opportunity): ?>
                            <article class="opportunity-row">
                                <div class="opportunity-main">
                                    <div class="opportunity-company"><span class="company-mark" aria-hidden="true"><?= h(mb_substr($opportunity['organization'], 0, 1, 'UTF-8')) ?></span><span><?= h($opportunity['organization']) ?></span><span class="dot-separator" aria-hidden="true">·</span><span><?= h($opportunity['category']) ?></span></div>
                                    <h3><a href="<?= h($base('detalle', ['id' => $opportunity['id']])) ?>"><?= h($opportunity['title']) ?></a></h3>
                                    <p class="opportunity-description"><?= h(mb_substr($opportunity['description'], 0, 170, 'UTF-8')) ?><?= mb_strlen($opportunity['description'], 'UTF-8') > 170 ? '…' : '' ?></p>
                                    <div class="opportunity-meta"><span><?= h($opportunity['location']) ?></span><span><?= h($modalityLabels[$opportunity['modality']] ?? $opportunity['modality']) ?></span><span>Cierra <?= h($formatDate($opportunity['closes_on'])) ?></span></div>
                                </div>
                                <a class="row-action" href="<?= h($base('detalle', ['id' => $opportunity['id']])) ?>">Ver oportunidad <span aria-hidden="true">↗</span></a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <?php if (!$user): ?>
                <section class="closing-band"><div><h2>Haz visible tu experiencia.</h2><p>Crea tu perfil y reúne tus proyectos en un solo lugar.</p></div><a class="button button-light" href="<?= h($base('registro')) ?>">Crear perfil de estudiante</a></section>
            <?php endif; ?>
            <?php break;

        case 'login': ?>
            <section class="auth-layout"><div class="auth-aside"><p class="eyebrow">Qué gusto tenerte de vuelta</p><h1>Abre la puerta a lo que sigue.</h1><p>Entra para revisar tus oportunidades, tu perfil o el equipo que estás formando.</p></div>
                <form method="post" class="form-panel auth-form">
                    <?= csrf_field() ?><input type="hidden" name="action" value="login">
                    <h2>Iniciar sesión</h2><p class="form-intro">Usa el correo con el que registraste tu cuenta.</p>
                    <label for="email">Correo electrónico</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190">
                    <label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="current-password" required maxlength="200">
                    <button class="button button-wide" type="submit">Entrar a JobStart</button>
                    <p class="form-footnote">¿Aún no tienes perfil? <a class="text-link" href="<?= h($base('registro')) ?>">Crea tu cuenta</a></p>
                </form>
            </section>
            <?php break;

        case 'register': ?>
            <section class="auth-layout"><div class="auth-aside"><p class="eyebrow">Una cuenta para tu siguiente etapa</p><h1>Tu talento merece un buen comienzo.</h1><p>Comparte lo que sabes, reúne tus proyectos y postúlate a experiencias compatibles con tus estudios.</p></div>
                <form method="post" class="form-panel auth-form">
                    <?= csrf_field() ?><input type="hidden" name="action" value="register">
                    <h2>Crear perfil de estudiante</h2><p class="form-intro">Completa estos datos para empezar.</p>
                    <label for="name">Nombre completo</label><input id="name" name="name" autocomplete="name" required minlength="2" maxlength="100">
                    <label for="email">Correo electrónico</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190">
                    <label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required maxlength="200"><span class="field-hint">Usa al menos 12 caracteres.</span>
                    <label for="password_confirmation">Confirma tu contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required maxlength="200">
                    <button class="button button-wide" type="submit">Crear mi cuenta</button>
                    <p class="form-footnote">¿Ya tienes una cuenta? <a class="text-link" href="<?= h($base('login')) ?>">Inicia sesión</a></p>
                </form>
            </section>
            <?php break;

        case 'profile':
            $profile = $data['profile']; ?>
            <section class="page-heading"><div><p class="eyebrow">Tu presentación profesional</p><h1>Mi perfil</h1><p>Ayuda a las organizaciones a conocer lo que sabes y lo que te interesa aprender.</p></div><a class="button button-outline" href="<?= h($base('proyectos')) ?>">Editar portafolio</a></section>
            <form method="post" class="form-panel content-form">
                <?= csrf_field() ?><input type="hidden" name="action" value="update_profile">
                <div class="form-grid"><div class="field"><label for="name">Nombre completo</label><input id="name" name="name" required minlength="2" maxlength="100" value="<?= h($profile['name']) ?>"></div><div class="field"><label for="email-readonly">Correo de la cuenta</label><input id="email-readonly" value="<?= h($profile['email']) ?>" readonly aria-describedby="email-help"><span id="email-help" class="field-hint">El correo no se puede cambiar desde el perfil.</span></div></div>
                <label for="bio">Biografía</label><textarea id="bio" name="bio" rows="5" maxlength="1200" data-counter><?= h($profile['bio']) ?></textarea><span class="field-hint"><span data-count><?= mb_strlen($profile['bio'], 'UTF-8') ?></span> / 1,200 caracteres</span>
                <label for="skills">Habilidades</label><input id="skills" name="skills" value="<?= h(implode(', ', $profile['skills'])) ?>" placeholder="Ej. Análisis de datos, Comunicación, PHP" maxlength="1000"><span class="field-hint">Separa cada habilidad con una coma. Puedes agregar hasta 12.</span>
                <fieldset class="link-fields"><legend>Enlaces profesionales</legend><div class="form-grid"><div class="field"><label for="linkedin">LinkedIn</label><input id="linkedin" name="linkedin" type="url" inputmode="url" placeholder="https://…" value="<?= h($profileLink($profile['links'], 'LinkedIn')) ?>" maxlength="300"></div><div class="field"><label for="portfolio">Portafolio web</label><input id="portfolio" name="portfolio" type="url" inputmode="url" placeholder="https://…" value="<?= h($profileLink($profile['links'], 'Portafolio')) ?>" maxlength="300"></div><div class="field"><label for="github">GitHub</label><input id="github" name="github" type="url" inputmode="url" placeholder="https://…" value="<?= h($profileLink($profile['links'], 'GitHub')) ?>" maxlength="300"></div></div></fieldset>
                <div class="form-actions"><button class="button" type="submit">Guardar perfil</button><a class="button button-quiet" href="<?= h($base('inicio')) ?>">Cancelar</a></div>
            </form>
            <?php break;

        case 'projects':
            $editing = $data['editing']; ?>
            <section class="page-heading"><div><p class="eyebrow">Muestra lo que sabes hacer</p><h1>Mi portafolio</h1><p>Agrega proyectos de clase, prácticas o iniciativas propias.</p></div><span class="count-note"><?= count($data['projects']) ?> proyectos</span></section>
            <div class="two-column-layout"><section class="form-panel project-editor"><h2><?= $editing ? 'Editar proyecto' : 'Agregar proyecto' ?></h2>
                    <form method="post">
                        <?= csrf_field() ?><input type="hidden" name="action" value="save_project"><?php if ($editing): ?><input type="hidden" name="project_id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>
                        <label for="project-title">Nombre del proyecto</label><input id="project-title" name="title" required minlength="2" maxlength="100" value="<?= h($editing['title'] ?? '') ?>">
                        <label for="summary">¿Qué hiciste?</label><textarea id="summary" name="summary" rows="4" minlength="2" maxlength="700" required data-counter><?= h($editing['summary'] ?? '') ?></textarea><span class="field-hint"><span data-count><?= mb_strlen((string)($editing['summary'] ?? ''), 'UTF-8') ?></span> / 700 caracteres</span>
                        <label for="project-url">Enlace del proyecto <span class="optional">(opcional)</span></label><input id="project-url" name="url" type="url" inputmode="url" maxlength="300" placeholder="https://…" value="<?= h($editing['url'] ?? '') ?>">
                        <div class="form-actions"><button class="button" type="submit"><?= $editing ? 'Guardar cambios' : 'Agregar proyecto' ?></button><?php if ($editing): ?><a class="button button-quiet" href="<?= h($base('proyectos')) ?>">Cancelar</a><?php endif; ?></div>
                    </form>
                </section>
                <section class="project-list" aria-labelledby="project-list-title"><h2 id="project-list-title">Proyectos guardados</h2>
                    <?php if (empty($data['projects'])): ?><div class="empty-state compact"><h3>Tu portafolio comienza aquí</h3><p>Agrega un proyecto para mostrar una muestra concreta de tu trabajo.</p></div><?php else: ?>
                        <?php foreach ($data['projects'] as $project): ?><article class="project-item"><div><h3><?= h($project['title']) ?></h3><p><?= h($project['summary']) ?></p><?php if ($project['url']): ?><a class="text-link" href="<?= h($project['url']) ?>" target="_blank" rel="noopener noreferrer">Abrir proyecto ↗</a><?php endif; ?></div><div class="inline-actions"><a class="text-link" href="<?= h($base('proyectos', ['edit' => $project['id']])) ?>">Editar</a><form method="post" data-confirm="¿Eliminar este proyecto de tu portafolio?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_project"><input type="hidden" name="project_id" value="<?= (int)$project['id'] ?>"><button class="text-button danger-text" type="submit">Eliminar</button></form></div></article><?php endforeach; ?>
                    <?php endif; ?>
                </section>
            </div>
            <?php break;

        case 'detail':
            $opportunity = $data['opportunity']; ?>
            <p class="back-link"><a class="text-link" href="<?= h($base('inicio')) ?>">← Volver a oportunidades</a></p>
            <article class="detail-layout"><div class="detail-main"><p class="eyebrow"><?= h($opportunity['organization']) ?> · <?= h($opportunity['category']) ?></p><h1><?= h($opportunity['title']) ?></h1><div class="detail-meta"><span><?= h($opportunity['location']) ?></span><span><?= h($modalityLabels[$opportunity['modality']] ?? $opportunity['modality']) ?></span><span>Cierra <?= h($formatDate($opportunity['closes_on'])) ?></span></div><section class="detail-copy"><h2>Sobre la oportunidad</h2><p><?= nl2br(h($opportunity['description'])) ?></p></section><?php if ($opportunity['requirements']): ?><section class="detail-copy"><h2>Lo que buscamos</h2><p><?= nl2br(h($opportunity['requirements'])) ?></p></section><?php endif; ?></div>
                <aside class="detail-aside"><div class="detail-fact"><span>Organización</span><strong><?= h($opportunity['organization']) ?></strong></div><div class="detail-fact"><span>Compensación</span><strong><?= h($opportunity['salary_range'] ?: 'A convenir') ?></strong></div><div class="detail-fact"><span>Fecha límite</span><strong><?= h($formatDate($opportunity['closes_on'])) ?></strong></div>
                    <?php if ($data['application']): ?><div class="notice notice-info">Ya enviaste tu postulación. Estado: <strong><?= h($statusLabels[$data['application']['status']] ?? 'En revisión') ?></strong>.</div><?php elseif ($user && $user['role'] === 'student'): ?><form method="post" class="apply-form"><?= csrf_field() ?><input type="hidden" name="action" value="apply"><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><label for="cover-letter">Mensaje para la organización <span class="optional">(opcional)</span></label><textarea id="cover-letter" name="cover_letter" rows="5" maxlength="1500" placeholder="Cuéntales por qué te interesa esta experiencia."></textarea><button class="button button-wide" type="submit">Enviar postulación</button></form><?php elseif (!$user): ?><a class="button button-wide" href="<?= h($base('login')) ?>">Inicia sesión para postularte</a><?php else: ?><p class="field-hint">Tu cuenta de organización puede administrar oportunidades desde su panel.</p><?php endif; ?>
                </aside>
            </article>
            <?php break;

        case 'my_applications': ?>
            <section class="page-heading"><div><p class="eyebrow">Sigue cada proceso en un solo lugar</p><h1>Mis postulaciones</h1><p>Consulta el estado y la fecha de envío de tus solicitudes.</p></div><span class="count-note"><?= count($data['applications']) ?> enviadas</span></section>
            <?php if (empty($data['applications'])): ?><div class="empty-state"><h2>Aún no tienes postulaciones</h2><p>Explora las oportunidades y encuentra una experiencia que vaya contigo.</p><a class="button" href="<?= h($base('inicio')) ?>">Explorar oportunidades</a></div><?php else: ?><div class="application-list"><?php foreach ($data['applications'] as $application): ?><article class="application-row"><div><span class="eyebrow"><?= h($application['organization']) ?></span><h2><a href="<?= h($base('detalle', ['id' => $application['opportunity_id']])) ?>"><?= h($application['title']) ?></a></h2><p><?= h($application['location']) ?> · <?= h($modalityLabels[$application['modality']] ?? $application['modality']) ?></p><p class="muted">Enviada <?= h($formatDate(substr($application['created_at'], 0, 10))) ?></p></div><span class="status status-<?= h($application['status']) ?>"><?= h($statusLabels[$application['status']] ?? $application['status']) ?></span></article><?php endforeach; ?></div><?php endif; ?>
            <?php break;

        case 'publisher': ?>
            <section class="page-heading"><div><p class="eyebrow"><?= h(publisher_organization_for((int)$user['id'])) ?> · espacio de organización</p><h1>Panel de empresa</h1><p>Publica vacantes y da seguimiento a quienes se interesan en tu equipo.</p></div><a class="button" href="<?= h($base('oportunidad-form')) ?>">Publicar oportunidad</a></section>
            <section class="management-section"><div class="section-heading"><div><h2>Tus oportunidades</h2><p>Solo tu organización puede editar estas publicaciones.</p></div><span class="count-note"><?= count($data['opportunities']) ?> en total</span></div>
                <?php if (empty($data['opportunities'])): ?><div class="empty-state"><h3>Publica tu primera oportunidad</h3><p>Describe el proyecto, las habilidades que buscas y la fecha límite.</p></div><?php else: ?><div class="table-wrap"><table><thead><tr><th scope="col">Oportunidad</th><th scope="col">Candidaturas</th><th scope="col">Cierre</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr></thead><tbody><?php foreach ($data['opportunities'] as $opportunity): ?><tr><td data-label="Oportunidad"><strong><?= h($opportunity['title']) ?></strong><span class="table-subline"><?= h($opportunity['category']) ?> · <?= h($opportunity['location']) ?></span></td><td data-label="Candidaturas"><?= (int)$opportunity['applicant_count'] ?></td><td data-label="Cierre"><?= h($formatDate($opportunity['closes_on'])) ?></td><td data-label="Estado"><span class="status status-<?= h($opportunity['status']) ?>"><?= h($statusLabels[$opportunity['status']] ?? $opportunity['status']) ?></span></td><td data-label="Acciones"><div class="table-actions"><a href="<?= h($base('postulaciones-recibidas', ['id' => $opportunity['id']])) ?>">Postulaciones</a><a href="<?= h($base('oportunidad-form', ['id' => $opportunity['id']])) ?>">Editar</a><?php if ($opportunity['status'] === 'open'): ?><form method="post" data-confirm="¿Cerrar esta oportunidad? Ya no aceptará nuevas postulaciones."><?= csrf_field() ?><input type="hidden" name="action" value="opportunity_state"><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><input type="hidden" name="state_action" value="close"><button class="text-button" type="submit">Cerrar</button></form><?php endif; ?><form method="post" data-confirm="¿Eliminar esta oportunidad? Dejará de aparecer para estudiantes."><?= csrf_field() ?><input type="hidden" name="action" value="opportunity_state"><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><input type="hidden" name="state_action" value="delete"><button class="text-button danger-text" type="submit">Eliminar</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
            </section>
            <?php break;

        case 'opportunity_form':
            $opportunity = $data['opportunity'] ?? [];
            $isAdmin = (bool)($data['admin'] ?? false); ?>
            <p class="back-link"><a class="text-link" href="<?= h($base($isAdmin ? 'admin' : 'publicador')) ?>">← Volver al panel</a></p>
            <section class="form-page-heading"><p class="eyebrow"><?= $opportunity ? 'Actualiza los detalles de tu publicación' : 'Comparte una experiencia profesional' ?></p><h1><?= h($pageTitle) ?></h1></section>
            <form method="post" class="form-panel content-form opportunity-editor">
                <?= csrf_field() ?><input type="hidden" name="action" value="save_opportunity"><?php if ($opportunity): ?><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><?php endif; ?>
                <?php if ($isAdmin && !$opportunity): ?><label for="owner_id">Organización responsable <span class="optional">(opcional)</span></label><select id="owner_id" name="owner_id"><option value="">Administración JobStart</option><?php foreach ($data['publishers'] as $publisher): ?><option value="<?= (int)$publisher['id'] ?>"><?= h($publisher['name']) ?> · <?= h($publisher['email']) ?></option><?php endforeach; ?></select><?php endif; ?>
                <div class="form-grid"><div class="field"><label for="title">Nombre de la oportunidad</label><input id="title" name="title" required minlength="5" maxlength="120" value="<?= h($opportunity['title'] ?? '') ?>"></div><div class="field"><label for="organization">Organización</label><input id="organization" name="organization" required minlength="2" maxlength="120" value="<?= h($opportunity['organization'] ?? ($data['organization'] ?? '')) ?>"></div><div class="field"><label for="category">Área profesional</label><input id="category" name="category" required minlength="2" maxlength="60" placeholder="Tecnología, diseño, comunicación…" value="<?= h($opportunity['category'] ?? '') ?>"></div><div class="field"><label for="location">Ubicación</label><input id="location" name="location" required minlength="2" maxlength="100" placeholder="Ciudad o Remoto · México" value="<?= h($opportunity['location'] ?? '') ?>"></div><div class="field"><label for="modality">Modalidad</label><select id="modality" name="modality" required><?php foreach ($modalityLabels as $key => $label): ?><option value="<?= h($key) ?>" <?= ($opportunity['modality'] ?? '') === $key ? 'selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?></select></div><div class="field"><label for="closes_on">Fecha límite</label><input id="closes_on" name="closes_on" type="date" required <?= empty($opportunity['closes_on']) || $opportunity['closes_on'] >= date('Y-m-d') ? 'min="' . h(date('Y-m-d')) . '"' : '' ?> value="<?= h($opportunity['closes_on'] ?? date('Y-m-d', strtotime('+21 days'))) ?>"></div></div>
                <label for="description">Descripción</label><textarea id="description" name="description" rows="7" minlength="30" maxlength="5000" required data-counter><?= h($opportunity['description'] ?? '') ?></textarea><span class="field-hint"><span data-count><?= mb_strlen((string)($opportunity['description'] ?? ''), 'UTF-8') ?></span> / 5,000 caracteres</span>
                <label for="requirements">Requisitos <span class="optional">(opcional)</span></label><textarea id="requirements" name="requirements" rows="4" maxlength="3000"><?= h($opportunity['requirements'] ?? '') ?></textarea>
                <label for="salary_range">Compensación o apoyo <span class="optional">(opcional)</span></label><input id="salary_range" name="salary_range" maxlength="80" placeholder="Ej. Apoyo mensual de $5,000 MXN" value="<?= h($opportunity['salary_range'] ?? '') ?>">
                <div class="form-actions"><button class="button" type="submit">Guardar oportunidad</button><a class="button button-quiet" href="<?= h($base($isAdmin ? 'admin' : 'publicador')) ?>">Cancelar</a></div>
            </form>
            <?php break;

        case 'received_applications': ?>
            <p class="back-link"><a class="text-link" href="<?= h($base($user['role'] === 'admin' ? 'admin' : 'publicador')) ?>">← Volver al panel</a></p>
            <section class="page-heading"><div><p class="eyebrow"><?= h($data['opportunity']['organization']) ?></p><h1><?= h($data['opportunity']['title']) ?></h1><p>Revisa cada perfil y actualiza el estado de las candidaturas.</p></div><span class="count-note"><?= count($data['applications']) ?> postulaciones</span></section>
            <?php if (empty($data['applications'])): ?><div class="empty-state"><h2>Todavía no hay postulaciones</h2><p>Cuando una persona estudiante se postule, aparecerá aquí.</p></div><?php else: ?><div class="application-list"><?php foreach ($data['applications'] as $application): ?><article class="received-row"><div class="student-initial" aria-hidden="true"><?= h(mb_substr($application['student_name'], 0, 1, 'UTF-8')) ?></div><div class="received-main"><h2><?= h($application['student_name']) ?></h2><p><?= h($application['student_email']) ?> · Enviada <?= h($formatDate(substr($application['created_at'], 0, 10))) ?></p><p class="cover-excerpt"><?= h($application['cover_letter'] ?: 'La persona no agregó un mensaje de presentación.') ?></p><a class="text-link" href="<?= h($base('postulante', ['id' => $application['id']])) ?>">Ver perfil y portafolio</a></div><div class="received-actions"><span class="status status-<?= h($application['status']) ?>"><?= h($statusLabels[$application['status']] ?? $application['status']) ?></span><?php if ($application['status'] === 'pending'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="application_status"><input type="hidden" name="application_id" value="<?= (int)$application['id'] ?>"><input type="hidden" name="opportunity_id" value="<?= (int)$data['opportunity']['id'] ?>"><input type="hidden" name="status" value="accepted"><button class="text-button success-text" type="submit">Aceptar</button></form><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="application_status"><input type="hidden" name="application_id" value="<?= (int)$application['id'] ?>"><input type="hidden" name="opportunity_id" value="<?= (int)$data['opportunity']['id'] ?>"><input type="hidden" name="status" value="rejected"><button class="text-button danger-text" type="submit">Rechazar</button></form><?php endif; ?></div></article><?php endforeach; ?></div><?php endif; ?>
            <?php break;

        case 'applicant':
            $applicant = $data['application']; ?>
            <p class="back-link"><a class="text-link" href="<?= h($base('postulaciones-recibidas', ['id' => $applicant['opportunity_id']])) ?>">← Volver a las postulaciones</a></p>
            <section class="profile-card"><div class="profile-top"><div class="student-initial large" aria-hidden="true"><?= h(mb_substr($applicant['name'], 0, 1, 'UTF-8')) ?></div><div><p class="eyebrow">Postulación a <?= h($applicant['opportunity_title']) ?></p><h1><?= h($applicant['name']) ?></h1><a class="text-link" href="mailto:<?= h($applicant['email']) ?>"><?= h($applicant['email']) ?></a></div><span class="status status-<?= h($applicant['status']) ?>"><?= h($statusLabels[$applicant['status']] ?? $applicant['status']) ?></span></div>
                <section class="detail-copy"><h2>Acerca de</h2><p><?= $applicant['bio'] !== '' ? nl2br(h($applicant['bio'])) : 'Aún no agregó una biografía.' ?></p></section>
                <section class="detail-copy"><h2>Habilidades</h2><?php if ($applicant['skills']): ?><ul class="skill-list"><?php foreach ($applicant['skills'] as $skill): ?><li><?= h($skill) ?></li><?php endforeach; ?></ul><?php else: ?><p>Sin habilidades registradas.</p><?php endif; ?></section>
                <section class="detail-copy"><h2>Portafolio</h2><?php if ($applicant['projects']): ?><div class="applicant-projects"><?php foreach ($applicant['projects'] as $project): ?><article><h3><?= h($project['title']) ?></h3><p><?= h($project['summary']) ?></p><?php if ($project['url']): ?><a class="text-link" href="<?= h($project['url']) ?>" target="_blank" rel="noopener noreferrer">Abrir proyecto ↗</a><?php endif; ?></article><?php endforeach; ?></div><?php else: ?><p>Sin proyectos publicados.</p><?php endif; ?></section>
                <section class="detail-copy"><h2>Enlaces profesionales</h2><?php if ($applicant['links']): ?><ul class="link-list"><?php foreach ($applicant['links'] as $link): ?><li><a class="text-link" href="<?= h($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= h($link['label']) ?> ↗</a></li><?php endforeach; ?></ul><?php else: ?><p>Sin enlaces registrados.</p><?php endif; ?></section>
            </section>
            <?php break;

        case 'admin': ?>
            <section class="page-heading"><div><p class="eyebrow">Control global de JobStart</p><h1>Administración</h1><p>Gestiona publicaciones y postulaciones de todas las organizaciones.</p></div><a class="button" href="<?= h($base('oportunidad-form')) ?>">Crear oportunidad</a></section>
            <section class="management-section"><div class="section-heading"><div><h2>Oportunidades</h2><p>Eliminarlas las oculta del catálogo y conserva el historial.</p></div><span class="count-note"><?= count($data['opportunities']) ?> visibles</span></div>
                <div class="table-wrap"><table><thead><tr><th scope="col">Publicación</th><th scope="col">Empresa</th><th scope="col">Candidaturas</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr></thead><tbody><?php foreach ($data['opportunities'] as $opportunity): ?><tr><td data-label="Publicación"><strong><?= h($opportunity['title']) ?></strong><span class="table-subline">Cierra <?= h($formatDate($opportunity['closes_on'])) ?></span></td><td data-label="Empresa"><?= h($opportunity['organization']) ?><span class="table-subline"><?= h($opportunity['publisher_name']) ?></span></td><td data-label="Candidaturas"><?= (int)$opportunity['applicant_count'] ?></td><td data-label="Estado"><span class="status status-<?= h($opportunity['status']) ?>"><?= h($statusLabels[$opportunity['status']] ?? $opportunity['status']) ?></span></td><td data-label="Acciones"><div class="table-actions"><a href="<?= h($base('postulaciones-recibidas', ['id' => $opportunity['id']])) ?>">Postulaciones</a><a href="<?= h($base('oportunidad-form', ['id' => $opportunity['id']])) ?>">Editar</a><?php if ($opportunity['status'] === 'open'): ?><form method="post" data-confirm="¿Cerrar esta oportunidad?"><?= csrf_field() ?><input type="hidden" name="action" value="opportunity_state"><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><input type="hidden" name="state_action" value="close"><button class="text-button" type="submit">Cerrar</button></form><?php endif; ?><form method="post" data-confirm="¿Eliminar esta publicación del catálogo?"><?= csrf_field() ?><input type="hidden" name="action" value="opportunity_state"><input type="hidden" name="opportunity_id" value="<?= (int)$opportunity['id'] ?>"><input type="hidden" name="state_action" value="delete"><button class="text-button danger-text" type="submit">Eliminar</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
            </section>
            <section class="management-section"><div class="section-heading"><div><h2>Postulaciones</h2><p>Vista global de candidaturas y cambios de estado.</p></div><span class="count-note"><?= count($data['applications']) ?> registros</span></div>
                <?php if (empty($data['applications'])): ?><div class="empty-state compact"><p>No hay postulaciones registradas.</p></div><?php else: ?><div class="table-wrap"><table><thead><tr><th scope="col">Estudiante</th><th scope="col">Oportunidad</th><th scope="col">Empresa</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr></thead><tbody><?php foreach ($data['applications'] as $application): ?><tr><td data-label="Estudiante"><strong><?= h($application['student_name']) ?></strong><span class="table-subline"><?= h($application['student_email']) ?></span></td><td data-label="Oportunidad"><?= h($application['opportunity_title']) ?></td><td data-label="Empresa"><?= h($application['organization']) ?></td><td data-label="Estado"><span class="status status-<?= h($application['status']) ?>"><?= h($statusLabels[$application['status']] ?? $application['status']) ?></span></td><td data-label="Acciones"><div class="table-actions"><a href="<?= h($base('postulante', ['id' => $application['id']])) ?>">Perfil</a><?php if ($application['status'] === 'pending'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="application_status"><input type="hidden" name="application_id" value="<?= (int)$application['id'] ?>"><input type="hidden" name="opportunity_id" value="<?= (int)$application['opportunity_id'] ?>"><input type="hidden" name="status" value="accepted"><button class="text-button success-text" type="submit">Aceptar</button></form><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="application_status"><input type="hidden" name="application_id" value="<?= (int)$application['id'] ?>"><input type="hidden" name="opportunity_id" value="<?= (int)$application['opportunity_id'] ?>"><input type="hidden" name="status" value="rejected"><button class="text-button danger-text" type="submit">Rechazar</button></form><?php endif; ?></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
            </section>
            <?php break;

        case 'forbidden': ?>
            <section class="empty-state error-state"><p class="eyebrow">Permisos de cuenta</p><h1>Esta sección no está disponible para tu rol.</h1><p>Regresa a tu espacio de trabajo para continuar.</p><a class="button" href="<?= h($base(route_home_for_role($user))) ?>">Volver</a></section>
            <?php break;

        case 'error': ?>
            <section class="empty-state error-state"><p class="eyebrow">JobStart</p><h1><?= h($pageTitle) ?></h1><p><?= h($data['message'] ?? 'No se pudo completar la solicitud.') ?></p><a class="button" href="<?= h($base('inicio')) ?>">Volver al inicio</a></section>
            <?php break;
    endswitch; ?>
</main>
<footer class="site-footer"><div class="footer-inner"><a class="brand footer-brand" href="<?= h($base('inicio')) ?>"><span class="brand-mark" aria-hidden="true"><span></span><span></span></span><span>JobStart</span></a><p>Una comunidad de talento que comienza su carrera profesional.</p><span>Proyecto académico · <?= date('Y') ?></span></div></footer>
</body>
</html>
