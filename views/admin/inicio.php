<?php
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
// Lo que espera algo de la empresa, para mostrarlo al lado de cada sección
$pdo = Database::conectar();
$pendientes = [
    'pedidos'   => (int) $pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pagado' OR estado = 'pendiente' AND pago_archivo IS NOT NULL")->fetchColumn(),
    'presupuestos' => (int) $pdo->query("SELECT COUNT(*) FROM presupuestos WHERE estado = 'nuevo'")->fetchColumn(),
    'consultas' => (int) $pdo->query("SELECT COUNT(*) FROM consultas WHERE estado = 'nueva'")->fetchColumn(),
];
$grupos = [
    '' => [
        'inicio' => ['index.php', 'fa-home', 'Inicio'],
    ],
    'Catálogo' => [
        'productos'  => ['equipamientos.php', 'fa-tools', 'Equipamientos'],
        'tienda'     => ['tienda.php', 'fa-store', 'Tienda'],
        'categorias' => ['categorias.php', 'fa-tags', 'Categorías'],
        'galeria'    => ['galeria.php', 'fa-images', 'Galería'],
    ],
    'Clientes' => [
        'pedidos'      => ['pedidos.php', 'fa-clipboard-list', 'Pedidos'],
        'presupuestos' => ['presupuestos.php', 'fa-file-invoice-dollar', 'Presupuestos'],
        'consultas'    => ['consultas.php', 'fa-envelope', 'Consultas'],
    ],
];
if (Auth::esAdmin()) {
    $grupos['Administración'] = [
        'usuarios' => ['usuarios.php', 'fa-users', 'Usuarios'],
        'correo'   => ['correo.php', 'fa-paper-plane', 'Correo'],
        'ajustes'  => ['ajustes.php', 'fa-sliders-h', 'Datos del sitio'],
    ];
    $pendientes['correo'] = (int) Correo::fallando();
}
$nombre_cuenta = $_SESSION['usuario_nombre'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#057C3E">
    <title><?= e($titulo) ?> | Panel Bretes y Cepos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="../assets/img/marca/logo-cebu.jpg">
    <link rel="stylesheet" href="../<?= asset('css/notificar.css') ?>">
    <link rel="stylesheet" href="../<?= asset('css/admin.css') ?>">
    <script src="../<?= asset('js/notificar.js') ?>" defer></script>
    <script src="../<?= asset('js/admin.js') ?>" defer></script>
</head>
<body>
    <header class="barra">
        <a href="index.php" class="marca"><img src="../assets/img/marca/logo-cebu.jpg" alt=""> <span>Bretes y Cepos <small>Panel</small></span></a>
        <button type="button" class="menu-boton" aria-expanded="false" aria-controls="menu"><i class="fas fa-bars"></i> Menú<?php if (array_sum($pendientes)): ?> <span class="cantidad"><?= array_sum($pendientes) ?></span><?php endif; ?></button>
        <div class="menu" id="menu">
            <nav aria-label="Secciones del panel">
                <?php foreach ($grupos as $grupo => $secciones): ?>
                <?php if ($grupo): ?><p><?= $grupo ?></p><?php endif; ?>
                <?php foreach ($secciones as $clave => [$url, $icono, $nombre]): ?>
                <a href="<?= $url ?>"<?= $clave === $seccion ? ' class="activa" aria-current="page"' : '' ?>><i class="fas <?= $icono ?>"></i> <?= $nombre ?><?php if (!empty($pendientes[$clave])): ?> <span class="cantidad" title="Por resolver"><?= $pendientes[$clave] ?></span><?php endif; ?></a>
                <?php endforeach; ?>
                <?php endforeach; ?>
            </nav>
            <div class="cuenta">
                <a href="../mi-cuenta.php" class="yo"><span class="inicial"><?= e(mb_strtoupper(mb_substr($nombre_cuenta, 0, 1))) ?></span> <span><strong><?= e($nombre_cuenta) ?></strong> <?= Auth::ROLES[$_SESSION['usuario_rol']][0] ?> <u>Mi cuenta</u></span></a>
                <div>
                    <a href="../index.php"><i class="fas fa-globe"></i> Ver sitio</a>
                    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a>
                </div>
            </div>
        </div>
    </header>
    <main>
        <?php if ($aviso): ?>
            <p class="aviso aviso-<?= e($aviso['tipo']) ?>" role="status"<?= $aviso['tipo'] === 'ok' ? ' data-notificar' : '' ?>><i class="fas <?= $aviso['tipo'] === 'ok' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i> <span><?= e($aviso['texto']) ?></span></p>
        <?php endif; ?>
