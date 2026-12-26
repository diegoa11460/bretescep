<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Nosotros | Bretes Y Cepos Py']);
vista('partials/header');
vista('nosotros');
vista('partials/footer');
vista('partials/scripts');
