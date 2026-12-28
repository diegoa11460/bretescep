<?php
/** Resumen de un pedido de la cuenta, para guardar o imprimir. */
require __DIR__ . '/../app/bootstrap.php';

if (!Auth::autenticado()) {
    $_SESSION['volver'] = 'mis-pedidos.php';
    redirigir('login.php');
}
$pdo    = Database::conectar();
$id     = is_string($_GET['pedido'] ?? null) ? (int) $_GET['pedido'] : 0;
$pedido = $pdo ? Pedidos::buscar($pdo, $id) : null;

// Nadie puede abrir el pedido de otro cambiando el número de la dirección
if ($pedido && (int) $pedido['usuario_id'] !== (int) $_SESSION['usuario_id']) {
    $pedido = null;
}

vista('partials/head', ['titulo' => 'Comprobante de pedido | Bretes Y Cepos Py']);
vista('partials/header');
vista('comprobante', ['pedido' => $pedido]);
vista('partials/footer');
vista('partials/scripts');
