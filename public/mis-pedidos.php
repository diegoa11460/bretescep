<?php
/** Pedidos de la cuenta con la que se inició sesión. */
require __DIR__ . '/../app/bootstrap.php';

if (!Auth::autenticado()) {
    $_SESSION['volver'] = 'mis-pedidos.php';
    redirigir('login.php');
}
$pdo = Database::conectar();

vista('partials/head', ['titulo' => 'Mis pedidos | Bretes Y Cepos Py']);
vista('partials/header');
vista('mis-pedidos', ['pedidos' => $pdo ? Pedidos::deUsuario($pdo, (int) $_SESSION['usuario_id']) : null]);
vista('partials/footer');
vista('partials/scripts');
