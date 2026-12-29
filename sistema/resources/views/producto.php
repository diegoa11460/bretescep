<?php
$stock   = $producto['stock'] ?? null;
$agotado = $stock === 0;
$datos   = array_filter([
    'Pago'     => ['fa-wallet', ajuste('compra_pago')],
    'Entrega'  => ['fa-truck', ajuste('compra_entrega')],
    'Garantía' => ['fa-shield-alt', ajuste('compra_garantia')],
], fn($dato) => $dato[1] !== '');
?>
    <!-- ===================== PRODUCTO ===================== -->
    <section class="section-producto">
        <div class="container">
            <a href="tienda" class="producto-volver"><i class="fas fa-arrow-left"></i> Volver a la Tienda</a>
            <article class="producto<?= $agotado ? ' agotado' : '' ?>">
                <div class="producto-foto">
                    <?php if (Imagenes::existe($producto['imagen'])): ?>
                    <?php /* Una foto chica no se agranda más del doble: se vería borrosa */ ?>
                    <img src="assets/img/productos/<?= e(rawurlencode($producto['imagen'])) ?>" alt="<?= e($producto['nombre']) ?>" style="max-width: <?= 2 * (getimagesize(BASE_PATH . '/public/assets/img/productos/' . $producto['imagen'])[0] ?? 500) ?>px">
                    <?php else: ?>
                    <div class="catalogo-sin-foto"><i class="fas fa-camera"></i> Foto próximamente</div>
                    <?php endif; ?>
                </div>

                <div class="producto-compra">
                    <span class="catalogo-tag"><?= e($producto['etiqueta']) ?></span>
                    <h1><?= e($producto['nombre']) ?></h1>
                    <?php $ahorro = ($producto['precio_original'] ?? 0) - $producto['precio']; ?>
                    <div class="producto-precio"><?php vista('partials/precio', ['producto' => $producto]); ?></div>
                    <?php if ($ahorro > 0): ?><p class="producto-ahorro"><b class="oferta"><?= (int) $producto['descuento'] ?> % de descuento</b> Ahorrás <?= guaranies($ahorro) ?></p><?php endif; ?>
                    <?php if (ajuste('compra_impuestos') !== ''): ?><p class="producto-impuestos"><?= e(ajuste('compra_impuestos')) ?></p><?php endif; ?>
                    <ul class="producto-datos">
                        <?php foreach ($datos as $titulo => [$icono, $texto]): ?>
                        <li><i class="fas <?= $icono ?>"></i> <span><strong><?= $titulo ?></strong> <?= nl2br(e($texto)) ?></span></li>
                        <?php endforeach; ?>
                        <li><i class="fas fa-undo"></i> <span><a href="condiciones">Condiciones de compra y devoluciones</a></span></li>
                    </ul>

                    <?php if ($agotado): ?>
                    <p class="producto-agotado">Se terminó el stock.</p>
                    <a href="<?= e(enlace_whatsapp("Hola, ¿cuándo vuelven a tener {$producto['nombre']}?")) ?>" class="btn btn-main btn-full" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Preguntar cuándo vuelve</a>
                    <?php else: ?>
                    <div class="producto-cantidad">
                        <label for="cantidad">Cantidad</label>
                        <div>
                            <button type="button" aria-label="Quitar uno">−</button>
                            <input type="number" id="cantidad" value="1" min="1" max="<?= min($stock ?? 999, 999) ?>" inputmode="numeric" autocomplete="off">
                            <button type="button" aria-label="Agregar uno">+</button>
                        </div>
                        <?php if ($stock !== null): ?><span><?= $stock === 1 ? 'Queda 1' : "$stock disponibles" ?></span><?php endif; ?>
                    </div>
                    <div class="producto-botones">
                        <button type="button" class="btn btn-main btn-full btn-comprar" data-producto="<?= e($producto['nombre']) ?>" data-categoria="<?= e($producto['categoria']) ?>">Comprar ahora</button>
                        <button type="button" class="btn-agregar" data-producto="<?= e($producto['nombre']) ?>" data-categoria="<?= e($producto['categoria']) ?>"><i class="fas fa-cart-plus"></i> Agregar al carrito</button>
                    </div>
                    <a href="<?= e(enlace_whatsapp("Hola, tengo una pregunta sobre {$producto['nombre']}.")) ?>" class="producto-preguntar" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Preguntar por este producto</a>
                    <?php endif; ?>
                </div>

                <?php if (!empty($producto['descripcion'])): ?>
                <div class="producto-descripcion">
                    <h2>Descripción</h2>
                    <p><?= nl2br(e($producto['descripcion'])) ?></p>
                </div>
                <?php endif; ?>
            </article>
        </div>
    </section>
