<?php
$error   = fn(string $bloque) => isset($errores[$bloque]) ? '<p class="cuenta-aviso mal" role="alert">' . e($errores[$bloque]) . '</p>' : '';
$google  = $cuenta && !$cuenta['con_clave'];
$confirmar = $google && !Auth::recienConGoogle();
?>
    <section class="section-texto">
        <div class="container mi-cuenta">
            <?php if (Auth::tienePanel()): ?><p class="cuenta-volver"><a href="admin/"><i class="fas fa-arrow-left"></i> Volver al panel</a></p><?php endif; ?>
            <h1>Mi cuenta</h1>
            <?php if ($aviso): ?><p class="cuenta-aviso<?= $aviso['tipo'] === 'error' ? ' mal' : '' ?>" role="status"<?= $aviso['tipo'] === 'error' ? '' : ' data-notificar="¡Listo!"' ?>><?= e($aviso['texto']) ?></p><?php endif; ?>
            <?php if (!$cuenta): ?>
            <p>No pudimos cargar tu cuenta. Probá de nuevo en un rato.</p>
            <?php else: ?>

            <form action="mi-cuenta.php#datos" method="POST" class="cuenta-bloque" id="datos">
                <h2>Tus datos</h2>
                <?php if (!Auth::tienePanel()): ?><p>Con estos datos se completan solos tus pedidos.</p><?php endif; ?>
                <?= $error('datos') ?>
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="datos">
                <div class="form-group">
                    <label for="cuenta-nombre">Nombre completo *</label>
                    <input type="text" id="cuenta-nombre" name="nombre" maxlength="100" autocomplete="name" value="<?= e($cuenta['nombre']) ?>" required>
                </div>
                <div class="cuenta-dos">
                    <div class="form-group">
                        <label for="cuenta-telefono">Teléfono</label>
                        <input type="tel" id="cuenta-telefono" name="telefono" maxlength="50" autocomplete="tel" placeholder="0981 123 456" pattern="(\D*\d){6,}\D*" title="Escribí tu número completo" value="<?= e($cuenta['telefono']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="cuenta-ciudad">Ciudad</label>
                        <input type="text" id="cuenta-ciudad" name="ciudad" maxlength="100" autocomplete="address-level2" placeholder="Ej: Itauguá" value="<?= e($cuenta['ciudad']) ?>">
                    </div>
                </div>
                <dl>
                    <div><dt>Correo</dt><dd><?= e($cuenta['email']) ?></dd></div>
                    <div><dt>Usuario</dt><dd><?= e($cuenta['usuario']) ?></dd></div>
                    <div><dt>Cómo entrás</dt><dd><?php if ($cuenta['con_google']): ?><i class="fab fa-google"></i> Con Google<?= $cuenta['con_clave'] ? ' o con tu contraseña' : '' ?><?php else: ?>Con tu contraseña<?php endif; ?></dd></div>
                </dl>
                <p class="cuenta-nota">El correo y el usuario no se pueden cambiar desde acá. Si lo necesitás, <a href="<?= e(enlace_whatsapp('Hola, quiero cambiar el correo o el usuario de mi cuenta.')) ?>" target="_blank" rel="noopener">escribinos</a>.</p>
                <button type="submit" class="btn btn-main">Guardar datos</button>
            </form>

            <form action="mi-cuenta.php#clave" method="POST" class="cuenta-bloque" id="clave">
                <h2><?= $google ? 'Crear una contraseña' : 'Cambiar contraseña' ?></h2>
                <?php if ($google): ?>
                <p>Entrás con Google, así que no te hace falta. Si creás una, vas a poder entrar también con tu correo o tu usuario.</p>
                <?php endif; ?>
                <?= $error('clave') ?>
                <?php if ($confirmar): ?>
                <a href="google-callback.php?confirmar=clave" class="btn cuenta-suave"><i class="fab fa-google"></i> Confirmar con Google que soy yo</a>
                <?php else: ?>
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="clave">
                <?php if (!$google): ?>
                <?php vista('partials/campo-clave', ['campo' => 'clave-actual', 'nombre' => 'actual', 'etiqueta' => 'Contraseña actual']); ?>
                <?php endif; ?>
                <?php vista('partials/campo-clave', ['campo' => 'clave-nueva', 'nombre' => 'password', 'etiqueta' => 'Contraseña nueva', 'nueva' => true, 'datos' => [$cuenta['nombre'], $cuenta['usuario'], $cuenta['email']]]); ?>
                <?php vista('partials/campo-clave', ['campo' => 'clave-repetida', 'nombre' => 'password2', 'etiqueta' => 'Repetir contraseña nueva', 'repite' => 'clave-nueva']); ?>
                <button type="submit" class="btn btn-main"><?= $google ? 'Crear contraseña' : 'Cambiar contraseña' ?></button>
                <?php endif; ?>
            </form>

            <form action="mi-cuenta.php#borrar" method="POST" class="cuenta-bloque" id="borrar">
                <?php if ($cuenta['rol'] !== 'cliente'): ?>
                <h2>Borrar mi cuenta</h2>
                <p>Esta cuenta entra al panel, así que la tiene que borrar un administrador desde Usuarios.</p>
                <?php else: ?>
                <details<?= isset($errores['borrar']) || $confirmado === 'borrar' ? ' open' : '' ?>>
                    <summary><h2>Borrar mi cuenta</h2></summary>
                    <p>Se borran tus datos y ya no vas a poder entrar. <strong>No se puede deshacer.</strong></p>
                    <p>Los pedidos que hiciste quedan en la empresa, con el nombre y el teléfono que pusiste en cada uno. Si querés que también los borremos, <a href="<?= e(enlace_whatsapp('Hola, quiero que borren los datos de mis pedidos.')) ?>" target="_blank" rel="noopener">escribinos</a>.</p>
                    <?php if ($pendientes): ?>
                    <p><strong>Tenés <?= $pendientes === 1 ? '1 pedido pendiente' : "$pendientes pedidos pendientes" ?>.</strong> Borrar la cuenta no <?= $pendientes === 1 ? 'lo' : 'los' ?> cancela. Si ya no <?= $pendientes === 1 ? 'lo' : 'los' ?> querés, cancelá primero en <a href="mis-pedidos.php">Mis pedidos</a>.</p>
                    <?php endif; ?>
                    <?= $error('borrar') ?>
                    <?php if ($confirmar): ?>
                    <a href="google-callback.php?confirmar=borrar" class="btn cuenta-suave"><i class="fab fa-google"></i> Confirmar con Google que soy yo</a>
                    <?php else: ?>
                    <?= csrf_campo() ?>
                    <input type="hidden" name="accion" value="borrar">
                    <?php if (!$google): ?>
                    <?php vista('partials/campo-clave', ['campo' => 'borrar-actual', 'nombre' => 'actual', 'etiqueta' => 'Tu contraseña']); ?>
                    <?php endif; ?>
                    <button type="submit" class="btn cuenta-peligro">Borrar para siempre</button>
                    <?php endif; ?>
                </details>
                <?php endif; ?>
            </form>
            <?php endif; ?>
        </div>
    </section>
