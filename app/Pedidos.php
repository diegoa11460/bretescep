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

/** El cliente ya tiene demasiados pedidos sin pagar. El mensaje se le puede mostrar a la persona. */
class SinPagar extends RuntimeException
{
}

class Pedidos
{
    /** La Tienda con el carrito abierto, para seguir una compra. */
    public const CARRITO = 'tienda.php#mi-pedido';

    /** Estados en los que el pago ya está confirmado. */
    public const COBRADOS = ['pagado', 'enviado', 'entregado'];

    /** En el orden en que avanza un pedido. */
    public const ESTADOS = ['pendiente' => 'Esperando pago', 'pagado' => 'Pagado', 'enviado' => 'En camino', 'entregado' => 'Entregado', 'cancelado' => 'Cancelado'];

    /** Un pedido sin pagar reserva el stock estos días; después se cancela solo. */
    public const DIAS_PARA_PAGAR = 3;

    /** Pedidos sin confirmar que puede tener una cuenta a la vez: nadie puede reservar todo el stock sin pagar. */
    public const MAXIMO_SIN_PAGAR = 2;

    /** Cómo ve el cliente su pedido: [nombre del estado, explicación]. */
    public static function paraCliente(array $p): array
    {
        switch ($p['estado']) {
            case 'pagado':
                return ['Pagado', 'Confirmamos tu pago. Estamos preparando la entrega.'];
            case 'enviado':
                return ['En camino', 'Tu pedido ya salió para tu lugar.'];
            case 'entregado':
                return ['Entregado', '¡Gracias por tu compra!'];
            case 'cancelado':
                return ['Cancelado', ['cliente' => 'Lo cancelaste vos.', 'sin_pago' => 'Se canceló solo porque no recibimos el pago a tiempo. Podés pedirlo de nuevo.'][$p['cancelado_por']] ?? 'Este pedido no sigue adelante. Si tenés dudas, escribinos.'];
        }
        if ($p['pago_archivo']) {
            return ['Revisando tu pago', 'Recibimos tu comprobante. Cuando lo confirmemos, lo vas a ver acá.'];
        }
        $plazo = $p['vence'] ? ' Tenés tiempo hasta el ' . date('d/m', strtotime($p['vence'])) . ' a las ' . date('H:i', strtotime($p['vence'])) . '.' : '';
        if (!Pagos::medios()) {
            return ['Esperando pago', 'Tu pedido ya está reservado. En un rato vas a ver acá adónde enviar el pago.' . $plazo];
        }
        return ['Esperando pago', ($p['pago_rechazado'] ? 'No pudimos comprobar tu pago con el archivo que subiste. Subí otro o escribinos.' : 'Pagá el total y subí el comprobante.') . $plazo];
    }

    /** true si el cliente todavía puede cancelarlo solo: no pagó ni dijo que pagó. */
    public static function sePuedeCancelar(array $p): bool
    {
        return $p['estado'] === 'pendiente' && !$p['pago_archivo'];
    }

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

    /** Punto que marcó en el mapa, si está en Paraguay o cerca: [latitud, longitud]. Si no, [null, null]. */
    public static function punto(string $latitud, string $longitud): array
    {
        if (!is_numeric($latitud) || !is_numeric($longitud)) {
            return [null, null];
        }
        [$latitud, $longitud] = [round((float) $latitud, 6), round((float) $longitud, 6)];
        return $latitud > -29 && $latitud < -18 && $longitud > -64 && $longitud < -53 ? [$latitud, $longitud] : [null, null];
    }

