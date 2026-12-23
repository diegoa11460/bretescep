<?php
/**
 * Copia de respaldo del catálogo.
 *
 * El sitio lee los productos de la base de datos (tablas categorias y productos).
 * Este archivo solo se usa cuando la base no está disponible.
 * Las fotos van en public/assets/img/productos/ con el nombre indicado en 'imagen';
 * mientras el archivo no exista se muestra "Foto próximamente".
 */

return [
    [
        'nombre'      => 'Cepos',
        'etiqueta'    => 'CEPOS',
        'icono'       => 'fa-lock',
        'descripcion' => 'Cepos de sujeción para vacunación, revisión veterinaria y tratamiento del ganado con máxima seguridad.',
        'consulta'    => 'Consulta sobre cepos',
        'modelos'     => [
            ['nombre' => 'Cepo Modelo A', 'titulo' => 'MODELO A', 'imagen' => 'cepos1.jpg'],
            ['nombre' => 'Cepo Modelo B', 'titulo' => 'MODELO B', 'imagen' => 'cepos2.jpg'],
            ['nombre' => 'Cepo Modelo C', 'titulo' => 'MODELO C', 'imagen' => 'cepos3.jpg'],
            ['nombre' => 'Cepo Modelo D', 'titulo' => 'MODELO D', 'imagen' => 'cepos4.jpg'],
        ],
    ],
    [
        'nombre'      => 'Básculas',
        'etiqueta'    => 'BÁSCULAS',
        'icono'       => 'fa-weight',
        'descripcion' => 'Básculas de precisión exacta para el pesaje de ganado. Modelos fijos y móviles disponibles.',
        'consulta'    => 'Consulta sobre basculas',
        'modelos'     => [
            ['nombre' => 'Báscula Modelo A', 'titulo' => 'MODELO A', 'imagen' => 'basculas1.jpg'],
            ['nombre' => 'Báscula Modelo B', 'titulo' => 'MODELO B', 'imagen' => 'basculas2.jpg'],
            ['nombre' => 'Báscula Modelo C', 'titulo' => 'MODELO C', 'imagen' => 'basculas3.jpg'],
            ['nombre' => 'Báscula Modelo D', 'titulo' => 'MODELO D', 'imagen' => 'basculas4.jpg'],
        ],
    ],
    [
        'nombre'      => 'Forrajeras de Metal',
        'etiqueta'    => 'FORRAJERAS',
        'icono'       => 'fa-seedling',
        'descripcion' => 'Forrajeras metálicas de alta resistencia para almacenamiento y distribución eficiente de forraje en establecimientos ganaderos.',
        'consulta'    => 'Consulta sobre forrajeras de metal',
        'modelos'     => [
            ['nombre' => 'Forrajera Modelo A', 'titulo' => 'MODELO A', 'imagen' => 'forrajera1.jpg'],
            ['nombre' => 'Forrajera Modelo B', 'titulo' => 'MODELO B', 'imagen' => 'forrajera2.jpg'],
            ['nombre' => 'Forrajera Modelo C', 'titulo' => 'MODELO C', 'imagen' => 'forrajera3.jpg'],
            ['nombre' => 'Forrajera Modelo D', 'titulo' => 'MODELO D', 'imagen' => 'forrajera4.jpg'],
        ],
    ],
    [
        'nombre'      => 'Portones de Madera',
        'etiqueta'    => 'PORTONES',
        'icono'       => 'fa-door-open',
        'descripcion' => 'Portones de madera robusta para accesos de establecimientos rurales, corrales y propiedades. Distintos tamaños y estilos disponibles.',
        'consulta'    => 'Consulta sobre portones de madera',
        'modelos'     => [
            ['nombre' => 'Portón Modelo A', 'titulo' => 'MODELO A', 'imagen' => 'porton1.jpg'],
            ['nombre' => 'Portón Modelo B', 'titulo' => 'MODELO B', 'imagen' => 'porton2.jpg'],
            ['nombre' => 'Portón Modelo C', 'titulo' => 'MODELO C', 'imagen' => 'porton3.jpg'],
            ['nombre' => 'Portón Modelo D', 'titulo' => 'MODELO D', 'imagen' => 'porton4.jpg'],
        ],
    ],
    [
        'nombre'      => 'Bisagras',
        'etiqueta'    => 'BISAGRAS',
        'icono'       => 'fa-door-closed',
        'descripcion' => 'Bisagras de alta resistencia para portones y corrales ganaderos. Distintos modelos y tamaños disponibles.',
        'consulta'    => 'Consulta sobre bisagras',
        'modelos'     => [
            ['nombre' => 'Bisagra Modelo A', 'titulo' => 'MODELO A', 'imagen' => 'bisagra1.jpg'],
            ['nombre' => 'Bisagra Modelo B', 'titulo' => 'MODELO B', 'imagen' => 'bisagra2.jpg'],
            ['nombre' => 'Bisagra Modelo C', 'titulo' => 'MODELO C', 'imagen' => 'bisagra3.jpg'],
            ['nombre' => 'Bisagra Modelo D', 'titulo' => 'MODELO D', 'imagen' => 'bisagra4.jpg'],
        ],
    ],
];
