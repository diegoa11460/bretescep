<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Bretes Y Cepos Py | Soluciones Ganaderas', 'css' => ['inicio.css'], 'js' => ['gsap.min.js', 'inicio.js']]);
vista('partials/header');
vista('home/hero', ['carrusel' => Galeria::carrusel()]);
vista('home/equipos', ['categorias' => Catalogo::paraInicio()]);
vista('home/tienda', ['hay_productos' => (bool) Catalogo::tienda()]);
vista('home/nosotros');
vista('partials/footer');
vista('partials/scripts');
