<?php
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
$secciones = [
    'productos'  => ['index.php', 'fa-box', 'Productos'],
    'categorias' => ['categorias.php', 'fa-tags', 'Categorías'],
    'galeria'    => ['galeria.php', 'fa-images', 'Galería'],
    'consultas'  => ['consultas.php', 'fa-envelope', 'Consultas'],
];
if (Auth::esAdmin()) {
    $secciones += [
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
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <header class="barra">
        <a href="index.php" class="marca"><img src="../assets/img/marca/logo-cebu.jpg" alt=""> Panel</a>
        <nav>
            <?php foreach ($secciones as $clave => [$url, $icono, $nombre]): ?>
                <a href="<?= $url ?>"<?= $clave === $seccion ? ' class="activa" aria-current="page"' : '' ?>><i class="fas <?= $icono ?>"></i> <?= $nombre ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="barra-derecha">
            <a href="../index.php"><i class="fas fa-globe"></i> Ver sitio</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </header>
    <main>
        <?php if ($aviso): ?>
            <p class="aviso aviso-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></p>
        <?php endif; ?>
