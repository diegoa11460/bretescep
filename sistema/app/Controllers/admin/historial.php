<?php
/** Quién hizo qué en el panel y cuándo. Solo administradores, y solo para leer: acá no hay forma de cambiarlo ni de borrarlo. */
$pdo = Auth::exigirAdmin();

const POR_PAGINA = 50;
$pedido  = fn(string $nombre) => is_string($_GET[$nombre] ?? null) ? trim($_GET[$nombre]) : '';
$fecha   = fn(string $nombre) => preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $pedido($nombre), $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $pedido($nombre) : '';
$filtros = [
    'usuario' => $pedido('usuario'),
    'tipo'    => isset(Historial::TIPOS[$pedido('tipo')]) ? $pedido('tipo') : '',
    'desde'   => $fecha('desde'),
    'hasta'   => $fecha('hasta'),
];

$personas = [];
$anotado  = null;
try {
    // Se pide una de más para saber si hay otra página
    $anotado  = Historial::listar($pdo, $filtros + ['antes' => (int) $pedido('antes')], POR_PAGINA + 1);
    $personas = Historial::personas($pdo);
} catch (PDOException $e) {
    error_log('Error al leer el historial: ' . $e->getMessage());
}
$hay_mas = count($anotado ?? []) > POR_PAGINA;
$anotado = $anotado === null ? null : array_slice($anotado, 0, POR_PAGINA);

vista('admin/inicio', ['titulo' => 'Historial', 'seccion' => 'historial']);
vista('admin/historial', compact('anotado', 'personas', 'filtros', 'hay_mas') + ['viejas' => (int) $pedido('antes') > 0]);
vista('admin/fin');
