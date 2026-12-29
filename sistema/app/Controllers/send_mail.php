<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('contacto');
}
if (!csrf_valido()) {
    redirigir('contacto?error=sesion');
}

// Sin saltos de línea: estos datos llegan al asunto del correo
$linea = fn(string $campo) => trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', strip_tags(campo($campo))));

// Los largos máximos son los de la tabla consultas
$nombre   = mb_substr($linea('nombre'), 0, 100);
$telefono = mb_substr($linea('telefono'), 0, 50);
$email    = campo('email');
$mensaje  = mb_substr(strip_tags(campo('mensaje')), 0, 10000);

if ($nombre === '' || $mensaje === '') {
    redirigir('contacto?error=campos');
}
if (campo('acepto') !== '1') {
    redirigir('contacto?error=acepto');
}
if ($email !== '' && (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    redirigir('contacto?error=email');
}

$pdo = Database::conectar();
if ($pdo && !Limite::permite($pdo, 'consulta')) {
    redirigir('contacto?error=limite');
}

$servicios = [
    'bretes'    => 'Bretes Ganaderos',
    'cepos'     => 'Cepos de Contención',
    'basculas'  => 'Básculas de Pesaje',
    'tinglados' => 'Tinglados y Estructuras Metálicas',
    'comederos' => 'Comederos / Bebederos',
    'otro'      => 'Otro / Presupuesto General',
];
$servicio_texto = $servicios[campo('servicio')] ?? 'Consulta General';

$datos = compact('nombre', 'telefono', 'email', 'mensaje', 'servicio_texto');

// La consulta se considera recibida si quedó guardada o si salió el correo
$guardada = Consultas::guardar($datos);
$enviada  = Mailer::enviarConsulta($datos);

redirigir($guardada || $enviada ? 'contacto?enviado=1' : 'contacto?error=envio');
