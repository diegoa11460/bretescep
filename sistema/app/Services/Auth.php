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

    /** Cierra la sesión si la cuenta se borró o si su contraseña cambió después de entrar. Si la base no responde no se puede saber, y sigue abierta. */
    public static function controlarSesion(): void
    {
        if (!self::autenticado() || !($pdo = Database::conectar())) {
            return;
        }
        $stmt = $pdo->prepare('SELECT password FROM usuarios WHERE id = ?');
        $stmt->execute([$_SESSION['usuario_id']]);
        $clave = $stmt->fetchColumn();
        if ($clave === false || !hash_equals(self::huella($clave), $_SESSION['huella'] ?? '')) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
    }

    /** Resumen de la contraseña ya cifrada: cambia cuando cambia la contraseña. */
    private static function huella(string $guardada): string
    {
        return hash('sha256', $guardada);
    }

    /** Roles que puede asignar un administrador: clave => [nombre, qué puede hacer]. */
    public const ROLES = [
        'cliente' => ['Cliente', 'usa el sitio, sin acceso al panel'],
        'editor'  => ['Editor', 'maneja equipamientos, tienda, categorías, galería, pedidos, presupuestos y consultas'],
        'admin'   => ['Administrador', 'todo, incluidos usuarios y datos del sitio'],
    ];

    /** Nombre de usuario: de 3 a 50 letras o números, sin espacios ni acentos. Vale para el registro y para el panel. */
    public const FORMATO_USUARIO = '/^[A-Za-z0-9._-]{3,50}$/D';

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
            redirigir('../login');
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

        // Si la cuenta no existe o solo entra con Google se hace el mismo cálculo, para que la demora no lo delate
        $coincide = $user && $user['password'] !== '' ? Clave::coincide($password, $user['password']) : Clave::proteger($password) === '';
        if (!$coincide) {
            $this->anotarFallo();
            return false;
        }
        if (Clave::desactualizada($user['password'])) {
            $nueva = Clave::proteger($password);
            $this->pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ? AND password = ?')->execute([$nueva, $user['id'], $user['password']]);
            $user['password'] = $nueva;
        }
        $this->abrirSesion($user);
        return true;
    }

    private function anotarFallo(): void
    {
        $this->pdo->exec('DELETE FROM login_intentos WHERE fecha < NOW() - INTERVAL 1 DAY');
        $this->pdo->prepare('INSERT INTO login_intentos (ip) VALUES (?)')->execute([$_SERVER['REMOTE_ADDR']]);
    }

    /** Vuelve a pedir la contraseña a quien ya entró, antes de un cambio delicado. Cuenta como intento de inicio de sesión. */
    public function confirmarClave(int $id, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT password FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        if (Clave::coincide($password, (string) $stmt->fetchColumn())) {
            return true;
        }
        $this->anotarFallo();
        return false;
    }

    /** Lo mismo para quien solo entra con Google: tiene que volver con la misma cuenta de Google. */
    public function confirmarConGoogle(int $id, string $google_id): bool
    {
        $user = $this->buscarPorGoogle($google_id);
        if (!$user || (int) $user['id'] !== $id) {
            return false;
        }
        $_SESSION['google_hora'] = time();
        return true;
    }

    /** true si pasó por Google hace menos de 10 minutos. */
    public static function recienConGoogle(): bool
    {
        return ($_SESSION['google_hora'] ?? 0) > time() - 600;
    }

    /** Cierra la sesión y borra su cookie. */
    public static function salir(): void
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        unset($cookie['lifetime']);
        setcookie(session_name(), '', ['expires' => time() - 42000] + $cookie);
        session_destroy();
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
        $clave = self::claveTemporal();
        $this->insertar($nombre, $email, $usuario, $clave, $rol, true);
        return $clave;
    }

    /**
     * Para quien olvidó la suya: pone una contraseña temporal, que tiene que cambiar al entrar, y cierra sus sesiones.
     * Devuelve la contraseña, o null si la cuenta no tiene: entra solo con Google.
     */
    public function restablecer(int $id): ?string
    {
        $clave = self::claveTemporal();
        $stmt  = $this->pdo->prepare("UPDATE usuarios SET password = ?, cambiar_clave = 1 WHERE id = ? AND password <> ''");
        $stmt->execute([Clave::proteger($clave), $id]);
        return $stmt->rowCount() === 1 ? $clave : null;
    }

    private static function claveTemporal(): string
    {
        // Sin caracteres que se confunden al dictarla, como 0 y O
        $letras = 'abcdefghjkmnpqrstuvwxyz23456789';
        $clave  = '';
        for ($i = 0; $i < 12; $i++) {
            $clave .= $letras[random_int(0, strlen($letras) - 1)];
        }
        return $clave;
    }

    /** Pone una contraseña nueva y cierra las sesiones de los otros aparatos. Devuelve false si es la misma que tenía. */
    public function cambiarClave(int $id, string $clave): bool
    {
        $stmt = $this->pdo->prepare('SELECT password FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        if (Clave::coincide($clave, (string) $stmt->fetchColumn())) {
            return false;
        }
        $nueva = Clave::proteger($clave);
        $this->pdo->prepare('UPDATE usuarios SET password = ?, cambiar_clave = 0 WHERE id = ?')->execute([$nueva, $id]);
        $_SESSION['huella'] = self::huella($nueva);
        session_regenerate_id(true);
        unset($_SESSION['cambiar_clave']);
        $this->anotarClave($id);
        return true;
    }

    /** En el Historial quedan solo las cuentas que entran al panel: lo que hace un cliente con la suya no se anota. */
    private function anotarClave(int $id): void
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, usuario, rol FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        $cuenta = $stmt->fetch();
        if (in_array($cuenta['rol'], self::PANEL, true)) {
            Historial::anotar($this->pdo, 'usuario', self::autenticado() ? 'Cambió su contraseña' : 'Recuperó su contraseña con un código por correo', cuenta: $cuenta);
        }
    }

    private function existe(string $email, string $usuario): bool
    {
        // El usuario tampoco puede ser el correo de otra persona: los dos sirven para entrar
        $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email IN (?, ?) OR usuario IN (?, ?) LIMIT 1');
        $stmt->execute([$email, $usuario, $email, $usuario]);
        return (bool) $stmt->fetch();
    }

    /**
     * Inicia sesión con una cuenta de Google y la crea si es la primera vez.
     * Devuelve false, sin entrar, si el correo ya tiene una cuenta con contraseña: nadie comprobó
     * que quien la creó sea el dueño del correo, así que antes hay que pasar por unirConGoogle().
     */
    public function ingresarConGoogle(string $google_id, string $nombre, string $email): bool
    {
        $user = $this->buscarPorGoogle($google_id);
        if (!$user) {
            if ($this->existeCorreo($email)) {
                return false;
            }
            $usuario = substr(explode('@', $email)[0], 0, 40);
            $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE usuario = ?');
            $stmt->execute([$usuario]);
            if ($stmt->fetch()) {
                $usuario .= '-' . bin2hex(random_bytes(3));
            }
            $this->insertar(mb_substr($nombre, 0, 100), $email, $usuario, '', google_id: $google_id);
            $user = $this->buscarPorGoogle($google_id);
        }
        $this->abrirSesion($user);
        $_SESSION['google_hora'] = time();
        return true;
    }

    /** Entra a la cuenta que ya existía y, desde ahora, también se entra con Google. Devuelve false si la contraseña no coincide. */
    public function unirConGoogle(string $google_id, string $email, string $password): bool
    {
        if (!$this->ingresar($email, $password)) {
            return false;
        }
        $this->pdo->prepare('UPDATE usuarios SET google_id = ? WHERE id = ? AND email = ?')
            ->execute([$google_id, $_SESSION['usuario_id'], $email]);
        if (self::tienePanel()) {
            Historial::anotar($this->pdo, 'usuario', 'Unió su cuenta con Google', 'Desde ahora también entra con ese botón');
        }
        return true;
    }

    /** Adónde ir después de entrar. Con una contraseña temporal, primero elige la suya. */
    public static function destino(): string
    {
        return $_SESSION['cambiar_clave'] ? 'cambiar-clave' : volver(self::tienePanel() ? 'admin/' : './');
    }

    private function buscarPorGoogle(string $google_id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE google_id = ?');
        $stmt->execute([$google_id]);
        return $stmt->fetch();
    }

    private function existeCorreo(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    /** Sin contraseña (''), la cuenta solo entra con Google. */
    private function insertar(string $nombre, string $email, string $usuario, string $password, string $rol = 'cliente', bool $temporal = false, ?string $google_id = null): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO usuarios (nombre, email, usuario, password, rol, cambiar_clave, google_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $email, $usuario, $password === '' ? '' : Clave::proteger($password), $rol, (int) $temporal, $google_id]);
    }

    private function abrirSesion(array $user): void
    {
        session_regenerate_id(true);
        unset($_SESSION['google_hora']);
        $_SESSION['huella']           = self::huella($user['password']);
        $_SESSION['usuario_id']       = $user['id'];
        $_SESSION['usuario_nombre']   = $user['nombre'];
        $_SESSION['usuario_email']    = $user['email'];
        $_SESSION['usuario_telefono'] = $user['telefono'] ?? '';
        $_SESSION['usuario_ciudad']   = $user['ciudad'] ?? '';
        $_SESSION['usuario_usuario']  = $user['usuario'];
        $_SESSION['usuario_rol']      = $user['rol'] ?? 'cliente';
        $_SESSION['cambiar_clave']    = !empty($user['cambiar_clave']);
        if (self::tienePanel()) {
            Historial::limpiar($this->pdo);
            Historial::anotar($this->pdo, 'entrada', 'Inició sesión');
        }
    }
}
