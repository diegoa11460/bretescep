    <section class="section-galeria">
        <div class="container">
            <div class="section-header section-header-light">
                <span class="section-label-light">Nuestras Obras</span>
                <h2>Galería de Trabajos</h2>
                <p>Proyectos realizados en todo el Paraguay</p>
            </div>
            <div class="galeria-grid">
                <?php foreach ($fotos as $foto): ?>
                    <a class="galeria-item" href="assets/img/galeria/<?= e(rawurlencode($foto['imagen'])) ?>" target="_blank">
                        <img src="assets/img/galeria/<?= e(rawurlencode($foto['imagen'])) ?>" alt="<?= e($foto['descripcion'] ?: 'Obra de Bretes y Cepos Paraguay') ?>" loading="lazy">
                        <div class="galeria-overlay"><i class="fas fa-expand-alt"></i></div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="galeria-cta">
                <a href="index.php#galeria" class="btn btn-main"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
            </div>
        </div>
    </section>

