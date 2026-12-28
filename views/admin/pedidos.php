<?php
// Los pasos que siguen a cada estado quedan a mano; el resto, en "Más"
$pasos  = ['pendiente' => ['pagado'], 'pagado' => ['enviado'], 'enviado' => ['entregado'], 'entregado' => [], 'cancelado' => ['pendiente']][$estado];
$iconos = ['pendiente' => 'fa-undo', 'pagado' => 'fa-check', 'enviado' => 'fa-truck', 'entregado' => 'fa-check-double'];
?>
        <div class="titulo">
            <div>
                <h1>Pedidos</h1>
                <p>Lo que la gente compró en la Tienda. Revisá el pago en tu banco antes de confirmarlo.</p>
            </div>
        </div>
        <nav class="filtros" aria-label="Estado de los pedidos">
            <?php foreach ($estados as $clave => $nombre): ?>
                <a href="pedidos.php?estado=<?= $clave ?>"<?= $clave === $estado ? ' aria-current="page"' : '' ?>><?= $nombre ?> <span><?= (int) ($cantidades[$clave] ?? 0) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php if (!$pedidos): ?><p class="vacio">No hay pedidos en esta lista.</p><?php endif; ?>
        <?php foreach ($pedidos as $p): ?>
            <?php
            $lineas = $p['productos'] ?? [];
            $textos = ['pendiente' => 'Volver a esperar el pago', 'pagado' => 'Confirmar pago', 'enviado' => 'Ya salió', 'entregado' => 'Entregado', 'cancelado' => 'Cancelar el pedido'];
            $revisar = $p['estado'] === 'pendiente' && $p['pago_archivo'];
            ?>
            <article class="panel mensaje<?= $revisar ? ' revisar' : '' ?>" id="pedido-<?= (int) $p['id'] ?>">
                <header>
                    <div>
                        <h2><?= e($p['nombre']) ?></h2>
                        <p>Pedido N.º <?= (int) $p['id'] ?> · <time datetime="<?= e($p['fecha']) ?>" title="<?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?>"><?= hace($p['fecha'], $p['minutos']) ?></time><?php if ($p['cancelado_por']): ?> · <strong><?= $p['cancelado_por'] === 'cliente' ? 'Lo canceló el cliente' : 'Se canceló solo: no pagó a tiempo' ?></strong><?php endif; ?></p>
                    </div>
                    <p class="total"><strong><?= ($importe = Pedidos::total($lineas)) ? guaranies($importe) : 'A presupuestar' ?></strong></p>
                </header>
                <ul class="pedido-productos">
                    <?php foreach ($lineas as $producto): ?>
                        <li><strong><?= (int) $producto['cantidad'] ?> ×</strong> <span><?= e($producto['nombre']) ?></span> <span><?= $producto['precio'] === null ? 'A presupuestar' : guaranies($producto['cantidad'] * $producto['precio']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <p class="pedido-pago"><i class="fas fa-map-marker-alt"></i> <?php if ($p['latitud'] !== null): ?><a class="enlace" href="https://www.google.com/maps?q=<?= e($p['latitud'] . ',' . $p['longitud']) ?>" target="_blank" rel="noopener">Ver adónde entregar</a><?php else: ?>No marcó el lugar: comunicate para coordinar la entrega.<?php endif; ?></p>
                <?php if ($p['estado'] === 'pendiente'): ?>
                <p class="pedido-pago"><?php if ($revisar): ?><i class="fas fa-receipt"></i> <strong>Subió el comprobante</strong> el <?= date('d/m \a \l\a\s H:i', strtotime($p['pago_fecha'])) ?>. Fijate en tu banco si la plata entró.<?php else: ?><i class="fas fa-clock"></i> <?= $p['pago_rechazado'] ? 'Le pediste otro comprobante' : 'Todavía no pagó' ?><?= $p['vence'] ? '. Se cancela solo el ' . date('d/m \a \l\a\s H:i', strtotime($p['vence'])) : '' ?>.<?php endif; ?></p>
                <?php endif; ?>
                <footer>
                    <?php if ($revisar): ?><a class="boton" href="pago.php?pedido=<?= (int) $p['id'] ?>" target="_blank"><i class="fas fa-receipt"></i> Ver comprobante</a><?php endif; ?>
                    <a class="<?= $revisar ? 'boton-suave' : 'boton' ?>" href="https://wa.me/<?= e(telefono_whatsapp($p['telefono'])) ?>?text=<?= rawurlencode("Hola {$p['nombre']}, te escribo por tu pedido N.º {$p['id']}. ") ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Escribir al <?= e($p['telefono']) ?></a>
                    <form method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <?php foreach ($pasos as $clave): ?>
                            <button name="nuevo_estado" value="<?= $clave ?>" class="boton-suave"><i class="fas <?= $iconos[$clave] ?>"></i> <?= $textos[$clave] ?></button>
                        <?php endforeach; ?>
                        <details class="mas">
                            <summary class="boton-suave">Más <i class="fas fa-chevron-down"></i></summary>
                            <div>
                                <?php if ($revisar): ?><button name="accion" value="otro-pago">Pedir otro comprobante</button><?php endif; ?>
                                <?php if ($p['pago_archivo'] && !$revisar): ?><a href="pago.php?pedido=<?= (int) $p['id'] ?>" target="_blank">Ver comprobante</a><?php endif; ?>
                                <?php foreach (array_diff(array_keys($textos), $pasos, [$estado]) as $clave): ?>
                                <button name="nuevo_estado" value="<?= $clave ?>"><?= $textos[$clave] ?></button>
                                <?php endforeach; ?>
                                <button type="button" name="accion" value="eliminar" class="peligro" data-pregunta="<?= e('¿Eliminar el pedido N.º ' . (int) $p['id'] . ' de ' . $p['nombre'] . '?') ?>">Eliminar</button>
                            </div>
                        </details>
                    </form>
                </footer>
            </article>
        <?php endforeach; ?>
