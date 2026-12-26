<?php
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
// Lo que espera respuesta, para mostrarlo al lado de cada sección
$pdo = Database::conectar();
$pendientes = [
    'pedidos'   => (int) $pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'")->fetchColumn(),
    'consultas' => (int) $pdo->query("SELECT COUNT(*) FROM consultas WHERE estado = 'nueva'")->fetchColumn(),
];
$grupos = [
    'Catálogo' => [
        'productos'  => ['index.php', 'fa-tools', 'Equipamientos'],
        'tienda'     => ['tienda.php', 'fa-store', 'Tienda'],
        'categorias' => ['categorias.php', 'fa-tags', 'Categorías'],
        'galeria'    => ['galeria.php', 'fa-images', 'Galería'],
    ],
    'Clientes' => [
        'pedidos'   => ['pedidos.php', 'fa-clipboard-list', 'Pedidos'],
        'consultas' => ['consultas.php', 'fa-envelope', 'Consultas'],
    ],
];
if (Auth::esAdmin()) {
    $grupos['Administración'] = [
        'usuarios' => ['usuarios.php', 'fa-users', 'Usuarios'],
        'ajustes'  => ['ajustes.php', 'fa-sliders-h', 'Datos del sitio'],
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= e($titulo) ?> | Panel Bretes y Cepos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="../assets/img/marca/logo-cebu.jpg">
    <link rel="stylesheet" href="../<?= asset('css/admin.css') ?>">
</head>
<body>
    <header class="barra">
        <a href="index.php" class="marca"><img src="../assets/img/marca/logo-cebu.jpg" alt=""> Panel</a>
        <button type="button" class="menu-boton" aria-expanded="false" aria-controls="menu"><i class="fas fa-bars"></i> Menú<?php if (array_sum($pendientes)): ?> <span class="cantidad"><?= array_sum($pendientes) ?></span><?php endif; ?></button>
        <div class="menu" id="menu">
            <nav aria-label="Secciones del panel">
                <?php foreach ($grupos as $grupo => $secciones): ?>
                <p><?= $grupo ?></p>
                <?php foreach ($secciones as $clave => [$url, $icono, $nombre]): ?>
                <a href="<?= $url ?>"<?= $clave === $seccion ? ' class="activa" aria-current="page"' : '' ?>><i class="fas <?= $icono ?>"></i> <?= $nombre ?><?php if (!empty($pendientes[$clave])): ?> <span class="cantidad" title="Sin responder"><?= $pendientes[$clave] ?></span><?php endif; ?></a>
                <?php endforeach; ?>
                <?php endforeach; ?>
            </nav>
            <div class="cuenta">
                <p><strong><?= e($_SESSION['usuario_nombre'] ?? '') ?></strong> <?= Auth::ROLES[$_SESSION['usuario_rol']][0] ?></p>
                <a href="../index.php"><i class="fas fa-globe"></i> Ver sitio</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
            </div>
        </div>
    </header>
    <script>
        document.querySelector('.menu-boton').addEventListener('click', function () {
            const abierto = document.querySelector('.barra').classList.toggle('abierta');
            this.setAttribute('aria-expanded', abierto);
        });
    </script>
    <main>
        <?php if ($aviso): ?>
            <p class="aviso aviso-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></p>
        <?php endif; ?>
