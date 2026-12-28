<?php
/** Pedido confirmado: adónde pagar, comprobante y en qué anda. Solo lo ve quien lo hizo. */
require __DIR__ . '/../app/bootstrap.php';

$id = is_string($_GET['pedido'] ?? null) ? (int) $_GET['pedido'] : 0;
if (!Auth::autenticado()) {
    $_SESSION['volver'] = 'mis-pedidos.php';
    redirigir('login.php');
}
$pdo = Database::conectar();
if ($pdo) {
    Pedidos::cancelarVencidos($pdo);
}
$pedido = $pdo ? Pedidos::buscar($pdo, $id) : null;
if (!$pedido || (int) $pedido['usuario_id'] !== (int) $_SESSION['usuario_id']) {
    redirigir('mis-pedidos.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        // Si el envío supera el límite del servidor, PHP descarta todo el formulario
        $error = $_POST === [] ? 'El comprobante es demasiado pesado.' : 'El formulario venció. Elegí el archivo y mandalo de nuevo.';
    } else {
        try {
            $archivo = Pagos::guardar(is_array($_FILES['comprobante'] ?? null) ? $_FILES['comprobante'] : ['error' => UPLOAD_ERR_NO_FILE, 'size' => 0]);
            if (Pedidos::recibirPago($pdo, $id, (int) $_SESSION['usuario_id'], $archivo)) {
                avisar('Recibimos tu comprobante. ¡Gracias!');
            } else {
                Pagos::borrar($archivo);
                avisar('Este pedido ya no espera un pago.', 'error');
            }
            redirigir('pago.php?pedido=' . $id);
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    }
}

// Recién confirmado: el carrito ya se puede vaciar
$nuevo = ($_SESSION['pedido_nuevo'] ?? null) === $id;
unset($_SESSION['pedido_nuevo']);
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);

vista('partials/head', ['titulo' => "Pedido N.º $id | Bretes Y Cepos Py", 'css' => ['compra.css']]);
vista('partials/header');
vista('pago', compact('pedido', 'error', 'nuevo', 'aviso') + ['medios' => Pagos::medios()]);
vista('partials/footer');
vista('partials/scripts', ['js' => ['compra.js']]);
