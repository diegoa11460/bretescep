    <!-- ===================== HERO ===================== -->
    <section id="inicio" class="hero" style="background-image: url('assets/img/<?= e(ajuste('portada_fondo')) ?>')">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <div class="hero-text" data-animate="fade-up">
                <h1><?= e(ajuste('portada_titulo')) ?><br><span class="hero-highlight"><?= e(ajuste('portada_destacado')) ?></span></h1>
                <p class="slogan"><?= nl2br(e(ajuste('portada_texto'))) ?></p>
                <div class="cta-group">
                    
                   
                </div>
            </div>

           <div class="footer-slider">
    <div class="fs-track" id="fs-track">
        <?php foreach ($carrusel as $foto): ?>
        <div class="fs-slide"><img src="<?= e($foto) ?>" alt="Trabajo de Bretes y Cepos Paraguay"></div>
        <?php endforeach; ?>
    </div>
    <?php if (count($carrusel) > 1): ?>
    <div class="fs-dots" id="fs-dots">
        <?php foreach ($carrusel as $i => $foto): ?>
        <span class="fs-dot<?= $i === 0 ? ' active' : '' ?>"></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

        </div>
        <div class="hero-scroll">
            <a href="#ventajas"><i class="fas fa-chevron-down"></i></a>
        </div>
    </section>

    <!-- ===================== BARRA VENTAJAS ===================== -->
    <section id="ventajas" class="info-bar">
        <div class="container bar-grid">
            <div class="item" data-animate="fade-up">
                <div class="item-icon"><i class="fas fa-shield-alt"></i></div>
                <p>Máxima Durabilidad</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.1s">
                <div class="item-icon"><i class="fas fa-truck"></i></div>
                <p>Envíos a Todo el País</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.2s">
                <div class="item-icon"><i class="fas fa-tools"></i></div>
                <p>Instalación Profesional</p>
            </div>
            <div class="item" data-animate="fade-up" style="animation-delay:.3s">
                <div class="item-icon"><i class="fas fa-handshake"></i></div>
                <p>Garantía de Calidad</p>
            </div>
        </div>
    </section>
