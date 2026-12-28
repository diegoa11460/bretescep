<?php /** Aviso de cookies. Aparece hasta que se elige (cookies.js) y se vuelve a abrir desde el pie o desde Privacidad. */ ?>
    <section class="cookies no-imprimir" id="cookies" role="region" aria-labelledby="cookies-titulo" hidden>
        <h2 id="cookies-titulo" tabindex="-1">Vos elegís las cookies</h2>
        <p>Son datos chicos que la página guarda en tu navegador. Unas hacen falta para que funcione; las otras las decidís vos.</p>
        <div class="cookies-opciones" id="cookies-opciones" hidden>
            <label class="cookies-opcion">
                <input type="checkbox" checked disabled>
                <span><strong>Necesarias <em>Siempre activas</em></strong>Mantienen tu sesión abierta, tu carrito y lo que elijas acá. Sin ellas no podrías entrar ni comprar.</span>
            </label>
            <label class="cookies-opcion">
                <input type="checkbox" id="cookies-mapa">
                <span><strong>Mapa de Google</strong>Muestra dónde estamos, en Contacto. Es de Google, que puede guardar sus propias cookies. Si no lo aceptás, todo lo demás funciona igual.</span>
            </label>
            <p>No usamos cookies de publicidad ni para seguirte. <a href="privacidad.php#cookies-detalle">Más información</a></p>
        </div>
        <div class="cookies-botones">
            <button type="button" class="cookies-si" data-cookies-elegir="todas">Aceptar todas</button>
            <button type="button" class="cookies-no" data-cookies-elegir="necesarias">Solo las necesarias</button>
            <button type="button" class="cookies-guardar" data-cookies-elegir="marcadas" hidden>Guardar lo que elegí</button>
            <button type="button" class="cookies-ver" aria-expanded="false" aria-controls="cookies-opciones">Ver y elegir</button>
        </div>
    </section>

