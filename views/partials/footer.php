    <!-- ===================== FOOTER ===================== -->
    <footer>
        <div class="container footer-grid">
            <div class="footer-brand">
                
                <p>La solución del sector ganadero paraguayo. Calidad, durabilidad y servicio profesional.</p>
                <div class="footer-bandera">
                    <img src="assets/img/marca/paraguay.png" alt="Bandera de Paraguay" class="bandera-img">
                    <span>Hecho con orgullo en Paraguay</span>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navegación</h4>
                <ul>
                    <li><a href="<?= $inicio ?? '' ?>#inicio">Inicio</a></li>
                    <li><a href="<?= $inicio ?? '' ?>#nosotros">Nosotros</a></li>
                    <li><a href="<?= $inicio ?? '' ?>#servicios">Equipamientos</a></li>
                    <li><a href="<?= $inicio ?? '' ?>#galeria">Galería</a></li>
                    <li><a href="<?= $inicio ?? '' ?>#contacto">Contacto</a></li>
                </ul>
            </div>
            <div class="footer-contacto">
                <h4>Contacto</h4>
                <p><i class="fas fa-phone"></i> <a href="tel:+<?= whatsapp() ?>"><?= e(ajuste('telefono')) ?></a></p>
                <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/<?= whatsapp() ?>" target="_blank">WhatsApp</a></p>
                <p><i class="fas fa-map-marker-alt"></i> Paraguay</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <img src="assets/img/marca/paraguay.png" alt="Paraguay" class="footer-flag-small">
                <p>&copy; <?php echo date("Y"); ?> <strong>BRETES Y CEPOS PARAGUAY</strong> — Todos los derechos reservados. Potenciando el campo paraguayo.</p>
            </div>
        </div>
    </footer>
