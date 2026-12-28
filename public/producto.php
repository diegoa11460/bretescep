<?php
/** Página de un producto de la Tienda: ?id= */
require __DIR__ . '/../app/bootstrap.php';

$producto = Catalogo::producto(is_string($_GET['id'] ?? null) ? (int) $_GET['id'] : 0);
if ($producto === null) {
    avisar('Ese producto ya no está en la Tienda.', 'error');
    redirigir('tienda.php');
}

vista('partials/head', ['titulo' => $producto['nombre'] . ' | Bretes Y Cepos Py']);
vista('partials/header');
vista('producto', ['producto' => $producto]);
vista('partials/footer');
vista('partials/scripts');
