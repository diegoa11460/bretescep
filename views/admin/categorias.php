        <div class="titulo">
            <h1>Categorías <small><?= count($categorias) ?></small></h1>
            <a href="categoria.php" class="boton"><i class="fas fa-plus"></i> Agregar categoría</a>
        </div>
        <div class="tabla">
            <table>
                <thead><tr><th>Categoría</th><th>Productos</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><i class="fas <?= e($c['icono']) ?> icono"></i> <a href="categoria.php?id=<?= (int) $c['id'] ?>"><strong><?= e($c['nombre']) ?></strong></a></td>
                        <td><?= (int) $c['productos'] ?></td>
                        <td><span class="estado<?= $c['activo'] ? ' visible' : '' ?>"><?= $c['activo'] ? 'Visible' : 'Oculta' ?></span></td>
                        <td><a href="categoria.php?id=<?= (int) $c['id'] ?>" class="enlace" aria-label="Editar <?= e($c['nombre']) ?>"><i class="fas fa-pen"></i> Editar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
