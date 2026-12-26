<?php
/**
 * Arranque común: lo incluye cada página de public/.
 */

define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Cache.php';
require_once __DIR__ . '/Clave.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Mailer.php';
require_once __DIR__ . '/Catalogo.php';
require_once __DIR__ . '/Consultas.php';
require_once __DIR__ . '/Pedidos.php';
require_once __DIR__ . '/Imagenes.php';
require_once __DIR__ . '/Ajustes.php';
require_once __DIR__ . '/Galeria.php';

date_default_timezone_set('America/Asuncion');

error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php.log');

$es_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

session_set_cookie_params([
    'path'     => '/',
    'httponly' => true,
    'secure'   => $es_https,
    'samesite' => 'Lax',
]);
session_start();

// Con una contraseña temporal no se puede hacer nada más hasta elegir la propia
if (!empty($_SESSION['cambiar_clave']) && !in_array(basename($_SERVER['SCRIPT_NAME']), ['cambiar-clave.php', 'logout.php'], true)) {
    redirigir((basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? '../' : '') . 'cambiar-clave.php');
}
