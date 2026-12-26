<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Contacto | Bretes Y Cepos Py']);
vista('partials/header');
vista('contacto');
vista('partials/footer');
vista('partials/scripts');
