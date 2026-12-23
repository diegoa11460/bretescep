<?php
/**
 * Acceso con Google: sin ?code redirige a Google; con ?code procesa la respuesta.
 */
require __DIR__ . '/../app/bootstrap.php';

const ERROR_GOOGLE = 'login.php?error=google';

$google = config('google');
if (!$google['client_id'] || !$google['client_secret']) {
    error_log('Falta configurar el acceso con Google');
    redirigir(ERROR_GOOGLE);
}

// El usuario canceló o Google devolvió un error
if (isset($_GET['error'])) {
    redirigir(ERROR_GOOGLE);
}

if (!isset($_GET['code'])) {
    $_SESSION['google_state'] = bin2hex(random_bytes(32));
    redirigir('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id'     => $google['client_id'],
        'redirect_uri'  => $google['redirect_uri'],
        'response_type' => 'code',
        'scope'         => 'email profile',
        'access_type'   => 'online',
        'state'         => $_SESSION['google_state'],
    ]));
}

// La respuesta debe corresponder a un acceso iniciado en esta misma sesión
$esperado = $_SESSION['google_state'] ?? '';
unset($_SESSION['google_state']);
$recibido = $_GET['state'] ?? '';
if ($esperado === '' || !is_string($recibido) || !hash_equals($esperado, $recibido)) {
    redirigir(ERROR_GOOGLE);
}

/** Pide un JSON a Google. Devuelve [] si falla. */
function pedir_json(string $url, array $opciones): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, $opciones + [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
    $respuesta = curl_exec($ch);
    if ($respuesta === false) {
        error_log('Error al conectar con Google: ' . curl_error($ch));
    }
    curl_close($ch);
    $datos = json_decode((string) $respuesta, true);
    return is_array($datos) ? $datos : [];
}

$token = pedir_json('https://oauth2.googleapis.com/token', [
    CURLOPT_POST       => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'code'          => $_GET['code'],
        'client_id'     => $google['client_id'],
        'client_secret' => $google['client_secret'],
        'redirect_uri'  => $google['redirect_uri'],
        'grant_type'    => 'authorization_code',
    ]),
]);
if (empty($token['access_token'])) {
    redirigir(ERROR_GOOGLE);
}

$perfil = pedir_json('https://www.googleapis.com/oauth2/v2/userinfo', [
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token['access_token']],
]);
if (empty($perfil['email']) || empty($perfil['verified_email'])) {
    redirigir(ERROR_GOOGLE);
}

$pdo = Database::conectar();
if ($pdo === null) {
    redirigir('login.php?error=db');
}
try {
    (new Auth($pdo))->ingresarConGoogle($perfil['name'] ?? $perfil['email'], $perfil['email']);
} catch (PDOException $e) {
    error_log('Error en acceso con Google: ' . $e->getMessage());
    redirigir('login.php?error=db');
}
redirigir('index.php');
