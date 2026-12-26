<?php
/** Recibe el carrito, guarda el pedido y sigue en WhatsApp con el mensaje escrito. */
require __DIR__ . '/../app/bootstrap.php';

// Se compara el origen en vez de usar csrf_valido(): el carrito puede quedar
// abierto más tiempo que la sesión y el pedido no se tiene que perder por eso.
$origen = parse_url($_SERVER['HTTP_ORIGIN'] ?? '');
$origen = ($origen['host'] ?? '') . (isset($origen['port']) ? ':' . $origen['port'] : '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $origen !== $_SERVER['HTTP_HOST']) {
    redirigir('tienda.php');
}

$linea     = fn(string $campo, int $largo) => mb_substr(trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', campo($campo))), 0, $largo);
$nombre    = $linea('nombre', 100);
$telefono  = $linea('telefono', 50);
$productos = Pedidos::productos(campo('productos'));

if ($nombre === '' || strlen(preg_replace('/\D/', '', $telefono)) < 6 || !$productos || campo('acepto') !== '1') {
    redirigir('tienda.php');
}

try {
    $numero = Pedidos::guardar($nombre, $telefono, $productos);
} catch (SinStock $e) {
    avisar('No pudimos tomar tu pedido. ' . $e->getMessage(), 'error');
    redirigir('tienda.php');
}

// Si no se pudo guardar, el cliente igual llega a WhatsApp
$mensaje = "Hola, soy $nombre. Quiero comprar" . ($numero ? " (pedido N.º $numero)" : '') . ":\n\n";
foreach ($productos as $producto => $p) {
    $mensaje .= "• $producto x{$p['cantidad']}: " . guaranies($p['cantidad'] * $p['precio']) . "\n";
}
$mensaje .= "\nTotal: " . guaranies(Pedidos::total($productos)) . "\n\nCiudad: \nForma de pago: ";
redirigir(enlace_whatsapp($mensaje));
