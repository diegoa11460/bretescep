<?php
/**
 * Todas las direcciones del sitio: dirección => su controlador, en app/Controllers/.
 * Para sumar una página: creá el controlador y la vista, y agregala acá.
 * Lo que no está en esta lista muestra "No encontramos esa página".
 */
return [
    // Páginas públicas
    ''              => 'inicio',
    'nosotros'      => 'nosotros',
    'equipamientos' => 'equipamientos',
    'tienda'        => 'tienda',
    'producto'      => 'producto',
    'galeria'       => 'galeria',
    'contacto'      => 'contacto',
    'send_mail'     => 'send_mail',
    'presupuesto'   => 'presupuesto',
    'condiciones'   => 'condiciones',
    'privacidad'    => 'privacidad',

    // Entrar, registrarse y recuperar la contraseña
    'login'           => 'login',
    'logout'          => 'logout',
    'registro'        => 'registro',
    'google-callback' => 'google-callback',
    'unir-google'     => 'unir-google',
    'olvide'          => 'olvide',
    'cambiar-clave'   => 'cambiar-clave',

    // Con la sesión iniciada
    'mi-cuenta'   => 'mi-cuenta',
    'mis-pedidos' => 'mis-pedidos',
    'comprar'     => 'comprar',
    'pago'        => 'pago',
    'comprobante' => 'comprobante',

    // Panel de administración. Cada controlador revisa el permiso
    'admin/'              => 'admin/inicio',
    'admin/equipamientos' => 'admin/equipamientos',
    'admin/tienda'        => 'admin/tienda',
    'admin/producto'      => 'admin/producto',
    'admin/categorias'    => 'admin/categorias',
    'admin/categoria'     => 'admin/categoria',
    'admin/galeria'       => 'admin/galeria',
    'admin/pedidos'       => 'admin/pedidos',
    'admin/pago'          => 'admin/pago',
    'admin/presupuestos'  => 'admin/presupuestos',
    'admin/consultas'     => 'admin/consultas',
    'admin/usuarios'      => 'admin/usuarios',
    'admin/usuario'       => 'admin/usuario',
    'admin/correo'        => 'admin/correo',
    'admin/ajustes'       => 'admin/ajustes',
    'admin/historial'     => 'admin/historial',
];
