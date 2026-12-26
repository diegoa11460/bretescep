<?php

class Catalogo
{
    /**
     * Categorías activas con sus modelos.
     * Si la base no responde usa la última copia o, si no hay, config/productos.php.
     */
    public static function categorias(): array
    {
        static $categorias = null;
        return $categorias ??= self::cargar();
    }

    /** Lo que se vende en línea: productos con precio. */
    public static function tienda(): array
    {
        return self::filtrar(fn($modelo) => isset($modelo['precio']));
    }

    /** Lo que se hace a pedido: productos sin precio, que van a presupuesto. */
    public static function aPedido(): array
    {
        return self::filtrar(fn($modelo) => !isset($modelo['precio']));
    }

    /** Precios vigentes: [nombre => guaraníes]. */
    public static function precios(): array
    {
        $precios = [];
        foreach (self::tienda() as $categoria) {
            $precios += array_column($categoria['modelos'], 'precio', 'nombre');
        }
        return $precios;
    }

    /** Unidades disponibles de lo que se vende en la tienda: [nombre => cantidad, o null si no se controla]. */
    public static function stock(): array
    {
        $stock = [];
        foreach (self::tienda() as $categoria) {
            $stock += array_column($categoria['modelos'], 'stock', 'nombre');
        }
        return $stock;
    }

    /** Precios leídos de la base en el momento, para cobrar un pedido. */
    public static function preciosVigentes(): array
    {
        try {
            $pdo = Database::conectar();
            if ($pdo !== null) {
                return array_map('intval', $pdo->query(
                    'SELECT p.nombre, p.precio FROM productos p JOIN categorias c ON c.id = p.categoria_id
                     WHERE p.activo = 1 AND c.activo = 1 AND p.precio IS NOT NULL'
                )->fetchAll(PDO::FETCH_KEY_PAIR));
            }
        } catch (PDOException $e) {
            error_log('Error al leer los precios: ' . $e->getMessage());
        }
        // Sin base, el pedido llega igual por WhatsApp con los últimos precios conocidos
        return self::precios();
    }

    private static function filtrar(callable $condicion): array
    {
        $categorias = [];
        foreach (self::categorias() as $categoria) {
            $categoria['modelos'] = array_filter($categoria['modelos'], $condicion);
            if ($categoria['modelos']) {
                $categorias[] = $categoria;
            }
        }
        return $categorias;
    }

    private static function cargar(): array
    {
        return Cache::recordar('catalogo', function () {
            $pdo = Database::conectar();
            try {
                return $pdo ? self::leer($pdo) : null;
            } catch (PDOException $e) {
                error_log('Error al leer el catálogo: ' . $e->getMessage());
                return null;
            }
        }) ?? require BASE_PATH . '/config/productos.php';
    }

    private static function leer(PDO $pdo): array
    {
        $modelos = [];
        $productos = $pdo->query('SELECT categoria_id, nombre, titulo, descripcion, precio, stock, imagen FROM productos WHERE activo = 1 ORDER BY orden, id');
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
