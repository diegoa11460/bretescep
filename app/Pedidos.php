<?php

/** No alcanza el stock para un pedido. El mensaje se le puede mostrar a la persona. */
class SinStock extends RuntimeException
{
    /** @param array $faltan [nombre => unidades que quedan] */
    public function __construct(array $faltan)
    {
        $partes = [];
        foreach ($faltan as $nombre => $quedan) {
            $partes[] = $quedan ? "$nombre: " . ($quedan === 1 ? 'queda 1 unidad' : "quedan $quedan unidades") : "$nombre: se terminó el stock";
        }
        parent::__construct(implode('. ', $partes) . '.');
    }
}

class Pedidos
{
    /** Cómo ve el cliente cada estado: nombre y explicación. */
    public const ESTADOS_CLIENTE = [
        'pendiente'     => ['Pendiente', 'Recibimos tu pedido. Te vamos a escribir para coordinar.'],
        'presupuestado' => ['Presupuestado', 'Ya te pasamos el presupuesto. Si no lo viste, escribinos.'],
        'vendido'       => ['Vendido', 'La compra está confirmada.'],
        'rechazado'     => ['Cancelado', 'Este pedido no sigue adelante. Si tenés dudas, escribinos.'],
    ];

    /**
     * Deja solo productos que están a la venta en la Tienda, con cantidades razonables.
     * Recibe el carrito en JSON y devuelve
     * [nombre => ['cantidad' => , 'precio' => ]]. El precio sale siempre de la base.
     */
    public static function productos(string $json): array
    {
        $carrito   = json_decode($json, true);
        $precios   = Catalogo::preciosVigentes();
        $productos = [];
        foreach (is_array($carrito) ? $carrito : [] as $item) {
            $nombre   = $item['nombre'] ?? null;
            $cantidad = $item['cantidad'] ?? null;
            if (is_string($nombre) && isset($precios[$nombre]) && is_int($cantidad) && $cantidad > 0) {
                $productos[$nombre] = ['cantidad' => min($cantidad, 999), 'precio' => $precios[$nombre]];
            }
        }
        return $productos;
    }

    /** Suma de los productos con precio. */
    public static function total(array $productos): int
    {
        return array_sum(array_map(fn($p) => $p['cantidad'] * (int) $p['precio'], $productos));
    }

    /** true si hay algo sin precio, que la empresa tiene que presupuestar. */
    public static function aPresupuestar(array $productos): bool
    {
        return in_array(null, array_column($productos, 'precio'), true);
    }

    /** Guarda el pedido, descuenta el stock y devuelve su número, o null si no se pudo. Lanza SinStock si no alcanza. */
    public static function guardar(string $nombre, string $telefono, array $productos): ?int
    {
        // Si vuelve a tocar el botón con el mismo pedido, se usa el que ya está guardado
        $huella = md5(json_encode([$nombre, $telefono, $productos]));
        $ultimo = $_SESSION['ultimo_pedido'] ?? null;
        $pdo    = Database::conectar();
        if ($pdo === null) {
            return null;
        }

        try {
            if ($ultimo && $ultimo['huella'] === $huella && $ultimo['hora'] > time() - 3600) {
                $stmt = $pdo->prepare('SELECT id FROM pedidos WHERE id = ?');
                $stmt->execute([$ultimo['id']]);
                if ($stmt->fetch()) {
                    return $ultimo['id'];
                }
            }
            $pdo->beginTransaction();
            // Los productos quedan tomados hasta terminar: dos personas no pueden comprar la última unidad a la vez
            $marcas = implode(',', array_fill(0, count($productos), '?'));
            $pdo->prepare("SELECT id FROM productos WHERE nombre IN ($marcas) ORDER BY id FOR UPDATE")->execute(array_map('strval', array_keys($productos)));
            $pdo->prepare('INSERT INTO pedidos (usuario_id, nombre, telefono) VALUES ((SELECT id FROM usuarios WHERE id = ?), ?, ?)')
                ->execute([$_SESSION['usuario_id'] ?? null, $nombre, $telefono]);
            $id   = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO pedido_productos (pedido_id, producto_id, nombre, precio, cantidad) VALUES (?, (SELECT id FROM productos WHERE nombre = ?), ?, ?, ?)');
            foreach ($productos as $producto => $p) {
                $stmt->execute([$id, $producto, $producto, $p['precio'], $p['cantidad']]);
            }
            self::reservar($pdo, $id);
            $pdo->commit();
        } catch (SinStock $e) {
            $pdo->rollBack();
            throw $e;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Error al guardar un pedido: ' . $e->getMessage());
            return null;
        }

        // La tienda muestra enseguida lo que queda
        Cache::vaciar();
        $_SESSION['ultimo_pedido'] = ['huella' => $huella, 'hora' => time(), 'id' => $id];
        return $id;
    }

