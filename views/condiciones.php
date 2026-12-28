<?php
/* Resume lo que piden las leyes 4868/2013 y 1334/98. Los datos de la empresa se cargan en el panel, en "Datos del sitio". */
$empresa = array_filter([
    'Razón social' => ajuste('empresa_razon'),
    'Propietario'  => ajuste('empresa_propietario'),
    'RUC'          => ajuste('empresa_ruc'),
    'Domicilio'    => ajuste('empresa_domicilio'),
    'Ubicación'    => ajuste('empresa_domicilio') ? '' : ajuste('ubicacion'),
    'Correo'       => ajuste('empresa_correo'),
    'Teléfono'     => ajuste('telefono'),
]);
$whatsapp = enlace_whatsapp('Hola, tengo una consulta sobre las condiciones de compra.');
?>
    <section class="section-texto">
        <article class="container texto-legal">
            <h1>Condiciones de compra</h1>
            <p>Acá te contamos cómo se compra, cómo se entrega y qué podés hacer si algo no sale bien.</p>
            <p class="texto-fecha">Última actualización: 27 de diciembre de 2026</p>

            <h2>Quiénes somos</h2>
            <ul>
                <li><strong>Nombre:</strong> Bretes y Cepos Paraguay</li>
                <?php foreach ($empresa as $dato => $valor): ?>
                <li><strong><?= $dato ?>:</strong> <?= e($valor) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Cómo se compra</h2>
            <ul>
                <li><strong>Armás tu pedido</strong> con los productos que querés. Antes de enviarlo podés cambiar las cantidades o sacar productos.</li>
                <li><strong>Iniciás sesión</strong> o creás tu cuenta. Para mirar los precios no hace falta.</li>
                <li><strong>Nosotros te lo llevamos.</strong> Estamos en Quiindy y nos comunicamos con vos para coordinar la entrega.</li>
                <li><strong>Confirmás y pagás</strong> por transferencia o giro. Te mostramos en el momento adónde enviarlo y te reservamos los productos durante <?= Pedidos::DIAS_PARA_PAGAR ?> días. Si no recibimos el pago en ese plazo, el pedido se cancela solo.</li>
                <li><strong>Subís el comprobante</strong> y revisamos el pago. La compra queda cerrada cuando lo confirmamos, y en Mis pedidos ves cuándo sale para tu lugar.</li>
            </ul>
            <p>Lo que está en <a href="tienda.php">Tienda</a> está listo para vender, con precio en guaraníes. Lo que está en <a href="equipamientos.php">Equipamientos</a> muestra lo que podemos hacer: no se compra en el sitio, se conversa por WhatsApp. El resumen de cada pedido queda en <a href="mis-pedidos.php">Mis pedidos</a>.</p>

            <?php foreach (['compra_pago' => 'Pago', 'compra_impuestos' => 'Impuestos', 'compra_entrega' => 'Entrega', 'compra_garantia' => 'Garantía'] as $clave => $titulo): ?>
            <?php if (ajuste($clave) !== ''): ?>
            <h2><?= $titulo ?></h2>
            <p><?= nl2br(e(ajuste($clave))) ?></p>
            <?php endif; ?>
            <?php endforeach; ?>

            <h2>Si te arrepentís</h2>
            <p>Si compraste a distancia, podés devolver el producto sin explicar el motivo. Tenés <strong>siete días</strong> desde que lo recibís, y nunca menos de <strong>cinco días hábiles</strong>. Avisanos por <a href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">WhatsApp</a> dentro de ese plazo.</p>
            <ul>
                <li>El producto tiene que estar sin usar y sin daños.</li>
                <li>Te devolvemos lo que pagaste. El costo de traer el producto de vuelta va por tu cuenta.</li>
                <li>No se aplica a lo que fabricamos a tu medida o según tus indicaciones.</li>
            </ul>

            <h2>Si llega mal, tarde o distinto</h2>
            <p>Si no recibís lo que compraste en el tiempo, la cantidad o la calidad prometidos, reclamanos dentro de los <strong>cinco días hábiles</strong> de recibirlo y te devolvemos el dinero. Este reclamo no limita la garantía ni tus otros derechos.</p>
            <p>Si no podemos cumplir con la entrega, te avisamos y te devolvemos lo que hayas pagado. Solo cambiamos un producto por otro parecido si vos lo aceptás.</p>

            <h2>Para cancelar</h2>
            <p>Mientras no hayas pagado, podés cancelar sin costo en <a href="mis-pedidos.php">Mis pedidos</a>. Si ya pagaste, escribinos por WhatsApp con tu número de pedido.</p>

            <h2>Si no nos ponemos de acuerdo</h2>
            <p>Primero hablemos: escribinos por <a href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">WhatsApp</a>. Si no lo resolvemos, podés reclamar ante la SEDECO, la Secretaría de Defensa del Consumidor y el Usuario.</p>

            <h2>Tus datos</h2>
            <p>En <a href="privacidad.php">Privacidad y seguridad</a> está qué datos guardamos y cómo pedir que los borremos.</p>
        </article>
    </section>
