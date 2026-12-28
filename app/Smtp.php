<?php

/** Manda correos desde la cuenta de Gmail de Correo::cuenta(), sin librerías. */
class Smtp
{
    /** El hosting gratuito solo deja salir por el puerto 587. */
    private const SERVIDOR = 'smtp.gmail.com:587';

    /** Devuelve false si no se pudo mandar. El motivo queda en storage/logs/php.log y en el panel, en Correo. */
    public static function enviar(string $para, string $asunto, string $html, string $texto): bool
    {
        $cuenta = Correo::cuenta();
        if (!$cuenta || !filter_var($para, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $conexion = null;
        try {
            $conexion = self::entrar($cuenta['usuario'], $cuenta['clave']);
            self::decir($conexion, "MAIL FROM:<{$cuenta['usuario']}>", 250);
            // Si el problema es la casilla del cliente, la cuenta que manda sigue bien
            self::decir($conexion, "RCPT TO:<$para>", 250, 'destino');
            self::decir($conexion, 'DATA', 354);
            self::decir($conexion, self::mensaje($cuenta['usuario'], $para, $asunto, $html, $texto) . "\r\n.", 250);
            @fwrite($conexion, "QUIT\r\n");
            Correo::anotar(true);
            return true;
        } catch (FalloCorreo $e) {
            error_log('No se pudo mandar un correo: ' . $e->getMessage());
            if ($e->motivo !== 'destino') {
                Correo::anotar(false, $e->motivo);
            }
            return false;
        } finally {
            if ($conexion) {
                fclose($conexion);
            }
        }
    }

    /** Entra a la cuenta sin mandar nada. Devuelve '' si Gmail la acepta, o el motivo: 'clave' o 'conexion'. */
    public static function probar(string $usuario, string $clave): string
    {
        try {
            $conexion = self::entrar($usuario, $clave);
            @fwrite($conexion, "QUIT\r\n");
            fclose($conexion);
            return '';
        } catch (FalloCorreo $e) {
            return $e->motivo;
        }
    }

    /** Se conecta, cifra la conexión e inicia sesión. */
    private static function entrar(string $usuario, string $clave)
    {
        $servidor = config('correo.smtp_servidor') ?: self::SERVIDOR;
        $contexto = stream_context_create(['ssl' => ['peer_name' => explode(':', $servidor)[0]]]);
        $conexion = @stream_socket_client("tcp://$servidor", $numero, $motivo, 10, STREAM_CLIENT_CONNECT, $contexto);
        if (!$conexion) {
            throw new FalloCorreo('conexion', "sin conexión con $servidor: $motivo");
        }
        stream_set_timeout($conexion, 15);
        self::leer($conexion, 220, 'conexion');
        self::decir($conexion, 'EHLO localhost', 250, 'conexion');
        self::decir($conexion, 'STARTTLS', 220, 'conexion');
        // Desde acá va cifrado. Si el certificado no es del servidor, no sigue
        if (!@stream_socket_enable_crypto($conexion, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new FalloCorreo('conexion', 'no se pudo cifrar la conexión');
        }
        self::decir($conexion, 'EHLO localhost', 250, 'conexion');
        self::decir($conexion, 'AUTH LOGIN', 334, 'conexion');
        self::decir($conexion, base64_encode($usuario), 334, 'clave');
        self::decir($conexion, base64_encode($clave), 235, 'clave');
        return $conexion;
    }

    private static function decir($conexion, string $linea, int $espera, string $motivo = 'envio'): void
    {
        if (@fwrite($conexion, $linea . "\r\n") === false) {
            throw new FalloCorreo('conexion', 'se cortó la conexión');
        }
        self::leer($conexion, $espera, $motivo);
    }

    /** Lee la respuesta, que puede tener varias líneas, y corta si no es la que tenía que ser. */
    private static function leer($conexion, int $espera, string $motivo): void
    {
        do {
            $linea = fgets($conexion, 1024);
        } while ($linea !== false && ($linea[3] ?? ' ') === '-');
        if ($linea === false) {
            throw new FalloCorreo('conexion', 'el servidor no contestó');
        }
        if ((int) $linea !== $espera) {
            throw new FalloCorreo($motivo, trim(substr($linea, 0, 200)));
        }
    }

    /** En base64 no puede quedar una línea con un punto solo, que cortaría el mensaje. */
    private static function mensaje(string $de, string $para, string $asunto, string $html, string $texto): string
    {
        $corte = 'parte-' . bin2hex(random_bytes(12));
        $parte = fn(string $tipo, string $contenido) => "--$corte\r\nContent-Type: $tipo; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . rtrim(chunk_split(base64_encode($contenido), 76, "\r\n"));
        return implode("\r\n", [
            'Date: ' . date(DATE_RFC2822),
            'From: Bretes y Cepos Paraguay <' . $de . '>',
            "To: <$para>",
            'Subject: ' . mb_encode_mimeheader($asunto, 'UTF-8', 'B', "\r\n"),
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . (explode('@', $de)[1] ?? 'localhost') . '>',
            'Auto-Submitted: auto-generated',
            'MIME-Version: 1.0',
            "Content-Type: multipart/alternative; boundary=\"$corte\"",
            '',
            $parte('text/plain', $texto),
            $parte('text/html', $html),
            "--$corte--",
        ]);
    }
}

/** Por qué no salió un correo. $motivo: 'clave', 'conexion', 'envio' o 'destino'. */
class FalloCorreo extends RuntimeException
{
    public function __construct(public readonly string $motivo, string $detalle)
    {
        parent::__construct($detalle);
    }
}
