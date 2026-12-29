<?php
/** Alta, edición y eliminación de una categoría. */
$pdo = Auth::exigirPanel();

$iconos = [
    'fa-box' => 'Caja', 'fa-lock' => 'Candado', 'fa-weight' => 'Balanza', 'fa-seedling' => 'Planta',
    'fa-door-open' => 'Portón abierto', 'fa-door-closed' => 'Portón cerrado', 'fa-warehouse' => 'Galpón',
    'fa-tint' => 'Agua', 'fa-tools' => 'Herramientas', 'fa-horse' => 'Animal', 'fa-truck' => 'Camión',
];

$id        = (int) ($_GET['id'] ?? 0);
$categoria = ['nombre' => '', 'icono' => 'fa-box', 'descripcion' => '', 'orden' => '', 'activo' => 1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM categorias WHERE id = ?');
    $stmt->execute([$id]);
    $categoria = $stmt->fetch();
    if (!$categoria) {
        avisar('Esa categoría ya no existe.', 'error');
        redirigir('categorias');
    }
}
$stmt = $pdo->prepare('SELECT COUNT(*) FROM productos WHERE categoria_id = ?');
$stmt->execute([$id]);
$cantidad = (int) $stmt->fetchColumn();
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $error = 'El formulario venció. Revisá los datos y guardá de nuevo.';
    } elseif (campo('accion') === 'eliminar' && $id) {
        // La base tampoco deja borrarla si tiene productos: vale también para uno que se agregó recién, desde otra computadora
        try {
            $borrada = $cantidad === 0 && $pdo->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id]);
        } catch (PDOException $e) {
            $borrada = false;
        }
        if (!$borrada) {
            $error = 'No se puede eliminar porque tiene productos. Primero eliminalos o pasalos a otra categoría.';
        } else {
            Cache::vaciar();
            Historial::anotar($pdo, 'categoria', "Eliminó la categoría {$categoria['nombre']}");
            avisar('Categoría eliminada.');
            redirigir('categorias');
        }
    } else {
        $antes                    = $categoria;
        $categoria['nombre']      = campo('nombre');
        $categoria['icono']       = campo('icono');
        $categoria['descripcion'] = campo('descripcion');
        $categoria['orden']       = campo('orden');
        $categoria['activo']      = isset($_POST['activo']) ? 1 : 0;

        $stmt = $pdo->prepare('SELECT id FROM categorias WHERE nombre = ? AND id <> ?');
        $stmt->execute([$categoria['nombre'], $id]);

        if ($categoria['nombre'] === '' || $categoria['descripcion'] === '') {
            $error = 'Completá el nombre y la descripción.';
        } elseif (mb_strlen($categoria['nombre']) > 50 || mb_strlen($categoria['descripcion']) > 500) {
            $error = 'Algún texto es demasiado largo.';
        } elseif (!isset($iconos[$categoria['icono']])) {
            $error = 'Elegí un ícono.';
        } elseif ($stmt->fetch()) {
            $error = 'Ya existe una categoría con ese nombre.';
        } else {
            if (!ctype_digit($categoria['orden']) || strlen($categoria['orden']) > 6) {
                $categoria['orden'] = $pdo->query('SELECT COALESCE(MAX(orden), 0) + 1 FROM categorias')->fetchColumn();
            }
            // La etiqueta y el texto de WhatsApp salen del nombre
            if ($categoria['nombre'] !== $antes['nombre']) {
                $categoria['etiqueta'] = mb_strtoupper($categoria['nombre']);
                $categoria['consulta'] = 'Consulta sobre ' . mb_strtolower($categoria['nombre']);
            }
            $valores = [
                $categoria['nombre'], $categoria['etiqueta'], $categoria['icono'], $categoria['descripcion'],
                $categoria['consulta'], $categoria['orden'], $categoria['activo'],
            ];
            if ($id) {
                $pdo->prepare('UPDATE categorias SET nombre = ?, etiqueta = ?, icono = ?, descripcion = ?, consulta = ?, orden = ?, activo = ? WHERE id = ?')
                    ->execute([...$valores, $id]);
            } else {
                $pdo->prepare('INSERT INTO categorias (nombre, etiqueta, icono, descripcion, consulta, orden, activo) VALUES (?, ?, ?, ?, ?, ?, ?)')
                    ->execute($valores);
            }
            Cache::vaciar();
            if ($id) {
                Historial::anotarCambios($pdo, 'categoria', "la categoría {$antes['nombre']}", [
                    'el nombre'      => [$antes['nombre'], $categoria['nombre']],
                    'la descripción' => [$antes['descripcion'], $categoria['descripcion']],
                    'el ícono'       => [$iconos[$antes['icono']] ?? '', $iconos[$categoria['icono']]],
                    'el orden'       => [$antes['orden'], $categoria['orden']],
                    'la visibilidad' => [$antes['activo'] ? 'visible' : 'oculta', $categoria['activo'] ? 'visible' : 'oculta'],
                ]);
            } else {
                Historial::anotar($pdo, 'categoria', "Agregó la categoría {$categoria['nombre']}");
            }
            avisar($id ? 'Cambios guardados.' : 'Categoría agregada. Aparecerá en el sitio cuando tenga productos.');
            redirigir('categorias');
        }
    }
}

vista('admin/inicio', ['titulo' => $id ? 'Editar categoría' : 'Agregar categoría', 'seccion' => 'categorias']);
vista('admin/categoria', compact('id', 'categoria', 'iconos', 'cantidad', 'error'));
vista('admin/fin');