    /** Guarda el pedido, descuenta el stock y devuelve su número, o null si no se pudo. Lanza SinStock si no alcanza o SinPagar si ya debe otros. $punto: adónde se entrega. */
    public static function guardar(PDO $pdo, int $usuario, string $nombre, string $telefono, array $punto, array $productos): ?int
    {
        try {
            $pdo->beginTransaction();
            // La cuenta queda tomada: dos compras a la vez tampoco pasan el máximo
            $pdo->prepare('SELECT id FROM usuarios WHERE id = ? FOR UPDATE')->execute([$usuario]);
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuario_id = ? AND estado = 'pendiente'");
            $stmt->execute([$usuario]);
            if ($stmt->fetchColumn() >= self::MAXIMO_SIN_PAGAR) {
                throw new SinPagar('Ya tenés ' . self::MAXIMO_SIN_PAGAR . ' pedidos esperando el pago o su confirmación. En Mis pedidos podés pagarlos o cancelar uno, y después volver a comprar.');
            }
            // Los productos quedan tomados hasta terminar: dos personas no pueden comprar la última unidad a la vez
            $marcas = implode(',', array_fill(0, count($productos), '?'));
            $pdo->prepare("SELECT id FROM productos WHERE nombre IN ($marcas) ORDER BY id FOR UPDATE")->execute(array_map('strval', array_keys($productos)));
            // Todo pedido tiene un plazo: si no, el stock quedaría reservado para siempre
            $vence = 'NOW() + INTERVAL ' . self::DIAS_PARA_PAGAR . ' DAY';
            $pdo->prepare("INSERT INTO pedidos (usuario_id, nombre, telefono, latitud, longitud, vence) VALUES (?, ?, ?, ?, ?, $vence)")->execute([$usuario, $nombre, $telefono, ...$punto]);
            $id   = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO pedido_productos (pedido_id, producto_id, nombre, precio, cantidad) VALUES (?, (SELECT id FROM productos WHERE nombre = ?), ?, ?, ?)');
            foreach ($productos as $producto => $p) {
                $stmt->execute([$id, $producto, $producto, $p['precio'], $p['cantidad']]);
            }
            self::reservar($pdo, $id);
            $pdo->commit();
        } catch (SinStock | SinPagar $e) {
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
        return $id;
    }

    /** Cambia el estado desde el panel. Al cancelar, lo reservado vuelve al stock; al reactivar, se descuenta otra vez. Lanza SinStock si no alcanza. */
    public static function cambiarEstado(PDO $pdo, int $id, string $nuevo): void
    {
        self::enTransaccion($pdo, $id, function (array $pedido) use ($pdo, $id, $nuevo) {
            if ($nuevo === 'cancelado') {
                self::liberar($pdo, $id);
            } elseif ($pedido['estado'] === 'cancelado') {
                self::reservar($pdo, $id);
            }
            $pagado = in_array($nuevo, self::COBRADOS, true);
            $vence  = $nuevo === 'pendiente' && !$pedido['pago_archivo'];
            $pdo->prepare(
                'UPDATE pedidos SET estado = ?, cancelado_por = NULL, pagado_fecha = ' . ($pagado ? 'COALESCE(pagado_fecha, NOW())' : 'NULL')
                . ', vence = ' . ($vence ? 'NOW() + INTERVAL ' . self::DIAS_PARA_PAGAR . ' DAY' : 'NULL') . ' WHERE id = ?'
            )->execute([$nuevo, $id]);
        });
    }

    /** El cliente cancela un pedido suyo sin pagar. Devuelve false si no es suyo o si ya no se puede. */
    public static function cancelar(PDO $pdo, int $id, int $usuario): bool
    {
        $cancelado = false;
        self::enTransaccion($pdo, $id, function (array $pedido) use ($pdo, $id, $usuario, &$cancelado) {
            if ((int) $pedido['usuario_id'] !== $usuario || !self::sePuedeCancelar($pedido)) {
                return;
            }
            self::liberar($pdo, $id);
            $pdo->prepare("UPDATE pedidos SET estado = 'cancelado', cancelado_por = 'cliente', vence = NULL WHERE id = ?")->execute([$id]);
            $cancelado = true;
        });
        return $cancelado;
    }

    /** Cancela los que pasaron el plazo sin pagar y devuelve su stock. Se llama desde las páginas: el hosting no tiene tareas programadas. */
    public static function cancelarVencidos(PDO $pdo): void
    {
        foreach ($pdo->query("SELECT id FROM pedidos WHERE estado = 'pendiente' AND vence < NOW()")->fetchAll(PDO::FETCH_COLUMN) as $id) {
            self::enTransaccion($pdo, (int) $id, function () use ($pdo, $id) {
                // Se vuelve a mirar el plazo: pudo pagar justo recién
                $stmt = $pdo->prepare("UPDATE pedidos SET estado = 'cancelado', cancelado_por = 'sin_pago', vence = NULL WHERE id = ? AND estado = 'pendiente' AND vence < NOW()");
                $stmt->execute([$id]);
                if ($stmt->rowCount()) {
                    self::liberar($pdo, (int) $id);
                }
            });
        }
    }

    /** Guarda el comprobante que subió el cliente. Desde ahí el pedido ya no vence. Devuelve false si no es suyo o ya no espera el pago. */
    public static function recibirPago(PDO $pdo, int $id, int $usuario, string $archivo): bool
    {
        $anterior = false;
        self::enTransaccion($pdo, $id, function (array $pedido) use ($pdo, $id, $usuario, $archivo, &$anterior) {
            if ((int) $pedido['usuario_id'] !== $usuario || $pedido['estado'] !== 'pendiente') {
                return;
            }
            $pdo->prepare('UPDATE pedidos SET pago_archivo = ?, pago_fecha = NOW(), pago_rechazado = 0, vence = NULL WHERE id = ?')->execute([$archivo, $id]);
            $anterior = $pedido['pago_archivo'];
        });
        Pagos::borrar($anterior ?: null);
        return $anterior !== false;
    }

    /** El comprobante no sirve: se le pide otro al cliente y el plazo empieza de nuevo. */
    public static function pedirOtroPago(PDO $pdo, int $id): void
    {
        $anterior = null;
        self::enTransaccion($pdo, $id, function (array $pedido) use ($pdo, $id, &$anterior) {
            if ($pedido['estado'] !== 'pendiente' || !$pedido['pago_archivo']) {
                return;
            }
            $pdo->prepare('UPDATE pedidos SET pago_archivo = NULL, pago_fecha = NULL, pago_rechazado = 1, vence = NOW() + INTERVAL ' . self::DIAS_PARA_PAGAR . ' DAY WHERE id = ?')->execute([$id]);
            $anterior = $pedido['pago_archivo'];
        });
        Pagos::borrar($anterior);
    }

    /** Elimina el pedido y su comprobante. Si no llegó a cobrarse, lo reservado vuelve al stock. */
    public static function eliminar(PDO $pdo, int $id): void
    {
        $archivo = null;
        self::enTransaccion($pdo, $id, function (array $pedido) use ($pdo, $id, &$archivo) {
            if (!in_array($pedido['estado'], self::COBRADOS, true)) {
                self::liberar($pdo, $id);
            }
            // Sus productos se borran junto con el pedido (ON DELETE CASCADE)
            $pdo->prepare('DELETE FROM pedidos WHERE id = ?')->execute([$id]);
            $archivo = $pedido['pago_archivo'];
        });
        Pagos::borrar($archivo);
    }

    private static function enTransaccion(PDO $pdo, int $id, callable $cambio): void
    {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            if ($pedido = $stmt->fetch()) {
                $cambio($pedido);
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

    /** Pedidos de un estado, del más nuevo al más viejo, con sus productos. Primero, los que tienen un pago para revisar. */
    public static function listar(PDO $pdo, string $estado): array
    {
        $stmt = $pdo->prepare('SELECT *, TIMESTAMPDIFF(MINUTE, fecha, NOW()) AS minutos FROM pedidos WHERE estado = ? ORDER BY estado = "pendiente" AND pago_archivo IS NOT NULL DESC, id DESC LIMIT 200');
        $stmt->execute([$estado]);
        return self::conProductos($pdo, $stmt);
    }

    /** Los últimos pedidos de cualquier estado, con sus productos. */
    public static function ultimos(PDO $pdo, int $cantidad): array
    {
        return self::conProductos($pdo, $pdo->query("SELECT *, TIMESTAMPDIFF(MINUTE, fecha, NOW()) AS minutos FROM pedidos ORDER BY id DESC LIMIT $cantidad"));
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
