<?php /** Productos, entrega y total de un pedido. Recibe $p. */ $productos = $p['productos'] ?? []; ?>
<ul class="detalle-pedido">
    <?php foreach ($productos as $x): ?>
    <li><strong><?= (int) $x['cantidad'] ?></strong> <span><?= e($x['nombre']) ?></span> <span><?= $x['precio'] === null ? 'A presupuestar' : guaranies($x['cantidad'] * $x['precio']) ?></span></li>
    <?php endforeach; ?>
    <li><i class="fas fa-truck"></i> <span>Te lo llevamos nosotros<small><?= nl2br(e(ajuste('compra_entrega'))) ?><?php if ($p['latitud'] !== null): ?> <a href="https://www.google.com/maps?q=<?= e($p['latitud'] . ',' . $p['longitud']) ?>" target="_blank" rel="noopener">Ver el lugar que marcaste</a><?php endif; ?></small></span></li>
</ul>
<?php if ($importe = Pedidos::total($productos)): ?>
<p class="mi-total"><?= Pedidos::aPresupuestar($productos) ? 'Subtotal, sin lo que va a presupuesto' : 'Total' ?>: <strong><?= guaranies($importe) ?></strong></p>
<?php endif; ?>
