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

    /** Por qué se rechaza una contraseña nueva: motivo => mensaje. */
    public const MOTIVOS = [
        'pass_corta'  => 'La contraseña debe tener un mínimo de 8 caracteres.',
        'pass_simple' => 'La contraseña es insegura: combiná mayúsculas y números.',
        'pass_facil'  => 'La contraseña es insegura porque es fácil de adivinar. No uses tu nombre, tu usuario ni palabras comunes.',
    ];

    /** Lo primero que se prueba para adivinar una contraseña. En minúsculas y sin acentos. */
    public const COMUNES = [
        'contrasena', 'password', 'paraguay', 'usuario', 'bretes', 'qwerty', 'cepos', 'admin',
        '1234', '4321', '5678', '8765', 'abcd', 'asdf',
    ];

    /**
     * Motivo por el que una contraseña nueva es insegura, o '' si es segura.
     * $datos: nombre, usuario y correo de la persona. login.js aplica las mismas reglas mientras se escribe.
     */
    public static function debilidad(string $clave, array $datos): string
    {
        if (mb_strlen($clave) < 8) {
            return 'pass_corta';
        }
        if (!preg_match('/\p{Lu}/u', $clave) || !preg_match('/\d/', $clave)) {
            return 'pass_simple';
        }
        return self::adivinable($clave, $datos) ? 'pass_facil' : '';
    }

    /** true si repite casi siempre lo mismo o si, sin los datos de la persona ni las palabras comunes, queda muy poco. */
    private static function adivinable(string $clave, array $datos): bool
    {
        $texto = self::simplificar($clave);
        if (count(array_unique(mb_str_split($texto))) < 5) {
            return true;
        }
        // Del correo cuenta solo lo que va antes de la arroba
        $propias  = preg_split('/[^\p{L}\p{N}]+/u', self::simplificar(implode(' ', preg_replace('/@.*$/', '', $datos))));
        $palabras = array_filter(array_merge($propias, self::COMUNES), fn($palabra) => mb_strlen($palabra) >= 3);
        usort($palabras, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        return mb_strlen(str_replace($palabras, '', $texto)) < 6;
    }

    private static function simplificar(string $texto): string
    {
        return strtr(mb_strtolower($texto, 'UTF-8'), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
    }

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
