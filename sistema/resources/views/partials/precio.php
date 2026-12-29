<?php /** Precio de un producto de la Tienda. Con descuento: el original tachado y el nuevo. Recibe $producto. */ ?>
<?php if (!empty($producto['precio_original'])): ?>
<s class="precio-antes"><span class="solo-lector">Antes: </span><?= guaranies($producto['precio_original']) ?></s> <strong><span class="solo-lector">Ahora: </span><?= guaranies($producto['precio']) ?></strong>
<?php else: ?>
<strong><?= guaranies($producto['precio']) ?></strong>
<?php endif; ?>
