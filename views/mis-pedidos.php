<?php $tienda = array_filter(Catalogo::stock(), fn($stock) => $stock !== 0); ?>
    <section class="section-texto">
        <div class="container mis-pedidos">
            <h1>Mis pedidos</h1>
            <?php if ($aviso): ?><p class="cuenta-aviso<?= $aviso['tipo'] === 'error' ? ' mal' : '' ?>" role="status"<?= $aviso['tipo'] === 'error' ? '' : ' data-notificar="¡Listo!"' ?>><?= e($aviso['texto']) ?></p><?php endif; ?>
            <?php if ($pedidos === null): ?>
            <p>No pudimos cargar tus pedidos. Probá de nuevo en un rato.</p>
            <?php elseif (!$pedidos): ?>
            <p>Todavía no hiciste ningún pedido con esta cuenta. Los que hagas en la Tienda van a aparecer acá.</p>
            <p><a href="tienda.php" class="btn btn-main">Ver tienda</a></p>
            <?php endif; ?>
            <?php foreach ($pedidos ?? [] as $p): ?>
            <?php
            [$estado, $detalle] = Pedidos::paraCliente($p);
            // Solo se puede repetir lo que tiene stock en la tienda
            $repetir = array_map(fn($x) => ['nombre' => $x['nombre'], 'cantidad' => (int) $x['cantidad']], array_values(array_filter($p['productos'] ?? [], fn($x) => array_key_exists($x['nombre'], $tienda))));
            ?>
            <article class="mi-pedido">
                <header>
                    <h2>Pedido N.º <?= (int) $p['id'] ?></h2>
                    <time datetime="<?= e(date('c', strtotime($p['fecha']))) ?>"><?= e(date('d/m/Y', strtotime($p['fecha']))) ?></time>
                    <span class="mi-estado mi-estado-<?= e($p['estado']) ?>"><?= $estado ?></span>
                </header>
                <p><?= e($detalle) ?></p>
                <?php vista('partials/pasos', ['p' => $p]); ?>
                <?php vista('partials/detalle-pedido', ['p' => $p]); ?>
                <?php if (Pedidos::sePuedeCancelar($p)): ?><a href="pago.php?pedido=<?= (int) $p['id'] ?>" class="btn btn-main">Pagar este pedido</a><?php endif; ?>
                <footer>
                    <a href="<?= e(enlace_whatsapp("Hola, consulto por mi pedido N.º {$p['id']}.")) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Consultar</a>
                    <a href="comprobante.php?pedido=<?= (int) $p['id'] ?>"><i class="fas fa-file-alt"></i> Resumen</a>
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
            </article>
            <?php endforeach; ?>
        </div>
    </section>
