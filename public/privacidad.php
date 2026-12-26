<?php
require __DIR__ . '/../app/bootstrap.php';

vista('partials/head', ['titulo' => 'Privacidad y seguridad | Bretes Y Cepos Py']);
vista('partials/header');
vista('privacidad');
vista('partials/footer');
vista('partials/scripts');
