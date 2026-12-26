<?php $tienda = array_filter(Catalogo::stock(), fn($stock) => $stock !== 0); ?>
    <section class="section-texto">
        <div class="container mis-pedidos">
            <h1>Mis pedidos</h1>
            <?php if ($pedidos === null): ?>
            <p>No pudimos cargar tus pedidos. Probá de nuevo en un rato.</p>
            <?php elseif (!$pedidos): ?>
            <p>Todavía no hiciste ningún pedido con esta cuenta. Los que hagas con la sesión iniciada van a aparecer acá.</p>
            <p><a href="tienda.php" class="btn btn-main">Ver tienda</a></p>
            <?php endif; ?>
            <?php foreach ($pedidos ?? [] as $p): ?>
            <?php
            [$estado, $detalle] = Pedidos::ESTADOS_CLIENTE[$p['estado']];
            $productos = $p['productos'] ?? [];
            $total     = Pedidos::total($productos);
            // Solo se puede repetir lo que tiene stock en la tienda
            $repetir   = array_map(fn($x) => ['nombre' => $x['nombre'], 'cantidad' => (int) $x['cantidad']], array_values(array_filter($productos, fn($x) => array_key_exists($x['nombre'], $tienda))));
            ?>
            <article class="mi-pedido">
                <header>
                    <h2>Pedido N.º <?= (int) $p['id'] ?></h2>
                    <time datetime="<?= e(date('c', strtotime($p['fecha']))) ?>"><?= e(date('d/m/Y', strtotime($p['fecha']))) ?></time>
                    <span class="mi-estado mi-estado-<?= e($p['estado']) ?>"><?= $estado ?></span>
                </header>
                <p><?= $detalle ?></p>
                <ul>
                    <?php foreach ($productos as $x): ?>
                    <li><strong><?= (int) $x['cantidad'] ?></strong> <span><?= e($x['nombre']) ?></span> <span><?= $x['precio'] === null ? 'A presupuestar' : guaranies($x['cantidad'] * $x['precio']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($total): ?>
                <p class="mi-total"><?= Pedidos::aPresupuestar($productos) ? 'Subtotal, sin lo que va a presupuesto' : 'Total' ?>: <strong><?= guaranies($total) ?></strong></p>
                <?php endif; ?>
                <footer>
                    <a href="<?= e(enlace_whatsapp("Hola, consulto por mi pedido N.º {$p['id']}.")) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Consultar</a>
                    <a href="comprobante.php?pedido=<?= (int) $p['id'] ?>"><i class="fas fa-file-alt"></i> Comprobante</a>
                    <?php if ($repetir): ?><button type="button" class="btn-repetir" data-productos="<?= e(json_encode($repetir)) ?>"><i class="fas fa-cart-plus"></i> Pedir de nuevo</button><?php endif; ?>
                </footer>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
