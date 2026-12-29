<?php
// Viene de querer comprar: después de entrar vuelve a la Tienda, con el carrito abierto
if (($_GET['volver'] ?? '') === 'tienda') {
    $_SESSION['volver'] = Pedidos::CARRITO;
}
if (Auth::autenticado()) {
    redirigir(volver('./'));
}

$pdo = Database::conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        redirigir('login?error=sesion');
    }
    if ($pdo === null) {
        redirigir('login?error=db');
    }

    $usuario  = campo('usuario');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($usuario === '' || $password === '') {
        redirigir('login?error=campos');
    }

    try {
        $auth = new Auth($pdo);
        if ($auth->bloqueado()) {
            redirigir('login?error=intentos');
        }
        $ok = $auth->ingresar($usuario, $password);
    } catch (PDOException $e) {
        error_log('Error en autenticación: ' . $e->getMessage());
        redirigir('login?error=db');
    }
    if (!$ok) {
        redirigir('login?error=credenciales');
    }
    redirigir(Auth::destino());
}

$errores = [
    'credenciales'   => 'Usuario/correo o contraseña incorrectos.',
    'campos'         => 'Por favor, completá todos los campos requeridos.',
    'existe'         => 'El nombre de usuario o correo electrónico ya se encuentra registrado.',
    'usuario_invalido' => 'El usuario tiene que tener de 3 a 50 letras o números, sin espacios ni acentos.',
    'nombre_largo'   => 'El nombre puede tener hasta 100 letras.',
    'email_invalido' => 'El formato de correo electrónico ingresado no es válido.',
    ...Clave::MOTIVOS,
    'pass_distinta'  => 'Las contraseñas no coinciden. Escribí la misma en los dos campos.',
    'acepto'         => 'Para crear la cuenta tenés que aceptar que guardemos tus datos.',
    'intentos'       => 'Demasiados intentos fallidos. Esperá 15 minutos y probá de nuevo.',
    'limite'         => 'Se crearon muchas cuentas seguidas desde tu conexión. Esperá una hora y probá de nuevo.',
    'google'         => 'No se pudo autenticar con Google. Por favor, intentá nuevamente.',
    'sesion'         => 'El formulario venció. Por favor, intentá de nuevo.',
    'db'             => 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.',
];

$modo          = ($_GET['modo'] ?? '') === 'registro' ? 'registro' : 'login';
$mensaje_exito = '';
$error         = '';

if (($_GET['logout'] ?? '') === '1') {
    $mensaje_exito = 'Has cerrado sesión correctamente. ¡Hasta pronto!';
} elseif (($_GET['cuenta'] ?? '') === 'borrada') {
    $mensaje_exito = 'Tu cuenta quedó borrada.';
}

if (is_string($_GET['error'] ?? null)) {
    $error = $errores[$_GET['error']] ?? 'Ocurrió un inconveniente. Por favor, intentá de nuevo.';
} elseif ($pdo === null) {
    $error = $errores['db'];
}

$comprando = ($_SESSION['volver'] ?? '') === Pedidos::CARRITO;
// Acaba de registrarse o de cambiar la contraseña que olvidó: se le avisa y se deja puesto su usuario
$recien = $_SESSION['recien'] ?? null;
unset($_SESSION['recien']);

vista('auth/login', compact('modo', 'mensaje_exito', 'error', 'comprando', 'recien'));
