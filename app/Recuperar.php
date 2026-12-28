<?php

/** Para quien olvidó su contraseña: un código de 6 números que se manda al correo de la cuenta. */
class Recuperar
{
    public const MINUTOS = 10;

    /** Con 6 números y 5 intentos, acertar al azar es 1 en 200.000. */
    private const INTENTOS = 5;

    /** Cuántos correos se le mandan por hora a una misma cuenta, para que nadie le llene la casilla. */
    private const POR_HORA = 5;

    /**
     * Manda el código, si ese correo tiene una cuenta. Devuelve false solo si el correo no pudo salir:
     * la página contesta lo mismo haya cuenta o no.
     */
    public static function pedir(PDO $pdo, string $email): bool
    {
        $stmt = $pdo->prepare(
            "SELECT u.id, u.nombre, u.email, u.password <> '' AS con_clave,
                    IF(c.desde > NOW() - INTERVAL 1 HOUR, c.pedidos, 0) AS pedidos, c.enviado > NOW() - INTERVAL 1 MINUTE AS recien
             FROM usuarios u LEFT JOIN codigos_clave c ON c.usuario_id = u.id WHERE u.email = ?"
        );
        $stmt->execute([$email]);
        $cuenta = $stmt->fetch();
        if (!$cuenta || $cuenta['recien'] || $cuenta['pedidos'] >= self::POR_HORA) {
            return true;
        }

        // Quien entra con Google no tiene contraseña: se le avisa, sin código
        $codigo = $cuenta['con_clave'] ? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT) : '';
        $pdo->prepare(
            'INSERT INTO codigos_clave (usuario_id, codigo, vence, intentos, pedidos, desde, enviado)
             VALUES (?, ?, NOW() + INTERVAL ' . self::MINUTOS . ' MINUTE, 0, 1, NOW(), NOW())
             ON DUPLICATE KEY UPDATE codigo = VALUES(codigo), vence = VALUES(vence), intentos = 0, enviado = NOW(),
                pedidos = IF(desde > NOW() - INTERVAL 1 HOUR, pedidos + 1, 1), desde = IF(desde > NOW() - INTERVAL 1 HOUR, desde, NOW())'
        )->execute([$cuenta['id'], $codigo === '' ? '' : password_hash($codigo, PASSWORD_DEFAULT)]);

        ob_start();
        vista('emails/codigo', ['nombre' => $cuenta['nombre'], 'codigo' => $codigo]);
        $html  = ob_get_clean();
        $texto = $codigo === ''
            ? "Tu cuenta de Bretes y Cepos Paraguay entra con Google, así que no tiene contraseña. Para entrar, tocá el botón de Google en la página."
            : "Tu código para cambiar la contraseña es $codigo. Vence en " . self::MINUTOS . " minutos. Si no lo pediste vos, no hagas nada: tu contraseña sigue igual. No se lo pases a nadie.";
        $salio = Smtp::enviar($cuenta['email'], $codigo === '' ? 'Tu cuenta entra con Google' : "$codigo es tu código de Bretes y Cepos", $html, $texto);
        if (!$salio) {
            // Así puede volver a pedirlo enseguida
            $pdo->prepare("UPDATE codigos_clave SET codigo = '', enviado = NOW() - INTERVAL 1 HOUR WHERE usuario_id = ?")->execute([$cuenta['id']]);
        }
        return $salio;
    }

    /** Id de la cuenta si el código es el que se mandó, o null. Cada código sirve una vez y tiene un tope de intentos. */
    public static function comprobar(PDO $pdo, string $email, string $codigo): ?int
    {
        // Primero se anota el intento: muchos a la vez no pasan todos juntos
        $stmt = $pdo->prepare(
            "UPDATE codigos_clave SET intentos = intentos + 1
             WHERE usuario_id = (SELECT id FROM usuarios WHERE email = ?) AND codigo <> '' AND vence > NOW() AND intentos < " . self::INTENTOS
        );
        $stmt->execute([$email]);
        if ($stmt->rowCount() !== 1) {
            return null;
        }
        $stmt = $pdo->prepare('SELECT c.usuario_id, c.codigo FROM codigos_clave c JOIN usuarios u ON u.id = c.usuario_id WHERE u.email = ?');
        $stmt->execute([$email]);
        $fila = $stmt->fetch();
        if (!$fila || !password_verify($codigo, $fila['codigo'])) {
            return null;
        }
        $pdo->prepare("UPDATE codigos_clave SET codigo = '' WHERE usuario_id = ?")->execute([$fila['usuario_id']]);
        return (int) $fila['usuario_id'];
    }
}
