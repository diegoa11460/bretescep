<?php
/** Presupuestos que pidieron desde Equipamientos. */
$pdo = Auth::exigirPanel();

$estados = Presupuestos::ESTADOS;
$estado  = is_string($_GET['estado'] ?? null) && isset($estados[$_GET['estado']]) ? $_GET['estado'] : 'nuevo';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) campo('id');
    $stmt = $pdo->prepare('SELECT estado FROM presupuestos WHERE id = ?');
    $stmt->execute([$id]);
    $antes = $stmt->fetchColumn();
    if (csrf_valido() && campo('accion') === 'eliminar') {
        $pdo->prepare('DELETE FROM presupuestos WHERE id = ?')->execute([$id]);
        if ($antes) {
            Historial::anotar($pdo, 'presupuesto', "Eliminó el presupuesto N.º $id", "Estaba: {$estados[$antes]}");
        }
        avisar("Presupuesto N.º $id eliminado.");
    } elseif (!csrf_valido() || !isset($estados[campo('nuevo_estado')])) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } else {
        $pdo->prepare('UPDATE presupuestos SET estado = ? WHERE id = ?')->execute([campo('nuevo_estado'), $id]);
        if ($antes && $antes !== campo('nuevo_estado')) {
            Historial::anotar($pdo, 'presupuesto', "Cambió el presupuesto N.º $id", "{$estados[$antes]} → {$estados[campo('nuevo_estado')]}");
        }
        avisar("Presupuesto N.º $id: pasó a {$estados[campo('nuevo_estado')]}.");
    }
    redirigir('presupuestos?estado=' . $estado);
}

$cantidades = $pdo->query('SELECT estado, COUNT(*) FROM presupuestos GROUP BY estado')->fetchAll(PDO::FETCH_KEY_PAIR);

vista('admin/inicio', ['titulo' => 'Presupuestos', 'seccion' => 'presupuestos']);
vista('admin/presupuestos', ['presupuestos' => Presupuestos::listar($pdo, $estado)] + compact('estados', 'estado', 'cantidades'));
vista('admin/fin');