    /** Cambia el estado. Al rechazar, lo reservado vuelve al stock; al reactivar, se descuenta otra vez. Lanza SinStock si no alcanza. */
    public static function cambiarEstado(PDO $pdo, int $id, string $nuevo): void
    {
        self::enTransaccion($pdo, $id, function (string $anterior) use ($pdo, $id, $nuevo) {
            if ($nuevo === 'rechazado') {
                self::liberar($pdo, $id);
            } elseif ($anterior === 'rechazado') {
                self::reservar($pdo, $id);
            }
            $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?')->execute([$nuevo, $id]);
        });
    }

    /** Elimina el pedido. Si no llegó a venderse, lo reservado vuelve al stock. */
    public static function eliminar(PDO $pdo, int $id): void
    {
        self::enTransaccion($pdo, $id, function (string $estado) use ($pdo, $id) {
            if ($estado !== 'vendido') {
                self::liberar($pdo, $id);
            }
            // Sus productos se borran junto con el pedido (ON DELETE CASCADE)
            $pdo->prepare('DELETE FROM pedidos WHERE id = ?')->execute([$id]);
        });
    }

    private static function enTransaccion(PDO $pdo, int $id, callable $cambio): void
    {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT estado FROM pedidos WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            $estado = $stmt->fetchColumn();
            if ($estado !== false) {
                $cambio($estado);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        Cache::vaciar();
    }

    /** Descuenta del stock lo que lleva el pedido. Los productos sin control de stock no cambian. */
    private static function reservar(PDO $pdo, int $id): void
    {
        $stmt = $pdo->prepare(
            'SELECT x.id, x.producto_id, x.nombre, x.cantidad, p.stock
             FROM pedido_productos x JOIN productos p ON p.id = x.producto_id
             WHERE x.pedido_id = ? AND x.reservado = 0 AND p.stock IS NOT NULL ORDER BY p.id FOR UPDATE'
        );
        $stmt->execute([$id]);
        $lineas = $stmt->fetchAll();
        $faltan = array_column(array_filter($lineas, fn($x) => $x['stock'] < $x['cantidad']), 'stock', 'nombre');
        if ($faltan) {
            throw new SinStock($faltan);
        }
        foreach ($lineas as $x) {
            $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?')->execute([$x['cantidad'], $x['producto_id']]);
            $pdo->prepare('UPDATE pedido_productos SET reservado = cantidad WHERE id = ?')->execute([$x['id']]);
        }
    }

    private static function liberar(PDO $pdo, int $id): void
    {
        $pdo->prepare(
            'UPDATE productos p JOIN pedido_productos x ON x.producto_id = p.id
             SET p.stock = p.stock + x.reservado
             WHERE x.pedido_id = ? AND x.reservado > 0'
        )->execute([$id]);
        $pdo->prepare('UPDATE pedido_productos SET reservado = 0 WHERE pedido_id = ?')->execute([$id]);
    }

    /** Un pedido con sus productos, o null si ya no está. */
    public static function buscar(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
        $stmt->execute([$id]);
        $pedido = $stmt->fetch();
        if (!$pedido) {
            return null;
        }
        $stmt = $pdo->prepare('SELECT nombre, precio, cantidad FROM pedido_productos WHERE pedido_id = ? ORDER BY id');
        $stmt->execute([$id]);
        return $pedido + ['productos' => $stmt->fetchAll()];
    }

    /** Pedidos de un estado, del más nuevo al más viejo, con sus productos. */
    public static function listar(PDO $pdo, string $estado): array
    {
        $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE estado = ? ORDER BY id DESC LIMIT 200');
        $stmt->execute([$estado]);
        return self::conProductos($pdo, $stmt);
    }

    /** Pedidos hechos con una cuenta, del más nuevo al más viejo. */
    public static function deUsuario(PDO $pdo, int $usuario): array
    {
        $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY id DESC LIMIT 100');
        $stmt->execute([$usuario]);
        return self::conProductos($pdo, $stmt);
    }

    private static function conProductos(PDO $pdo, PDOStatement $stmt): array
    {
        $pedidos = array_column($stmt->fetchAll(), null, 'id');
        if ($pedidos) {
            $marcas = implode(',', array_fill(0, count($pedidos), '?'));
            $stmt = $pdo->prepare("SELECT pedido_id, nombre, precio, cantidad FROM pedido_productos WHERE pedido_id IN ($marcas) ORDER BY id");
            $stmt->execute(array_keys($pedidos));
            foreach ($stmt as $producto) {
                $pedidos[$producto['pedido_id']]['productos'][] = $producto;
            }
        }
        return $pedidos;
    }
}
