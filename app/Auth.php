<?php

class Auth
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public static function autenticado(): bool
    {
        return isset($_SESSION['usuario_id']);
    }

    /** Roles que entran al panel: el editor maneja contenido; el administrador, todo. */
    private const PANEL = ['editor', 'admin'];

    /** Para mostrar u ocultar enlaces. El permiso real lo controlan exigirPanel() y exigirAdmin(). */
    public static function tienePanel(): bool
    {
        return in_array($_SESSION['usuario_rol'] ?? '', self::PANEL, true);
    }

    public static function esAdmin(): bool
    {
        return ($_SESSION['usuario_rol'] ?? '') === 'admin';
    }

    /** Corta la página si no es editor ni administrador. */
    public static function exigirPanel(): PDO
    {
        return self::exigirRol(self::PANEL);
    }

    /** Corta la página si no es administrador. */
    public static function exigirAdmin(): PDO
    {
        return self::exigirRol(['admin']);
    }

    /** Lee el rol de la base en cada visita, así un cambio se aplica enseguida. */
    private static function exigirRol(array $roles): PDO
    {
        if (!self::autenticado()) {
            redirigir('../login.php');
        }
        $pdo = Database::conectar();
        if ($pdo === null) {
            http_response_code(503);
            exit('No se pudo conectar con la base de datos.');
        }
        $stmt = $pdo->prepare('SELECT rol FROM usuarios WHERE id = ?');
        $stmt->execute([$_SESSION['usuario_id']]);
        $_SESSION['usuario_rol'] = $stmt->fetchColumn();
        if (!in_array($_SESSION['usuario_rol'], $roles, true)) {
            http_response_code(403);
            exit('No tenés permiso para ver esta página.');
        }
        return $pdo;
    }

    /** true si hubo demasiados intentos fallidos desde esta conexión en 15 minutos. */
    public function bloqueado(): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM login_intentos WHERE ip = ? AND fecha > NOW() - INTERVAL 15 MINUTE');
        $stmt->execute([$_SERVER['REMOTE_ADDR']]);
        return $stmt->fetchColumn() >= 10;
    }

    /** Inicia sesión con usuario o correo. Devuelve false si los datos no coinciden. */
    public function ingresar(string $usuario, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE usuario = ? OR email = ? LIMIT 1');
        $stmt->execute([$usuario, $usuario]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $this->pdo->exec('DELETE FROM login_intentos WHERE fecha < NOW() - INTERVAL 1 DAY');
            $this->pdo->prepare('INSERT INTO login_intentos (ip) VALUES (?)')->execute([$_SERVER['REMOTE_ADDR']]);
            return false;
        }
        $this->abrirSesion($user);
        return true;
    }

    /** Crea la cuenta. Devuelve false si el usuario o el correo ya existen. */
    public function registrar(string $nombre, string $email, string $usuario, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email = ? OR usuario = ? LIMIT 1');
        $stmt->execute([$email, $usuario]);
        if ($stmt->fetch()) {
            return false;
        }
        $this->insertar($nombre, $email, $usuario, $password);
        return true;
    }

    /** Inicia sesión con una cuenta de Google y la crea si es la primera vez. */
    public function ingresarConGoogle(string $nombre, string $email): void
    {
        $user = $this->buscarPorEmail($email);
        if (!$user) {
            $usuario = substr(explode('@', $email)[0], 0, 40);
            $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE usuario = ?');
            $stmt->execute([$usuario]);
            if ($stmt->fetch()) {
                $usuario .= '-' . bin2hex(random_bytes(3));
            }
            $this->insertar(mb_substr($nombre, 0, 100), $email, $usuario, bin2hex(random_bytes(32)));
            $user = $this->buscarPorEmail($email);
        }
        $this->abrirSesion($user);
    }

    private function buscarPorEmail(string $email)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    private function insertar(string $nombre, string $email, string $usuario, string $password): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO usuarios (nombre, email, usuario, password) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nombre, $email, $usuario, password_hash($password, PASSWORD_DEFAULT)]);
    }

    private function abrirSesion(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id']      = $user['id'];
        $_SESSION['usuario_nombre']  = $user['nombre'];
        $_SESSION['usuario_email']   = $user['email'];
        $_SESSION['usuario_usuario'] = $user['usuario'];
        $_SESSION['usuario_rol']     = $user['rol'] ?? 'cliente';
    }
}
