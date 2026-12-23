        <div class="titulo">
            <h1>Productos <small><?= count($productos) ?></small></h1>
            <a href="producto.php" class="boton"><i class="fas fa-plus"></i> Agregar producto</a>
        </div>
        <?php if (!$productos): ?>
            <p class="vacio">Todavía no hay productos. Agregá el primero.</p>
        <?php else: ?>
        <div class="tabla">
            <table>
                <thead><tr><th>Foto</th><th>Producto</th><th>Categoría</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td>
                            <?php if (Imagenes::existe($p['imagen'])): ?>
                                <img class="miniatura" src="../assets/img/productos/<?= e(rawurlencode($p['imagen'])) ?>" alt="">
                            <?php else: ?>
                                <span class="miniatura sin-foto">Sin foto</span>
                            <?php endif; ?>
                        </td>
                        <td><a href="producto.php?id=<?= (int) $p['id'] ?>"><strong><?= e($p['nombre']) ?></strong></a></td>
                        <td><?= e($p['categoria']) ?></td>
                        <td>
                            <?php if ($p['activo'] && $p['categoria_activa']): ?>
                                <span class="estado visible">Visible</span>
                            <?php else: ?>
                                <span class="estado"><?= $p['activo'] ? 'Categoría oculta' : 'Oculto' ?></span>
                            <?php endif; ?>
                        </td>
                        <td><a href="producto.php?id=<?= (int) $p['id'] ?>" class="enlace" aria-label="Editar <?= e($p['nombre']) ?>"><i class="fas fa-pen"></i> Editar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
