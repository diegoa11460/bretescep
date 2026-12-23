<?php
/** Alta, edición y eliminación de un producto. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();

$id       = (int) ($_GET['id'] ?? 0);
$producto = ['categoria_id' => 0, 'nombre' => '', 'titulo' => '', 'descripcion' => '', 'imagen' => null, 'orden' => '', 'activo' => 1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
    if (!$producto) {
        avisar('Ese producto ya no existe.', 'error');
        redirigir('index.php');
    }
}
$categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY orden, id')->fetchAll();
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        // Si el envío supera el límite del servidor, PHP descarta todo el formulario
        $error = $_POST === [] ? 'La foto es demasiado pesada.' : 'El formulario venció. Revisá los datos y guardá de nuevo.';
    } elseif (campo('accion') === 'eliminar' && $id) {
        $pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
        avisar('Producto eliminado.');
        redirigir('index.php');
    } else {
        $producto['categoria_id'] = (int) campo('categoria_id');
        $producto['nombre']       = campo('nombre');
        $producto['titulo']       = campo('titulo');
        $producto['descripcion']  = campo('descripcion');
        $producto['orden']        = campo('orden');
        $producto['activo']       = isset($_POST['activo']) ? 1 : 0;

        try {
            if ($producto['nombre'] === '' || $producto['titulo'] === '') {
                throw new InvalidArgumentException('Completá el nombre y el título.');
            }
            if (mb_strlen($producto['nombre']) > 100 || mb_strlen($producto['titulo']) > 100 || mb_strlen($producto['descripcion']) > 500) {
                throw new InvalidArgumentException('Algún texto es demasiado largo.');
            }
            if (!in_array($producto['categoria_id'], array_map('intval', array_column($categorias, 'id')), true)) {
                throw new InvalidArgumentException('Elegí una categoría.');
            }
            $stmt = $pdo->prepare('SELECT id FROM productos WHERE nombre = ? AND id <> ?');
            $stmt->execute([$producto['nombre'], $id]);
            if ($stmt->fetch()) {
                throw new InvalidArgumentException('Ya existe un producto con ese nombre.');
            }
            if (is_array($_FILES['foto'] ?? null) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                $producto['imagen'] = Imagenes::guardar($_FILES['foto']);
            }
            // Sin orden indicado, va al final de su categoría
            if (!ctype_digit($producto['orden']) || strlen($producto['orden']) > 6) {
                $stmt = $pdo->prepare('SELECT COALESCE(MAX(orden), 0) + 1 FROM productos WHERE categoria_id = ?');
                $stmt->execute([$producto['categoria_id']]);
                $producto['orden'] = $stmt->fetchColumn();
            }

            $valores = [
                $producto['categoria_id'], $producto['nombre'], $producto['titulo'], $producto['descripcion'] ?: null,
                $producto['imagen'], $producto['orden'], $producto['activo'],
            ];
            if ($id) {
                $pdo->prepare('UPDATE productos SET categoria_id = ?, nombre = ?, titulo = ?, descripcion = ?, imagen = ?, orden = ?, activo = ? WHERE id = ?')
                    ->execute([...$valores, $id]);
            } else {
                $pdo->prepare('INSERT INTO productos (categoria_id, nombre, titulo, descripcion, imagen, orden, activo) VALUES (?, ?, ?, ?, ?, ?, ?)')
                    ->execute($valores);
            }
            avisar($id ? 'Cambios guardados.' : 'Producto agregado.');
            redirigir('index.php');
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    }
}

vista('admin/inicio', ['titulo' => $id ? 'Editar producto' : 'Agregar producto', 'seccion' => 'productos']);
vista('admin/producto', compact('id', 'producto', 'categorias', 'error'));
vista('admin/fin');
