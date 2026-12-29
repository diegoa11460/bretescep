<?php
$pdo = Auth::exigirPanel();

$estados = ['nueva' => 'Nuevas', 'respondida' => 'Respondidas', 'archivada' => 'Archivadas'];
$estado  = is_string($_GET['estado'] ?? null) && isset($estados[$_GET['estado']]) ? $_GET['estado'] : 'nueva';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_valido() && campo('accion') === 'eliminar') {
        $stmt = $pdo->prepare('DELETE FROM consultas WHERE id = ?');
        $stmt->execute([(int) campo('id')]);
        if ($stmt->rowCount()) {
            Historial::anotar($pdo, 'consulta', 'Eliminó una consulta');
        }
        avisar('Consulta eliminada.');
    } elseif (!csrf_valido() || !isset($estados[campo('nuevo_estado')])) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } else {
        $pdo->prepare('UPDATE consultas SET estado = ? WHERE id = ?')->execute([campo('nuevo_estado'), (int) campo('id')]);
        avisar('Consulta actualizada.');
    }
    redirigir('consultas?estado=' . $estado);
}

$cantidades = $pdo->query('SELECT estado, COUNT(*) FROM consultas GROUP BY estado')->fetchAll(PDO::FETCH_KEY_PAIR);
$stmt = $pdo->prepare('SELECT *, TIMESTAMPDIFF(MINUTE, fecha, NOW()) AS minutos FROM consultas WHERE estado = ? ORDER BY fecha DESC, id DESC LIMIT 200');
$stmt->execute([$estado]);

vista('admin/inicio', ['titulo' => 'Consultas', 'seccion' => 'consultas']);
vista('admin/consultas', ['consultas' => $stmt->fetchAll(), 'estados' => $estados, 'estado' => $estado, 'cantidades' => $cantidades]);
vista('admin/fin');
