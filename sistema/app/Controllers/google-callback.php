<?php
/**
 * Acceso con Google: sin ?code redirige a Google; con ?code procesa la respuesta.
 */
/** Sin poder seguir con Google, vuelve a donde estaba. */
function fallar(): void
{
    if (!empty($_SESSION['google_confirmar'])) {
        avisar('No pudimos confirmar con Google que sos vos. Tiene que ser la misma cuenta con la que entraste.', 'error');
        redirigir('mi-cuenta');
    }
    redirigir('login?error=google');
}

// Desde Mi cuenta: ya inició sesión y vuelve a pasar por Google antes de borrar su cuenta
if (!isset($_GET['code']) && !isset($_GET['error'])) {
    $_SESSION['google_confirmar'] = Auth::autenticado() && ($_GET['confirmar'] ?? '') === 'borrar' ? 'borrar' : '';
}

$google = config('google');
if (!$google['client_id'] || !$google['client_secret']) {
    error_log('Falta configurar el acceso con Google');
    fallar();
}

// El usuario canceló o Google devolvió un error
if (isset($_GET['error'])) {
    fallar();
}

if (!isset($_GET['code'])) {
    // El verificador queda acá y a Google va solo su huella: un código robado no sirve sin él (PKCE)
    $ida = ['state' => bin2hex(random_bytes(32)), 'verificador' => bin2hex(random_bytes(32)), 'hora' => time()];
    $_SESSION['google_ida'] = $ida;
    redirigir('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id'     => $google['client_id'],
        'redirect_uri'  => $google['redirect_uri'],
        'response_type' => 'code',
        'scope'         => 'email profile',
        'access_type'   => 'online',
        'state'         => $ida['state'],
        'code_challenge'        => rtrim(strtr(base64_encode(hash('sha256', $ida['verificador'], true)), '+/', '-_'), '='),
        'code_challenge_method' => 'S256',
        // Que siempre pregunte con qué cuenta. Sin esto, después de cerrar sesión Google vuelve a entrar solo
        'prompt'        => 'select_account',
    ]));
}

// La respuesta debe corresponder a un acceso iniciado en esta misma sesión, hace menos de 10 minutos, y sirve una sola vez
$ida = $_SESSION['google_ida'] ?? null;
unset($_SESSION['google_ida']);
$recibido = $_GET['state'] ?? '';
if (!$ida || $ida['hora'] < time() - 600 || !is_string($recibido) || !hash_equals($ida['state'], $recibido)) {
    fallar();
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

// El token de Google se usa una vez, para leer el nombre y el correo, y se descarta: no se guarda en ningún lado
$token = pedir_json('https://oauth2.googleapis.com/token', [
    CURLOPT_POST       => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'code'          => $_GET['code'],
        'client_id'     => $google['client_id'],
        'client_secret' => $google['client_secret'],
        'redirect_uri'  => $google['redirect_uri'],
        'grant_type'    => 'authorization_code',
        'code_verifier' => $ida['verificador'],
    ]),
]);
if (empty($token['access_token'])) {
    fallar();
}

$perfil = pedir_json('https://www.googleapis.com/oauth2/v2/userinfo', [
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token['access_token']],
]);
unset($token);
if (empty($perfil['id']) || empty($perfil['email']) || empty($perfil['verified_email'])) {
    fallar();
}

$pdo = Database::conectar();
if ($pdo === null) {
    redirigir('login?error=db');
}
$para = $_SESSION['google_confirmar'] ?? '';
if ($para !== '' && Auth::autenticado()) {
    if (!(new Auth($pdo))->confirmarConGoogle((int) $_SESSION['usuario_id'], $perfil['id'])) {
        fallar();
    }
    redirigir("mi-cuenta?confirmado=$para#$para");
}

try {
    $entro = (new Auth($pdo))->ingresarConGoogle($perfil['id'], $perfil['name'] ?? $perfil['email'], $perfil['email']);
} catch (PDOException $e) {
    error_log('Error en acceso con Google: ' . $e->getMessage());
    redirigir('login?error=db');
}
if (!$entro) {
    // Ese correo ya tiene una cuenta: se pide su contraseña antes de unirlas
    $_SESSION['google_unir'] = ['id' => $perfil['id'], 'email' => $perfil['email'], 'hora' => time()];
    redirigir('unir-google');
}
redirigir(Auth::destino());
