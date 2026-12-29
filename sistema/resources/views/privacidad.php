<?php /* Describe lo que hace el sistema. Si cambia qué datos se guardan o con quién se comparten, hay que actualizarla. */ ?>
    <section class="section-texto">
        <article class="container texto-legal">
            <h1>Privacidad y seguridad</h1>
            <p>Acá te contamos qué datos guarda este sitio, para qué los usamos y cómo podés pedir que los borremos. El responsable es <?= e(ajuste('empresa_razon') ?: 'Bretes y Cepos Paraguay') ?> (<?= e(ajuste('empresa_domicilio') ?: ajuste('ubicacion')) ?>).</p>
            <p class="texto-fecha">Última actualización: 28 de diciembre de 2026</p>

            <h2>Qué datos guardamos</h2>
            <p>Podés mirar todo el sitio sin darnos ningún dato. Solo guardamos lo que vos nos das:</p>
            <ul>
                <li><strong>Si comprás en la Tienda:</strong> tu nombre, tu teléfono, los productos que elegiste y el comprobante de tu pago. También el lugar de la entrega, solo si lo marcás en el mapa: lo usamos para llevarte la compra.</li>
                <li><strong>Si pedís un presupuesto:</strong> tu nombre, tu teléfono y el equipamiento que te interesa. También tu ciudad y si querés instalación, si lo completás.</li>
                <li><strong>Si nos escribís desde Contacto:</strong> tu nombre, tu mensaje y, si los ponés, tu teléfono y tu correo.</li>
                <li><strong>Si creás una cuenta:</strong> tu nombre, tu correo, tu usuario y tu contraseña cifrada. También tu teléfono y tu ciudad, si los completás en Mi cuenta. El teléfono de tu primera compra queda guardado ahí, y podés borrarlo.</li>
                <li><strong>Si entrás con Google:</strong> tu nombre, tu correo y el número que identifica tu cuenta de Google. Google no nos da tu contraseña, y no accedemos a tus correos, contactos ni archivos.</li>
                <li><strong>Si enviás un formulario, creás una cuenta o te equivocás al iniciar sesión:</strong> la dirección IP de tu conexión, para frenar los envíos en masa y a quien intente adivinar contraseñas. No la usamos para nada más.</li>
            </ul>
            <p>No pedimos ni guardamos datos de tarjetas. El pago es por transferencia o giro, desde tu banco o tu billetera. Tu ubicación la leemos solo si tocás "Usar mi ubicación".</p>

            <h2>Para qué los usamos</h2>
            <p>Para responder tus consultas, preparar tu presupuesto o tu pedido y darte acceso a tu cuenta. Por eso te pedimos permiso antes de guardarlos, y podés retirarlo cuando quieras. No vendemos tus datos ni los usamos para mandarte publicidad.</p>

            <h2>Quién más interviene</h2>
            <ul>
                <li><strong>WhatsApp:</strong> cuando nos consultás por un equipamiento o por un pedido, se abre WhatsApp con el mensaje escrito. Lo que envíes ahí queda sujeto a las reglas de WhatsApp.</li>
                <li><strong>Google:</strong> si elegís entrar con tu cuenta de Google. También nos da las letras del sitio y, si lo aceptás, el mapa de Contacto, y por Gmail te mandamos el código si olvidás tu contraseña.</li>
                <li><strong>Cloudflare:</strong> entrega los íconos del sitio.</li>
                <li><strong>OpenStreetMap:</strong> nos da el mapa para marcar el lugar de la entrega, solo si lo abrís. Recibe la dirección IP de tu conexión.</li>
                <li><strong>El servicio donde está alojado el sitio,</strong> que guarda la base de datos.</li>
            </ul>
            <p>Al cargar las letras, los íconos y el mapa, si lo aceptás, Google y Cloudflare reciben la dirección IP de tu conexión, como pasa en casi todos los sitios.</p>

            <h2>Qué queda en tu navegador</h2>
            <ul id="cookies-detalle">
                <li><strong>Lo necesario:</strong> una cookie que mantiene tu sesión abierta, otra que recuerda durante seis meses lo que elegiste sobre las cookies, y los productos de tu carrito. Sin eso no podrías entrar ni comprar, por eso está siempre activo.</li>
                <li><strong>El mapa de Google, solo si lo aceptás:</strong> está en Contacto y Google puede guardar sus propias cookies. Si no lo aceptás, el mapa no se carga y lo demás funciona igual.</li>
            </ul>
            <p>No usamos cookies de publicidad ni para seguirte. Podés <button type="button" class="cookies-abrir" data-cookies-abrir>cambiar lo que elegiste</button> cuando quieras.</p>

            <h2>Cómo cuidamos tus datos</h2>
            <ul>
                <li>Las contraseñas se guardan cifradas: ni nosotros podemos leerlas.</li>
                <li>Solo las personas autorizadas por la empresa ven los pedidos, los comprobantes de pago, los presupuestos y las consultas.</li>
                <li>Después de varios intentos fallidos, el inicio de sesión se bloquea por un rato.</li>
                <li>Si cambiás tu contraseña, tu cuenta se cierra en los otros aparatos.</li>
                <li>Queda anotado quién de la empresa cambia un pedido o una cuenta. Ese registro puede tener tu nombre de usuario y se borra solo a los <?= Historial::MESES ?> meses.</li>
                <li>Si la olvidás, el código que te mandamos vence a los <?= Recuperar::MINUTOS ?> minutos y sirve una sola vez.</li>
            </ul>

            <h2>Tus derechos</h2>
            <p>Si tenés cuenta, en <a href="mi-cuenta">Mi cuenta</a> podés ver y corregir tus datos, o borrar la cuenta. Tus pedidos, presupuestos y consultas quedan en la empresa, sin la cuenta, hasta que nos pidas borrarlos.</p>
            <p>También podés pedirnos ver los datos que tenemos de vos, corregirlos o borrarlos. Los guardamos mientras hagan falta para atenderte o hasta que nos pidas que los borremos.</p>
            <p>Escribinos por <a href="<?= e(enlace_whatsapp('Hola, quiero hacer un pedido sobre mis datos personales.')) ?>" target="_blank">WhatsApp</a> o llamanos al <a href="tel:+<?= whatsapp() ?>"><?= e(ajuste('telefono')) ?></a>. Podemos pedirte algún dato para confirmar que sos vos.</p>

            <h2>Si algo cambia</h2>
            <p>Si modificamos esta política, publicamos la versión nueva en esta misma página, con su fecha.</p>
        </article>
    </section>
