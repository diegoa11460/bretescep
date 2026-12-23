    <!-- ===================== EQUIPAMIENTOS ===================== -->
    <section id="servicios" class="section-servicios">
        <div class="container">
            <div class="section-header" data-animate="fade-up">
                <span class="section-label">Nuestros Productos</span>
                <h2>Equipamientos Completos<br>para tu Establecimiento</h2>
                <p>Todo lo que necesitás para el manejo eficiente de tu ganado, en un solo lugar.</p>
                <p class="presupuesto-texto">CONSULTÁ TU PRESUPUESTO AHORA</p>
            </div>

            <div class="services-lista">
            <?php foreach ($categorias as $categoria): ?>
                <div class="service-fila" data-animate="fade-up">
                    <div class="service-fila-header">
                        <div class="sc-icon"><i class="fas <?= e($categoria['icono']) ?>"></i></div>
                        <div class="service-fila-texto">
                            <h3><?= e($categoria['nombre']) ?></h3>
                            <p><?= e($categoria['descripcion']) ?></p>
                        </div>
                        <a href="https://wa.me/<?= whatsapp() ?>?text=<?= rawurlencode($categoria['consulta']) ?>" class="sc-link" target="_blank">
                            Consultar <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="catalogo-row">
                    <?php foreach ($categoria['modelos'] as $modelo): ?>
                        <div class="catalogo-card">
                            <?php if (Imagenes::existe($modelo['imagen'])): ?>
                                <img src="assets/img/productos/<?= e(rawurlencode($modelo['imagen'])) ?>" alt="<?= e($modelo['nombre']) ?>">
                            <?php else: ?>
                                <div class="catalogo-sin-foto"><i class="fas fa-camera"></i> Foto próximamente</div>
                            <?php endif; ?>
                            <div class="catalogo-info"><span class="catalogo-tag"><?= e($categoria['etiqueta']) ?></span><p><?= e($modelo['titulo']) ?></p>
                                <?php if (!empty($modelo['descripcion'])): ?><small class="catalogo-descripcion"><?= nl2br(e($modelo['descripcion'])) ?></small><?php endif; ?>
                            </div>
                            <button class="btn-agregar" data-producto="<?= e($modelo['nombre']) ?>" data-categoria="<?= e($categoria['nombre']) ?>"><i class="fas fa-cart-plus"></i> Agregar</button>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>

            <?php vista('partials/carrito'); ?>
        </div>
    </section>

