<?php

class Imagenes
{
    private const TIPOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    /** Tope para subir fotos y comprobantes. No puede pasar el upload_max_filesize del servidor. */
    public const MB = 10;

    /** Guarda una foto subida en assets/img/$carpeta y devuelve el nombre del archivo. */
    public static function guardar(array $archivo, string $carpeta = 'productos'): string
    {
        if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $archivo['size'] > self::MB * 1024 * 1024) {
            throw new InvalidArgumentException('La foto no puede pesar más de ' . self::MB . ' MB.');
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('No se pudo subir la foto. Intentá de nuevo.');
        }

        // El formato se decide por el contenido, no por el nombre del archivo
        $info = @getimagesize($archivo['tmp_name']);
        $extension = self::TIPOS[$info['mime'] ?? ''] ?? null;
        if ($extension === null) {
            throw new InvalidArgumentException('La foto debe ser JPG, PNG o WEBP.');
        }

        $nombre = 'foto-' . bin2hex(random_bytes(8)) . '.' . $extension;
        if (!move_uploaded_file($archivo['tmp_name'], BASE_PATH . '/public/assets/img/' . $carpeta . '/' . $nombre)) {
            throw new InvalidArgumentException('No se pudo guardar la foto en el servidor.');
        }
        return $nombre;
    }

    public static function existe(?string $imagen, string $carpeta = 'productos'): bool
    {
        return $imagen && is_file(BASE_PATH . '/public/assets/img/' . $carpeta . '/' . $imagen);
    }

    /** Borra una foto subida desde el panel. Las que vienen con el sitio se conservan. */
    public static function borrar(string $imagen, string $carpeta): void
    {
        if (preg_match('/^foto-[0-9a-f]+\.\w+$/', $imagen) && self::existe($imagen, $carpeta)) {
            unlink(BASE_PATH . '/public/assets/img/' . $carpeta . '/' . $imagen);
        }
    }
}
