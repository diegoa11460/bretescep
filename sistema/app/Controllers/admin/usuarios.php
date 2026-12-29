<?php
/** Lista de cuentas, cambio de rol, contraseña temporal para quien olvidó la suya y borrado. Solo administradores. */
$pdo = Auth::exigirAdmin();

$roles  = array_map(fn($rol) => $rol[0], Auth::ROLES);
$buscar = is_string($_GET['buscar'] ?? null) ? mb_substr(trim(mb_scrub($_GET['buscar'], 'UTF-8')), 0, 100) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int) campo('id');
    $rol = campo('rol');
    $eliminar  = campo('accion') === 'eliminar';
    $dar_clave = campo('accion') === 'clave';
    $stmt = $pdo->prepare('SELECT nombre, usuario, rol FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    $cuenta = $stmt->fetch();
    $quien  = $cuenta ? "{$cuenta['nombre']} ({$cuenta['usuario']})" : '';
    if (!csrf_valido() || (!$eliminar && !$dar_clave && !isset($roles[$rol]))) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } elseif ($id === (int) $_SESSION['usuario_id']) {
        // Así siempre queda al menos un administrador
        avisar($eliminar ? 'No podés eliminar tu propia cuenta.' : ($dar_clave ? 'Tu contraseña se cambia desde Mi cuenta.' : 'No podés cambiar tu propio rol.'), 'error');
    } elseif ($eliminar) {
        // Sus pedidos y consultas quedan, sin la cuenta (ON DELETE SET NULL)
        $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        if ($cuenta) {
            Historial::anotar($pdo, 'usuario', "Eliminó la cuenta de $quien", "Era: {$roles[$cuenta['rol']]}");
        }
        avisar('Cuenta eliminada.');
    } elseif ($dar_clave) {
        $clave = $cuenta ? (new Auth($pdo))->restablecer($id) : null;
        if ($clave === null) {
            avisar($cuenta ? 'Esa cuenta entra con Google: no tiene contraseña.' : 'Esa cuenta ya no existe.', 'error');
        } else {
            // No se guarda en ningún lado: se muestra una vez en la lista
            $_SESSION['cuenta_nueva'] = $cuenta + ['clave' => $clave, 'olvido' => true];
            Historial::anotar($pdo, 'usuario', "Le dio una contraseña temporal a $quien");
        }
    } else {
        $pdo->prepare('UPDATE usuarios SET rol = ? WHERE id = ?')->execute([$rol, $id]);
        if ($cuenta && $cuenta['rol'] !== $rol) {
            Historial::anotar($pdo, 'usuario', "Cambió el rol de $quien", "{$roles[$cuenta['rol']]} → {$roles[$rol]}");
        }
        avisar('Rol actualizado.');
    }
    redirigir('usuarios' . ($buscar !== '' ? '?buscar=' . rawurlencode($buscar) : ''));
}

$stmt = $pdo->prepare(
    "SELECT id, nombre, email, usuario, rol, fecha_registro, password <> '' AS con_clave FROM usuarios
     WHERE LOCATE(?, CONCAT_WS(' ', nombre, email, usuario)) > 0
     ORDER BY FIELD(rol, 'admin', 'editor', 'cliente'), nombre LIMIT 200"
);
$stmt->execute([$buscar]);
$usuarios = $stmt->fetchAll();

$nueva = $_SESSION['cuenta_nueva'] ?? null;
unset($_SESSION['cuenta_nueva']);

vista('admin/inicio', ['titulo' => 'Usuarios', 'seccion' => 'usuarios']);
vista('admin/usuarios', compact('usuarios', 'roles', 'buscar', 'nueva'));
vista('admin/fin');
