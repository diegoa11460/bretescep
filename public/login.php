<?php
require __DIR__ . '/../app/bootstrap.php';

if (Auth::autenticado()) {
    redirigir('index.php');
}

$pdo = Database::conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        redirigir('login.php?error=sesion');
    }
    if ($pdo === null) {
        redirigir('login.php?error=db');
    }

    $usuario  = campo('usuario');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($usuario === '' || $password === '') {
        redirigir('login.php?error=campos');
    }

    try {
        $auth = new Auth($pdo);
        if ($auth->bloqueado()) {
            redirigir('login.php?error=intentos');
        }
        $ok = $auth->ingresar($usuario, $password);
    } catch (PDOException $e) {
        error_log('Error en autenticación: ' . $e->getMessage());
        redirigir('login.php?error=db');
    }
    if (!$ok) {
        redirigir('login.php?error=credenciales');
    }
    $volver = $_SESSION['volver'] ?? (Auth::tienePanel() ? 'admin/' : 'index.php');
    unset($_SESSION['volver']);
    redirigir($volver);
}

$errores = [
    'credenciales'   => 'Usuario/correo o contraseña incorrectos.',
    'campos'         => 'Por favor, completá todos los campos requeridos.',
    'existe'         => 'El nombre de usuario o correo electrónico ya se encuentra registrado.',
    'email_invalido' => 'El formato de correo electrónico ingresado no es válido.',
    'pass_corta'     => 'La contraseña debe tener un mínimo de 8 caracteres.',
    'pass_distinta'  => 'Las contraseñas no coinciden. Escribí la misma en los dos campos.',
    'acepto'         => 'Para crear la cuenta tenés que aceptar que guardemos tus datos.',
    'intentos'       => 'Demasiados intentos fallidos. Esperá 15 minutos y probá de nuevo.',
    'google'         => 'No se pudo autenticar con Google. Por favor, intentá nuevamente.',
    'sesion'         => 'El formulario venció. Por favor, intentá de nuevo.',
    'db'             => 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.',
];

$modo          = ($_GET['modo'] ?? '') === 'registro' ? 'registro' : 'login';
$mensaje_exito = '';
$error         = '';

if (($_GET['registro'] ?? '') === '1') {
    $mensaje_exito = '¡Cuenta creada con éxito! Ya podés iniciar sesión con tus credenciales.';
} elseif (($_GET['logout'] ?? '') === '1') {
    $mensaje_exito = 'Has cerrado sesión correctamente. ¡Hasta pronto!';
}

if (is_string($_GET['error'] ?? null)) {
    $error = $errores[$_GET['error']] ?? 'Ocurrió un inconveniente. Por favor, intentá de nuevo.';
} elseif ($pdo === null) {
    $error = $errores['db'];
}

vista('auth/login', compact('modo', 'mensaje_exito', 'error'));
