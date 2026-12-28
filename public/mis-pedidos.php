<?php
/** Pedidos de la cuenta con la que se inició sesión. */
require __DIR__ . '/../app/bootstrap.php';

if (!Auth::autenticado()) {
    $_SESSION['volver'] = 'mis-pedidos.php';
    redirigir('login.php');
}
$pdo = Database::conectar();

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        avisar('No se pudo cancelar el pedido. Probá de nuevo.', 'error');
    } elseif (Pedidos::cancelar($pdo, (int) campo('cancelar'), (int) $_SESSION['usuario_id'])) {
        avisar('Tu pedido N.º ' . (int) campo('cancelar') . ' quedó cancelado.');
    } else {
        avisar('Ese pedido ya no se puede cancelar desde acá. Escribinos por WhatsApp.', 'error');
    }
    redirigir('mis-pedidos.php');
}
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
if ($pdo) {
    Pedidos::cancelarVencidos($pdo);
}

vista('partials/head', ['titulo' => 'Mis pedidos | Bretes Y Cepos Py', 'css' => ['compra.css']]);
vista('partials/header');
vista('mis-pedidos', ['aviso' => $aviso, 'pedidos' => $pdo ? Pedidos::deUsuario($pdo, (int) $_SESSION['usuario_id']) : null]);
vista('partials/footer');
vista('partials/scripts');
