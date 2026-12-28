    <!-- ===================== CONTACTO ===================== -->
    <section id="contacto" class="section-contacto">
        <div class="container contacto-aviso">
            <?php if (isset($_GET['enviado']) && $_GET['enviado'] == '1'): ?>
                <div class="form-success" role="status">
                    <i class="fas fa-check-circle"></i> ¡Mensaje enviado! Te contactaremos pronto.
                </div>
            <?php elseif (is_string($_GET["error"] ?? null)): ?>
                <div class="form-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= e([
                        "campos" => "Completá tu nombre y el mensaje.",
                        "email"  => "El correo electrónico no es válido.",
                        "acepto" => "Para responderte necesitamos que aceptes que guardemos tus datos.",
                        "sesion" => "El formulario venció. Por favor, envialo de nuevo.",
                        "limite" => "Recibimos muchos mensajes seguidos desde tu conexión. Esperá un rato o escribinos por WhatsApp.",
                    ][$_GET["error"]] ?? "Error al enviar. Por favor, contactanos por WhatsApp.") ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="container contacto-grid">
            <div class="contacto-info" data-animate="fade-right">
                <span class="section-label">Contacto</span>
                <h1>Hablemos de<br>tu proyecto</h1>
                <p>Comunicate con nosotros y te asesoramos sin cargo. Respondemos rápido.</p>

                <div class="contact-items">
                    <div class="contact-item">
                        <div class="ci-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <strong>Teléfono / WhatsApp</strong>
                            <a href="tel:+<?= whatsapp() ?>"><?= e(ajuste('telefono')) ?></a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="ci-icon"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <strong>WhatsApp directo</strong>
                            <a href="https://wa.me/<?= whatsapp() ?>" target="_blank">Enviar mensaje</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Ubicación</strong>
                            <span><?= e(ajuste('ubicacion')) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Mapa embed -->
                <div class="mapa-container">
                   <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3607.5!2d-57.2473354!3d-25.9637583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945bf50d61043b81%3A0x89990b67ba697caa!2sBretes%20Y%20Cepos%20PARAGUAY!5e0!3m2!1ses-419!2spy!4v1700000000002" 
    width="100%" height="220" style="border:0;border-radius:10px;" 
    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
</iframe>
                </div>
            </div>

            <div class="contacto-form" data-animate="fade-left">
                <form action="send_mail.php" method="POST" id="contact-form">
                    <?= csrf_campo() ?>
                    <h2>Envianos tu consulta</h2>

                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Juan Pérez" autocomplete="name" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono / WhatsApp</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="+595 9XX XXX XXX" autocomplete="tel">
                    </div>

                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label for="servicio">¿Qué necesitás?</label>
                        <select id="servicio" name="servicio">
                            <option value="">— Seleccioná un equipamiento —</option>
                            <option value="bretes">Bretes</option>
                            <option value="cepos">Cepos</option>
                            <option value="basculas">Básculas</option>
                            <option value="tinglados">Tinglados</option>
                            <option value="comederos">Comederos / Bebederos</option>
                            <option value="otro">Otro / Presupuesto general</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" rows="4" 
                            placeholder="Contanos qué necesitás y en qué ciudad estás." required></textarea>
                    </div>

                    <?= casilla_datos('responder mi consulta') ?>
                    <button type="submit" class="btn btn-main btn-full">
                        <i class="fas fa-paper-plane"></i> Enviar Consulta
                    </button>
                </form>
            </div>
        </div>
    </section>
