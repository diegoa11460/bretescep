<?php

/** Pedidos de presupuesto de Equipamientos: lo que se hace a medida y se conversa por WhatsApp. */
class Presupuestos
{
    /** Listas del panel, en el orden en que avanza cada uno. */
    public const ESTADOS = ['nuevo' => 'Nuevos', 'presupuestado' => 'Presupuestados', 'aceptado' => 'Aceptados', 'perdido' => 'No siguieron'];

    /** Guarda el pedido de presupuesto y devuelve su número, o null si no se pudo. Solo anota equipamientos o categorías que existen. */
    public static function guardar(array $datos): ?int
    {
        // Si vuelve a tocar el botón con los mismos datos, se usa el que ya está guardado
        $huella = md5(json_encode($datos));
        $ultimo = $_SESSION['ultimo_presupuesto'] ?? null;
        if ($ultimo && $ultimo['huella'] === $huella && $ultimo['hora'] > time() - 3600) {
            return $ultimo['id'];
        }
        $pdo = Database::conectar();
        if ($pdo === null || !Limite::permite($pdo, 'presupuesto')) {
            return null;
        }
        try {
            $pdo->prepare(
                'INSERT INTO presupuestos (producto_id, producto, nombre, telefono, ciudad, instalacion)
                 VALUES ((SELECT id FROM productos WHERE nombre = ?),
                         COALESCE((SELECT nombre FROM productos WHERE nombre = ?), (SELECT nombre FROM categorias WHERE nombre = ?), "Equipamiento"),
                         ?, ?, ?, ?)'
            )->execute([$datos['producto'], $datos['producto'], $datos['producto'], $datos['nombre'], $datos['telefono'], $datos['ciudad'] ?: null, $datos['instalacion']]);
        } catch (PDOException $e) {
            error_log('Error al guardar un presupuesto: ' . $e->getMessage());
            return null;
        }
        $id = (int) $pdo->lastInsertId();
        $_SESSION['ultimo_presupuesto'] = ['huella' => $huella, 'hora' => time(), 'id' => $id];
        return $id;
    }

    /** Presupuestos de un estado, del más nuevo al más viejo. */
    public static function listar(PDO $pdo, string $estado): array
    {
        $stmt = $pdo->prepare('SELECT *, TIMESTAMPDIFF(MINUTE, fecha, NOW()) AS minutos FROM presupuestos WHERE estado = ? ORDER BY id DESC LIMIT 200');
        $stmt->execute([$estado]);
        return $stmt->fetchAll();
    }

    /** Los equipamientos por los que más preguntan: [nombre => veces]. */
    public static function masPedidos(PDO $pdo): array
    {
        return $pdo->query('SELECT producto, COUNT(*) FROM presupuestos GROUP BY producto ORDER BY COUNT(*) DESC, producto LIMIT 5')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
