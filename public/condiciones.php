<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Condiciones de compra | Bretes Y Cepos Py']);
vista('partials/header');
vista('condiciones');
vista('partials/footer');
vista('partials/scripts');
