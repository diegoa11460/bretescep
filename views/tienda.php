    <!-- ===================== TIENDA ===================== -->
    <section class="section-servicios">
        <div class="container">
            <div class="section-header" data-animate="fade-up">
                <span class="section-label">Tienda</span>
                <h1>Comprá en línea</h1>
                <p>Productos listos para vender. Armá tu pedido y coordinamos el pago y la entrega por WhatsApp.</p>
            </div>
            <?php if ($aviso): ?><p class="tienda-aviso" role="alert"><?= e($aviso) ?></p><?php endif; ?>
            <?php if ($categorias): ?>
                <?php vista('partials/catalogo', ['categorias' => $categorias, 'consultar' => false]); ?>
            <?php else: ?>
                <div class="tienda-vacia">
                    <p>Todavía no hay productos en la tienda.<br>Mientras tanto, mirá lo que hacemos.</p>
                    <a href="equipamientos.php" class="btn btn-main">Ver equipamientos</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
