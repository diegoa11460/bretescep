<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Equipamientos | Bretes Y Cepos Py']);
vista('partials/header');
vista('equipamientos', ['categorias' => Catalogo::aPedido()]);
vista('partials/presupuesto');
vista('partials/footer');
vista('partials/scripts', ['js' => ['presupuesto.js']]);
