<?php

/**
 * Quién hizo qué en el panel y cuándo. Se ve en admin/historial.php, solo para leer:
 * ninguna página lo cambia ni lo borra, así sirve para saber qué pasó. Nunca se anotan contraseñas ni claves.
 */
class Historial
{
    /** Lo más viejo se borra solo. */
    public const MESES = 12;

    /** tipo => [nombre, ícono] */
    public const TIPOS = [
        'pago'        => ['Datos para recibir pagos', 'fa-wallet'],
        'pedido'      => ['Pedidos', 'fa-clipboard-list'],
        'producto'    => ['Productos', 'fa-box'],
        'categoria'   => ['Categorías', 'fa-tags'],
        'galeria'     => ['Galería', 'fa-images'],
        'presupuesto' => ['Presupuestos', 'fa-file-invoice-dollar'],
        'consulta'    => ['Consultas', 'fa-envelope'],
        'usuario'     => ['Usuarios y contraseñas', 'fa-users'],
        'sitio'       => ['Datos del sitio', 'fa-sliders-h'],
        'correo'      => ['Correo', 'fa-paper-plane'],
        'entrada'     => ['Entradas al panel', 'fa-sign-in-alt'],
    ];

    /**
     * Anota algo que ya se hizo. Lo hizo quien tiene la sesión abierta, salvo que se indique otra cuenta (id, nombre, usuario).
     * Si no se puede anotar queda en el registro de errores: no se pierde el cambio que la persona ya guardó.
     */
    public static function anotar(PDO $pdo, string $tipo, string $que, string $detalle = '', ?array $cuenta = null): void
    {
        $cuenta ??= ['id' => $_SESSION['usuario_id'], 'nombre' => $_SESSION['usuario_nombre'], 'usuario' => $_SESSION['usuario_usuario']];
        try {
            // El nombre se copia: se sigue sabiendo quién fue aunque después se borre la cuenta
            $pdo->prepare('INSERT INTO historial (usuario_id, nombre, usuario, tipo, que, detalle) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([$cuenta['id'], $cuenta['nombre'], $cuenta['usuario'], $tipo, mb_substr($que, 0, 255), mb_substr($detalle, 0, 4000) ?: null]);
        } catch (PDOException $e) {
            error_log('Error al anotar en el historial: ' . $e->getMessage() . " ($que)");
        }
    }

    /**
     * Anota una edición: "Cambió el precio de Báscula" o, si fueron varios datos, "Cambió Báscula" con la lista.
     * $campos: ver diferencias(). Si guardó sin cambiar nada, no anota.
     */
    public static function anotarCambios(PDO $pdo, string $tipo, string $cosa, array $campos): void
    {
        $cambios = self::diferencias($campos);
        if (count($cambios) === 1) {
            self::anotar($pdo, $tipo, 'Cambió ' . key($cambios) . " de $cosa", current($cambios));
        } elseif ($cambios) {
            self::anotar($pdo, $tipo, "Cambió $cosa", self::lista($cambios));
        }
    }

    /**
     * Lo que cambió: ['el precio' => 'Gs. 100 → Gs. 200'].
     * $campos: ['el precio' => [antes, ahora]]. Con un tercer valor en false se dice que cambió, sin mostrar los valores.
     */
    public static function diferencias(array $campos): array
    {
        $cambios = [];
        foreach ($campos as $nombre => $valores) {
            [$antes, $ahora] = array_map(fn($valor) => str_replace("\r\n", "\n", (string) $valor), $valores);
            if ($antes !== $ahora) {
                $cambios[$nombre] = ($valores[2] ?? true) ? self::corto($antes) . ' → ' . self::corto($ahora) : '';
            }
        }
        return $cambios;
    }

    /** Un cambio por renglón: "Precio: Gs. 100 → Gs. 200". */
    public static function lista(array $cambios): string
    {
        $renglones = [];
        foreach ($cambios as $nombre => $cambio) {
            $nombre      = preg_replace('/^(el|la|los|las) /', '', $nombre);
            $renglones[] = mb_strtoupper(mb_substr($nombre, 0, 1)) . mb_substr($nombre, 1) . ': ' . ($cambio ?: 'cambió');
        }
        return implode("\n", $renglones);
    }

    private static function corto(string $texto): string
    {
        $texto = trim(preg_replace('/\s+/', ' ', $texto));
        return $texto === '' ? 'vacío' : mb_strimwidth($texto, 0, 120, '…');
    }

    /** Borra lo que ya pasó el plazo. Se llama cuando alguien entra al panel: el hosting no tiene tareas programadas. */
    public static function limpiar(PDO $pdo): void
    {
        try {
            $pdo->exec('DELETE FROM historial WHERE fecha < NOW() - INTERVAL ' . self::MESES . ' MONTH');
        } catch (PDOException $e) {
            error_log('Error al limpiar el historial: ' . $e->getMessage());
        }
    }

    /**
     * Lo anotado, de lo más nuevo a lo más viejo. $filtros: usuario, tipo, desde y hasta (AAAA-MM-DD), y antes (número de anotación,
     * para seguir donde terminó la página anterior). Los vacíos no filtran.
     */
    public static function listar(PDO $pdo, array $filtros, int $cantidad): array
    {
        $donde = ['1'];
        $datos = [];
        foreach (['usuario' => 'usuario = ?', 'tipo' => 'tipo = ?', 'desde' => 'fecha >= ?', 'hasta' => 'fecha < ? + INTERVAL 1 DAY', 'antes' => 'id < ?'] as $filtro => $condicion) {
            if (!empty($filtros[$filtro])) {
                $donde[] = $condicion;
                $datos[] = $filtros[$filtro];
            }
        }
        $stmt = $pdo->prepare('SELECT *, DATEDIFF(NOW(), fecha) AS dias FROM historial WHERE ' . implode(' AND ', $donde) . ' ORDER BY id DESC LIMIT ' . $cantidad);
        $stmt->execute($datos);
        return $stmt->fetchAll();
    }

    /** Quienes hicieron algo: [usuario => nombre]. */
    public static function personas(PDO $pdo): array
    {
        return $pdo->query('SELECT usuario, MAX(nombre) FROM historial GROUP BY usuario ORDER BY MAX(nombre)')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
