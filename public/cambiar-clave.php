<?php
/** Primer ingreso con una contraseña temporal: la persona elige la suya. */
require __DIR__ . '/../app/bootstrap.php';

if (empty($_SESSION['cambiar_clave'])) {
    redirigir('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $pdo   = Database::conectar();
    if (!csrf_valido()) {
        $error = 'El formulario venció. Por favor, intentá de nuevo.';
    } elseif (strlen($clave) < 8) {
        $error = 'La contraseña debe tener un mínimo de 8 caracteres.';
    } elseif ($pdo === null) {
        $error = 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.';
    } elseif (!(new Auth($pdo))->cambiarClave((int) $_SESSION['usuario_id'], $clave)) {
        $error = 'Elegí una contraseña distinta de la temporal.';
    } else {
        redirigir(Auth::tienePanel() ? 'admin/' : 'index.php');
    }
}

vista('auth/cambiar-clave', ['error' => $error]);
