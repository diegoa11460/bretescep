        <div class="titulo"><h1>Pedidos</h1></div>
        <nav class="filtros" aria-label="Estado de los pedidos">
            <?php foreach ($estados as $clave => $nombre): ?>
                <a href="pedidos.php?estado=<?= $clave ?>"<?= $clave === $estado ? ' class="activa" aria-current="page"' : '' ?>><?= $nombre ?> (<?= (int) ($cantidades[$clave] ?? 0) ?>)</a>
            <?php endforeach; ?>
        </nav>
        <?php if (!$pedidos): ?><p class="vacio">No hay pedidos en esta lista.</p><?php endif; ?>
        <?php foreach ($pedidos as $p): ?>
            <article class="consulta">
                <header>
                    <strong><?= e($p['nombre']) ?></strong>
                    <span>Pedido N.º <?= (int) $p['id'] ?></span>
                    <time><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></time>
                </header>
                <ul class="pedido-productos">
                    <?php foreach ($p['productos'] ?? [] as $producto): ?>
                        <li><strong><?= (int) $producto['cantidad'] ?></strong> <span><?= e($producto['nombre']) ?></span> <span><?= $producto['precio'] === null ? 'A presupuestar' : guaranies($producto['cantidad'] * $producto['precio']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($total = Pedidos::total($p['productos'] ?? [])): ?>
                    <p class="total"><strong><?= Pedidos::aPresupuestar($p['productos']) ? 'Subtotal' : 'Total' ?>: <?= guaranies($total) ?></strong><?= Pedidos::aPresupuestar($p['productos']) ? ' (falta presupuestar el resto)' : '' ?></p>
                <?php endif; ?>
                <footer>
                    <a class="boton" href="https://wa.me/<?= e(telefono_whatsapp($p['telefono'])) ?>?text=<?= rawurlencode("Hola {$p['nombre']}, te escribo por tu pedido N.º {$p['id']}. ") ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> <?= e($p['telefono']) ?></a>
                    <form method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <?php foreach (['pendiente' => 'Volver a pendiente', 'presupuestado' => 'Presupuestado', 'vendido' => 'Vendido', 'rechazado' => 'Rechazado'] as $clave => $texto): ?>
                            <?php if ($clave !== $estado): ?><button name="nuevo_estado" value="<?= $clave ?>" class="boton-suave"><?= $texto ?></button><?php endif; ?>
                        <?php endforeach; ?>
                        <button name="accion" value="eliminar" class="boton-peligro" data-pregunta="<?= e('¿Eliminar el pedido N.º ' . (int) $p['id'] . ' de ' . $p['nombre'] . '? No se puede deshacer.') ?>" onclick="return confirm(this.dataset.pregunta)">Eliminar</button>
                    </form>
                </footer>
            </article>
        <?php endforeach; ?>
