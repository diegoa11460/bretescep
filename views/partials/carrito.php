<?php
// Lo que había elegido antes de que venciera la sesión
$recuperar = Auth::autenticado() ? ($_SESSION['carrito'] ?? null) : null;
if ($recuperar) {
    unset($_SESSION['carrito']);
}
// Pedido confirmado: se vacía en la próxima página que se abra, sea cual sea
$vaciar = !empty($_SESSION['vaciar_carrito']);
unset($_SESSION['vaciar_carrito']);
// Pasó por "Finalizar compra" y todavía no confirmó: si vacía el carrito, esa compra también se descarta
$pendiente = Auth::autenticado() && !empty($_SESSION['compra']);
?>
<!-- PANEL CARRITO: solo lo que se vende en la Tienda -->
<div class="carrito-overlay" id="carrito-overlay"></div>
<div class="carrito-panel" id="carrito-panel" role="dialog" aria-label="Mi pedido" data-precios="<?= e(json_encode(Catalogo::precios() ?: null, JSON_FORCE_OBJECT)) ?>" data-stock="<?= e(json_encode(Catalogo::stock(), JSON_FORCE_OBJECT)) ?>"<?= $recuperar ? ' data-recuperar="' . e(json_encode($recuperar)) . '"' : '' ?><?= $vaciar ? ' data-vaciar-carrito' : '' ?><?= $pendiente ? ' data-pendiente' : '' ?>>
    <div class="carrito-panel-header">
        <h2>Mi pedido <span id="carrito-total-num"></span></h2>
        <button class="carrito-cerrar" id="carrito-cerrar" type="button" aria-label="Cerrar"><i class="fas fa-times"></i></button>
    </div>
    <p class="carrito-aviso" id="carrito-aviso" role="status" hidden></p>
    <div class="carrito-items" id="carrito-items">
        <div class="carrito-vacio" id="carrito-vacio">
            <i class="fas fa-shopping-cart"></i>
            <p>Tu carrito está vacío</p>
            <span>Agregá productos de la tienda</span>
            <a href="tienda.php" class="btn btn-main">Ver tienda</a>
        </div>
    </div>
    <div class="carrito-footer" id="carrito-footer" style="display:none">
        <p class="carrito-total" id="carrito-total"><span>Total</span> <strong></strong></p>
        <ul class="carrito-condiciones">
            <?php foreach (['compra_impuestos' => 'Impuestos', 'compra_pago' => 'Pago', 'compra_entrega' => 'Entrega'] as $clave => $titulo): ?>
            <?php if (ajuste($clave) !== ''): ?><li><strong><?= $titulo ?>:</strong> <?= e(ajuste($clave)) ?></li><?php endif; ?>
            <?php endforeach; ?>
            <li><a href="condiciones.php" target="_blank">Condiciones de compra y devoluciones</a></li>
        </ul>
        <?php if (!Auth::autenticado()): ?>
        <div class="carrito-entrar">
            <p>Para comprar necesitás una cuenta. Lo que elegiste queda guardado.</p>
            <a href="login.php?volver=tienda" class="btn btn-main btn-full"><i class="fas fa-user"></i> Iniciá sesión para comprar</a>
            <p>¿No tenés cuenta? <a href="login.php?modo=registro&amp;volver=tienda">Creá una</a></p>
        </div>
        <?php else: ?>
        <form action="comprar.php" method="POST">
            <input type="hidden" name="productos" id="carrito-productos">
            <button type="submit" class="btn btn-main btn-full">Finalizar compra <i class="fas fa-arrow-right"></i></button>
        </form>
        <?php endif; ?>
        <button type="button" class="carrito-limpiar" id="carrito-limpiar">Vaciar pedido</button>
    </div>
</div>
