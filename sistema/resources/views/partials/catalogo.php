<?php /* $consultar: true en Equipamientos (se conversa por WhatsApp), false en la Tienda (va al carrito) */ ?>
<div class="services-lista">
<?php foreach ($categorias as $categoria): ?>
    <div class="service-fila"<?= isset($categoria['id']) ? ' id="equipo-' . (int) $categoria['id'] . '"' : '' ?> data-animate="fade-up">
        <div class="service-fila-header">
            <div class="sc-icon"><i class="fas <?= e($categoria['icono']) ?>"></i></div>
            <div class="service-fila-texto">
                <h2><?= e($categoria['nombre']) ?></h2>
                <p><?= e($categoria['descripcion']) ?></p>
            </div>
            <?php if ($consultar): ?><a href="<?= e(enlace_whatsapp($categoria['consulta'])) ?>" class="sc-link" target="_blank" rel="noopener" data-presupuesto="<?= e($categoria['nombre']) ?>">
                Consultar <i class="fas fa-arrow-right"></i>
            </a><?php endif; ?>
        </div>
        <div class="catalogo-row">
        <?php foreach ($categoria['modelos'] as $modelo): ?>
            <?php $agotado = !$consultar && ($modelo['stock'] ?? null) === 0; ?>
            <div class="catalogo-card<?= $agotado ? ' agotado' : '' ?>">
                <?php if (Imagenes::existe($modelo['imagen'])): ?>
                    <img src="assets/img/productos/<?= e(rawurlencode($modelo['imagen'])) ?>" alt="<?= e($modelo['nombre']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="catalogo-sin-foto"><i class="fas fa-camera"></i> Foto próximamente</div>
                <?php endif; ?>
                <?php if (!empty($modelo['descuento']) && isset($modelo['precio'])): ?><b class="oferta"><?= (int) $modelo['descuento'] ?> % de descuento</b><?php endif; ?>
                <div class="catalogo-info"><span class="catalogo-tag"><?= e($categoria['etiqueta']) ?></span><p><?php if (!$consultar && isset($modelo['id'])): ?><a href="producto?id=<?= (int) $modelo['id'] ?>" class="catalogo-ver"><?= e($modelo['titulo']) ?></a><?php else: ?><?= e($modelo['titulo']) ?><?php endif; ?></p>
                    <?php if (isset($modelo['precio'])): ?><div class="catalogo-precio"><?php vista('partials/precio', ['producto' => $modelo]); ?></div><?php endif; ?>
                    <?php if (!$consultar && isset($modelo['stock'])): ?><small class="catalogo-stock"><?= $agotado ? 'Se terminó el stock' : 'Disponibles: ' . $modelo['stock'] ?></small><?php endif; ?>
                    <?php if (!empty($modelo['descripcion'])): ?><small class="catalogo-descripcion"><?= nl2br(e($modelo['descripcion'])) ?></small><?php endif; ?>
                </div>
                <?php if ($consultar): ?>
                <a href="<?= e(enlace_whatsapp("Hola, vi {$modelo['nombre']} en su página y quiero saber más.")) ?>" class="btn-interesa" target="_blank" rel="noopener" data-presupuesto="<?= e($modelo['nombre']) ?>" aria-label="Me interesa <?= e($modelo['nombre']) ?>"><i class="fab fa-whatsapp"></i> Me interesa</a>
                <?php elseif ($agotado): ?>
                <a href="<?= e(enlace_whatsapp("Hola, ¿cuándo vuelven a tener {$modelo['nombre']}?")) ?>" class="catalogo-reponer" target="_blank" rel="noopener">Preguntar cuándo vuelve</a>
                <button class="btn-agregar" disabled>Agotado</button>
                <?php else: ?>
                <button class="btn-agregar" data-producto="<?= e($modelo['nombre']) ?>" data-categoria="<?= e($categoria['nombre']) ?>"><i class="fas fa-cart-plus"></i> Agregar</button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
