<?php
require __DIR__ . '/../app/bootstrap.php';

$aviso = $_SESSION['aviso']['texto'] ?? null;
unset($_SESSION['aviso']);

vista('partials/head', ['titulo' => 'Tienda | Bretes Y Cepos Py']);
vista('partials/header');
vista('tienda', ['categorias' => Catalogo::tienda(), 'aviso' => $aviso]);
vista('partials/footer');
vista('partials/scripts');
