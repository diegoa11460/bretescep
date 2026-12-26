    <!-- ===================== HERO ===================== -->
    <section id="inicio" class="hero" style="background-image: url('assets/img/<?= e(ajuste('portada_fondo')) ?>')">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <div class="hero-text" data-animate="fade-up">
                <h1><?= e(ajuste('portada_titulo')) ?><br><span class="hero-highlight"><?= e(ajuste('portada_destacado')) ?></span></h1>
                <p class="slogan"><?= nl2br(e(ajuste('portada_texto'))) ?></p>
                <div class="cta-group">
                    <a href="<?= e(enlace_presupuesto("Hola, quiero pedir un presupuesto.\n\nProducto: ")) ?>" class="btn btn-main" target="_blank">
                        <i class="fab fa-whatsapp"></i> Pedir presupuesto
                    </a>
                    <a href="equipamientos.php" class="btn btn-outline">Ver equipamientos</a>
                </div>
            </div>

            <?php if ($carrusel): ?>
            <div class="footer-slider">
                <div class="fs-marco">
                    <div class="fs-track" id="fs-track">
                        <?php foreach ($carrusel as $foto): ?>
                        <div class="fs-slide"><img src="<?= e($foto) ?>" alt="Trabajo de Bretes y Cepos Paraguay"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (count($carrusel) > 1): ?>
                <div class="fs-dots" id="fs-dots">
                    <?php foreach ($carrusel as $i => $foto): ?>
                    <button type="button" class="fs-dot<?= $i === 0 ? ' active' : '' ?>" aria-label="Ver foto <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <!-- Mientras no se elijan fotos para el carrusel en el panel -->
            <a href="equipamientos.php" class="hero-producto">
                <img src="<?= asset('img/productos/balanza.webp') ?>" alt="Barras de pesaje para ganado" width="1717" height="768">
                <span>Básculas de pesaje <i class="fas fa-arrow-right"></i></span>
            </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- ===================== BARRA VENTAJAS ===================== -->
    <section id="ventajas" class="info-bar">
        <div class="container bar-grid">
            <div class="item" data-animate="fade-up">
                <div class="item-icon"><i class="fas fa-shield-alt"></i></div>
                <p>Máxima Durabilidad</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.05s">
                <div class="item-icon"><i class="fas fa-truck"></i></div>
                <p>Envíos a Todo el País</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.09s">
                <div class="item-icon"><i class="fas fa-tools"></i></div>
                <p>Instalación Profesional</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.12s">
                <div class="item-icon"><i class="fas fa-handshake"></i></div>
                <p>Garantía de Calidad</p>
            </div>
        </div>
    </section>
