<?php
require __DIR__ . '/../app/bootstrap.php';

Auth::salir();

redirigir('login.php?logout=1');
