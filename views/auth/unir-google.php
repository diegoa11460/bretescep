<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unir con Google | Bretes y Cepos Paraguay</title>
    
    <!-- Fuentes e Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="assets/img/marca/logo-cebu.jpg">

    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/clave.css') ?>">
</head>
<body>

    <a href="login.php" class="btn-back-external">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <main class="main-container">
        <div class="auth-card">
            
            <!-- Panel del Formulario -->
            <div class="panel-form">
                <div class="form-wrapper">

                    <?php if ($error): ?>
                        <div class="alert-box error-box" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <h1>Ya tenés una cuenta</h1>
                    <p class="subtitle">Hay una cuenta con el correo <?= e($email) ?>. Escribí su contraseña esta vez y desde ahora vas a poder entrar con Google.</p>

                    <form action="unir-google.php" method="POST">
                        <?= csrf_campo() ?>
                        <div class="input-group pass-group">
                            <label for="clave"><i class="fas fa-lock"></i> Contraseña de tu cuenta</label>
                            <div class="pass-input-wrapper">
                                <input type="password" id="clave" name="password" autocomplete="current-password" required>
                                <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn-submit">UNIR Y ENTRAR</button>
                    </form>

                    <div class="switch-container">
                        <span>¿No la creaste vos o no la recordás?</span>
                        <a href="<?= e(enlace_whatsapp("Hola, quiero entrar con Google pero ya hay una cuenta con mi correo.")) ?>" class="switch-link" target="_blank" rel="noopener">Escribinos</a>
                    </div>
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

    <script src="<?= asset('js/login.js') ?>"></script>
</body>
</html>
