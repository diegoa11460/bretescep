<?php
/** Lista de cuentas, cambio de rol y borrado. Solo administradores. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirAdmin();

$roles  = array_map(fn($rol) => $rol[0], Auth::ROLES);
$buscar = is_string($_GET['buscar'] ?? null) ? mb_substr(trim(mb_scrub($_GET['buscar'], 'UTF-8')), 0, 100) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int) campo('id');
    $rol = campo('rol');
    $eliminar = campo('accion') === 'eliminar';
    if (!csrf_valido() || (!$eliminar && !isset($roles[$rol]))) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } elseif ($id === (int) $_SESSION['usuario_id']) {
        // Así siempre queda al menos un administrador
        avisar($eliminar ? 'No podés eliminar tu propia cuenta.' : 'No podés cambiar tu propio rol.', 'error');
    } elseif ($eliminar) {
        // Sus pedidos y consultas quedan, sin la cuenta (ON DELETE SET NULL)
        $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        avisar('Cuenta eliminada.');
    } else {
        $pdo->prepare('UPDATE usuarios SET rol = ? WHERE id = ?')->execute([$rol, $id]);
        avisar('Rol actualizado.');
    }
    redirigir('usuarios.php' . ($buscar !== '' ? '?buscar=' . rawurlencode($buscar) : ''));
}

$stmt = $pdo->prepare(
    "SELECT id, nombre, email, usuario, rol, fecha_registro FROM usuarios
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
