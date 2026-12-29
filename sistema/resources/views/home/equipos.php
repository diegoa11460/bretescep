<?php
/** Lo que se hace a medida. Hasta dos equipos con foto van en grande, con una frase; los demás, en renglones. El texto completo está en Equipamientos. */
$grandes = array_slice(array_filter($categorias, fn($c) => $c['foto']), 0, 2, true);
$chicos  = array_diff_key($categorias, $grandes);
if (!$categorias) {
    return;
}
$enlace = fn($c) => 'equipamientos' . (isset($c['id']) ? '#equipo-' . (int) $c['id'] : '');
$frase  = fn($texto) => preg_split('/(?<=\.)\s+/', trim($texto), 2)[0];
?>
    <!-- ===================== EQUIPOS ===================== -->
    <section class="equipos">
        <div class="container">
            <div class="equipos-titulo">
                <h2>Lo que hacemos</h2>
                <p>Todo lo que necesitás para el manejo eficiente de tu ganado, en un solo lugar.</p>
            </div>
            <?php if ($grandes): ?>
            <div class="equipos-grandes">
                <?php foreach ($grandes as $c): ?>
                <a class="equipo <?= $c['estilo'] ?>" href="<?= $enlace($c) ?>">
                    <span class="equipo-foto"><img src="assets/img/<?= e($c['foto']) ?>" alt="" loading="lazy"></span>
                    <h3><?= e($c['nombre']) ?> <i class="fas fa-arrow-right"></i></h3>
                    <p><?= e($frase($c['descripcion'])) ?></p>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if ($chicos): ?>
            <div class="equipos-chicos">
                <?php foreach ($chicos as $c): ?>
                <a href="<?= $enlace($c) ?>">
                    <?php if ($c['foto']): ?><img src="assets/img/<?= e($c['foto']) ?>" alt="" loading="lazy"><?php else: ?><i class="fas <?= e($c['icono']) ?>"></i><?php endif; ?>
                    <h3><?= e($c['nombre']) ?></h3>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
