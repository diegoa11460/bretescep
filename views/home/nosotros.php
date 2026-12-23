    <!-- ===================== NOSOTROS ===================== -->
    <section id="nosotros" class="section-nosotros">
        <div class="container nosotros-grid">
            <div class="nosotros-text" data-animate="fade-right">
                <span class="section-label">Quiénes Somos</span>
                <h2><?= nl2br(e(ajuste('nosotros_titulo'))) ?></h2>
                <?php foreach (preg_split('/\R\s*\R/', ajuste('nosotros_texto')) as $parrafo): ?>
                <p><?= str_replace('BRETES Y CEPOS PARAGUAY', '<strong>BRETES Y CEPOS PARAGUAY</strong>', nl2br(e($parrafo))) ?></p>
                <?php endforeach; ?>
                <div class="stats-row">
                    <div class="stat">
                        <strong><?= e(ajuste('dato_obras')) ?></strong>
                        <span>Obras realizadas</span>
                    </div>
                    <div class="stat">
                        <strong><?= e(ajuste('dato_experiencia')) ?></strong>
                        <span>Años de experiencia</span>
                    </div>
                    <div class="stat">
                        <strong><?= e(ajuste('dato_departamentos')) ?></strong>
                        <span>Departamentos atendidos</span>
                    </div>
                </div>
            </div>
            <div class="nosotros-img" data-animate="fade-left">
                <div class="img-frame">
                    <img src="assets/img/<?= e(ajuste('nosotros_foto')) ?>" alt="Instalaciones de Bretes y Cepos Paraguay">
                    <div class="img-badge">
                        <i class="fas fa-award"></i>
                        <span>Calidad garantizada</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MISIÓN VISIÓN CULTURA -->
    <section class="section-mvc">
        <div class="container">
            <div class="mvc-grid">

                <div class="mvc-card">
                    <div class="mvc-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3>Nuestra Misión</h3>
                    <p><?= nl2br(e(ajuste('mision'))) ?></p>
                </div>

                <div class="mvc-card">
                    <div class="mvc-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Nuestra Visión</h3>
                    <p><?= nl2br(e(ajuste('vision'))) ?></p>
                </div>

                <div class="mvc-card">
                    <div class="mvc-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>Nuestra Cultura</h3>
                    <ul>
                        <li>Respeto por el medio ambiente</li>
                        <li>Eficiencia y honestidad</li>
                        <li>Satisfacción del cliente</li>
                        <li>Rentabilidad y productividad</li>
                        <li>Tecnología e innovación</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>
