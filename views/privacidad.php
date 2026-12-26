<?php /* Describe lo que hace el sistema. Si cambia qué datos se guardan o con quién se comparten, hay que actualizarla. */ ?>
    <section class="section-texto">
        <article class="container texto-legal">
            <h1>Privacidad y seguridad</h1>
            <p>Acá te contamos qué datos guarda este sitio, para qué los usamos y cómo podés pedir que los borremos. El responsable es <?= e(ajuste('empresa_razon') ?: 'Bretes y Cepos Paraguay') ?> (<?= e(ajuste('empresa_domicilio') ?: ajuste('ubicacion')) ?>).</p>
            <p class="texto-fecha">Última actualización: 23 de diciembre de 2026</p>

            <h2>Qué datos guardamos</h2>
            <p>Podés mirar todo el sitio sin darnos ningún dato. Solo guardamos lo que vos nos das:</p>
            <ul>
                <li><strong>Si hacés un pedido:</strong> tu nombre, tu teléfono y los productos que elegiste. Si iniciaste sesión, queda en tu cuenta y lo ves en Mis pedidos.</li>
                <li><strong>Si nos escribís desde Contacto:</strong> tu nombre, tu mensaje y, si los ponés, tu teléfono y tu correo.</li>
                <li><strong>Si creás una cuenta:</strong> tu nombre, tu correo, tu usuario y tu contraseña cifrada.</li>
                <li><strong>Si entrás con Google:</strong> tu nombre y tu correo. Google no nos da tu contraseña, y no accedemos a tus correos, contactos ni archivos.</li>
                <li><strong>Si te equivocás al iniciar sesión:</strong> la dirección IP de tu conexión, para frenar a quien intente adivinar contraseñas. No la usamos para nada más.</li>
            </ul>
            <p>No pedimos ni guardamos datos de tarjetas. El pago se coordina directamente con nosotros.</p>

            <h2>Para qué los usamos</h2>
            <p>Para responder tus consultas, preparar tu presupuesto o tu pedido y darte acceso a tu cuenta. Por eso te pedimos permiso antes de guardarlos, y podés retirarlo cuando quieras. No vendemos tus datos ni los usamos para mandarte publicidad.</p>

            <h2>Quién más interviene</h2>
            <ul>
                <li><strong>WhatsApp:</strong> cuando nos consultás por un equipamiento o hacés una compra, se abre WhatsApp con el mensaje escrito. Lo que envíes ahí queda sujeto a las reglas de WhatsApp.</li>
                <li><strong>Google:</strong> si elegís entrar con tu cuenta de Google. También nos da el mapa de Contacto y las letras del sitio.</li>
                <li><strong>Cloudflare:</strong> entrega los íconos del sitio.</li>
                <li><strong>El servicio donde está alojado el sitio,</strong> que guarda la base de datos.</li>
            </ul>
            <p>Al cargar el mapa, las letras y los íconos, Google y Cloudflare reciben la dirección IP de tu conexión, como pasa en casi todos los sitios.</p>

            <h2>Qué queda en tu navegador</h2>
            <p>Una cookie que mantiene tu sesión abierta y los productos de tu carrito. No usamos cookies de publicidad ni de seguimiento propias. El mapa de Google puede usar las suyas.</p>

            <h2>Cómo cuidamos tus datos</h2>
            <ul>
                <li>Las contraseñas se guardan cifradas: ni nosotros podemos leerlas.</li>
                <li>Solo las personas autorizadas por la empresa ven los pedidos y las consultas.</li>
                <li>Después de varios intentos fallidos, el inicio de sesión se bloquea por un rato.</li>
            </ul>

            <h2>Tus derechos</h2>
            <p>Podés pedirnos ver los datos que tenemos de vos, corregirlos o borrarlos. Los guardamos mientras hagan falta para atenderte o hasta que nos pidas que los borremos.</p>
            <p>Escribinos por <a href="<?= e(enlace_whatsapp('Hola, quiero hacer un pedido sobre mis datos personales.')) ?>" target="_blank">WhatsApp</a> o llamanos al <a href="tel:+<?= whatsapp() ?>"><?= e(ajuste('telefono')) ?></a>. Podemos pedirte algún dato para confirmar que sos vos.</p>

            <h2>Si algo cambia</h2>
            <p>Si modificamos esta política, publicamos la versión nueva en esta misma página, con su fecha.</p>
        </article>
    </section>
