        <div class="titulo">
            <div>
                <h1>Categorías <small><?= count($categorias) ?></small></h1>
                <p>Los grupos en los que se ordenan los productos en el sitio.</p>
            </div>
            <a href="categoria" class="boton"><i class="fas fa-plus"></i> Agregar categoría</a>
        </div>
        <ul class="lista categorias">
            <?php foreach ($categorias as $c): ?>
            <li>
                <a href="categoria?id=<?= (int) $c['id'] ?>">
                    <span class="icono"><i class="fas <?= e($c['icono']) ?>"></i></span>
                    <span class="lista-nombre">
                        <strong><?= e($c['nombre']) ?></strong>
                        <small><?= $c['productos'] ? (int) $c['productos'] . ($c['productos'] == 1 ? ' producto' : ' productos') : 'Sin productos: no aparece en el sitio' ?></small>
                    </span>
                    <span class="punto<?= $c['activo'] ? ' visible' : '' ?>"><?= $c['activo'] ? 'Visible' : 'Oculta' ?></span>
                    <span class="enlace"><i class="fas fa-pen"></i> <span>Editar</span></span>
                </a>
                <form method="POST" action="categoria?id=<?= (int) $c['id'] ?>">
                    <?= csrf_campo() ?>
                    <button type="button" name="accion" value="eliminar" class="boton-icono" aria-label="Eliminar <?= e($c['nombre']) ?>" title="<?= $c['productos'] ? 'No se puede eliminar: tiene productos' : 'Eliminar' ?>" <?php vista('partials/borrar-categoria', ['nombre' => $c['nombre'], 'productos' => (int) $c['productos']]); ?>><i class="fas fa-trash"></i></button>
                </form>
            </li>
            <?php endforeach; ?>
        </ul>
