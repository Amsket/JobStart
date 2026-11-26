<?php
declare(strict_types=1);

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
    if ((int)$pdo->query('PRAGMA user_version')->fetchColumn() >= 1) {
        return;
    }

    $pdo->exec(<<<'SQL'
CREATE TABLE users (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL CHECK(length(trim(name)) BETWEEN 2 AND 100),
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL CHECK(role IN ('student', 'publisher', 'admin')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE student_profiles (
    user_id INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    bio TEXT NOT NULL DEFAULT '' CHECK(length(bio) <= 1200),
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE student_skills (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    name TEXT NOT NULL CHECK(length(trim(name)) BETWEEN 1 AND 50),
    UNIQUE(user_id, name)
);
CREATE TABLE professional_links (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    label TEXT NOT NULL CHECK(length(trim(label)) BETWEEN 1 AND 30),
    url TEXT NOT NULL CHECK(length(url) <= 300),
    UNIQUE(user_id, label)
);
CREATE TABLE publisher_profiles (
    user_id INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    organization TEXT NOT NULL CHECK(length(trim(organization)) BETWEEN 2 AND 120),
    website TEXT NOT NULL DEFAULT '' CHECK(length(website) <= 300)
);
CREATE TABLE portfolio_projects (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title TEXT NOT NULL CHECK(length(trim(title)) BETWEEN 2 AND 100),
    summary TEXT NOT NULL CHECK(length(trim(summary)) BETWEEN 2 AND 700),
    url TEXT NOT NULL DEFAULT '' CHECK(length(url) <= 300),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX portfolio_projects_user_idx ON portfolio_projects(user_id, created_at DESC);
CREATE TABLE opportunities (
    id INTEGER PRIMARY KEY,
    owner_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title TEXT NOT NULL CHECK(length(trim(title)) BETWEEN 5 AND 120),
    organization TEXT NOT NULL CHECK(length(trim(organization)) BETWEEN 2 AND 120),
    category TEXT NOT NULL CHECK(length(trim(category)) BETWEEN 2 AND 60),
    location TEXT NOT NULL CHECK(length(trim(location)) BETWEEN 2 AND 100),
    modality TEXT NOT NULL CHECK(modality IN ('remoto', 'hibrido', 'presencial')),
    description TEXT NOT NULL CHECK(length(trim(description)) BETWEEN 30 AND 5000),
    requirements TEXT NOT NULL DEFAULT '' CHECK(length(requirements) <= 3000),
    salary_range TEXT NOT NULL DEFAULT '' CHECK(length(salary_range) <= 80),
    closes_on TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'open' CHECK(status IN ('open', 'closed', 'deleted')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX opportunities_catalog_idx ON opportunities(status, closes_on, category, modality);
CREATE INDEX opportunities_owner_idx ON opportunities(owner_id, created_at DESC);
CREATE TABLE applications (
    id INTEGER PRIMARY KEY,
    student_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    opportunity_id INTEGER NOT NULL REFERENCES opportunities(id) ON DELETE CASCADE,
    cover_letter TEXT NOT NULL DEFAULT '' CHECK(length(cover_letter) <= 1500),
    status TEXT NOT NULL DEFAULT 'pending' CHECK(status IN ('pending', 'accepted', 'rejected')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(student_id, opportunity_id)
);
CREATE INDEX applications_student_idx ON applications(student_id, created_at DESC);
CREATE INDEX applications_opportunity_idx ON applications(opportunity_id, status, created_at DESC);
PRAGMA user_version = 1;
SQL);
}

function transaction(callable $callback, bool $immediate = false): mixed
{
    $pdo = db();
    $pdo->exec($immediate ? 'BEGIN IMMEDIATE' : 'BEGIN');
    try {
        $result = $callback($pdo);
        $pdo->commit();
        return $result;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
