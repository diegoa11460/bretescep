        <div class="titulo">
            <h1>Categorías <small><?= count($categorias) ?></small></h1>
            <a href="categoria.php" class="boton"><i class="fas fa-plus"></i> Agregar categoría</a>
        </div>
        <ul class="lista">
            <?php foreach ($categorias as $c): ?>
            <li>
                <a href="categoria.php?id=<?= (int) $c['id'] ?>">
                    <span class="miniatura icono"><i class="fas <?= e($c['icono']) ?>"></i></span>
                    <span class="lista-nombre">
                        <strong><?= e($c['nombre']) ?></strong>
                        <small><?= (int) $c['productos'] ?> <?= $c['productos'] == 1 ? 'producto' : 'productos' ?></small>
                    </span>
                    <span class="estado<?= $c['activo'] ? ' visible' : '' ?>"><?= $c['activo'] ? 'Visible' : 'Oculta' ?></span>
                    <span class="enlace"><i class="fas fa-pen"></i> <span>Editar</span></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
