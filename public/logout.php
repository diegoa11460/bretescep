<?php
require __DIR__ . '/../app/bootstrap.php';

$_SESSION = [];
$cookie = session_get_cookie_params();
unset($cookie['lifetime']);
setcookie(session_name(), '', ['expires' => time() - 42000] + $cookie);
session_destroy();

redirigir('login.php?logout=1');
