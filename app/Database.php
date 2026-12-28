<?php

class Database
{
    /** Devuelve la conexión, o null si MySQL no está disponible. */
    public static function conectar(): ?PDO
    {
        static $pdo = null;
        if ($pdo !== null) {
            return $pdo;
        }

        $db = config('db');
        try {
            $pdo = new PDO(
                "mysql:host={$db['host']};port={$db['puerto']};dbname={$db['nombre']};charset=utf8mb4",
                $db['usuario'],
                $db['password'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Las fechas salen de la base en la misma hora que usa PHP, aunque el servidor esté en otro país
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '" . date('P') . "'",
                ]
            );
        } catch (PDOException $e) {
            error_log('Error de conexión a la base de datos: ' . $e->getMessage());
        }
        return $pdo;
    }
}
