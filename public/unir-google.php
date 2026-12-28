<?php
/** El correo de Google ya tenía una cuenta: se pide su contraseña una sola vez para unirlas. */
require __DIR__ . '/../app/bootstrap.php';

$google = $_SESSION['google_unir'] ?? null;
if (!$google || ($google['hora'] ?? 0) < time() - 600) {
    unset($_SESSION['google_unir']);
    redirigir('login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $pdo   = Database::conectar();
    if (!csrf_valido()) {
        $error = 'El formulario venció. Por favor, intentá de nuevo.';
    } elseif ($pdo === null) {
        $error = 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.';
    } else {
        $auth = new Auth($pdo);
        if ($auth->bloqueado()) {
            $error = 'Demasiados intentos fallidos. Esperá 15 minutos y probá de nuevo.';
        } elseif (!$auth->unirConGoogle($google['id'], $google['email'], $clave)) {
            $error = 'La contraseña no es correcta.';
        } else {
            unset($_SESSION['google_unir']);
            redirigir(Auth::destino());
        }
    }
}

vista('auth/unir-google', ['error' => $error, 'email' => $google['email']]);
