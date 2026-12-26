<?php

/**
 * Copias temporales de lo que se lee de la base en cada visita (catálogo, galería y datos del sitio).
 * El panel las borra al guardar. Los precios de un pedido nunca salen de acá: ver Catalogo::preciosVigentes().
 */
class Cache
{
    private const CARPETA  = BASE_PATH . '/storage/cache/';
    private const SEGUNDOS = 60;

    /**
     * Devuelve la copia si es reciente; si no, la vuelve a leer con $leer.
     * Si $leer devuelve null (la base no responde), usa la última copia, aunque sea vieja.
     */
    public static function recordar(string $clave, callable $leer): ?array
    {
        $archivo = self::CARPETA . $clave . '.json';
        $copia   = is_file($archivo) ? json_decode((string) @file_get_contents($archivo), true) : null;
        if (is_array($copia) && @filemtime($archivo) > time() - self::SEGUNDOS) {
            return $copia;
        }

        $datos = $leer();
        if ($datos === null) {
            return is_array($copia) ? $copia : null;
        }

        // Se escribe aparte y se reemplaza de una vez, para que nadie lea un archivo a medias
        $temporal = $archivo . '.' . bin2hex(random_bytes(4));
        if (@file_put_contents($temporal, json_encode($datos)) === false || !@rename($temporal, $archivo)) {
            @unlink($temporal);
        }
        return $datos;
    }

    /** Se llama después de cada cambio hecho desde el panel. */
    public static function vaciar(): void
    {
        array_map(fn($archivo) => @unlink($archivo), glob(self::CARPETA . '*.json'));
    }
}
