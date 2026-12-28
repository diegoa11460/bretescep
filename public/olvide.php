<?php
/**
 * Olvidé mi contraseña. Elige cómo recuperarla: por WhatsApp, y el administrador le da una temporal desde Usuarios,
 * o por correo: 1) su correo, 2) el código que le llega, 3) la contraseña nueva. El avance queda en la sesión.
 */
require __DIR__ . '/../app/bootstrap.php';

if (Auth::autenticado()) {
    redirigir('mi-cuenta.php');
}
$por_correo = Correo::disponible();

// Desde que empieza tiene media hora. Después, o si toca "Usar otro correo", vuelve al principio
$avance = $_SESSION['olvide'] ?? null;
if (isset($_GET['otro']) || ($avance && $avance['desde'] < time() - 1800)) {
    unset($_SESSION['olvide']);
    $avance = null;
}
// Volvió a tocar "¿Olvidaste tu contraseña?", o eligió por correo: empieza de nuevo. Si ya pidió un código que todavía sirve,
// puede ir a escribirlo. Si había dejado a medias la contraseña nueva, tiene que volver a comprobar quién es
$tiene_codigo = false;
if ($avance && (isset($_GET['inicio']) || isset($_GET['por']) || campo('accion') === 'correo')) {
    $tiene_codigo = $avance['paso'] === 'codigo' && $avance['desde'] > time() - Recuperar::MINUTOS * 60;
    if ($avance['paso'] === 'clave') {
        unset($_SESSION['olvide']);
    }
    $avance = null;
}
$paso  = $avance['paso'] ?? ($por_correo && (isset($_GET['por']) || $_SERVER['REQUEST_METHOD'] === 'POST') ? 'correo' : 'elegir');
$error = '';
$espera = 0;
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
$pdo   = Database::conectar();
$datos = [];
if ($paso === 'clave' && $pdo) {
    $stmt = $pdo->prepare('SELECT nombre, usuario, email FROM usuarios WHERE id = ?');
    $stmt->execute([$avance['id']]);
    $datos = $stmt->fetch() ?: [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = campo('accion');
    $texto  = fn(string $campo) => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
    $email  = $accion === 'reenviar' ? ($avance['email'] ?? '') : campo('email');

    try {
        if (!csrf_valido()) {
            $error = 'El formulario venció. Por favor, intentá de nuevo.';
        } elseif ($pdo === null) {
            $error = 'No se pudo conectar con la base de datos. Por favor, intentá más tarde.';
        } elseif ($accion === 'correo' || $accion === 'reenviar') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Escribí el correo de tu cuenta.';
            } elseif (($espera = Recuperar::espera($pdo, $email)) > 0) {
                // El texto lo arma la vista, con el tiempo que falta. Si el último código todavía puede servir, va a escribirlo,
                // pero avisándole que no se le mandó otro
                if ($accion === 'correo' && ($hace = Recuperar::pedido($pdo, $email)) !== null) {
                    $_SESSION['olvide'] = ['paso' => 'codigo', 'email' => $email, 'desde' => time() - $hace, 'espera' => true];
                    redirigir('olvide.php');
                }
            } elseif (!Recuperar::pedir($pdo, $email)) {
                $error = 'No pudimos mandar el correo. Probá de nuevo en un rato, o escribinos por WhatsApp.';
            } else {
                $_SESSION['olvide'] = ['paso' => 'codigo', 'email' => $email, 'desde' => time()];
                if ($accion === 'reenviar') {
                    avisar('Pedimos otro código. El anterior ya no sirve.');
                }
                redirigir('olvide.php');
            }
        } elseif ($accion === 'codigo' && $paso === 'codigo') {
            $id = Recuperar::comprobar($pdo, $avance['email'], preg_replace('/\D/', '', campo('codigo')));
            if ($id === null) {
                $error = 'El código no es correcto o ya venció. Fijate que sea el último que te llegó, o pedí otro.';
            } else {
                session_regenerate_id(true);
                $_SESSION['olvide'] = ['paso' => 'clave', 'id' => $id, 'desde' => time()];
                redirigir('olvide.php');
            }
        } elseif ($accion === 'clave' && $paso === 'clave' && $datos) {
            $debilidad = Clave::debilidad($texto('password'), array_values($datos));
            if ($debilidad !== '') {
                $error = Clave::MOTIVOS[$debilidad];
            } elseif ($texto('password') !== $texto('password2')) {
                $error = 'Las contraseñas no coinciden. Escribí la misma en los dos campos.';
            } elseif (!(new Auth($pdo))->cambiarClave((int) $avance['id'], $texto('password'))) {
                $error = 'Esa es la contraseña que ya tenías. Podés iniciar sesión con ella, o elegir otra.';
            } else {
                // Los intentos que falló antes de pedir el código no lo dejan esperando afuera
                $pdo->prepare('DELETE FROM login_intentos WHERE ip = ?')->execute([$_SERVER['REMOTE_ADDR']]);
                unset($_SESSION['olvide']);
                $_SESSION['recien'] = ['usuario' => $datos['usuario'], 'motivo' => 'clave'];
                redirigir('login.php');
            }
        } else {
            unset($_SESSION['olvide']);
            redirigir('olvide.php');
        }
    } catch (PDOException $e) {
        error_log('Error al recuperar una contraseña: ' . $e->getMessage());
        $error = 'Ocurrió un inconveniente. Por favor, intentá de nuevo en un rato.';
    }
}

// Para la cuenta regresiva de "Mandar otro"
$otro_en = $paso === 'codigo' && $pdo ? Recuperar::falta($pdo, $avance['email']) : 0;
if (!empty($avance['espera']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $espera = $otro_en;
    unset($_SESSION['olvide']['espera']);
}
$sirve = $espera > 0 && $paso === 'codigo' && $pdo && Recuperar::pedido($pdo, $avance['email']) !== null;

vista('auth/olvide', compact('paso', 'error', 'espera', 'otro_en', 'aviso', 'datos', 'por_correo', 'tiene_codigo', 'sirve') + ['email' => $avance['email'] ?? campo('email')]);
