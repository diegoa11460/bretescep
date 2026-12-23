<?php
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();

$categorias = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS productos
     FROM categorias c ORDER BY c.orden, c.id'
)->fetchAll();

vista('admin/inicio', ['titulo' => 'Categorías', 'seccion' => 'categorias']);
vista('admin/categorias', ['categorias' => $categorias]);
vista('admin/fin');
