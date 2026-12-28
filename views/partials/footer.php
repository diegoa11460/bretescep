    </main>

    <!-- ===================== FOOTER ===================== -->
    <footer>
        <div class="container footer-grid">
            <div class="footer-brand">
                
                <p>La solución del sector ganadero paraguayo. Calidad, durabilidad y servicio profesional.</p>
                <div class="footer-bandera">
                    <img src="assets/img/marca/paraguay.png" alt="Bandera de Paraguay" class="bandera-img" loading="lazy">
                    <span>Hecho con orgullo en Paraguay</span>
                </div>
            </div>
            <div class="footer-links">
                <h2>Navegación</h2>
                <ul>
                    <?php foreach (menu() as $archivo => $texto): ?>
                    <li><a href="<?= $archivo ?>"><?= $texto ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer-contacto">
                <h2>Contacto</h2>
                <p><i class="fas fa-phone"></i> <a href="tel:+<?= whatsapp() ?>"><?= e(ajuste('telefono')) ?></a></p>
                <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/<?= whatsapp() ?>" target="_blank">WhatsApp</a></p>
                <p><i class="fas fa-map-marker-alt"></i> Paraguay</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <img src="assets/img/marca/paraguay.png" alt="Paraguay" class="footer-flag-small" loading="lazy">
                <p>&copy; <?php echo date("Y"); ?> <strong>BRETES Y CEPOS PARAGUAY</strong> — Todos los derechos reservados. Potenciando el campo paraguayo. <a href="condiciones.php">Condiciones de compra</a> · <a href="privacidad.php">Privacidad y seguridad</a> · <button type="button" class="cookies-abrir" data-cookies-abrir>Cookies</button></p>
            </div>
        </div>
    </footer>

    <?php vista('partials/carrito'); ?>
