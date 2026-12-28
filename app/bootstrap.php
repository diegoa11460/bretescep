<?php
/**
 * Arranque común: lo incluye cada página de public/.
 */

define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Cache.php';
require_once __DIR__ . '/Clave.php';
require_once __DIR__ . '/Limite.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Cuenta.php';
require_once __DIR__ . '/Mailer.php';
require_once __DIR__ . '/Correo.php';
require_once __DIR__ . '/Smtp.php';
require_once __DIR__ . '/Recuperar.php';
require_once __DIR__ . '/Catalogo.php';
require_once __DIR__ . '/Consultas.php';
require_once __DIR__ . '/Pedidos.php';
require_once __DIR__ . '/Pagos.php';
require_once __DIR__ . '/Presupuestos.php';
require_once __DIR__ . '/Imagenes.php';
require_once __DIR__ . '/Ajustes.php';
require_once __DIR__ . '/Galeria.php';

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
session_start();
Auth::controlarSesion();

// Con una contraseña temporal no se puede hacer nada más hasta elegir la propia
if (!empty($_SESSION['cambiar_clave']) && !in_array(basename($_SERVER['SCRIPT_NAME']), ['cambiar-clave.php', 'logout.php'], true)) {
    redirigir((basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? '../' : '') . 'cambiar-clave.php');
}
