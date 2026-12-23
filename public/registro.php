<?php
require __DIR__ . '/../app/bootstrap.php';

const FORMULARIO = 'login.php?modo=registro';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir(FORMULARIO);
}
if (!csrf_valido()) {
    redirigir(FORMULARIO . '&error=sesion');
}

$nombre   = campo('nombre');
$email    = campo('email');
$usuario  = campo('usuario');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

if ($nombre === '' || $email === '' || $usuario === '' || $password === '') {
    redirigir(FORMULARIO . '&error=campos');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirigir(FORMULARIO . '&error=email_invalido');
}
if (strlen($password) < 8) {
    redirigir(FORMULARIO . '&error=pass_corta');
}

$pdo = Database::conectar();
if ($pdo === null) {
    redirigir(FORMULARIO . '&error=db');
}

try {
    $creado = (new Auth($pdo))->registrar($nombre, $email, $usuario, $password);
} catch (PDOException $e) {
    error_log('Error en registro: ' . $e->getMessage());
    redirigir(FORMULARIO . '&error=db');
}
redirigir($creado ? 'login.php?registro=1' : FORMULARIO . '&error=existe');
