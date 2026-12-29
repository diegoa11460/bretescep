<?php
/** Alta, edición y eliminación de un producto. */
$pdo = Auth::exigirPanel();

$id       = (int) ($_GET['id'] ?? 0);
$producto = ['categoria_id' => 0, 'nombre' => '', 'titulo' => '', 'descripcion' => '', 'precio' => null, 'descuento' => null, 'stock' => null, 'imagen' => null, 'orden' => '', 'activo' => 1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
    if (!$producto) {
        avisar('Ese producto ya no existe.', 'error');
        redirigir('equipamientos');
    }
}
// Sección del panel desde donde se abrió: la tienda exige precio al agregar
$tienda     = $id ? $producto['precio'] !== null : isset($_GET['tienda']);
$lista      = $tienda ? 'tienda' : 'equipamientos';
$categorias = $pdo->query('SELECT id, nombre, etiqueta FROM categorias ORDER BY orden, id')->fetchAll();
$error      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        // Si el envío supera el límite del servidor, PHP descarta todo el formulario
        $error = $_POST === [] ? 'La foto es demasiado pesada.' : 'El formulario venció. Revisá los datos y guardá de nuevo.';
    } elseif (campo('accion') === 'eliminar' && $id) {
        $pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
        Cache::vaciar();
        Historial::anotar($pdo, 'producto', "Eliminó {$producto['nombre']}", $producto['precio'] === null ? 'Era un equipamiento' : 'Se vendía a ' . guaranies(Catalogo::conDescuento((int) $producto['precio'], $producto['descuento'])));
        avisar('Producto eliminado.');
        redirigir($lista);
    } else {
        $antes = $producto;
        $producto['categoria_id'] = (int) campo('categoria_id');
        $producto['nombre']       = campo('nombre');
        $producto['titulo']       = campo('titulo');
        $producto['descripcion']  = campo('descripcion');
        $producto['precio']       = campo('precio');
        $producto['descuento']    = campo('descuento');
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
            // También vale escrito como "30 %"
            $descuento = preg_replace('/^0+$/', '', rtrim($producto['descuento'], ' %')); // 0 es sin descuento
            if ($descuento !== '' && (!ctype_digit($descuento) || $descuento > Catalogo::DESCUENTO_MAXIMO)) {
                throw new InvalidArgumentException('El descuento tiene que ser un número del 1 al ' . Catalogo::DESCUENTO_MAXIMO . ', por ejemplo 30. Dejalo vacío si no tiene.');
            }
            if ($descuento !== '' && $producto['precio'] === null) {
                if ($antes['precio'] === null) {
                    throw new InvalidArgumentException('Para ponerle un descuento, primero poné el precio.');
                }
                $descuento = ''; // le sacó el precio para pasarlo a Equipamientos
            }
            $producto['descuento'] = $descuento === '' ? null : (int) $descuento;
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
                $producto['categoria_id'], $producto['nombre'], $producto['titulo'], $producto['descripcion'] ?: null, $producto['precio'], $producto['descuento'],
                $producto['imagen'], $producto['orden'], $producto['activo'],
            ];
            if ($id) {
                $pdo->prepare('UPDATE productos SET categoria_id = ?, nombre = ?, titulo = ?, descripcion = ?, precio = ?, descuento = ?, imagen = ?, orden = ?, activo = ? WHERE id = ?')
                    ->execute([...$valores, $id]);
                if ($cambia_stock) {
                    $pdo->prepare('UPDATE productos SET stock = ? WHERE id = ?')->execute([$producto['stock'], $id]);
                }
            } else {
                $pdo->prepare('INSERT INTO productos (categoria_id, nombre, titulo, descripcion, precio, descuento, imagen, orden, activo, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([...$valores, $producto['stock']]);
                $id_nuevo = $pdo->lastInsertId();
            }
            Cache::vaciar();
            $en_tienda = $producto['precio'] !== null;
            $precio    = fn($p) => $p['precio'] === null ? 'sin precio' : guaranies((int) $p['precio']);
            $stock     = fn($p) => $p['stock'] ?? 'sin contar';
            $rebaja    = fn($p) => $p['descuento'] ? $p['descuento'] . ' % (se vende a ' . guaranies(Catalogo::conDescuento((int) $p['precio'], $p['descuento'])) . ')' : 'sin descuento';
            if ($id) {
                $rubros = array_column($categorias, 'nombre', 'id');
                Historial::anotarCambios($pdo, 'producto', $antes['nombre'], [
                    'el precio'              => [$precio($antes), $precio($producto)],
                    'el descuento'           => [$rebaja($antes), $rebaja($producto)],
                    'la cantidad disponible' => $cambia_stock ? [$stock($antes), $stock($producto)] : ['', ''],
                    'el nombre'              => [$antes['nombre'], $producto['nombre']],
                    'el título'              => [$antes['titulo'], $producto['titulo']],
                    'la descripción'         => [$antes['descripcion'], $producto['descripcion']],
                    'la categoría'           => [$rubros[$antes['categoria_id']] ?? '', $rubros[$producto['categoria_id']]],
                    'la foto'                => [$antes['imagen'], $producto['imagen'], false],
                    'el orden'               => [$antes['orden'], $producto['orden']],
                    'la visibilidad'         => [$antes['activo'] ? 'visible' : 'oculto', $producto['activo'] ? 'visible' : 'oculto'],
                ]);
            } else {
                Historial::anotar($pdo, 'producto', "Agregó {$producto['nombre']} a " . ($en_tienda ? 'la Tienda' : 'Equipamientos'), $en_tienda ? 'Precio: ' . $precio($producto) . ($producto['descuento'] ? "\nDescuento: " . $rebaja($producto) : '') . "\nCantidad disponible: " . $stock($producto) : '');
            }
            if ($id && $en_tienda !== $tienda) {
                avisar($en_tienda ? 'Cambios guardados. El producto pasó a la Tienda.' : 'Cambios guardados. El producto pasó a Equipamientos.');
            } else {
                avisar($id ? 'Cambios guardados.' : 'Producto agregado.');
            }
            // Vuelve a la lista, a la altura del producto
            redirigir(($en_tienda ? 'tienda' : 'equipamientos') . '#producto-' . ($id ?: $id_nuevo));
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    }
}

$titulo = $id ? 'Editar producto' : ($tienda ? 'Agregar a la tienda' : 'Agregar equipamiento');
vista('admin/inicio', ['titulo' => $titulo, 'seccion' => $tienda ? 'tienda' : 'productos']);
vista('admin/producto', compact('id', 'producto', 'categorias', 'error', 'titulo', 'tienda', 'lista'));
vista('admin/fin');
