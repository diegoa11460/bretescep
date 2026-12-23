    <!-- ===================== GALERÍA PREVIEW ===================== -->
    <section id="galeria" class="section-galeria">
        <div class="container">
            <div class="section-header section-header-light" data-animate="fade-up">
                <span class="section-label-light">Nuestras Obras</span>
                <h2>Galería de Trabajos</h2>
                <p>Proyectos realizados en todo el Paraguay</p>
            </div>
            <div class="galeria-grid" data-animate="fade-up">
                <?php foreach ($fotos as $foto): ?>
                <a class="galeria-item" href="galeria.php">
                    <img src="assets/img/galeria/<?= e(rawurlencode($foto['imagen'])) ?>" alt="<?= e($foto['descripcion'] ?: 'Obra de Bretes y Cepos Paraguay') ?>" loading="lazy">
                    <div class="galeria-overlay"><i class="fas fa-expand-alt"></i></div>
                </a>
                <?php endforeach; ?>
            </div>
            <div class="galeria-cta" data-animate="fade-up">
                <a href="galeria.php" class="btn btn-main">
                    <i class="fas fa-images"></i> Ver Galería Completa
                </a>
            </div>
        </div>
    </section>
