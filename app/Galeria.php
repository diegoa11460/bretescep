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

        $filas = Cache::recordar('galeria', function () {
            $pdo = Database::conectar();
            try {
                return $pdo ? $pdo->query('SELECT * FROM galeria ORDER BY orden, id')->fetchAll() : null;
            } catch (PDOException $e) {
                error_log('Error al leer la galería: ' . $e->getMessage());
                return null;
            }
        });
        if ($filas !== null) {
            return $fotos = array_values(array_filter($filas, fn($f) => Imagenes::existe($f['imagen'], 'galeria')));
        }

        // Sin base de datos: las fotos que haya en la carpeta
        $archivos = preg_grep('/\.(jpe?g|png|webp)$/i', scandir(BASE_PATH . '/public/assets/img/galeria'));
        return $fotos = array_map(fn($a) => ['imagen' => $a, 'descripcion' => null, 'en_portada' => 0], array_values($archivos));
    }

    /** Rutas de las fotos elegidas para el carrusel. Vacío si no hay ninguna. */
    public static function carrusel(): array
    {
        $portada = array_filter(self::fotos(), fn($f) => $f['en_portada']);
        return array_map(fn($f) => 'assets/img/galeria/' . rawurlencode($f['imagen']), array_values($portada));
    }
}
