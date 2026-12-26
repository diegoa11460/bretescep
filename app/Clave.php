<?php

/**
 * Contraseñas con PBKDF2-HMAC-SHA512 y una sal distinta para cada una.
 * Se guarda "pbkdf2_sha512$iteraciones$sal$resultado": la contraseña no se puede recuperar.
 */
class Clave
{
    /** Cantidad que recomienda OWASP para SHA-512. Si se sube, cada cuenta se actualiza al entrar. */
    public const ITERACIONES = 220000;

    private const TIPO = 'pbkdf2_sha512';

    public static function proteger(string $clave): string
    {
        $sal = random_bytes(16);
        return implode('$', [self::TIPO, self::ITERACIONES, base64_encode($sal), base64_encode(self::calcular($clave, $sal, self::ITERACIONES))]);
    }

    public static function coincide(string $clave, string $guardada): bool
    {
        // Cuentas creadas antes de PBKDF2
        if (!str_starts_with($guardada, self::TIPO . '$')) {
            return password_verify($clave, $guardada);
        }
        [, $iteraciones, $sal, $resultado] = explode('$', $guardada);
        return hash_equals(base64_decode($resultado), self::calcular($clave, base64_decode($sal), (int) $iteraciones));
    }

    /** true si se guardó con el método anterior o con otra cantidad de iteraciones. */
    public static function desactualizada(string $guardada): bool
    {
        return !str_starts_with($guardada, self::TIPO . '$' . self::ITERACIONES . '$');
    }

    private static function calcular(string $clave, string $sal, int $iteraciones): string
    {
        return hash_pbkdf2('sha512', $clave, $sal, $iteraciones, 64, true);
    }
}
