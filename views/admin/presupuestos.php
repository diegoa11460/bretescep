<?php
// Los pasos que siguen a cada estado quedan a mano; el resto, en "Más"
$pasos  = ['nuevo' => ['presupuestado'], 'presupuestado' => ['aceptado', 'perdido'], 'aceptado' => [], 'perdido' => ['nuevo']][$estado];
$textos = ['nuevo' => 'Volver a nuevos', 'presupuestado' => 'Ya le pasé el precio', 'aceptado' => 'Aceptó', 'perdido' => 'No siguió'];
$iconos = ['nuevo' => 'fa-undo', 'presupuestado' => 'fa-file-invoice-dollar', 'aceptado' => 'fa-check', 'perdido' => 'fa-times'];
?>
        <div class="titulo">
            <div>
                <h1>Presupuestos</h1>
                <p>Lo que piden desde Equipamientos. Pasales el precio por WhatsApp y después marcá cómo quedó.</p>
            </div>
        </div>
        <nav class="filtros" aria-label="Estado de los presupuestos">
            <?php foreach ($estados as $clave => $nombre): ?>
                <a href="presupuestos.php?estado=<?= $clave ?>"<?= $clave === $estado ? ' aria-current="page"' : '' ?>><?= $nombre ?> <span><?= (int) ($cantidades[$clave] ?? 0) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php if (!$presupuestos): ?><p class="vacio">No hay presupuestos en esta lista.</p><?php endif; ?>
        <?php foreach ($presupuestos as $p): ?>
            <article class="panel mensaje">
                <header>
                    <div>
                        <h2><?= e($p['nombre']) ?></h2>
                        <p>Presupuesto N.º <?= (int) $p['id'] ?> · <time datetime="<?= e($p['fecha']) ?>" title="<?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?>"><?= hace($p['fecha'], $p['minutos']) ?></time></p>
                    </div>
                </header>
                <dl class="presupuesto-datos">
                    <div><dt>Equipamiento</dt><dd><?= e($p['producto']) ?></dd></div>
                    <div><dt>Ciudad</dt><dd><?= e($p['ciudad'] ?? 'No dijo') ?></dd></div>
                    <div><dt>Con instalación</dt><dd><?= $p['instalacion'] === null ? 'No sabe todavía' : ($p['instalacion'] ? 'Sí' : 'No') ?></dd></div>
                </dl>
                <footer>
                    <a class="boton" href="https://wa.me/<?= e(telefono_whatsapp($p['telefono'])) ?>?text=<?= rawurlencode("Hola {$p['nombre']}, te escribo por el presupuesto N.º {$p['id']}: {$p['producto']}. ") ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Escribir al <?= e($p['telefono']) ?></a>
                    <form method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <?php foreach ($pasos as $clave): ?>
                            <button name="nuevo_estado" value="<?= $clave ?>" class="boton-suave"><i class="fas <?= $iconos[$clave] ?>"></i> <?= $textos[$clave] ?></button>
                        <?php endforeach; ?>
                        <details class="mas">
                            <summary class="boton-suave">Más <i class="fas fa-chevron-down"></i></summary>
                            <div>
                                <?php foreach (array_diff(array_keys($textos), $pasos, [$estado]) as $clave): ?>
                                <button name="nuevo_estado" value="<?= $clave ?>"><?= $textos[$clave] ?></button>
                                <?php endforeach; ?>
                                <button type="button" name="accion" value="eliminar" class="peligro" data-pregunta="<?= e('¿Eliminar el presupuesto N.º ' . (int) $p['id'] . ' de ' . $p['nombre'] . '?') ?>">Eliminar</button>
                            </div>
                        </details>
                    </form>
                </footer>
            </article>
        <?php endforeach; ?>
