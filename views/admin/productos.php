        <div class="titulo">
            <h1><?= $tienda ? 'Tienda' : 'Equipamientos' ?> <small><?= count($productos) ?></small></h1>
            <a href="producto.php<?= $tienda ? '?tienda=1' : '' ?>" class="boton"><i class="fas fa-plus"></i> <?= $tienda ? 'Agregar a la tienda' : 'Agregar equipamiento' ?></a>
        </div>
        <p class="explicacion"><?= $tienda ? 'Lo que está listo para vender, con precio. Va al carrito.' : 'Lo que la empresa puede hacer. No muestra precio: el cliente consulta por WhatsApp.' ?></p>
        <?php if (!$productos): ?>
            <p class="vacio"><?= $tienda ? 'La tienda está vacía. Agregá un producto, o editá un equipamiento y ponele precio.' : 'Todavía no hay equipamientos. Agregá el primero.' ?></p>
        <?php else: ?>
        <?php
        $grupos = [];
        foreach ($productos as $p) {
            $grupos[$p['categoria']][] = $p;
        }
        ?>
        <?php foreach ($grupos as $categoria => $lista): ?>
        <section class="grupo">
            <h2><?= e($categoria) ?> <small><?= count($lista) ?></small><?php if (!$lista[0]['categoria_activa']): ?> <span class="estado">Categoría oculta</span><?php endif; ?></h2>
            <ul class="lista">
                <?php foreach ($lista as $p): ?>
                <li>
                    <a href="producto.php?id=<?= (int) $p['id'] ?>">
                        <?php if (Imagenes::existe($p['imagen'])): ?>
                            <img class="miniatura" src="../assets/img/productos/<?= e(rawurlencode($p['imagen'])) ?>" alt="">
                        <?php else: ?>
                            <span class="miniatura sin-foto">Sin foto</span>
                        <?php endif; ?>
                        <span class="lista-nombre">
                            <strong><?= e($p['nombre']) ?></strong>
                            <?php if ($p['descripcion']): ?><small><?= e($p['descripcion']) ?></small><?php endif; ?>
                        </span>
                        <?php if ($tienda): ?><span class="precio"><?= guaranies($p['precio']) ?></span><?php if ($p['stock'] !== null): ?><span class="estado<?= $p['stock'] ? '' : ' agotado' ?>"><?= $p['stock'] ? 'Stock: ' . $p['stock'] : 'Agotado' ?></span><?php endif; ?><?php endif; ?>
                        <span class="estado<?= $p['activo'] && $p['categoria_activa'] ? ' visible' : '' ?>"><?= $p['activo'] && $p['categoria_activa'] ? 'Visible' : 'Oculto' ?></span>
                        <span class="enlace"><i class="fas fa-pen"></i> <span>Editar</span></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endforeach; ?>
        <?php endif; ?>
