<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php if (!empty($base)): ?><base href="<?= e($base) ?>"><?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#057C3E">
    <meta name="description" content="Bretes y Cepos Paraguay - Soluciones ganaderas de alta calidad. Corrales, básculas, tinglados, comederos y bebederos. Envíos a todo el país.">
    <meta name="keywords" content="bretes paraguay, cepos ganaderos, corrales, básculas, tinglados, ganadería paraguay">
    <meta property="og:title" content="Bretes y Cepos Paraguay">
    <meta property="og:description" content="Infraestructura ganadera de clase mundial. Corrales, básculas, tinglados y más.">
    <meta property="og:image" content="assets/img/galeria/bretescepos.jpg">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/notificar.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/cookies.css') ?>">
    <?php foreach ($css ?? [] as $archivo): ?>
    <link rel="stylesheet" href="<?= asset('css/' . $archivo) ?>">
    <?php endforeach; ?>
    <link rel="icon" type="image/jpeg" href="assets/img/marca/logo-cebu.jpg">
    <link rel="shortcut icon" href="assets/img/marca/logo-cebu.jpg">
    <?php foreach ($js ?? [] as $archivo): ?>
    <script src="<?= asset('js/' . $archivo) ?>"></script>
    <?php endforeach; ?>
</head>

<body>

    <a href="#contenido" class="saltar">Saltar al contenido</a>

<?php vista('partials/cookies'); ?>
    <!-- Botón flotante WhatsApp -->
    <a href="https://wa.me/<?= whatsapp() ?>?text=Hola,%20me%20interesa%20recibir%20información%20sobre%20sus%20equipos." 
   class="whatsapp-float" target="_blank" aria-label="Contactar por WhatsApp">
    <i class="fab fa-whatsapp"></i>
    <span class="wa-tooltip">¿Tienes alguna pregunta? Contáctanos ahora.</span>
</a>

