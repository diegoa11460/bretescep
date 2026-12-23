<?php

class Galeria
{
    /** Fotos de obras en el orden del panel: [['imagen' => ..., 'descripcion' => ..., 'en_portada' => ...]]. */
    public static function fotos(): array
    {
        static $fotos = null;
        if ($fotos !== null) {
            return $fotos;
        }

        $pdo = Database::conectar();
        if ($pdo !== null) {
            try {
                $filas = $pdo->query('SELECT * FROM galeria ORDER BY orden, id')->fetchAll();
                return $fotos = array_values(array_filter($filas, fn($f) => Imagenes::existe($f['imagen'], 'galeria')));
            } catch (PDOException $e) {
                error_log('Error al leer la galería: ' . $e->getMessage());
            }
        }

        // Sin base de datos: las fotos que haya en la carpeta
        $archivos = preg_grep('/\.(jpe?g|png|webp)$/i', scandir(BASE_PATH . '/public/assets/img/galeria'));
        return $fotos = array_map(fn($a) => ['imagen' => $a, 'descripcion' => null, 'en_portada' => 0], array_values($archivos));
    }

    /** Rutas de las fotos del carrusel. */
    public static function carrusel(): array
    {
        $portada = array_filter(self::fotos(), fn($f) => $f['en_portada']);
        return $portada
            ? array_map(fn($f) => 'assets/img/galeria/' . rawurlencode($f['imagen']), array_values($portada))
            : ['assets/img/productos/balanza.jpg'];
    }
}
