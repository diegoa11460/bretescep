<?php

/** Freno a los envíos en masa: cuántos formularios de cada tipo acepta por hora una misma conexión. */
class Limite
{
    /** No conviene bajarlo mucho: con datos móviles, varias personas pueden compartir la misma IP. */
    public const POR_HORA = 10;

    /** Anota un envío ('cuenta', 'consulta' o 'presupuesto'). Devuelve false si esa conexión ya llegó al máximo. */
    public static function permite(PDO $pdo, string $tipo): bool
    {
        try {
            $pdo->exec('DELETE FROM envios WHERE fecha < NOW() - INTERVAL 1 DAY');
            // Primero se anota y después se cuenta: varios envíos a la vez no pasan todos juntos
            $pdo->prepare('INSERT INTO envios (tipo, ip) VALUES (?, ?)')->execute([$tipo, $_SERVER['REMOTE_ADDR']]);
            $id   = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM envios WHERE tipo = ? AND ip = ? AND fecha > NOW() - INTERVAL 1 HOUR');
            $stmt->execute([$tipo, $_SERVER['REMOTE_ADDR']]);
            if ($stmt->fetchColumn() <= self::POR_HORA) {
                return true;
            }
            $pdo->prepare('DELETE FROM envios WHERE id = ?')->execute([$id]);
            return false;
        } catch (PDOException $e) {
            // Sin la tabla envios no se puede contar. Es preferible recibir de más que dejar a los clientes afuera
            error_log('Error al controlar los envíos: ' . $e->getMessage());
            return true;
        }
    }
}
