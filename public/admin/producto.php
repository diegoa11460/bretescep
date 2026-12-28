<?php
/** Alta, edición y eliminación de un producto. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();

$id       = (int) ($_GET['id'] ?? 0);
$producto = ['categoria_id' => 0, 'nombre' => '', 'titulo' => '', 'descripcion' => '', 'precio' => null, 'stock' => null, 'imagen' => null, 'orden' => '', 'activo' => 1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
    if (!$producto) {
        avisar('Ese producto ya no existe.', 'error');
        redirigir('equipamientos.php');
    }
}
// Sección del panel desde donde se abrió: la tienda exige precio al agregar
$tienda     = $id ? $producto['precio'] !== null : isset($_GET['tienda']);
$lista      = $tienda ? 'tienda.php' : 'equipamientos.php';
$categorias = $pdo->query('SELECT id, nombre, etiqueta FROM categorias ORDER BY orden, id')->fetchAll();
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        // Si el envío supera el límite del servidor, PHP descarta todo el formulario
        $error = $_POST === [] ? 'La foto es demasiado pesada.' : 'El formulario venció. Revisá los datos y guardá de nuevo.';
    } elseif (campo('accion') === 'eliminar' && $id) {
        $pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
        Cache::vaciar();
        avisar('Producto eliminado.');
        redirigir($lista);
    } else {
        $producto['categoria_id'] = (int) campo('categoria_id');
        $producto['nombre']       = campo('nombre');
        $producto['titulo']       = campo('titulo');
        $producto['descripcion']  = campo('descripcion');
        $producto['precio']       = campo('precio');
        $producto['stock']        = campo('stock');
        $producto['orden']        = campo('orden');
        $producto['activo']       = isset($_POST['activo']) ? 1 : 0;

        try {
            if ($producto['nombre'] === '' || $producto['titulo'] === '') {
                throw new InvalidArgumentException('Completá el nombre y el título.');
            }
            if (mb_strlen($producto['nombre']) > 100 || mb_strlen($producto['titulo']) > 100 || mb_strlen($producto['descripcion']) > 500) {
                throw new InvalidArgumentException('Algún texto es demasiado largo.');
            }
            // Se acepta como la gente lo escribe: 1500000, 1.500.000 o Gs. 1.500.000
            $precio = preg_replace('/^gs\.?\s*/i', '', $producto['precio']);
            if ($precio !== '' && !preg_match('/^([1-9]\d{0,8}|[1-9]\d{0,2}(\.\d{3}){1,2})$/', $precio)) {
                throw new InvalidArgumentException('El precio tiene que ser un monto en guaraníes, sin decimales. Dejalo vacío si no se vende en la tienda.');
            }
            if ($precio === '' && $tienda && !$id) {
                throw new InvalidArgumentException('Poné el precio para venderlo en la tienda.');
            }
            $producto['precio'] = $precio === '' ? null : (int) str_replace('.', '', $precio);
            if ($producto['stock'] !== '' && !preg_match('/^\d{1,6}$/', $producto['stock'])) {
                throw new InvalidArgumentException('La cantidad disponible tiene que ser un número, por ejemplo 5.');
            }
            // Si no la cambiaste, no se toca: pudo haber una venta mientras editabas
            $cambia_stock = $producto['stock'] !== campo('stock_anterior');
            $producto['stock'] = $producto['stock'] === '' ? null : (int) $producto['stock'];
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
                $producto['categoria_id'], $producto['nombre'], $producto['titulo'], $producto['descripcion'] ?: null, $producto['precio'],
                $producto['imagen'], $producto['orden'], $producto['activo'],
            ];
            if ($id) {
                $pdo->prepare('UPDATE productos SET categoria_id = ?, nombre = ?, titulo = ?, descripcion = ?, precio = ?, imagen = ?, orden = ?, activo = ? WHERE id = ?')
                    ->execute([...$valores, $id]);
                if ($cambia_stock) {
                    $pdo->prepare('UPDATE productos SET stock = ? WHERE id = ?')->execute([$producto['stock'], $id]);
                }
            } else {
                $pdo->prepare('INSERT INTO productos (categoria_id, nombre, titulo, descripcion, precio, imagen, orden, activo, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([...$valores, $producto['stock']]);
                $id_nuevo = $pdo->lastInsertId();
            }
            Cache::vaciar();
            $en_tienda = $producto['precio'] !== null;
            if ($id && $en_tienda !== $tienda) {
                avisar($en_tienda ? 'Cambios guardados. El producto pasó a la Tienda.' : 'Cambios guardados. El producto pasó a Equipamientos.');
            } else {
                avisar($id ? 'Cambios guardados.' : 'Producto agregado.');
            }
            // Vuelve a la lista, a la altura del producto
            redirigir(($en_tienda ? 'tienda.php' : 'equipamientos.php') . '#producto-' . ($id ?: $id_nuevo));
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    }
}

$titulo = $id ? 'Editar producto' : ($tienda ? 'Agregar a la tienda' : 'Agregar equipamiento');
vista('admin/inicio', ['titulo' => $titulo, 'seccion' => $tienda ? 'tienda' : 'productos']);
vista('admin/producto', compact('id', 'producto', 'categorias', 'error', 'titulo', 'tienda', 'lista'));
vista('admin/fin');
