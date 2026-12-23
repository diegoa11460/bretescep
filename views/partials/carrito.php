<!-- PANEL CARRITO -->
<div class="carrito-overlay" id="carrito-overlay"></div>
<div class="carrito-panel" id="carrito-panel" data-whatsapp="<?= whatsapp() ?>">
    <div class="carrito-panel-header">
        <h3><i class="fas fa-shopping-cart"></i> Mi Carrito de Consultas</h3>
        <button class="carrito-cerrar" id="carrito-cerrar"><i class="fas fa-times"></i></button>
    </div>
    <div class="carrito-items" id="carrito-items">
        <div class="carrito-vacio" id="carrito-vacio">
            <i class="fas fa-shopping-cart"></i>
            <p>Tu carrito está vacío</p>
            <span>Agregá productos para hacer tu consulta</span>
        </div>
    </div>
    <div class="carrito-footer" id="carrito-footer" style="display:none">
        <div class="carrito-total">
            <span>Total de productos:</span>
            <strong id="carrito-total-num">0</strong>
        </div>
        <a id="carrito-wa-btn" href="#" target="_blank" class="btn btn-main btn-full">
            <i class="fab fa-whatsapp"></i> Consultar por WhatsApp
        </a>
        <button class="carrito-limpiar" id="carrito-limpiar">
            <i class="fas fa-trash"></i> Vaciar carrito
        </button>
    </div>
</div>
