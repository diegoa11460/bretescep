<?php
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();
Pedidos::cancelarVencidos($pdo);

$estados = ['pendiente' => 'Esperando pago', 'pagado' => 'Pagados', 'enviado' => 'En camino', 'entregado' => 'Entregados', 'cancelado' => 'Cancelados'];
$estado  = is_string($_GET['estado'] ?? null) && isset($estados[$_GET['estado']]) ? $_GET['estado'] : 'pendiente';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_valido() && campo('accion') === 'eliminar') {
        Pedidos::eliminar($pdo, (int) campo('id'));
        avisar('Pedido N.º ' . (int) campo('id') . ' eliminado.');
    } elseif (csrf_valido() && campo('accion') === 'otro-pago') {
        Pedidos::pedirOtroPago($pdo, (int) campo('id'));
        avisar('Pedido N.º ' . (int) campo('id') . ': el cliente va a ver que tiene que subir otro comprobante.');
    } elseif (!csrf_valido() || !isset($estados[campo('nuevo_estado')])) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } else {
        try {
            Pedidos::cambiarEstado($pdo, (int) campo('id'), campo('nuevo_estado'));
            avisar('Pedido N.º ' . (int) campo('id') . ' actualizado.');
        } catch (SinStock $e) {
            avisar('No se puede reactivar el pedido. ' . $e->getMessage(), 'error');
        }
    }
    redirigir('pedidos.php?estado=' . $estado);
}

$cantidades = $pdo->query('SELECT estado, COUNT(*) FROM pedidos GROUP BY estado')->fetchAll(PDO::FETCH_KEY_PAIR);

vista('admin/inicio', ['titulo' => 'Pedidos', 'seccion' => 'pedidos']);
vista('admin/pedidos', ['pedidos' => Pedidos::listar($pdo, $estado), 'estados' => $estados, 'estado' => $estado, 'cantidades' => $cantidades]);
vista('admin/fin');
