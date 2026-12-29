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

    /** Un producto de la Tienda con los datos de su categoría, o null si no está a la venta. */
    public static function producto(int $id): ?array
    {
        foreach (self::tienda() as $categoria) {
            foreach ($categoria['modelos'] as $modelo) {
                if (($modelo['id'] ?? null) === $id) {
                    return $modelo + ['categoria' => $categoria['nombre'], 'etiqueta' => $categoria['etiqueta']];
                }
            }
        }
        return null;
    }

    /** Lo que se hace a pedido: productos sin precio, que van a presupuesto. */
    public static function aPedido(): array
    {
        return self::filtrar(fn($modelo) => !isset($modelo['precio']));
    }

    /** Fotos del Inicio para los equipos que todavía no tienen una propia: nombre => [foto, cómo se muestra]. */
    private const FOTOS_INICIO = [
        'Básculas'           => ['productos/balanza.webp', 'recorte'],
        'Portones de Madera' => ['galeria/bretescepos.jpg', 'portones'],
    ];

    /** Categorías de Equipamientos con una foto para el Inicio, si hay: la del primer modelo que tenga una de buen tamaño. */
    public static function paraInicio(): array
    {
        return array_map(function ($categoria) {
            [$foto, $estilo] = self::FOTOS_INICIO[$categoria['nombre']] ?? [null, ''];
            foreach ($categoria['modelos'] as $modelo) {
                $archivo = BASE_PATH . '/public/assets/img/productos/' . $modelo['imagen'];
                if (Imagenes::existe($modelo['imagen']) && (@getimagesize($archivo)[0] ?? 0) >= 600) {
                    [$foto, $estilo] = ['productos/' . rawurlencode($modelo['imagen']), ''];
                    break;
                }
            }
            return $categoria + ['foto' => $foto, 'estilo' => $estilo];
        }, self::aPedido());
    }

    /** Mayor descuento que se puede poner desde el panel, en porcentaje. */
    public const DESCUENTO_MAXIMO = 90;

    /** Lo que paga el cliente: el precio menos el descuento, en guaraníes enteros. El panel hace la misma cuenta en admin.js. */
    public static function conDescuento(int $precio, ?int $descuento): int
    {
        return $descuento ? max(1, intdiv($precio * (100 - $descuento), 100)) : $precio;
    }

    /** Precios vigentes, ya con el descuento: [nombre => guaraníes]. */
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

    /** Precios leídos de la base en el momento, ya con el descuento, para cobrar un pedido. */
    public static function preciosVigentes(): array
    {
        try {
            $pdo = Database::conectar();
            if ($pdo !== null) {
                $productos = $pdo->query(
                    'SELECT p.nombre, p.precio, p.descuento FROM productos p JOIN categorias c ON c.id = p.categoria_id
                     WHERE p.activo = 1 AND c.activo = 1 AND p.precio IS NOT NULL'
                )->fetchAll();
                return array_column(array_map(fn($p) => ['nombre' => $p['nombre'], 'precio' => self::conDescuento($p['precio'], $p['descuento'])], $productos), 'precio', 'nombre');
            }
        } catch (PDOException $e) {
            error_log('Error al leer los precios: ' . $e->getMessage());
        }
        return []; // sin la base no se puede vender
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
                if ($pdo) {
                    Pedidos::cancelarVencidos($pdo); // su stock vuelve a estar a la venta
                }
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
        $productos = $pdo->query('SELECT id, categoria_id, nombre, titulo, descripcion, precio, descuento, stock, imagen FROM productos WHERE activo = 1 ORDER BY orden, id');
        foreach ($productos as $producto) {
            // 'precio' es siempre lo que se cobra; el original queda aparte, para mostrarlo tachado
            if ($producto['precio'] !== null && $producto['descuento']) {
                $producto['precio_original'] = $producto['precio'];
                $producto['precio']          = self::conDescuento($producto['precio'], $producto['descuento']);
            }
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
