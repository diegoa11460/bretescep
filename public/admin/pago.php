<?php
/** Muestra el comprobante de pago de un pedido. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo    = Auth::exigirPanel();
$pedido = Pedidos::buscar($pdo, is_string($_GET['pedido'] ?? null) ? (int) $_GET['pedido'] : 0);
if (!$pedido || !$pedido['pago_archivo']) {
    avisar('Ese pedido no tiene un comprobante.', 'error');
    redirigir('pedidos.php');
}
Pagos::mostrar($pedido['pago_archivo']);
