<?php
/**
 * Arranque común: configuración, clases, avisos de seguridad y sesión. Lo incluye public/index.php.
 * Al agregar una clase en app/Models/ o app/Services/, sumala a esta lista.
 */

define('BASE_PATH', dirname(__DIR__));
// Desde la consola (bin/) no hay dirección
defined('RUTA') || define('RUTA', '');
defined('RAIZ') || define('RAIZ', '/');

require_once BASE_PATH . '/app/helpers.php';
require_once BASE_PATH . '/app/Services/Database.php';
require_once BASE_PATH . '/app/Services/Cache.php';
require_once BASE_PATH . '/app/Services/Clave.php';
require_once BASE_PATH . '/app/Services/Limite.php';
require_once BASE_PATH . '/app/Models/Historial.php';
require_once BASE_PATH . '/app/Services/Auth.php';
require_once BASE_PATH . '/app/Models/Cuenta.php';
require_once BASE_PATH . '/app/Services/Mailer.php';
require_once BASE_PATH . '/app/Services/Correo.php';
require_once BASE_PATH . '/app/Services/Smtp.php';
require_once BASE_PATH . '/app/Services/Recuperar.php';
require_once BASE_PATH . '/app/Models/Catalogo.php';
require_once BASE_PATH . '/app/Models/Consultas.php';
require_once BASE_PATH . '/app/Models/Pedidos.php';
require_once BASE_PATH . '/app/Models/Pagos.php';
require_once BASE_PATH . '/app/Models/Presupuestos.php';
require_once BASE_PATH . '/app/Services/Imagenes.php';
require_once BASE_PATH . '/app/Models/Ajustes.php';
require_once BASE_PATH . '/app/Models/Galeria.php';

// Paraguay usa UTC-3 todo el año desde octubre de 2024. Las versiones viejas de PHP todavía atrasan una hora en invierno
date_default_timezone_set('Etc/GMT+3');

error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php.log');

// Avisos de seguridad para el navegador. Si una página nueva carga algo de otro sitio, hay que sumarlo acá
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(self), camera=(), microphone=(), payment=()');
header('Content-Security-Policy: ' . implode('; ', [
    "default-src 'self'",
    // Sin 'unsafe-inline': el código va siempre en assets/js/, nunca dentro del HTML (tampoco en onclick)
    "script-src 'self' https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/",
    "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com",
    "font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com",
    "img-src 'self' data: blob: https://cdnjs.cloudflare.com https://www.gstatic.com https://tile.openstreetmap.org",
    'frame-src https://www.google.com',
    "frame-ancestors 'self'",
    "object-src 'none'",
    "base-uri 'self'",
]));

$es_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

session_set_cookie_params([
    'path'     => '/',
    'httponly' => true,
    'secure'   => $es_https,
    'samesite' => 'Lax',
]);
session_name('sesion');
session_start();
Auth::controlarSesion();

// Con una contraseña temporal no se puede hacer nada más hasta elegir la propia
if (!empty($_SESSION['cambiar_clave']) && !in_array(RUTA, ['cambiar-clave', 'logout'], true)) {
    redirigir(RAIZ . 'cambiar-clave');
}
