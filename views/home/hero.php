    <!-- ===================== PORTADA ===================== -->
    <section id="inicio" class="hero<?= $carrusel ? ' con-carrusel' : '' ?>">
        <img class="hero-foto" src="assets/img/<?= e(ajuste('portada_fondo')) ?>" alt="" fetchpriority="high">
        <div class="hero-content container">
            <div class="hero-text" data-animate="fade-up">
                <h1><span class="hero-linea"><?= e(ajuste('portada_titulo')) ?></span> <span class="hero-linea hero-highlight"><?= e(ajuste('portada_destacado')) ?></span></h1>
                <p class="slogan"><?= nl2br(e(ajuste('portada_texto'))) ?></p>
                <div class="cta-group">
                    <a href="<?= e(enlace_presupuesto("Hola, quiero pedir un presupuesto.\n\nProducto: ")) ?>" class="btn btn-main" target="_blank">
                        <i class="fab fa-whatsapp"></i> Pedir presupuesto
                    </a>
                    <a href="equipamientos.php" class="btn btn-outline">Ver equipamientos</a>
                </div>
            </div>

            <?php if ($carrusel): /* fotos elegidas en el panel, en Galería */ ?>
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
            <?php endif; ?>
        </div>
    </section>

    <!-- ===================== VENTAJAS ===================== -->
    <section id="ventajas" class="info-bar" aria-label="Por qué elegirnos">
        <ul class="container bar-grid">
            <?php foreach (['fa-shield-alt' => 'Máxima Durabilidad', 'fa-truck' => 'Envíos a Todo el País', 'fa-tools' => 'Instalación Profesional', 'fa-handshake' => 'Garantía de Calidad'] as $icono => $ventaja): ?>
            <li class="item"><span class="item-icon"><i class="fas <?= $icono ?>"></i></span> <?= $ventaja ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
