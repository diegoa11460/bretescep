<?php
/** Crea la cuenta y lleva a iniciar sesión, con el aviso de que salió bien. */
const FORMULARIO = 'login?modo=registro';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir(FORMULARIO);
}
if (!csrf_valido()) {
    redirigir(FORMULARIO . '&error=sesion');
}

$nombre   = trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', campo('nombre'))); // en una sola línea
$email    = campo('email');
$usuario  = campo('usuario');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$repetida = is_string($_POST['password2'] ?? null) ? $_POST['password2'] : '';

if ($nombre === '' || $email === '' || $usuario === '' || $password === '') {
    redirigir(FORMULARIO . '&error=campos');
}
if (campo('acepto') !== '1') {
    redirigir(FORMULARIO . '&error=acepto');
}
if (mb_strlen($nombre) > 100) {
    redirigir(FORMULARIO . '&error=nombre_largo');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    redirigir(FORMULARIO . '&error=email_invalido');
}
if (!preg_match(Auth::FORMATO_USUARIO, $usuario)) {
    redirigir(FORMULARIO . '&error=usuario_invalido');
}
$debilidad = Clave::debilidad($password, [$nombre, $usuario, $email]);
if ($debilidad !== '') {
    redirigir(FORMULARIO . '&error=' . $debilidad);
}
if ($password !== $repetida) {
    redirigir(FORMULARIO . '&error=pass_distinta');
}

$pdo = Database::conectar();
if ($pdo === null) {
    redirigir(FORMULARIO . '&error=db');
}
if (!Limite::permite($pdo, 'cuenta')) {
    redirigir(FORMULARIO . '&error=limite');
}

try {
    $creado = (new Auth($pdo))->registrar($nombre, $email, $usuario, $password);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        // Dos registros iguales en el mismo instante: la base aceptó solo el primero
        redirigir(FORMULARIO . '&error=existe');
    }
    error_log('Error en registro: ' . $e->getMessage());
    redirigir(FORMULARIO . '&error=db');
}
if (!$creado) {
    redirigir(FORMULARIO . '&error=existe');
}
// Si venía de comprar, $_SESSION['volver'] sigue ahí y vuelve al carrito después de iniciar sesión
$_SESSION['recien'] = ['usuario' => $usuario, 'motivo' => 'registro'];
redirigir('login');
