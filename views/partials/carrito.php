<!-- PANEL CARRITO: solo lo que se vende en la Tienda -->
<div class="carrito-overlay" id="carrito-overlay"></div>
<div class="carrito-panel" id="carrito-panel" role="dialog" aria-label="Mi pedido" data-precios="<?= e(json_encode(Catalogo::precios() ?: null, JSON_FORCE_OBJECT)) ?>" data-stock="<?= e(json_encode(Catalogo::stock(), JSON_FORCE_OBJECT)) ?>">
    <div class="carrito-panel-header">
        <h3>Mi pedido <span id="carrito-total-num"></span></h3>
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
        <form action="pedido.php" method="POST" target="_blank" class="carrito-form">
            <input type="hidden" name="productos" id="carrito-productos">
            <h4>Tus datos</h4>
            <label>Nombre
                <span class="carrito-campo"><i class="fas fa-user"></i>
                <input type="text" name="nombre" maxlength="100" autocomplete="name" required placeholder="Juan Pérez" value="<?= e($_SESSION['usuario_nombre'] ?? '') ?>"></span>
            </label>
            <label>Teléfono
                <span class="carrito-campo"><i class="fas fa-phone"></i>
                <input type="tel" name="telefono" maxlength="50" autocomplete="tel" required placeholder="0981 123 456" pattern="(\D*\d){6,}\D*" title="Escribí tu número completo"></span>
            </label>
            <?= casilla_datos('atender mi pedido') ?>
            <button type="submit" class="btn btn-main btn-full">
                <i class="fab fa-whatsapp"></i> Comprar por WhatsApp
            </button>
            <p>Se abre WhatsApp con tu pedido ya escrito.</p>
            <p id="carrito-comprobante" hidden><a href="comprobante.php" target="_blank">Ver el comprobante de tu pedido</a></p>
        </form>
        <button type="button" class="carrito-limpiar" id="carrito-limpiar">Vaciar pedido</button>
    </div>
</div>
