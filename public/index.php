<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Bretes Y Cepos Py | Soluciones Ganaderas']);
vista('partials/header');
vista('home/hero', ['carrusel' => Galeria::carrusel()]);
vista('partials/footer');
vista('partials/scripts');
