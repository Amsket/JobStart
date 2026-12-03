<?php
declare(strict_types=1);

const JOBSTART_SCHEMA_VERSION = 2;

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $path = getenv('JOBSTART_DB') ?: dirname(__DIR__) . '/storage/jobstart.sqlite';
    $directory = dirname($path);
    if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
        throw new RuntimeException('No se pudo preparar el directorio de datos.');
    }

    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA busy_timeout = 5000');
    if ($path !== ':memory:') {
        $pdo->exec('PRAGMA journal_mode = WAL');
    }
    create_schema($pdo);
    return $pdo;
}

function create_schema(PDO $pdo): void
{
    $version = (int)$pdo->query('PRAGMA user_version')->fetchColumn();
    if ($version > JOBSTART_SCHEMA_VERSION) {
        throw new RuntimeException('La base de datos fue creada por una versión más reciente de JobStart.');
    }
    if ($version === JOBSTART_SCHEMA_VERSION) {
        return;
    }

    // Use SQL transaction commands consistently; PDO::commit() cannot finish a
    // transaction that was started with exec('BEGIN').
    $pdo->exec('BEGIN IMMEDIATE');
    try {
        $version = (int)$pdo->query('PRAGMA user_version')->fetchColumn();
        if ($version === 0) {
            $schema = file_get_contents(dirname(__DIR__) . '/database/schema.sql');
            if (!is_string($schema)) {
                throw new RuntimeException('No se pudo leer database/schema.sql.');
            }
            $pdo->exec($schema);
        } elseif ($version === 1) {
            migrate_schema_v1_to_v2($pdo);
        } elseif ($version !== JOBSTART_SCHEMA_VERSION) {
            throw new RuntimeException('Versión de esquema no compatible.');
        }
        $pdo->exec('COMMIT');
    } catch (Throwable $error) {
        try {
            $pdo->exec('ROLLBACK');
        } catch (Throwable) {
            // Keep the schema or migration error as the reported failure.
        }
        throw $error;
    }
}

function migrate_schema_v1_to_v2(PDO $pdo): void
{
    $columns = $pdo->query('PRAGMA table_info(opportunities)')->fetchAll();
    $has = array_column($columns, 'name');
    if (!in_array('opportunity_type', $has, true)) {
        $pdo->exec("ALTER TABLE opportunities ADD COLUMN opportunity_type TEXT NOT NULL DEFAULT 'proyecto' CHECK(opportunity_type IN ('practica', 'proyecto', 'servicio_social', 'voluntariado'))");
    }
    if (!in_array('technologies', $has, true)) {
        $pdo->exec("ALTER TABLE opportunities ADD COLUMN technologies TEXT NOT NULL DEFAULT '' CHECK(length(technologies) <= 500)");
    }
    if (in_array('salary_range', $has, true)) {
        $pdo->exec('ALTER TABLE opportunities DROP COLUMN salary_range');
    }
    $demoTags = $pdo->prepare('UPDATE opportunities SET opportunity_type = ?, technologies = ? WHERE title = ? AND technologies = \'\'');
    foreach ([
        ['practica', 'PHP, SQL, SQLite', 'Practicante de desarrollo PHP'],
        ['proyecto', 'SQL, Excel, Investigación', 'Asistente de investigación de datos'],
        ['proyecto', 'Figma, UX, Accesibilidad', 'Diseñador de producto junior'],
        ['practica', 'Comunicación, Redacción, Redes sociales', 'Practicante de comunicación digital'],
        ['proyecto', 'Excel, Documentación, Análisis', 'Analista de operaciones estudiantil'],
        ['voluntariado', 'Sustentabilidad, Trabajo de campo, Investigación', 'Colaborador de proyectos ambientales'],
        ['proyecto', 'Investigación, SQL', 'Vacante cerrada de muestra'],
    ] as [$type, $technologies, $title]) {
        $demoTags->execute([$type, $technologies, $title]);
    }
    $pdo->exec('CREATE INDEX IF NOT EXISTS opportunities_filters_idx ON opportunities(status, opportunity_type, closes_on)');
    $pdo->exec('PRAGMA user_version = 2');
}

function transaction(callable $callback, bool $immediate = false): mixed
{
    $pdo = db();
    $pdo->exec($immediate ? 'BEGIN IMMEDIATE' : 'BEGIN');
    try {
        $result = $callback($pdo);
        $pdo->exec('COMMIT');
        return $result;
    } catch (Throwable $error) {
        try {
            $pdo->exec('ROLLBACK');
        } catch (Throwable) {
            // Preserve the original exception if SQLite already ended the transaction.
        }
        throw $error;
    }
}
