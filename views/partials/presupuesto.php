<!-- Formulario corto antes de WhatsApp. Sin JavaScript, los botones abren WhatsApp directo -->
<dialog class="presupuesto" id="presupuesto" aria-labelledby="presupuesto-titulo">
    <div class="carrito-panel-header">
        <h2 id="presupuesto-titulo">Pedir presupuesto</h2>
        <button class="carrito-cerrar" type="button" aria-label="Cerrar"><i class="fas fa-times"></i></button>
    </div>
    <form action="presupuesto.php" method="POST" target="_blank" class="presupuesto-form">
        <input type="hidden" name="producto">
        <p class="presupuesto-sobre"><strong></strong> <span>Contanos un poco y te pasamos el precio por WhatsApp.</span></p>
        <label>Nombre *
            <span class="carrito-campo"><i class="fas fa-user"></i>
            <input type="text" name="nombre" maxlength="100" autocomplete="name" required placeholder="Juan Pérez" value="<?= e($_SESSION['usuario_nombre'] ?? '') ?>"></span>
        </label>
        <label>Teléfono *
            <span class="carrito-campo"><i class="fas fa-phone"></i>
            <input type="tel" name="telefono" maxlength="50" autocomplete="tel" required placeholder="0981 123 456" pattern="(\D*\d){6,}\D*" title="Escribí tu número completo" value="<?= e($_SESSION['usuario_telefono'] ?? '') ?>"></span>
        </label>
        <label class="presupuesto-ancho">Ciudad
            <span class="carrito-campo"><i class="fas fa-map-marker-alt"></i>
            <input type="text" name="ciudad" maxlength="100" autocomplete="address-level2" placeholder="Itauguá" value="<?= e($_SESSION['usuario_ciudad'] ?? '') ?>"></span>
        </label>
        <fieldset>
            <legend>¿Con instalación?</legend>
            <label><input type="radio" name="instalacion" value="si"> Sí</label>
            <label><input type="radio" name="instalacion" value="no"> No</label>
            <label><input type="radio" name="instalacion" value="" checked> No sé todavía</label>
        </fieldset>
        <?= casilla_datos('responder mi presupuesto') ?>
        <button type="submit" class="btn btn-main btn-full"><i class="fab fa-whatsapp"></i> Pedir por WhatsApp</button>
        <p>Se abre WhatsApp con estos datos ya escritos.</p>
        <p><a class="presupuesto-directo" target="_blank" rel="noopener">Prefiero escribir directo</a></p>
    </form>
    <div class="presupuesto-listo" role="status" hidden>
        <i class="fas fa-check-circle"></i>
        <h3>¡Listo! Seguí en WhatsApp</h3>
        <p>El mensaje ya está escrito: solo te falta enviarlo. También nos queda tu teléfono para responderte.</p>
        <button type="button" class="btn btn-main">Seguir mirando</button>
    </div>
</dialog>
