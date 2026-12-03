<?php
declare(strict_types=1);

$storagePath = dirname(__DIR__) . '/storage';
if (is_link($storagePath)) {
    fwrite(STDERR, "La carpeta storage es un enlace simbólico; no se modificó.\n");
    exit(1);
}
if (!is_dir($storagePath) && !@mkdir($storagePath, 0700) && !is_dir($storagePath)) {
    fwrite(STDERR, "No se pudo crear la carpeta storage para la demostración.\n");
    exit(1);
}

$storage = realpath($storagePath);
$target = $storage === false ? '' : $storage . DIRECTORY_SEPARATOR . 'demo.sqlite';
if ($storage === false || dirname($target) !== $storage || basename($target) !== 'demo.sqlite') {
    fwrite(STDERR, "No se pudo validar la ruta fija de la base de demostración.\n");
    exit(1);
}

clearstatcache(true, $target);
if (is_link($target)) {
    fwrite(STDERR, "La ruta de demostración es un enlace simbólico; no se modificó.\n");
    exit(1);
}
if (file_exists($target) && !is_file($target)) {
    fwrite(STDERR, "La ruta de demostración no es un archivo regular; no se modificó.\n");
    exit(1);
}

if (is_file($target) && !unlink($target)) {
    fwrite(STDERR, "No se pudo reiniciar storage/demo.sqlite.\n");
    exit(1);
}

putenv('JOBSTART_DB=' . $target);
require dirname(__DIR__) . '/app/bootstrap.php';

$users = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$opportunities = (int)db()->query("SELECT COUNT(*) FROM opportunities WHERE status != 'deleted'")->fetchColumn();
fwrite(STDOUT, "Base de demostración reiniciada: storage/demo.sqlite ({$users} cuentas, {$opportunities} oportunidades).\n");
