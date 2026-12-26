<?php
/** Resumen de un pedido, para guardar o imprimir: el último de este navegador o, con ?pedido=, uno de la cuenta. */
require __DIR__ . '/../app/bootstrap.php';

$pdo    = Database::conectar();
$ultimo = $_SESSION['ultimo_pedido']['id'] ?? null;
$id     = isset($_GET['pedido']) && is_string($_GET['pedido']) ? (int) $_GET['pedido'] : $ultimo;
$pedido = $pdo && $id ? Pedidos::buscar($pdo, $id) : null;

// Nadie puede abrir el pedido de otro cambiando el número de la dirección
if ($pedido && $id !== $ultimo && (!Auth::autenticado() || (int) $pedido['usuario_id'] !== (int) $_SESSION['usuario_id'])) {
    $pedido = null;
}

vista('partials/head', ['titulo' => 'Comprobante de pedido | Bretes Y Cepos Py']);
vista('partials/header');
vista('comprobante', ['pedido' => $pedido]);
vista('partials/footer');
vista('partials/scripts');
