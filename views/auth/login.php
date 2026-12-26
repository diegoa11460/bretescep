<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($modo === 'registro') ? 'Crear Cuenta' : 'Iniciar Sesión'; ?> | Bretes y Cepos Paraguay</title>
    
    <!-- Fuentes e Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="assets/img/marca/logo-cebu.jpg">

    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
</head>
<body>

    <a href="index.php" class="btn-back-external" title="Volver a la página principal">
        <i class="fas fa-arrow-left"></i> Volver al Inicio
    </a>

    <div class="main-container">
        <div class="auth-card">
            
            <!-- Panel del Formulario -->
            <div class="panel-form">
                <div class="form-wrapper">

                    <!-- Mensajes de Estado (Éxito / Error) -->
                    <?php if (!empty($mensaje_exito)): ?>
                        <div class="alert-box success-box">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($mensaje_exito); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert-box error-box">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($modo === 'registro'): ?>
                        <!-- ================= FORMULARIO DE REGISTRO ================= -->
                        <h2>Crea tu cuenta</h2>
                        <p class="subtitle">Completá tus datos para registrarte en la plataforma</p>

                        <form action="registro.php" method="POST" id="form-registro">
                            <?= csrf_campo() ?>
                            <div class="input-group">
                                <label for="reg-nombre"><i class="fas fa-user"></i> Nombre completo *</label>
                                <input type="text" id="reg-nombre" name="nombre" placeholder="Ej: Juan Pérez" required>
                            </div>

                            <div class="input-group">
                                <label for="reg-email"><i class="fas fa-envelope"></i> Correo electrónico *</label>
                                <input type="email" id="reg-email" name="email" placeholder="ejemplo@correo.com" required>
                            </div>

                            <div class="input-group">
                                <label for="reg-usuario"><i class="fas fa-at"></i> Nombre de usuario *</label>
                                <input type="text" id="reg-usuario" name="usuario" placeholder="juanperez" required>
                            </div>

                            <div class="input-group pass-group">
                                <label for="reg-pass"><i class="fas fa-lock"></i> Contraseña *</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="reg-pass" name="password" placeholder="Mínimo 8 caracteres" minlength="8" autocomplete="new-password" required>
                                    <button type="button" class="btn-toggle-pass" onclick="togglePass('reg-pass', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="input-group pass-group">
                                <label for="reg-pass2"><i class="fas fa-lock"></i> Repetir contraseña *</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="reg-pass2" name="password2" placeholder="Escribila otra vez" autocomplete="new-password" aria-describedby="reg-pass-aviso" required>
                                    <button type="button" class="btn-toggle-pass" onclick="togglePass('reg-pass2', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <p class="pass-aviso" id="reg-pass-aviso" role="status"></p>
                            </div>

                            <?= casilla_datos('crear y usar mi cuenta') ?>
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-user-plus"></i> REGISTRARSE
                            </button>
                        </form>

                        <div class="switch-container">
                            <span>¿Ya tienes cuenta?</span>
                            <a href="login.php" class="switch-link">Iniciar sesión</a>
                        </div>

                    <?php else: ?>
                        <!-- ================= FORMULARIO DE LOGIN ================= -->
                        <h2>¡Bienvenido!</h2>
                        <p class="subtitle">Ingresá a tu cuenta de Bretes y Cepos PY</p>

                        <form action="login.php" method="POST" id="form-login">
                            <?= csrf_campo() ?>
                            <div class="input-group">
                                <label for="log-usuario"><i class="fas fa-user"></i> Correo o usuario</label>
                                <input type="text" id="log-usuario" name="usuario" placeholder="Tu usuario o correo" required>
                            </div>

                            <div class="input-group pass-group">
                                <label for="log-pass"><i class="fas fa-lock"></i> Contraseña</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="log-pass" name="password" placeholder="••••••••" required>
                                    <button type="button" class="btn-toggle-pass" onclick="togglePass('log-pass', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fas fa-sign-in-alt"></i> INICIAR SESIÓN
                            </button>
                        </form>

                        <div class="divider-google"><span>o continuar con</span></div>

                        <a href="google-callback.php" class="btn-google">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                            Google
                        </a>
                        <p class="nota-privacidad">Si seguís con Google, aceptás que guardemos tu nombre y tu correo para tu cuenta. <a href="privacidad.php">Cómo los cuidamos</a></p>

                        <div class="switch-container">
                            <span>¿No tienes cuenta aún?</span>
                            <a href="login.php?modo=registro" class="switch-link">Registrate aquí</a>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

            <!-- Panel Lateral de Marca -->
            <div class="panel-welcome">
                <div class="welcome-content">
                    <img src="assets/img/marca/logo-cebu.jpg" alt="Logo Bretes y Cepos" class="welcome-logo">
                    <h3>Bretes y Cepos PY</h3>
                    <p>Infraestructura y equipamientos de alta calidad para potenciar el campo paraguayo.</p>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= asset('js/login.js') ?>"></script>
</body>
</html>
