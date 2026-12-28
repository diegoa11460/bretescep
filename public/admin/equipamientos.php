<?php
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();

$productos = $pdo->query(
    'SELECT p.*, c.nombre AS categoria, c.activo AS categoria_activa
     FROM productos p JOIN categorias c ON c.id = p.categoria_id
     WHERE p.precio IS NULL
     ORDER BY c.orden, c.id, p.orden, p.id'
)->fetchAll();

vista('admin/inicio', ['titulo' => 'Equipamientos', 'seccion' => 'productos']);
vista('admin/productos', ['productos' => $productos, 'tienda' => false]);
vista('admin/fin');
