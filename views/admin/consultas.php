        <div class="titulo"><h1>Consultas</h1></div>
        <nav class="filtros" aria-label="Estado de las consultas">
            <?php foreach ($estados as $clave => $nombre): ?>
                <a href="consultas.php?estado=<?= $clave ?>"<?= $clave === $estado ? ' class="activa" aria-current="page"' : '' ?>><?= $nombre ?> (<?= (int) ($cantidades[$clave] ?? 0) ?>)</a>
            <?php endforeach; ?>
        </nav>
        <?php if (!$consultas): ?><p class="vacio">No hay consultas en esta lista.</p><?php endif; ?>
        <?php foreach ($consultas as $c): ?>
            <article class="consulta">
                <header>
                    <strong><?= e($c['nombre']) ?></strong>
                    <span><?= e($c['servicio']) ?></span>
                    <time><?= e(date('d/m/Y H:i', strtotime($c['fecha']))) ?></time>
                </header>
                <p><?= nl2br(e($c['mensaje'])) ?></p>
                <footer>
                    <?php if ($c['telefono']): ?><a class="enlace" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c['telefono'])) ?>"><i class="fas fa-phone"></i> <?= e($c['telefono']) ?></a><?php endif; ?>
                    <?php if ($c['email']): ?><a class="enlace" href="mailto:<?= e($c['email']) ?>"><i class="fas fa-envelope"></i> <?= e($c['email']) ?></a><?php endif; ?>
                    <form method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <?php foreach (['nueva' => 'Marcar como nueva', 'respondida' => 'Marcar respondida', 'archivada' => 'Archivar'] as $clave => $texto): ?>
                            <?php if ($clave !== $estado): ?><button name="nuevo_estado" value="<?= $clave ?>" class="boton-suave"><?= $texto ?></button><?php endif; ?>
                        <?php endforeach; ?>
                        <button name="accion" value="eliminar" class="boton-peligro" data-pregunta="<?= e('¿Eliminar la consulta de ' . $c['nombre'] . '? No se puede deshacer.') ?>" onclick="return confirm(this.dataset.pregunta)">Eliminar</button>
                    </form>
                </footer>
            </article>
        <?php endforeach; ?>
