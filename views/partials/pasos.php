<?php
/** En qué anda un pedido de la Tienda. Recibe $p. */
if ($p['estado'] === 'cancelado') {
    return;
}
$pasos  = ['pendiente' => 'Pago', 'pagado' => 'Preparación', 'enviado' => 'En camino', 'entregado' => 'Entregado'];
$actual = array_search($p['estado'], array_keys($pasos), true);
?>
<ol class="pasos">
    <?php foreach (array_values($pasos) as $i => $paso): ?>
    <li<?= $i < $actual || $p['estado'] === 'entregado' ? ' class="hecho"' : ($i === $actual ? ' class="actual" aria-current="step"' : '') ?>><?= $paso ?></li>
    <?php endforeach; ?>
</ol>
