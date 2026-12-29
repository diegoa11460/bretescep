<?php

/** Lo que cada persona maneja de su propia cuenta. */
class Cuenta
{
    /** Datos de la cuenta, con cómo entra (con_clave, con_google), o null si ya no existe. */
    public static function buscar(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            "SELECT nombre, email, telefono, ciudad, usuario, rol, fecha_registro, password <> '' AS con_clave, google_id IS NOT NULL AS con_google
             FROM usuarios WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function guardar(PDO $pdo, int $id, string $nombre, string $telefono, string $ciudad): void
    {
        $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = NULLIF(?, ''), ciudad = NULLIF(?, '') WHERE id = ?")
            ->execute([$nombre, $telefono, $ciudad, $id]);
        $_SESSION['usuario_nombre']   = $nombre;
        $_SESSION['usuario_telefono'] = $telefono;
        $_SESSION['usuario_ciudad']   = $ciudad;
    }

    /** Guarda el teléfono de la primera compra. Si la cuenta ya tenía uno, no lo cambia. */
    public static function recordarTelefono(PDO $pdo, int $id, string $telefono): void
    {
        $pdo->prepare('UPDATE usuarios SET telefono = ? WHERE id = ? AND telefono IS NULL')->execute([$telefono, $id]);
        $_SESSION['usuario_telefono'] = $telefono;
    }

    /**
     * Borra la cuenta de un cliente. Las que entran al panel las borra un administrador, así no queda el sitio sin ninguno.
     * Sus pedidos y consultas quedan, sin la cuenta (ON DELETE SET NULL).
     */
    public static function borrar(PDO $pdo, int $id): bool
    {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND rol = 'cliente'");
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }
}
