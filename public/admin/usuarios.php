<?php
/** Lista de cuentas y cambio de rol. Solo administradores. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirAdmin();

$roles  = ['cliente' => 'Cliente', 'editor' => 'Editor', 'admin' => 'Administrador'];
$buscar = is_string($_GET['buscar'] ?? null) ? mb_substr(trim(mb_scrub($_GET['buscar'], 'UTF-8')), 0, 100) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int) campo('id');
    $rol = campo('rol');
    if (!csrf_valido() || !isset($roles[$rol])) {
        avisar('No se pudo guardar el cambio. Intentá de nuevo.', 'error');
    } elseif ($id === (int) $_SESSION['usuario_id']) {
        // Así siempre queda al menos un administrador
        avisar('No podés cambiar tu propio rol.', 'error');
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

vista('admin/inicio', ['titulo' => 'Usuarios', 'seccion' => 'usuarios']);
vista('admin/usuarios', compact('usuarios', 'roles', 'buscar'));
vista('admin/fin');
