<?php
/** Cada persona maneja su cuenta: datos, contraseña y borrado. */
require __DIR__ . '/../app/bootstrap.php';

if (!Auth::autenticado()) {
    $_SESSION['volver'] = 'mi-cuenta.php';
    redirigir('login.php');
}
$id     = (int) $_SESSION['usuario_id'];
$pdo    = Database::conectar();
$cuenta = $pdo ? Cuenta::buscar($pdo, $id) : null;
if ($pdo && !$cuenta) {
    // La borró un administrador mientras la sesión seguía abierta
    Auth::salir();
    redirigir('login.php');
}

$errores = [];
if ($cuenta && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth   = new Auth($pdo);
    $accion = campo('accion');
    $texto  = fn(string $campo) => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

    // Antes de tocar la contraseña o borrar la cuenta: ¿es la misma persona o alguien que encontró la sesión abierta?
    $comprobar = function () use ($auth, $cuenta, $id, $texto): string {
        if (!$cuenta['con_clave']) {
            return Auth::recienConGoogle() ? '' : 'Primero confirmá con Google que sos vos.';
        }
        if ($auth->bloqueado()) {
            return 'Demasiados intentos fallidos. Esperá 15 minutos y probá de nuevo.';
        }
        return $auth->confirmarClave($id, $texto('actual')) ? '' : 'Tu contraseña actual no es correcta.';
    };

    // Si algo falla, el formulario vuelve con lo que había escrito
    if ($accion === 'datos') {
        $cuenta = ['nombre' => campo_linea('nombre', 100), 'telefono' => campo_linea('telefono', 50), 'ciudad' => campo_linea('ciudad', 100)] + $cuenta;
    }

    if (!csrf_valido()) {
        $errores[$accion] = 'El formulario venció. Por favor, intentá de nuevo.';
    } elseif ($accion === 'datos') {
        if ($cuenta['nombre'] === '') {
            $errores['datos'] = 'Escribí tu nombre.';
        } elseif ($cuenta['telefono'] !== '' && strlen(preg_replace('/\D/', '', $cuenta['telefono'])) < 6) {
            $errores['datos'] = 'Escribí tu teléfono completo, o dejalo vacío.';
        } else {
            Cuenta::guardar($pdo, $id, $cuenta['nombre'], $cuenta['telefono'], $cuenta['ciudad']);
            avisar('Tus datos quedaron guardados.');
            redirigir('mi-cuenta.php');
        }
    } elseif ($accion === 'clave' && $cuenta['con_clave']) {
        $nueva     = $texto('password');
        $debilidad = Clave::debilidad($nueva, [$cuenta['nombre'], $cuenta['usuario'], $cuenta['email']]);
        if ($debilidad !== '') {
            $errores['clave'] = Clave::MOTIVOS[$debilidad];
        } elseif ($nueva !== $texto('password2')) {
            $errores['clave'] = 'Las contraseñas no coinciden. Escribí la misma en los dos campos.';
        } elseif (($error = $comprobar()) !== '') {
            $errores['clave'] = $error;
        } elseif (!$auth->cambiarClave($id, $nueva)) {
            $errores['clave'] = 'Elegí una contraseña distinta de la que ya tenés.';
        } else {
            avisar('Tu contraseña quedó cambiada. Si tenías la cuenta abierta en otro aparato, ahí se cerró.');
            redirigir('mi-cuenta.php');
        }
    } elseif ($accion === 'borrar') {
        $error = $comprobar();
        // Quien entra con Google no escribe una contraseña: sin esto, un toque de más borraría la cuenta
        if ($error === '' && !$cuenta['con_clave'] && campo('entiendo') !== '1') {
            $error = 'Marcá la casilla para confirmar que querés borrar tu cuenta.';
        }
        if ($error === '' && !Cuenta::borrar($pdo, $id)) {
            $error = 'Esta cuenta la tiene que borrar un administrador.';
        }
        if ($error === '') {
            Auth::salir();
            redirigir('login.php?cuenta=borrada');
        }
        $errores['borrar'] = $error;
    }
}

$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
$pendientes = $cuenta ? count(array_filter(Pedidos::deUsuario($pdo, $id), fn($p) => $p['estado'] === 'pendiente')) : 0;

vista('partials/head', ['titulo' => 'Mi cuenta | Bretes Y Cepos Py', 'css' => ['clave.css']]);
vista('partials/header');
vista('mi-cuenta', compact('cuenta', 'errores', 'aviso', 'pendientes') + ['confirmado' => $_GET['confirmado'] ?? '']);
vista('partials/footer');
vista('partials/scripts', ['js' => ['login.js']]);
