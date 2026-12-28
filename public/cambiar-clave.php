<?php
/** Primer ingreso con una contraseña temporal: la persona elige la suya. */
require __DIR__ . '/../app/bootstrap.php';

if (empty($_SESSION['cambiar_clave'])) {
    redirigir('index.php');
}

$datos = [$_SESSION['usuario_nombre'], $_SESSION['usuario_usuario'], $_SESSION['usuario_email']];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave     = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $debilidad = Clave::debilidad($clave, $datos);
    $pdo       = Database::conectar();
    if (!csrf_valido()) {
        $error = 'El formulario venció. Por favor, intentá de nuevo.';
    } elseif ($debilidad !== '') {
        $error = Clave::MOTIVOS[$debilidad];
    } elseif ($pdo === null) {
        $error = 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.';
    } elseif (!(new Auth($pdo))->cambiarClave((int) $_SESSION['usuario_id'], $clave)) {
        $error = 'Elegí una contraseña distinta de la temporal.';
    } else {
        redirigir(volver(Auth::tienePanel() ? 'admin/' : 'index.php'));
    }
}

vista('auth/cambiar-clave', compact('error', 'datos'));
