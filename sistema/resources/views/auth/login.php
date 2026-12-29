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

    <link rel="stylesheet" href="<?= asset('css/notificar.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/clave.css') ?>">
</head>
<?php /* En una compu compartida, el que sigue no tiene que ver lo que eligió el anterior */ ?>
<body<?= isset($_GET['logout']) || ($_GET['cuenta'] ?? '') === 'borrada' ? ' data-vaciar-carrito' : '' ?>>

    <a href="./" class="btn-back-external" title="Volver a la página principal">
        <i class="fas fa-arrow-left"></i> Volver al Inicio
    </a>

    <main class="main-container">
        <div class="auth-card">
            
            <!-- Panel del Formulario -->
            <div class="panel-form">
                <div class="form-wrapper">

                    <!-- Mensajes de Estado (Éxito / Error) -->
                    <?php if (!empty($mensaje_exito)): ?>
                        <div class="alert-box success-box" role="status">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($mensaje_exito); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($recien): ?>
                        <?php [$titulo, $detalle] = $recien['motivo'] === 'clave' ? ['¡Contraseña cambiada!', 'Ya podés iniciar sesión con la nueva.'] : ['¡Te registraste!', 'Tu cuenta quedó creada. Ya podés iniciar sesión.']; ?>
                        <p class="alert-box success-box" role="status" data-notificar="<?= $titulo ?>"><?= $detalle ?></p>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert-box error-box" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($modo === 'registro'): ?>
                        <!-- ================= FORMULARIO DE REGISTRO ================= -->
                        <h1>Crea tu cuenta</h1>
                        <p class="subtitle"><?= $comprando ? 'Creá tu cuenta para terminar la compra. Tu carrito queda guardado.' : 'Completá tus datos para registrarte en la plataforma' ?></p>

                        <?php vista('auth/google', ['texto' => 'Registrarme con Google']); ?>
                        <div class="divider-google"><span>o completá tus datos</span></div>

                        <form action="registro" method="POST" id="form-registro">
                            <?= csrf_campo() ?>
                            <div class="input-group">
                                <label for="reg-nombre"><i class="fas fa-user"></i> Nombre completo *</label>
                                <input type="text" id="reg-nombre" name="nombre" placeholder="Ej: Juan Pérez" autocomplete="name" maxlength="100" required>
                            </div>

                            <div class="input-group">
                                <label for="reg-email"><i class="fas fa-envelope"></i> Correo electrónico *</label>
                                <input type="email" id="reg-email" name="email" placeholder="ejemplo@correo.com" autocomplete="email" maxlength="100" required>
                            </div>

                            <div class="input-group">
                                <label for="reg-usuario"><i class="fas fa-at"></i> Nombre de usuario *</label>
                                <input type="text" id="reg-usuario" name="usuario" placeholder="juanperez" autocomplete="username" autocapitalize="none" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" title="Letras o números, sin espacios ni acentos" required>
                            </div>

                            <div class="input-group pass-group">
                                <label for="reg-pass"><i class="fas fa-lock"></i> Contraseña *</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="reg-pass" name="password" placeholder="Usá mayúsculas y números" minlength="8" autocomplete="new-password" aria-describedby="reg-pass-fuerza" required>
                                    <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <?php vista('auth/fuerza', ['campo' => 'reg-pass', 'datos' => []]); ?>
                            </div>

                            <div class="input-group pass-group">
                                <label for="reg-pass2"><i class="fas fa-lock"></i> Repetir contraseña *</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="reg-pass2" name="password2" data-repite="reg-pass" placeholder="Escribila otra vez" autocomplete="new-password" aria-describedby="reg-pass-aviso" required>
                                    <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña">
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
                            <a href="login" class="switch-link">Iniciar sesión</a>
                        </div>

                    <?php else: ?>
                        <!-- ================= FORMULARIO DE LOGIN ================= -->
                        <h1>¡Bienvenido!</h1>
                        <?php if ($recien): ?>
                        <p class="subtitle"><?= $recien['motivo'] === 'clave' ? 'Tu contraseña ya está cambiada' : 'Tu cuenta ya está creada' ?>. Iniciá sesión para <?= $comprando ? 'terminar la compra: tu carrito queda guardado' : 'entrar' ?>.</p>
                        <?php else: ?>
                        <p class="subtitle"><?= $comprando ? 'Ingresá a tu cuenta para terminar la compra. Tu carrito queda guardado.' : 'Ingresá a tu cuenta de Bretes y Cepos PY' ?></p>
                        <?php endif; ?>

                        <form action="login" method="POST" id="form-login">
                            <?= csrf_campo() ?>
                            <div class="input-group">
                                <label for="log-usuario"><i class="fas fa-user"></i> Correo o usuario</label>
                                <input type="text" id="log-usuario" name="usuario" placeholder="Tu usuario o correo" autocomplete="username" value="<?= e($recien['usuario'] ?? '') ?>" required>
                            </div>

                            <div class="input-group pass-group">
                                <label for="log-pass"><i class="fas fa-lock"></i> Contraseña</label>
                                <div class="pass-input-wrapper">
                                    <input type="password" id="log-pass" name="password" placeholder="••••••••" autocomplete="current-password" required<?= $recien ? ' autofocus' : '' ?>>
                                    <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fas fa-sign-in-alt"></i> INICIAR SESIÓN
                            </button>
                            <p class="olvido"><a href="olvide?inicio=1">¿Olvidaste tu contraseña?</a></p>
                        </form>

                        <div class="divider-google"><span>o continuar con</span></div>

                        <?php vista('auth/google', ['texto' => 'Google']); ?>


                        <div class="switch-container">
                            <span>¿No tienes cuenta aún?</span>
                            <a href="login?modo=registro" class="switch-link">Registrate aquí</a>
                        </div>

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
