    <section class="section-texto">
        <article class="container texto-legal comprobante">
            <?php if (!$pedido): ?>
            <h1>Comprobante de pedido</h1>
            <p>No encontramos ese pedido. Si ya enviaste uno, pedinos el comprobante por <a href="<?= e(enlace_whatsapp('Hola, quiero el comprobante de mi pedido.')) ?>" target="_blank" rel="noopener">WhatsApp</a>.</p>
            <?php else: ?>
            <?php $total = Pedidos::total($pedido['productos']); $presupuesto = Pedidos::aPresupuestar($pedido['productos']); ?>
            <h1>Pedido N.º <?= (int) $pedido['id'] ?></h1>
            <p><?= $pedido['estado'] === 'cancelado' ? '<strong>Este pedido está cancelado.</strong>' : 'Recibimos tu pedido. Guardá este comprobante: no es una factura.' ?></p>
            <ul>
                <li><strong>Fecha:</strong> <?= e(date('d/m/Y H:i', strtotime($pedido['fecha']))) ?></li>
                <li><strong>Nombre:</strong> <?= e($pedido['nombre']) ?></li>
                <li><strong>Teléfono:</strong> <?= e($pedido['telefono']) ?></li>
                <li><strong>Entrega:</strong> a cargo de Bretes y Cepos Paraguay</li>
                <li><strong>Estado:</strong> <?= Pedidos::paraCliente($pedido)[0] ?></li>
                <li><strong>Vendedor:</strong> <?= e(ajuste('empresa_razon') ?: 'Bretes y Cepos Paraguay') ?>, <?= e(ajuste('telefono')) ?></li>
            </ul>
            <table>
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Importe</th></tr></thead>
                <tbody>
                    <?php foreach ($pedido['productos'] as $p): ?>
                    <tr>
                        <td><?= e($p['nombre']) ?></td>
                        <td><?= (int) $p['cantidad'] ?></td>
                        <td><?= $p['precio'] === null ? 'A presupuestar' : guaranies($p['cantidad'] * $p['precio']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <?php if ($total): ?>
                <tfoot><tr><th colspan="2"><?= $presupuesto ? 'Subtotal, sin lo que va a presupuesto' : 'Total' ?></th><td><?= guaranies($total) ?></td></tr></tfoot>
                <?php endif; ?>
            </table>
            <ul>
                <?php foreach (['compra_pago' => 'Pago', 'compra_impuestos' => 'Impuestos', 'compra_entrega' => 'Entrega', 'compra_garantia' => 'Garantía'] as $clave => $titulo): ?>
                <?php if (ajuste($clave) !== ''): ?><li><strong><?= $titulo ?>:</strong> <?= nl2br(e(ajuste($clave))) ?></li><?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <p class="no-imprimir"><button type="button" class="btn btn-main" data-imprimir><i class="fas fa-print"></i> Imprimir o guardar en PDF</button></p>
            <p class="no-imprimir"><a href="condiciones.php">Condiciones de compra</a></p>
            <?php endif; ?>
        </article>
    </section>
