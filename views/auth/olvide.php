<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña | Bretes y Cepos Paraguay</title>
    
    <!-- Fuentes e Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="assets/img/marca/logo-cebu.jpg">

    <link rel="stylesheet" href="<?= asset('css/notificar.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/clave.css') ?>">
</head>
<body>

    <a href="<?= $paso === 'elegir' ? 'login.php' : 'olvide.php?inicio=1' ?>" class="btn-back-external">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <main class="main-container">
        <div class="auth-card">
            
            <!-- Panel del Formulario -->
            <div class="panel-form">
                <div class="form-wrapper">

                    <?php if ($aviso): ?>
                        <p class="alert-box success-box" role="status" data-notificar="¡Listo!"><?= e($aviso['texto']) ?></p>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert-box error-box" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($espera > 0): ?>
                        <div class="alert-box espera-box" role="alert">
                            <i class="fas fa-clock"></i>
                            <span data-espera><strong><?= $espera <= 60 ? 'Ya pediste un código recién' : 'Pediste muchos códigos' ?>.</strong> Podés pedir otro en <b data-falta="<?= $espera ?>"><?= cuanto_falta($espera) ?></b>.<?= $sirve ? ' Mientras, probá con el último que te llegó.' : ' Si no podés esperar, escribinos por WhatsApp.' ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($paso === 'elegir'): ?>
                    <h1>¿Olvidaste tu contraseña?</h1>
                    <p class="subtitle"><?= $por_correo ? 'Elegí cómo querés recuperarla.' : 'Escribinos y te ayudamos a entrar.' ?></p>

                    <div class="opciones">
                        <?php if ($por_correo): ?>
                        <a href="olvide.php?por=correo" class="opcion">
                            <i class="fas fa-envelope"></i>
                            <span><strong>Por correo</strong> Te mandamos un código y elegís una nueva. Es lo más rápido.</span>
                        </a>
                        <?php endif; ?>
                        <a href="<?= e(enlace_whatsapp('Hola, olvidé la contraseña de mi cuenta en la página. Mi correo es: ')) ?>" class="opcion" target="_blank" rel="noopener">
                            <i class="fab fa-whatsapp"></i>
                            <span><strong>Por WhatsApp</strong> Nos escribís y te damos una contraseña temporal para entrar.</span>
                        </a>
                    </div>
                    <?php if ($tiene_codigo): ?>
                    <p class="olvido"><a href="olvide.php">Ya tengo un código</a></p>
                    <?php endif; ?>

                    <?php elseif ($paso === 'correo'): ?>
                    <h1>Recuperar por correo</h1>
                    <p class="subtitle">Escribí el correo de tu cuenta y te mandamos un código para elegir una contraseña nueva.</p>

                    <form action="olvide.php" method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="accion" value="correo">
                        <div class="input-group">
                            <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" autocomplete="email" value="<?= e($email) ?>" autofocus required>
                        </div>
                        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> ENVIAR CÓDIGO</button>
                    </form>

                    <?php elseif ($paso === 'codigo'): ?>
                    <h1>Revisá tu correo</h1>
                    <p class="subtitle">Si <strong class="correo-largo"><?= e($email) ?></strong> tiene una cuenta, le mandamos un código de 6 números. Sirve por <?= Recuperar::MINUTOS ?> minutos.</p>

                    <form action="olvide.php" method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="accion" value="codigo">
                        <div class="input-group">
                            <label for="codigo"><i class="fas fa-key"></i> Código</label>
                            <input type="text" id="codigo" name="codigo" class="campo-codigo" inputmode="numeric" autocomplete="one-time-code" placeholder="000000" pattern="\s*(\d\s*){6}" maxlength="9" title="Son 6 números" autofocus required>
                        </div>
                        <button type="submit" class="btn-submit">CONTINUAR</button>
                    </form>

                    <?php /* Sale siempre igual, haya cuenta o no: ayuda a quien se equivocó de correo sin decir quién está registrado */ ?>
                    <div class="ayuda-codigo">
                        <h2>¿No te llega el código?</h2>
                        <ul>
                            <li>Mirá en <strong>Spam</strong> o en Promociones.</li>
                            <li>Puede que te hayas registrado con otro correo. <a href="olvide.php?otro=1&amp;por=correo">Usar otro correo</a></li>
                            <li>Puede que todavía no tengas cuenta. <a href="login.php?modo=registro">Crear cuenta</a></li>
                            <li>¿No podés entrar a tu correo? <a href="<?= e(enlace_whatsapp('Hola, olvidé la contraseña de mi cuenta en la página y no me llega el código. Mi correo es: ')) ?>" target="_blank" rel="noopener">Pedila por WhatsApp</a></li>
                        </ul>
                        <form action="olvide.php" method="POST">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="accion" value="reenviar">
                            <button type="submit" class="enlace-boton"<?= $otro_en ? ' data-otro-en="' . $otro_en . '"' : '' ?>>Mandar otro</button>
                        </form>
                    </div>

                    <?php else: ?>
                    <h1>Elegí tu contraseña nueva</h1>
                    <p class="subtitle">El código es correcto. La contraseña anterior va a dejar de servir.</p>

                    <form action="olvide.php" method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="accion" value="clave">
                        <input type="text" name="usuario" value="<?= e($datos['usuario'] ?? '') ?>" autocomplete="username" hidden>
                        <div class="input-group pass-group">
                            <label for="clave"><i class="fas fa-lock"></i> Contraseña nueva</label>
                            <div class="pass-input-wrapper">
                                <input type="password" id="clave" name="password" placeholder="Usá mayúsculas y números" minlength="8" autocomplete="new-password" aria-describedby="clave-fuerza" autofocus required>
                                <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña"><i class="fas fa-eye"></i></button>
                            </div>
                            <?php vista('auth/fuerza', ['campo' => 'clave', 'datos' => array_values($datos)]); ?>
                        </div>
                        <div class="input-group pass-group">
                            <label for="clave2"><i class="fas fa-lock"></i> Repetir contraseña</label>
                            <div class="pass-input-wrapper">
                                <input type="password" id="clave2" name="password2" data-repite="clave" placeholder="Escribila otra vez" autocomplete="new-password" aria-describedby="clave2-aviso" required>
                                <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña"><i class="fas fa-eye"></i></button>
                            </div>
                            <p class="pass-aviso" id="clave2-aviso" role="status"></p>
                        </div>
                        <button type="submit" class="btn-submit">GUARDAR CONTRASEÑA</button>
                    </form>
                    <?php endif; ?>

                    <?php if ($paso === 'correo'): ?>
                    <p class="olvido"><a href="<?= e(enlace_whatsapp('Hola, olvidé la contraseña de mi cuenta en la página y no me llega el código. Mi correo es: ')) ?>" target="_blank" rel="noopener">¿No podés entrar a tu correo? Pedila por WhatsApp</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Panel Lateral de Marca -->
            <div class="panel-welcome">
                <div class="welcome-content">
                    <img src="assets/img/marca/logo-cebu.jpg" alt="Logo Bretes y Cepos" class="welcome-logo">
                    <h2>Bretes y Cepos PY</h2>
                    <p>Infraestructura y equipamientos de alta calidad para potenciar el campo paraguayo.</p>
                </div>
            </div>

        </div>
    </main>

    <script src="<?= asset('js/notificar.js') ?>"></script>
    <script src="<?= asset('js/login.js') ?>"></script>
</body>
</html>
