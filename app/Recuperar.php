<?php

/** Para quien olvidó su contraseña: un código de 6 números que se manda al correo de la cuenta. */
class Recuperar
{
    public const MINUTOS = 3;

    /** Con 6 números y 5 intentos, acertar al azar es 1 en 200.000. */
    private const INTENTOS = 5;

    /** Cuántos códigos se pueden pedir para un mismo correo: 1 por minuto y 5 por día. */
    private const TOPES = [[1, 60], [5, 86400]];

    /** Y desde una misma conexión, para cualquier correo. */
    private const TOPES_CONEXION = [[Limite::POR_HORA, 3600]];

    /**
     * Anota el pedido y devuelve 0, o los segundos que faltan para poder pedir otro.
     * Cuenta por el correo que se escribió, tenga cuenta o no: así la espera no delata quién está registrado.
     */
    public static function espera(PDO $pdo, string $email): int
    {
        $falta = Limite::anotar($pdo, 'codigo-correo', self::resumen($email), self::TOPES);
        if ($falta === 0) {
            $falta = Limite::anotar($pdo, 'codigo', $_SERVER['REMOTE_ADDR'], self::TOPES_CONEXION);
            if ($falta > 0) {
                Limite::deshacer($pdo, 'codigo-correo', self::resumen($email));
            }
        }
        return $falta;
    }

    /** Cuántos segundos faltan para poder pedir otro, sin anotar nada. */
    public static function falta(PDO $pdo, string $email): int
    {
        return max(
            Limite::falta($pdo, 'codigo-correo', self::resumen($email), self::TOPES),
            Limite::falta($pdo, 'codigo', $_SERVER['REMOTE_ADDR'], self::TOPES_CONEXION)
        );
    }

    /** Hace cuántos segundos se pidió el último código para ese correo, si todavía puede servir. Si no, null. */
    public static function pedido(PDO $pdo, string $email): ?int
    {
        $hace = Limite::ultimo($pdo, 'codigo-correo', self::resumen($email));
        return $hace !== null && $hace < self::MINUTOS * 60 ? $hace : null;
    }

    private static function resumen(string $email): string
    {
        return substr(hash('sha256', mb_strtolower($email)), 0, 45);
    }

    /**
     * Manda el código, si ese correo tiene una cuenta. Antes hay que pasar por espera().
     * Devuelve false solo si el correo no pudo salir: la página contesta lo mismo haya cuenta o no.
     */
    public static function pedir(PDO $pdo, string $email): bool
    {
        $stmt = $pdo->prepare("SELECT id, nombre, email, password <> '' AS con_clave FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $cuenta = $stmt->fetch();
        if (!$cuenta) {
            return true;
        }

        // Quien entra con Google no tiene contraseña: se le avisa, sin código
        $codigo = $cuenta['con_clave'] ? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT) : '';
        $pdo->prepare('REPLACE INTO codigos_clave (usuario_id, codigo, vence) VALUES (?, ?, NOW() + INTERVAL ' . self::MINUTOS . ' MINUTE)')
            ->execute([$cuenta['id'], $codigo === '' ? '' : password_hash($codigo, PASSWORD_DEFAULT)]);

        ob_start();
        vista('emails/codigo', ['nombre' => $cuenta['nombre'], 'codigo' => $codigo]);
        $html  = ob_get_clean();
        $texto = $codigo === ''
            ? "Tu cuenta de Bretes y Cepos Paraguay entra con Google, así que no tiene contraseña. Para entrar, tocá el botón de Google en la página."
            : "Tu código para cambiar la contraseña es $codigo. Vence en " . self::MINUTOS . " minutos. Si no lo pediste vos, no hagas nada: tu contraseña sigue igual. No se lo pases a nadie.";
        $salio = Smtp::enviar($cuenta['email'], $codigo === '' ? 'Tu cuenta entra con Google' : "$codigo es tu código de Bretes y Cepos", $html, $texto);
        if (!$salio) {
            // Así puede volver a pedirlo enseguida
            Limite::deshacer($pdo, 'codigo-correo', self::resumen($email));
            Limite::deshacer($pdo, 'codigo', $_SERVER['REMOTE_ADDR']);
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
