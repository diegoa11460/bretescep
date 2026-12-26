<?php
/**
 * Datos del sitio que se cambian desde el panel (sección "Datos del sitio"),
 * con su valor original. Tipos: texto, parrafo, telefono, correo, imagen.
 * 'falta' marca lo que la ley pide para vender en línea: el panel avisa mientras esté vacío.
 */

return [
    'Contacto' => [
        'telefono'  => ['etiqueta' => 'Teléfono / WhatsApp', 'tipo' => 'telefono', 'max' => 30, 'defecto' => '+595 971 167 772', 'ayuda' => 'Con código de país. Se usa en todos los botones de WhatsApp.'],
        'ubicacion' => ['etiqueta' => 'Ubicación', 'tipo' => 'texto', 'max' => 150, 'defecto' => 'Quiindy - Paraguay — Envíos a todo el país'],
    ],
    'Empresa y condiciones de compra' => [
        'empresa_razon'       => ['etiqueta' => 'Razón social', 'tipo' => 'texto', 'max' => 150, 'defecto' => '', 'falta' => true, 'ayuda' => 'El nombre legal de la empresa. Aparece en Condiciones de compra.'],
        'empresa_propietario' => ['etiqueta' => 'Nombre del propietario', 'tipo' => 'texto', 'max' => 150, 'defecto' => '', 'falta' => true],
        'empresa_ruc'         => ['etiqueta' => 'RUC (opcional)', 'tipo' => 'texto', 'max' => 30, 'defecto' => ''],
        'empresa_domicilio'   => ['etiqueta' => 'Domicilio', 'tipo' => 'texto', 'max' => 200, 'defecto' => '', 'falta' => true, 'ayuda' => 'Calle, número y ciudad.'],
        'empresa_correo'      => ['etiqueta' => 'Correo de la empresa', 'tipo' => 'correo', 'max' => 100, 'defecto' => '', 'falta' => true],
        'compra_pago'         => ['etiqueta' => 'Formas de pago', 'tipo' => 'parrafo', 'max' => 500, 'defecto' => 'Se coordina por WhatsApp antes de confirmar la compra. El sitio no pide datos de tarjetas.'],
        'compra_impuestos'    => ['etiqueta' => 'Impuestos', 'tipo' => 'texto', 'max' => 150, 'defecto' => '', 'falta' => true, 'ayuda' => 'Ej: Los precios incluyen IVA.'],
        'compra_entrega'      => ['etiqueta' => 'Plazo y costo de entrega', 'tipo' => 'parrafo', 'max' => 500, 'defecto' => 'El plazo y el costo del envío dependen del producto y de tu ciudad. Te los pasamos por WhatsApp antes de confirmar la compra.'],
        'compra_garantia'     => ['etiqueta' => 'Garantía', 'tipo' => 'parrafo', 'max' => 500, 'defecto' => '', 'falta' => true, 'ayuda' => 'Cuánto dura y qué cubre.'],
    ],
    'Portada' => [
        'portada_titulo'    => ['etiqueta' => 'Título', 'tipo' => 'texto', 'max' => 60, 'defecto' => 'BRETES Y CEPOS'],
        'portada_destacado' => ['etiqueta' => 'Título en amarillo', 'tipo' => 'texto', 'max' => 60, 'defecto' => 'PARAGUAY'],
        'portada_texto'     => ['etiqueta' => 'Frase', 'tipo' => 'parrafo', 'max' => 300, 'defecto' => "La solución integral del sector ganadero.\nCalidad, durabilidad y precisión en cada obra."],
        'portada_fondo'     => ['etiqueta' => 'Foto de fondo', 'tipo' => 'imagen', 'defecto' => 'galeria/bretescepos.jpg', 'ayuda' => 'Las fotos del carrusel se eligen en Galería.'],
    ],
    'Quiénes somos' => [
        'nosotros_titulo'  => ['etiqueta' => 'Título', 'tipo' => 'parrafo', 'max' => 120, 'defecto' => "Más de una década\nal servicio del campo"],
        'nosotros_texto'   => [
            'etiqueta' => 'Texto', 'tipo' => 'parrafo', 'max' => 2000, 'ayuda' => 'Dejá una línea vacía para separar párrafos.',
            'defecto'  => "BRETES Y CEPOS PARAGUAY es la empresa de referencia en infraestructura ganadera del país. Brindamos todas las facilidades para el manejo adecuado de ganados vacunos y ovinos, mediante una estupenda infraestructura en la creación de corrales con equipamientos completos.\n\nTambién proporcionamos básculas de alta precisión, estructuras metálicas para tinglados, comederos, bebederos y mucho más. Trabajamos con los mejores materiales del mercado para garantizar obras que duran décadas.",
        ],
        'nosotros_foto'    => ['etiqueta' => 'Foto', 'tipo' => 'imagen', 'defecto' => 'galeria/bretescepos.jpg'],
        'dato_obras'       => ['etiqueta' => 'Obras realizadas', 'tipo' => 'texto', 'max' => 10, 'defecto' => '+100'],
        'dato_experiencia' => ['etiqueta' => 'Años de experiencia', 'tipo' => 'texto', 'max' => 10, 'defecto' => '+10'],
        'dato_departamentos' => ['etiqueta' => 'Departamentos atendidos', 'tipo' => 'texto', 'max' => 10, 'defecto' => '17'],
        'mision'           => ['etiqueta' => 'Misión', 'tipo' => 'parrafo', 'max' => 600, 'defecto' => 'Desarrollar y fabricar equipamiento de alta calidad para el manejo de ganado vacuno y ovino, priorizando la innovación, durabilidad y un manejo racional que facilite la gestión del productor.'],
        'vision'           => ['etiqueta' => 'Visión', 'tipo' => 'parrafo', 'max' => 600, 'defecto' => 'Ser la primera opción para los productores ganaderos del Paraguay, alcanzando el liderazgo en ventas a nivel nacional con infraestructura de clase mundial.'],
    ],
];
