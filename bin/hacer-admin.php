<?php
/**
 * Da permiso de administrador a una cuenta ya registrada.
 * Uso: php bin/hacer-admin.php correo@ejemplo.com
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../app/bootstrap.php';

$email = $argv[1] ?? '';
$pdo   = Database::conectar();
if ($email === '' || $pdo === null) {
    exit($email === '' ? "Uso: php bin/hacer-admin.php correo@ejemplo.com\n" : "No se pudo conectar a la base de datos.\n");
}

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
$id = $stmt->fetchColumn();
if (!$id) {
    exit("No hay ninguna cuenta con ese correo. Registrala primero en el sitio.\n");
}
$pdo->prepare("UPDATE usuarios SET rol = 'admin' WHERE id = ?")->execute([$id]);
echo "Listo: $email ya puede entrar al panel de administración.\n";
