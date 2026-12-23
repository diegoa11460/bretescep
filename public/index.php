<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Bretes Y Cepos Py | Soluciones Ganaderas']);
vista('partials/header');
vista('home/hero', ['carrusel' => Galeria::carrusel()]);
vista('home/nosotros');
vista('home/servicios', ['categorias' => Catalogo::categorias()]);
vista('home/galeria', ['fotos' => array_slice(Galeria::fotos(), 0, 6)]);
vista('home/contacto');
vista('partials/footer');
vista('partials/scripts');
