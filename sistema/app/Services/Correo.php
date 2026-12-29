<?php

/**
 * Cuenta de Gmail que manda los correos: la que se cargó en el panel o, si no hay, la de la configuración.
 * También guarda si el último envío salió, para avisar en el panel cuando deja de funcionar.
 */
class Correo
{
    /** La primera línea hace que, aunque alguien llegara a abrirlo desde la web, no muestre nada. */
    private const ARCHIVO = BASE_PATH . '/storage/correo.php';
    private const INICIO  = "<?php exit; ?>\n";

    private static ?array $datos = null;

    /** ['usuario' => ..., 'clave' => ...] o null si no hay ninguna. */
    public static function cuenta(): ?array
    {
        $datos = self::leer();
        if (!empty($datos['usuario']) && !empty($datos['clave'])) {
            return ['usuario' => $datos['usuario'], 'clave' => $datos['clave']];
        }
        // Google muestra la clave en grupos de cuatro letras: los espacios no cuentan
        $cuenta = ['usuario' => (string) config('correo.smtp_usuario'), 'clave' => str_replace(' ', '', (string) config('correo.smtp_clave'))];
        return $cuenta['usuario'] !== '' && $cuenta['clave'] !== '' ? $cuenta : null;
    }

    /** Guarda la cuenta cargada en el panel, ya comprobada con Smtp::probar(). */
    public static function guardar(string $usuario, string $clave): bool
    {
        return self::escribir(['usuario' => $usuario, 'clave' => $clave, 'bien' => true, 'motivo' => '', 'fecha' => time()]);
    }

    /** Cómo salió el último envío: ['bien' => bool, 'motivo' => 'clave'|'conexion'|'envio'|'', 'fecha' => int], o null si nunca se usó. */
    public static function estado(): ?array
    {
        $datos = self::leer();
        return self::cuenta() && isset($datos['bien']) ? ['bien' => $datos['bien'], 'motivo' => $datos['motivo'], 'fecha' => $datos['fecha']] : null;
    }

    public static function anotar(bool $bien, string $motivo = ''): void
    {
        self::escribir(['bien' => $bien, 'motivo' => $motivo, 'fecha' => time()] + self::leer());
    }

    /** true si hay una cuenta puesta y el último correo no pudo salir. */
    public static function fallando(): bool
    {
        return (self::estado()['bien'] ?? true) === false;
    }

    /** true si se le puede ofrecer al cliente: hay una cuenta y Google no le anuló la clave. */
    public static function disponible(): bool
    {
        return self::cuenta() !== null && !(self::fallando() && self::estado()['motivo'] === 'clave');
    }

    private static function leer(): array
    {
        if (self::$datos === null) {
            $texto = is_file(self::ARCHIVO) ? (string) @file_get_contents(self::ARCHIVO) : '';
            self::$datos = json_decode(substr($texto, strlen(self::INICIO)), true) ?: [];
        }
        return self::$datos;
    }

    private static function escribir(array $datos): bool
    {
        // Se escribe aparte y se reemplaza de una vez, para que nadie lea un archivo a medias
        $temporal = self::ARCHIVO . '.' . bin2hex(random_bytes(4)) . '.php';
        if (@file_put_contents($temporal, self::INICIO . json_encode($datos)) === false || !@rename($temporal, self::ARCHIVO)) {
            @unlink($temporal);
            error_log('No se pudo escribir en storage/correo.php');
            return false;
        }
        self::$datos = $datos;
        return true;
    }
}
