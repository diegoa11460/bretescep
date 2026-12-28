<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegí tu contraseña | Bretes y Cepos Paraguay</title>
    
    <!-- Fuentes e Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="assets/img/marca/logo-cebu.jpg">

    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/clave.css') ?>">
</head>
<body>

    <a href="logout.php" class="btn-back-external">
        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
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

                    <h1>Elegí tu contraseña</h1>
                    <p class="subtitle">Entraste con una contraseña temporal. Poné una que solo conozcas vos.</p>

                    <form action="cambiar-clave.php" method="POST">
                        <?= csrf_campo() ?>
                        <div class="input-group pass-group">
                            <label for="clave"><i class="fas fa-lock"></i> Contraseña nueva</label>
                            <div class="pass-input-wrapper">
                                <input type="password" id="clave" name="password" placeholder="Usá mayúsculas y números" minlength="8" autocomplete="new-password" aria-describedby="clave-fuerza" required>
                                <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php vista('auth/fuerza', ['campo' => 'clave', 'datos' => $datos]); ?>
                        </div>
                        <button type="submit" class="btn-submit">GUARDAR Y ENTRAR</button>
                    </form>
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
