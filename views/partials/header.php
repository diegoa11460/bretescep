<?php
$actual    = basename($_SERVER['SCRIPT_NAME']);
$actual    = $actual === 'producto.php' ? 'tienda.php' : $actual;
$conectado = Auth::autenticado();
$nombre    = $_SESSION['usuario_nombre'] ?? '';
$email     = $_SESSION['usuario_email'] ?? '';
$inicial   = mb_strtoupper(mb_substr($nombre, 0, 1));
?>
    <!-- ===================== HEADER ===================== -->
    <header id="main-header">
    <nav class="container">

        <!-- Hamburguesa izquierda (solo mobile) -->
        <button class="hamburger" id="hamburger" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-links">
            <span></span><span></span><span></span>
        </button>

        <!-- Logo centro -->
        <div class="logo">
            <img src="assets/img/marca/logo-cebu.jpg" alt="Logo Bretes y Cepos Paraguay" class="logo-img logo-img-footer">
            BRETES Y CEPOS <span>PY</span>
        </div>

       

        <!-- Links navegación (se ocultan en mobile, aparecen en menú hamburguesa) -->
        <ul class="nav-links" id="nav-links">
             <div class="drawer-header">
    <span class="drawer-titulo">BRETES — CEPOS</span>
    <button type="button" class="drawer-cerrar" id="drawer-cerrar" aria-label="Cerrar menú">
        <i class="fas fa-times"></i>
    </button>
            </div>
            <?php if ($conectado): ?>
            <li class="drawer-user-info">
                <div class="drawer-user-card">
                    <div class="drawer-user-avatar"><?= e($inicial) ?></div>
                    <div class="drawer-user-meta">
                        <strong><?= e($nombre) ?></strong>
                        <span><?= e($email) ?></span>
                    </div>
                </div>
            </li>
            <?php endif; ?>
            <?php foreach (menu() as $archivo => $texto): ?>
            <li><a href="<?= $archivo ?>"<?= $archivo === 'contacto.php' ? ' class="nav-cta"' : '' ?><?= $archivo === $actual ? ' aria-current="page"' : '' ?>><?= $texto ?></a></li>
            <?php endforeach; ?>
            <?php if ($conectado): ?>
            <?php /* Quien trabaja en el panel no compra: su cuenta se abre desde ahí */ if (Auth::tienePanel()): ?>
            <li class="drawer-logout"><a href="admin/"><i class="fas fa-cog"></i> Administrar</a></li>
            <?php else: ?>
            <li class="drawer-logout"><a href="mi-cuenta.php"><i class="fas fa-user-cog"></i> Mi cuenta</a></li>
            <li class="drawer-logout"><a href="mis-pedidos.php"><i class="fas fa-clipboard-list"></i> Mis pedidos</a></li>
            <?php endif; ?>
            <li class="drawer-logout"><a href="logout.php" class="drawer-logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
            <?php endif; ?>
        </ul>

        <!-- Login + Carrito agrupados a la derecha -->
        <div class="nav-right-group">
            <?php if ($conectado): ?>
            <div class="user-menu-container">
                <button type="button" class="user-profile-btn" id="userMenuBtn" aria-label="Menú de usuario" aria-expanded="false" aria-controls="userDropdown">
                    <span class="user-avatar-circle"><?= e($inicial) ?></span>
                    <span class="user-name-label"><?= e($nombre) ?></span>
                    <i class="fas fa-chevron-down user-arrow"></i>
                </button>
                <div class="user-dropdown-menu" id="userDropdown">
                    <div class="user-dropdown-header">
                        <strong><?= e($nombre) ?></strong>
                        <span><?= e($email) ?></span>
                    </div>
                    <div class="user-dropdown-divider"></div>
                    <?php if (Auth::tienePanel()): ?>
                    <a href="admin/" class="user-dropdown-item admin-item"><i class="fas fa-cog"></i> Administrar</a>
                    <?php else: ?>
                    <a href="mi-cuenta.php" class="user-dropdown-item"><i class="fas fa-user-cog"></i> Mi cuenta</a>
                    <a href="mis-pedidos.php" class="user-dropdown-item"><i class="fas fa-clipboard-list"></i> Mis pedidos</a>
                    <?php endif; ?>
                    <a href="logout.php" class="user-dropdown-item logout-item"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php" class="login-btn" title="Iniciar Sesión" aria-label="Iniciar sesión">
                <i class="fas fa-user-circle"></i>
            </a>
            <?php endif; ?>
            <a href="tienda.php" class="carrito-btn" title="Ver mi carrito" aria-label="Ver mi carrito">
                <i class="fas fa-shopping-cart"></i>
                <span class="carrito-badge">0</span>
            </a>
        </div>

    </nav>
</header>

<div class="nav-overlay" id="nav-overlay"></div>

    <main id="contenido" tabindex="-1">

