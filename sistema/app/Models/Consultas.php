<?php

class Consultas
{
    /** Guarda un mensaje del formulario. Devuelve false si no se pudo. */
    public static function guardar(array $datos): bool
    {
        $pdo = Database::conectar();
        if ($pdo === null) {
            return false;
        }

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO consultas (usuario_id, nombre, telefono, email, servicio, mensaje) VALUES ((SELECT id FROM usuarios WHERE id = ?), ?, ?, ?, ?, ?)'
            );
            return $stmt->execute([
                $_SESSION['usuario_id'] ?? null,
                $datos['nombre'],
                $datos['telefono'] ?: null,
                $datos['email'] ?: null,
                $datos['servicio_texto'],
                $datos['mensaje'],
            ]);
        } catch (PDOException $e) {
            error_log('Error al guardar una consulta: ' . $e->getMessage());
            return false;
        }
    }
}
