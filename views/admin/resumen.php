<?php
$dias  = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
$meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$mes   = $meses[date('n') - 1];
$nombre = explode(' ', trim($_SESSION['usuario_nombre'] ?? ''))[0];
$nombre = mb_strtoupper(mb_substr($nombre, 0, 1)) . mb_substr($nombre, 1);
?>
        <div class="titulo">
            <div>
                <h1>Hola, <?= e($nombre) ?></h1>
                <p>Hoy es <?= $dias[date('w')] ?> <?= date('j') ?> de <?= $mes ?>.</p>
            </div>
            <a href="producto.php" class="boton-suave"><i class="fas fa-plus"></i> Equipamiento</a>
            <a href="producto.php?tienda=1" class="boton"><i class="fas fa-plus"></i> Producto a la Tienda</a>
        </div>

        <div class="cifras">
            <a class="cifra ventas" href="pedidos.php?estado=entregado">
                <span>Vendido en <?= $mes ?></span>
                <strong><?= guaranies((int) $vendido['monto']) ?></strong>
                <small><?= $vendido['cantidad'] == 1 ? '1 venta' : (int) $vendido['cantidad'] . ' ventas' ?><?= $anterior ? ' · ' . ucfirst($meses[(date('n') + 10) % 12]) . ': ' . guaranies($anterior) : '' ?></small>
            </a>
            <?php foreach ($esperan as [$icono, $que, $cantidad, $desde, $url]): ?>
            <a class="cifra<?= $cantidad ? ' espera' : '' ?>" href="<?= e($url) ?>">
                <i class="fas <?= $icono ?>"></i>
                <strong><?= $cantidad ?></strong>
                <span><?= $que ?></span>
                <small><?= e($desde) ?></small>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="resumen">
            <div>
                <?php if ($tareas): ?>
                <section>
                    <h2>Para completar</h2>
                    <ul class="lista tareas">
                        <?php foreach ($tareas as [$icono, $que, $detalle, $url, $accion, $urgente, $avance]): ?>
                        <li>
                            <a href="<?= e($url) ?>">
                                <span class="icono<?= $urgente ? ' urgente' : '' ?>"><i class="fas <?= $icono ?>"></i></span>
                                <span class="lista-nombre">
                                    <strong><?= e($que) ?></strong>
                                    <?php if ($avance): ?><span class="avance" aria-hidden="true"><span style="width: <?= round($avance[0] / $avance[1] * 100) ?>%"></span></span><?php endif; ?>
                                    <small><?= e($detalle) ?></small>
                                </span>
                                <span class="accion"><?= e($accion) ?> <i class="fas fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
                <?php else: ?>
                <p class="vacio"><i class="fas fa-check-circle"></i> Tu sitio está completo.</p>
                <?php endif; ?>

                <section>
                    <h2>Últimos pedidos <?php if ($ultimos): ?><a href="pedidos.php" class="enlace">Ver todos</a><?php endif; ?></h2>
                    <?php if (!$ultimos): ?>
                        <p class="vacio">Todavía no hay pedidos. Cuando alguien compre en la Tienda, aparece acá.</p>
                    <?php else: ?>
                    <ul class="lista">
                        <?php foreach ($ultimos as $p): ?>
                        <?php $lineas = $p['productos'] ?? []; $primero = $lineas[0] ?? null; ?>
                        <li>
                            <a href="pedidos.php?estado=<?= e($p['estado']) ?>#pedido-<?= (int) $p['id'] ?>">
                                <span class="inicial" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nombre'], 0, 1))) ?></span>
                                <span class="lista-nombre">
                                    <strong><?= e($p['nombre']) ?></strong>
                                    <small><?php if ($primero): ?><?= (int) $primero['cantidad'] ?> × <?= e($primero['nombre']) ?><?= count($lineas) > 1 ? ' y ' . (count($lineas) - 1) . ' más' : '' ?><?php endif; ?></small>
                                </span>
                                <span class="pedido-dato"><?php if ($total = Pedidos::total($lineas)): ?><strong><?= guaranies($total) ?></strong><?php endif; ?> <small><?= hace($p['fecha'], $p['minutos']) ?></small></span>
                                <span class="estado <?= e($p['estado']) ?>"><?= $p['estado'] === 'pendiente' && $p['pago_archivo'] ? 'Revisar pago' : Pedidos::ESTADOS[$p['estado']] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </section>
            </div>

            <aside>
                <section>
                    <h2>Tu sitio</h2>
                    <div class="contenido">
                        <?php foreach ($cantidades as $url => [$icono, $que, $cantidad]): ?>
                        <a href="<?= $url ?>"><i class="fas <?= $icono ?>"></i> <strong><?= $cantidad ?></strong> <span><?= $que ?></span></a>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php if ($interes): $mayor = max($interes); ?>
                <section>
                    <h2>Lo que más piden presupuestar</h2>
                    <ul class="panel pedidos-de">
                        <?php foreach ($interes as $producto => $veces): ?>
                        <li><span><?= e($producto) ?></span> <strong><?= (int) $veces ?></strong> <span class="avance" aria-hidden="true"><span style="width: <?= round($veces / $mayor * 100) ?>%"></span></span></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
                <?php endif; ?>
            </aside>
        </div>
