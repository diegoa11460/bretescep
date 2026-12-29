<?php
/** Quién sos y adónde ir, al costado de Mi cuenta y Mis pedidos. Recibe $cuenta, $pendientes y $aca: 'cuenta' o 'pedidos'. */
$panel  = Auth::tienePanel();
$nombre = $_SESSION['usuario_nombre']; // el guardado: si un formulario vuelve con un error, no cambia
$desde  = strtotime($cuenta['fecha_registro']);
$meses  = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$marca  = fn(string $pagina) => $pagina === $aca ? ' aria-current="page"' : '';
?>
            <div class="cuenta-lado">
                <div class="cuenta-persona">
                    <span class="cuenta-inicial" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($nombre, 0, 1))) ?></span>
                    <p><strong><?= e($nombre) ?></strong> <span><?= $panel ? Auth::ROLES[$cuenta['rol']][0] : 'Cliente desde ' . $meses[date('n', $desde) - 1] . ' de ' . date('Y', $desde) ?></span></p>
                </div>
                <nav aria-label="Tu cuenta">
                    <a href="mi-cuenta"<?= $marca('cuenta') ?>><i class="fas fa-user"></i> Mi cuenta</a>
                    <?php if ($panel): ?>
                    <a href="admin/"><i class="fas fa-cog"></i> Volver al panel</a>
                    <?php else: ?>
                    <a href="mis-pedidos"<?= $marca('pedidos') ?>><i class="fas fa-clipboard-list"></i> Mis pedidos<?php if ($pendientes): ?> <span class="cuenta-cantidad"><?= $pendientes === 1 ? '1 pendiente' : "$pendientes pendientes" ?></span><?php endif; ?></a>
                    <?php endif; ?>
                    <a href="logout"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
                </nav>
            </div>
