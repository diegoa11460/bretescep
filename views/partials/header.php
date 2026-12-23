<?php
$conectado = Auth::autenticado();
$nombre    = $_SESSION['usuario_nombre'] ?? '';
$email     = $_SESSION['usuario_email'] ?? '';
$inicial   = mb_strtoupper(mb_substr($nombre, 0, 1));
?>
    <!-- ===================== HEADER ===================== -->
    <header id="main-header">
    <nav class="container">

        <!-- Hamburguesa izquierda (solo mobile) -->
        <button class="hamburger" id="hamburger" aria-label="Abrir menú">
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
    <button class="drawer-cerrar" id="drawer-cerrar">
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
            <li><a href="<?= $inicio ?? '' ?>#inicio">Inicio</a></li>
            <li><a href="<?= $inicio ?? '' ?>#nosotros">Nosotros</a></li>
            <li><a href="<?= $inicio ?? '' ?>#servicios">Equipamientos</a></li>
            <li><a href="<?= $inicio ?? '' ?>#galeria">Galería</a></li>
            <li><a href="<?= $inicio ?? '' ?>#contacto" class="nav-cta">Contacto</a></li>
            <?php if ($conectado): ?>
            <?php if (Auth::tienePanel()): ?>
            <li class="drawer-logout"><a href="admin/"><i class="fas fa-cog"></i> Administrar</a></li>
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
                    <?php endif; ?>
                    <a href="logout.php" class="user-dropdown-item logout-item"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php" class="login-btn" title="Iniciar Sesión">
                <i class="fas fa-user-circle"></i>
            </a>
            <?php endif; ?>
            <a href="<?= $inicio ?? '' ?>#servicios" class="carrito-btn" title="Ver Equipamientos">
                <i class="fas fa-shopping-cart"></i>
                <span class="carrito-badge">0</span>
            </a>
        </div>

    </nav>
</header>

<div class="nav-overlay" id="nav-overlay"></div>

