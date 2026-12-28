<?php
/** Lo que se hace a medida. Hasta dos equipos con foto van en grande; los demás, debajo. */
$grandes = array_slice(array_filter($categorias, fn($c) => $c['foto']), 0, 2, true);
$chicos  = array_diff_key($categorias, $grandes);
if (!$categorias) {
    return;
}
?>
    <!-- ===================== EQUIPOS ===================== -->
    <section class="equipos">
        <div class="container">
            <div class="equipos-titulo">
                <h2>Lo que hacemos</h2>
                <p>Todo lo que necesitás para el manejo eficiente de tu ganado, en un solo lugar.</p>
            </div>
            <?php foreach (['grandes' => $grandes, 'chicos' => $chicos] as $tamano => $grupo): if ($grupo): ?>
            <div class="equipos-<?= $tamano ?>">
                <?php foreach ($grupo as $c): ?>
                <a class="equipo<?= $c['foto'] ? ' con-foto ' . $c['estilo'] : '' ?>" href="equipamientos.php<?= isset($c['id']) ? '#equipo-' . (int) $c['id'] : '' ?>">
                    <?php if ($c['foto']): ?>
                    <span class="equipo-foto"><img src="assets/img/<?= e($c['foto']) ?>" alt="" loading="lazy"></span>
                    <?php else: ?>
                    <i class="fas <?= e($c['icono']) ?> equipo-icono"></i>
                    <?php endif; ?>
                    <div class="equipo-texto">
                        <h3><?= e($c['nombre']) ?> <i class="fas fa-arrow-right"></i></h3>
                        <p><?= e($c['descripcion']) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; endforeach; ?>
        </div>
    </section>
