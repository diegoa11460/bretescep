<?php
[$estado, $detalle] = Pedidos::paraCliente($pedido);
$total  = guaranies(Pedidos::total($pedido['productos']));
$espera = $pedido['estado'] === 'pendiente';
?>
    <section class="section-texto">
        <div class="container mi-cuenta pago"<?= $nuevo ? ' data-vaciar-carrito' : '' ?>>
            <a href="mis-pedidos.php" class="producto-volver"><i class="fas fa-arrow-left"></i> Mis pedidos</a>
            <h1><?= $nuevo ? '¡Listo! Tomamos tu pedido' : 'Pedido N.º ' . (int) $pedido['id'] ?></h1>
            <?php if ($aviso): ?><p class="cuenta-aviso<?= $aviso['tipo'] === 'error' ? ' mal' : '' ?>" role="status"<?= $aviso['tipo'] === 'error' ? '' : ' data-notificar="¡Listo!"' ?>><?= e($aviso['texto']) ?></p><?php endif; ?>
            <?php if ($error): ?><p class="cuenta-aviso mal" role="alert"><?= e($error) ?></p><?php endif; ?>

            <div class="cuenta-bloque">
                <h2><?= $nuevo ? 'Pedido N.º ' . (int) $pedido['id'] . ' · ' : '' ?><?= $estado ?></h2>
                <p><?= e($detalle) ?></p>
                <?php vista('partials/pasos', ['p' => $pedido]); ?>
            </div>

            <?php if ($espera && !$pedido['pago_archivo']): ?>
            <div class="cuenta-bloque">
                <h2><?= $medios ? '1. Pagá el total' : 'Total a pagar' ?></h2>
                <p class="pago-total"><?= $total ?></p>
                <?php if (count($medios) > 1): ?><p>Elegí la forma que te quede mejor.</p><?php endif; ?>
                <?php foreach ($medios as $medio => $datos): ?>
                <h3><?= e($medio) ?></h3>
                <dl>
                    <?php foreach ($datos as $dato => $valor): ?>
                    <div><dt><?= $dato ?></dt><dd><?= e($valor) ?></dd><?php if (in_array($dato, ['N.º de cuenta', 'Alias', 'N.º de línea'], true)): ?><button type="button" data-copiar="<?= e($valor) ?>" aria-label="Copiar <?= e(mb_strtolower($dato)) ?>">Copiar</button><?php endif; ?></div>
                    <?php endforeach; ?>
                    <div><dt>Concepto</dt><dd>Pedido <?= (int) $pedido['id'] ?></dd></div>
                </dl>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($espera && ($medios || $pedido['pago_archivo'])): ?>
            <form method="POST" enctype="multipart/form-data" class="cuenta-bloque pago-subir">
                <?php if ($pedido['pago_archivo']): ?>
                <details>
                    <summary><h2>¿Subiste otro archivo por error?</h2></summary>
                <?php else: ?>
                <h2>2. Subí el comprobante</h2>
                <p>Una foto, una captura o el PDF que te da tu banco o tu billetera. Hasta 5 MB.</p>
                <?php endif; ?>
                <?= csrf_campo() ?>
                <label class="pago-archivo"><i class="fas fa-file-upload"></i> <span>Elegir el comprobante</span>
                    <input type="file" name="comprobante" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                </label>
                <button type="submit" class="btn btn-main"><?= $pedido['pago_archivo'] ? 'Cambiar comprobante' : 'Enviar comprobante' ?></button>
                <?php if ($pedido['pago_archivo']): ?></details><?php endif; ?>
            </form>
            <?php endif; ?>

            <div class="cuenta-bloque">
                <h2>Tu compra</h2>
                <?php vista('partials/detalle-pedido', ['p' => $pedido]); ?>
                <p class="cuenta-nota"><a href="comprobante.php?pedido=<?= (int) $pedido['id'] ?>">Ver o imprimir el resumen</a> · <a href="<?= e(enlace_whatsapp("Hola, consulto por mi pedido N.º {$pedido['id']}.")) ?>" target="_blank" rel="noopener">Hacer una consulta</a></p>
            </div>
        </div>
    </section>
