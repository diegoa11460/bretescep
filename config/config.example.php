<?php
/**
 * Plantilla de configuración.
 * Copiala como config.local.php y completá los datos de cada entorno.
 * config.local.php no se sube a Git.
 */

return [
    // true solo en desarrollo: muestra los errores en pantalla
    'debug' => false,

    'db' => [
        'host'     => '127.0.0.1',
        'puerto'   => '3306',
        'nombre'   => 'bretes_cepos',
        'usuario'  => 'root',
        'password' => '',
    ],

    'google' => [
        'client_id'     => '',
        'client_secret' => '',
        // Debe coincidir con la URL autorizada en Google Cloud
        'redirect_uri'  => 'http://localhost/bretescep/google-callback.php',
    ],

    'correo' => [
        // Casilla que recibe las consultas del formulario
        'destinatario' => '',
        // Gmail que manda los códigos para recuperar la contraseña. Es más fácil ponerlo desde el panel, en Correo
        'smtp_usuario' => '',
        'smtp_clave'   => '',
    ],
];
