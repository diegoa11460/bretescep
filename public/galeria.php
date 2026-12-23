<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Galería de Trabajos | Bretes Y Cepos Py']);
vista('partials/header', ['inicio' => 'index.php']);
vista('galeria', ['fotos' => Galeria::fotos()]);
vista('partials/footer', ['inicio' => 'index.php']);
vista('partials/scripts');
