<?php
declare(strict_types=1);

function seed_demo_data(): void
{
    $seed = file_get_contents(dirname(__DIR__) . '/database/seed.sql');
    if (!is_string($seed)) {
        throw new RuntimeException('No se pudo leer database/seed.sql.');
    }

    transaction(function (PDO $pdo) use ($seed): void {
        // The second request to initialize the same empty database waits on this
        // lock and sees the committed users count instead of inserting twice.
        if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
            return;
        }
        $pdo->exec($seed);
    }, true);
}
