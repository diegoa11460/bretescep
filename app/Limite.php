<?php

/** Freno a los envíos en masa: cuántas veces se puede hacer algo en un tiempo, y cuánto falta para poder de nuevo. */
class Limite
{
    /** Por conexión. No conviene bajarlo mucho: con datos móviles, varias personas pueden compartir la misma IP. */
    public const POR_HORA = 10;

    /** Anota un envío de esta conexión ('cuenta', 'consulta', 'presupuesto' o 'correo'). Devuelve false si ya llegó al máximo por hora. */
    public static function permite(PDO $pdo, string $tipo): bool
    {
        return self::anotar($pdo, $tipo, $_SERVER['REMOTE_ADDR'], [[self::POR_HORA, 3600]]) === 0;
    }

    /**
     * Anota un uso y devuelve 0, o cuántos segundos faltan si ya llegó a alguno de los topes: ahí no lo anota.
     * $quien es la conexión, o un resumen del correo (la columna se llama ip). $topes: [[veces, segundos], ...], de hasta un día.
     */
    public static function anotar(PDO $pdo, string $tipo, string $quien, array $topes): int
    {
        try {
            $pdo->exec('DELETE FROM envios WHERE fecha < NOW() - INTERVAL 1 DAY');
            // Primero se anota y después se cuenta: varios a la vez no pasan todos juntos
            $pdo->prepare('INSERT INTO envios (tipo, ip) VALUES (?, ?)')->execute([$tipo, $quien]);
            $id    = (int) $pdo->lastInsertId();
            $falta = self::calcular($pdo, $tipo, $quien, $topes, 1);
            if ($falta > 0) {
                $pdo->prepare('DELETE FROM envios WHERE id = ?')->execute([$id]);
            }
            return $falta;
        } catch (PDOException $e) {
            // Sin la tabla envios no se puede contar. Es preferible recibir de más que dejar a los clientes afuera
            error_log('Error al controlar los envíos: ' . $e->getMessage());
            return 0;
        }
    }

    /** Cuántos segundos faltan para poder de nuevo, sin anotar nada. */
    public static function falta(PDO $pdo, string $tipo, string $quien, array $topes): int
    {
        try {
            return self::calcular($pdo, $tipo, $quien, $topes, 0);
        } catch (PDOException $e) {
            return 0;
        }
    }

    /** Hace cuántos segundos fue el último uso, o null si no hubo ninguno en el día. */
    public static function ultimo(PDO $pdo, string $tipo, string $quien): ?int
    {
        try {
            $stmt = $pdo->prepare('SELECT TIMESTAMPDIFF(SECOND, MAX(fecha), NOW()) FROM envios WHERE tipo = ? AND ip = ?');
            $stmt->execute([$tipo, $quien]);
            $hace = $stmt->fetchColumn();
            return $hace === null || $hace === false ? null : max(0, (int) $hace);
        } catch (PDOException $e) {
            return null;
        }
    }

    /** Borra el último uso anotado, cuando al final no se pudo hacer. */
    public static function deshacer(PDO $pdo, string $tipo, string $quien): void
    {
        $pdo->prepare('DELETE FROM envios WHERE tipo = ? AND ip = ? ORDER BY id DESC LIMIT 1')->execute([$tipo, $quien]);
    }

    /** Hay lugar cuando el uso que completa el tope sale de la ventana de tiempo. */
    private static function calcular(PDO $pdo, string $tipo, string $quien, array $topes, int $propios): int
    {
        $falta = 0;
        foreach ($topes as [$veces, $segundos]) {
            $stmt = $pdo->prepare(
                'SELECT TIMESTAMPDIFF(SECOND, NOW(), fecha + INTERVAL ' . (int) $segundos . ' SECOND) FROM envios
                 WHERE tipo = ? AND ip = ? AND fecha > NOW() - INTERVAL ' . (int) $segundos . ' SECOND
                 ORDER BY fecha DESC, id DESC LIMIT 1 OFFSET ' . ($veces - 1 + $propios)
            );
            $stmt->execute([$tipo, $quien]);
            $falta = max($falta, (int) $stmt->fetchColumn());
        }
        return $falta;
    }
}
