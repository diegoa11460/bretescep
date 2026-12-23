<?php

class Catalogo
{
    /**
     * Categorías activas con sus modelos.
     * Si la base no está disponible usa la copia de config/productos.php.
     */
    public static function categorias(): array
    {
        $pdo = Database::conectar();
        if ($pdo !== null) {
            try {
                return self::leer($pdo);
            } catch (PDOException $e) {
                error_log('Error al leer el catálogo: ' . $e->getMessage());
            }
        }
        return require BASE_PATH . '/config/productos.php';
    }

    private static function leer(PDO $pdo): array
    {
        $modelos = [];
        $productos = $pdo->query('SELECT categoria_id, nombre, titulo, descripcion, imagen FROM productos WHERE activo = 1 ORDER BY orden, id');
        foreach ($productos as $producto) {
            $modelos[$producto['categoria_id']][] = $producto;
        }

        $categorias = [];
        $filas = $pdo->query('SELECT id, nombre, etiqueta, icono, descripcion, consulta FROM categorias WHERE activo = 1 ORDER BY orden, id');
        foreach ($filas as $categoria) {
            // Una categoría sin productos activos no se muestra
            if (isset($modelos[$categoria['id']])) {
                $categorias[] = $categoria + ['modelos' => $modelos[$categoria['id']]];
            }
        }
        return $categorias;
    }
}
