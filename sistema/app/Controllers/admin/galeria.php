<?php
/** Fotos de obras: subir, describir, ordenar, elegir para el carrusel y eliminar. */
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
        if ($subidas) {
            Historial::anotar($pdo, 'galeria', 'Subió ' . ($subidas === 1 ? '1 foto' : "$subidas fotos") . ' a la Galería');
        }
        if ($errores) {
            avisar(($subidas ? "Fotos subidas: $subidas. " : '') . implode(' ', $errores), 'error');
        } else {
            avisar($subidas ? "Fotos subidas: $subidas." : 'Elegí al menos una foto.', $subidas ? 'ok' : 'error');
        }
    } elseif (campo('accion') === 'eliminar') {
        $stmt = $pdo->prepare('SELECT * FROM galeria WHERE id = ?');
        $stmt->execute([$id]);
        if ($foto = $stmt->fetch()) {
            $pdo->prepare('DELETE FROM galeria WHERE id = ?')->execute([$id]);
            Imagenes::borrar($foto['imagen'], 'galeria');
            Historial::anotar($pdo, 'galeria', 'Eliminó una foto de la Galería', (string) $foto['descripcion']);
        }
        avisar('Foto eliminada.');
    } elseif (campo('accion') === 'guardar') {
        $stmt = $pdo->prepare('SELECT descripcion, orden, en_portada FROM galeria WHERE id = ?');
        $stmt->execute([$id]);
        $antes = $stmt->fetch();
        $foto  = ['descripcion' => mb_substr(campo('descripcion'), 0, 150) ?: null, 'orden' => min(999999, max(0, (int) campo('orden'))), 'en_portada' => isset($_POST['en_portada']) ? 1 : 0];
        $pdo->prepare('UPDATE galeria SET descripcion = ?, orden = ?, en_portada = ? WHERE id = ?')->execute([...array_values($foto), $id]);
        if ($antes) {
            Historial::anotarCambios($pdo, 'galeria', 'una foto de la Galería', [
                'la descripción' => [$antes['descripcion'], $foto['descripcion']],
                'el orden'       => [$antes['orden'], $foto['orden']],
                'el carrusel'    => [$antes['en_portada'] ? 'sale' : 'no sale', $foto['en_portada'] ? 'sale' : 'no sale'],
            ]);
        }
        avisar('Cambios guardados.');
    }
    Cache::vaciar();
    redirigir('galeria');
}

vista('admin/inicio', ['titulo' => 'Galería', 'seccion' => 'galeria']);
vista('admin/galeria', ['fotos' => $pdo->query('SELECT * FROM galeria ORDER BY orden, id')->fetchAll()]);
vista('admin/fin');
