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

    /** Roles que puede asignar un administrador: clave => [nombre, qué puede hacer]. */
    public const ROLES = [
        'cliente' => ['Cliente', 'usa el sitio, sin acceso al panel'],
        'editor'  => ['Editor', 'maneja equipamientos, tienda, categorías, galería, pedidos y consultas'],
        'admin'   => ['Administrador', 'todo, incluidos usuarios y datos del sitio'],
    ];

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

        // Si la cuenta no existe se hace el mismo cálculo, para que la demora no lo delate
        $coincide = $user ? Clave::coincide($password, $user['password']) : Clave::proteger($password) === '';
        if (!$coincide) {
            $this->pdo->exec('DELETE FROM login_intentos WHERE fecha < NOW() - INTERVAL 1 DAY');
            $this->pdo->prepare('INSERT INTO login_intentos (ip) VALUES (?)')->execute([$_SERVER['REMOTE_ADDR']]);
            return false;
        }
        if (Clave::desactualizada($user['password'])) {
            $this->pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ? AND password = ?')
                ->execute([Clave::proteger($password), $user['id'], $user['password']]);
        }
        $this->abrirSesion($user);
        return true;
    }

    /** Crea la cuenta. Devuelve false si el usuario o el correo ya existen. */
    public function registrar(string $nombre, string $email, string $usuario, string $password): bool
    {
        if ($this->existe($email, $usuario)) {
            return false;
        }
        $this->insertar($nombre, $email, $usuario, $password);
        return true;
    }

    /**
     * Alta desde el panel, con rol. Devuelve la contraseña temporal,
     * o null si el usuario o el correo ya existen.
     */
    public function crear(string $nombre, string $email, string $usuario, string $rol): ?string
    {
        if ($this->existe($email, $usuario)) {
            return null;
        }
        // Sin caracteres que se confunden al dictarla, como 0 y O
        $letras = 'abcdefghjkmnpqrstuvwxyz23456789';
        $clave  = '';
        for ($i = 0; $i < 12; $i++) {
            $clave .= $letras[random_int(0, strlen($letras) - 1)];
        }
        $this->insertar($nombre, $email, $usuario, $clave, $rol, true);
        return $clave;
    }

    /** Reemplaza la contraseña temporal. Devuelve false si es la misma. */
    public function cambiarClave(int $id, string $clave): bool
    {
        $stmt = $this->pdo->prepare('SELECT password FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        if (Clave::coincide($clave, (string) $stmt->fetchColumn())) {
            return false;
        }
        $this->pdo->prepare('UPDATE usuarios SET password = ?, cambiar_clave = 0 WHERE id = ?')
            ->execute([Clave::proteger($clave), $id]);
        session_regenerate_id(true);
        unset($_SESSION['cambiar_clave']);
        return true;
    }

    private function existe(string $email, string $usuario): bool
    {
        // El usuario tampoco puede ser el correo de otra persona: los dos sirven para entrar
        $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email IN (?, ?) OR usuario IN (?, ?) LIMIT 1');
        $stmt->execute([$email, $usuario, $email, $usuario]);
        return (bool) $stmt->fetch();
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

    private function insertar(string $nombre, string $email, string $usuario, string $password, string $rol = 'cliente', bool $temporal = false): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO usuarios (nombre, email, usuario, password, rol, cambiar_clave) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $email, $usuario, Clave::proteger($password), $rol, (int) $temporal]);
    }

    private function abrirSesion(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id']      = $user['id'];
        $_SESSION['usuario_nombre']  = $user['nombre'];
        $_SESSION['usuario_email']   = $user['email'];
        $_SESSION['usuario_usuario'] = $user['usuario'];
        $_SESSION['usuario_rol']     = $user['rol'] ?? 'cliente';
        $_SESSION['cambiar_clave']   = !empty($user['cambiar_clave']);
    }
}
