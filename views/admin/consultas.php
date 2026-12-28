<?php
$pasos  = ['nueva' => ['respondida'], 'respondida' => ['archivada'], 'archivada' => ['nueva']][$estado];
$textos = ['nueva' => 'Marcar como nueva', 'respondida' => 'Marcar respondida', 'archivada' => 'Archivar'];
?>
        <div class="titulo">
            <div>
                <h1>Consultas</h1>
                <p>Lo que la gente escribe en el formulario de Contacto.</p>
            </div>
        </div>
        <nav class="filtros" aria-label="Estado de las consultas">
            <?php foreach ($estados as $clave => $nombre): ?>
                <a href="consultas.php?estado=<?= $clave ?>"<?= $clave === $estado ? ' aria-current="page"' : '' ?>><?= $nombre ?> <span><?= (int) ($cantidades[$clave] ?? 0) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php if (!$consultas): ?><p class="vacio">No hay consultas en esta lista.</p><?php endif; ?>
        <?php foreach ($consultas as $c): ?>
            <article class="panel mensaje">
                <header>
                    <div>
                        <h2><?= e($c['nombre']) ?></h2>
                        <p><?= $c['servicio'] ? e($c['servicio']) . ' · ' : '' ?><time datetime="<?= e($c['fecha']) ?>" title="<?= e(date('d/m/Y H:i', strtotime($c['fecha']))) ?>"><?= hace($c['fecha'], $c['minutos']) ?></time></p>
                    </div>
                </header>
                <p class="texto"><?= nl2br(e($c['mensaje'])) ?></p>
                <footer>
                    <?php if ($c['telefono']): ?><a class="boton" href="https://wa.me/<?= e(telefono_whatsapp($c['telefono'])) ?>?text=<?= rawurlencode("Hola {$c['nombre']}, te escribo por tu consulta. ") ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Escribir al <?= e($c['telefono']) ?></a><?php endif; ?>
                    <?php if ($c['email']): ?><a class="enlace" href="mailto:<?= e($c['email']) ?>"><i class="fas fa-envelope"></i> <?= e($c['email']) ?></a><?php endif; ?>
                    <form method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <?php foreach ($pasos as $clave): ?>
                            <button name="nuevo_estado" value="<?= $clave ?>" class="boton-suave"><i class="fas <?= ['nueva' => 'fa-undo', 'respondida' => 'fa-check', 'archivada' => 'fa-archive'][$clave] ?>"></i> <?= $textos[$clave] ?></button>
                        <?php endforeach; ?>
                        <details class="mas">
                            <summary class="boton-suave">Más <i class="fas fa-chevron-down"></i></summary>
                            <div>
                                <?php foreach (array_diff(array_keys($textos), $pasos, [$estado]) as $clave): ?>
                                <button name="nuevo_estado" value="<?= $clave ?>"><?= $textos[$clave] ?></button>
                                <?php endforeach; ?>
                                <button type="button" name="accion" value="eliminar" class="peligro" data-pregunta="<?= e('¿Eliminar la consulta de ' . $c['nombre'] . '?') ?>">Eliminar</button>
                            </div>
                        </details>
                    </form>
                </footer>
            </article>
        <?php endforeach; ?>
