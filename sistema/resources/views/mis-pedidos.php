<?php
$tienda  = array_filter(Catalogo::stock(), fn($stock) => $stock !== 0);
$termino = fn(array $p) => in_array($p['estado'], ['entregado', 'cancelado'], true);
// Los que siguen en marcha van primero y completos; los terminados, resumidos
$grupos  = ['En curso' => array_filter($pedidos ?? [], fn($p) => !$termino($p)), 'Anteriores' => array_filter($pedidos ?? [], $termino)];
?>
    <section class="section-texto section-cuenta">
        <div class="container mi-cuenta">
            <h1>Mis pedidos</h1>
            <?php if ($aviso): ?><p class="cuenta-aviso<?= $aviso['tipo'] === 'error' ? ' mal' : '' ?>" role="status"<?= $aviso['tipo'] === 'error' ? '' : ' data-notificar="¡Listo!"' ?>><?= e($aviso['texto']) ?></p><?php endif; ?>
            <?php if ($pedidos === null || !$cuenta): ?>
            <p>No pudimos cargar tus pedidos. Probá de nuevo en un rato.</p>
            <?php else: ?>
            <?php vista('partials/cuenta-lado', ['cuenta' => $cuenta, 'aca' => 'pedidos', 'pendientes' => count(array_filter($pedidos, fn($p) => $p['estado'] === 'pendiente'))]); ?>

            <div class="cuenta-centro">
            <?php if (!$pedidos): ?>
            <div class="cuenta-bloque pedidos-vacio">
                <i class="fas fa-clipboard-list"></i>
                <p>Todavía no hiciste ningún pedido con esta cuenta. Los que hagas en la Tienda van a aparecer acá.</p>
                <a href="tienda" class="btn btn-main">Ver tienda</a>
            </div>
            <?php endif; ?>
            <?php foreach ($grupos as $grupo => $lista): ?>
            <?php if ($lista): ?><h2 class="pedidos-grupo"><?= $grupo ?></h2><?php endif; ?>
            <?php foreach ($lista as $p): ?>
            <?php
            [$estado, $detalle] = Pedidos::paraCliente($p);
            $productos = $p['productos'] ?? [];
            // Solo se puede repetir lo que tiene stock en la tienda
            $repetir = array_map(fn($x) => ['nombre' => $x['nombre'], 'cantidad' => (int) $x['cantidad']], array_values(array_filter($productos, fn($x) => array_key_exists($x['nombre'], $tienda))));
            $corto   = $termino($p);
            ?>
            <article class="cuenta-bloque mi-pedido">
                <?php if ($corto): ?><details><summary><?php endif; ?>
                <header>
                    <h3>Pedido N.º <?= (int) $p['id'] ?></h3>
                    <time datetime="<?= e(date('c', strtotime($p['fecha']))) ?>"><?= e(date('d/m/Y', strtotime($p['fecha']))) ?></time>
                    <span class="mi-estado mi-estado-<?= e($p['estado']) ?>"><?= $estado ?></span>
                    <?php if ($corto && $productos): ?><span class="mi-resumen"><?= (int) $productos[0]['cantidad'] ?> × <?= e($productos[0]['nombre']) ?><?= count($productos) > 1 ? ' y ' . (count($productos) - 1) . ' más' : '' ?></span><?php endif; ?>
                </header>
                <?php if ($corto): ?></summary><?php endif; ?>
                <p><?= e($detalle) ?></p>
                <?php if (!$corto) vista('partials/pasos', ['p' => $p]); ?>
                <?php vista('partials/detalle-pedido', ['p' => $p]); ?>
                <?php if (Pedidos::sePuedeCancelar($p)): ?><a href="pago?pedido=<?= (int) $p['id'] ?>" class="btn btn-main">Pagar este pedido</a><?php endif; ?>
                <footer>
                    <a href="<?= e(enlace_whatsapp("Hola, consulto por mi pedido N.º {$p['id']}.")) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Consultar</a>
                    <a href="comprobante?pedido=<?= (int) $p['id'] ?>"><i class="fas fa-file-alt"></i> Resumen</a>
                    <?php if ($repetir): ?><button type="button" class="btn-repetir" data-productos="<?= e(json_encode($repetir)) ?>"><i class="fas fa-cart-plus"></i> Pedir de nuevo</button><?php endif; ?>
                    <?php if (Pedidos::sePuedeCancelar($p)): ?>
                    <details class="mi-cancelar">
                        <summary><i class="fas fa-times"></i> Cancelar pedido</summary>
                        <form method="POST">
                            <?= csrf_campo() ?>
                            <span>¿Seguro que lo querés cancelar?</span>
                            <button name="cancelar" value="<?= (int) $p['id'] ?>">Sí, cancelar</button>
                        </form>
                    </details>
                    <?php endif; ?>
                </footer>
                <?php if ($corto): ?></details><?php endif; ?>
            </article>
            <?php endforeach; ?>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
