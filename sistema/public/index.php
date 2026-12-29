<?php
/**
 * La única entrada del sistema. .htaccess manda acá todas las direcciones:
 * busca cuál es en routes/web.php y abre su controlador.
 */

// Lo que va antes de la dirección: "/bretescep/" en XAMPP, "/" en un dominio propio
define('RAIZ', preg_replace('#(sistema/)?public/index\.php$#', '', $_SERVER['SCRIPT_NAME']));

$rutas  = require __DIR__ . '/../routes/web.php';
$pedida = rawurldecode((string) parse_url('http://sitio' . $_SERVER['REQUEST_URI'], PHP_URL_PATH));
$pedida = stripos($pedida, RAIZ) === 0 ? substr($pedida, strlen(RAIZ)) : ltrim($pedida, '/');

// tienda.php, tienda/ y tienda son la misma. El panel lleva la barra: sus enlaces salen de esa carpeta
$ruta = preg_replace(['/\.php$/', '#(^|/)index$#', '#/+$#'], ['', '$1', ''], $pedida);
$ruta = $ruta === 'admin' ? 'admin/' : $ruta;

// Las direcciones viejas pasan a la nueva. google-callback.php queda: con ese nombre está anotada en Google Cloud
if ($ruta !== $pedida && $ruta !== 'google-callback' && isset($rutas[$ruta]) && in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Location: ' . RAIZ . $ruta . (($_SERVER['QUERY_STRING'] ?? '') === '' ? '' : '?' . $_SERVER['QUERY_STRING']), true, 302);
    exit;
}

define('RUTA', $ruta);
$controlador = $rutas[$ruta] ?? 'no-encontrada';
unset($rutas, $pedida, $ruta);

require __DIR__ . '/../bootstrap/app.php';
require BASE_PATH . '/app/Controllers/' . $controlador . '.php';
