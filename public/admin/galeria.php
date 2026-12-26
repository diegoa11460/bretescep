<?php
/** Fotos de obras: subir, describir, ordenar, elegir para el carrusel y eliminar. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirPanel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) campo('id');

    if (!csrf_valido()) {
        avisar($_POST === [] ? 'Las fotos son demasiado pesadas. Subí menos a la vez.' : 'El formulario venció. Intentá de nuevo.', 'error');
    } elseif (campo('accion') === 'subir') {
        $subidas = 0;
        $errores = [];
        foreach ((array) ($_FILES['fotos']['name'] ?? []) as $i => $nombre) {
            $archivo = array_map(fn($dato) => $dato[$i], $_FILES['fotos']);
            if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                $imagen = Imagenes::guardar($archivo, 'galeria');
                $orden  = $pdo->query('SELECT COALESCE(MAX(orden), 0) + 1 FROM galeria')->fetchColumn();
                $pdo->prepare('INSERT INTO galeria (imagen, orden) VALUES (?, ?)')->execute([$imagen, $orden]);
                $subidas++;
            } catch (InvalidArgumentException $e) {
                $errores[] = $nombre . ': ' . $e->getMessage();
            }
        }
        if ($errores) {
            avisar(($subidas ? "Fotos subidas: $subidas. " : '') . implode(' ', $errores), 'error');
        } else {
            avisar($subidas ? "Fotos subidas: $subidas." : 'Elegí al menos una foto.', $subidas ? 'ok' : 'error');
        }
    } elseif (campo('accion') === 'eliminar') {
        $stmt = $pdo->prepare('SELECT imagen FROM galeria WHERE id = ?');
        $stmt->execute([$id]);
        if ($imagen = $stmt->fetchColumn()) {
            $pdo->prepare('DELETE FROM galeria WHERE id = ?')->execute([$id]);
            Imagenes::borrar($imagen, 'galeria');
        }
        avisar('Foto eliminada.');
    } elseif (campo('accion') === 'guardar') {
        $pdo->prepare('UPDATE galeria SET descripcion = ?, orden = ?, en_portada = ? WHERE id = ?')->execute([
            mb_substr(campo('descripcion'), 0, 150) ?: null,
            min(999999, max(0, (int) campo('orden'))),
            isset($_POST['en_portada']) ? 1 : 0,
            $id,
        ]);
        avisar('Cambios guardados.');
    }
    Cache::vaciar();
    redirigir('galeria.php');
}

vista('admin/inicio', ['titulo' => 'Galería', 'seccion' => 'galeria']);
vista('admin/galeria', ['fotos' => $pdo->query('SELECT * FROM galeria ORDER BY orden, id')->fetchAll()]);
vista('admin/fin');
