<?php
$error   = fn(string $bloque) => isset($errores[$bloque]) ? '<p class="cuenta-aviso mal" role="alert">' . e($errores[$bloque]) . '</p>' : '';
$google  = $cuenta && !$cuenta['con_clave']; // entra solo con Google: no tiene contraseña que cambiar
$confirmar = $google && !Auth::recienConGoogle();
$panel   = Auth::tienePanel();
?>
    <section class="section-texto section-cuenta">
        <div class="container mi-cuenta">
            <h1>Mi cuenta</h1>
            <?php if ($aviso): ?><p class="cuenta-aviso<?= $aviso['tipo'] === 'error' ? ' mal' : '' ?>" role="status"<?= $aviso['tipo'] === 'error' ? '' : ' data-notificar="¡Listo!"' ?>><?= e($aviso['texto']) ?></p><?php endif; ?>
            <?php if (!$cuenta): ?>
            <p>No pudimos cargar tu cuenta. Probá de nuevo en un rato.</p>
            <?php else: ?>

            <?php vista('partials/cuenta-lado', compact('cuenta', 'pendientes') + ['aca' => 'cuenta']); ?>

            <div class="cuenta-centro">
            <form action="mi-cuenta#datos" method="POST" class="cuenta-bloque" id="datos">
                <h2>Tus datos</h2>
                <?php if (!$panel): ?><p>Con estos datos se completan solos tus pedidos.</p><?php endif; ?>
                <?= $error('datos') ?>
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="datos">
                <div class="form-group">
                    <label for="cuenta-nombre">Nombre completo</label>
                    <input type="text" id="cuenta-nombre" name="nombre" maxlength="100" autocomplete="name" value="<?= e($cuenta['nombre']) ?>" required>
                </div>
                <div class="cuenta-dos">
                    <div class="form-group">
                        <label for="cuenta-telefono">Teléfono <small>(opcional)</small></label>
                        <input type="tel" id="cuenta-telefono" name="telefono" maxlength="50" autocomplete="tel" placeholder="0981 123 456" pattern="(\D*\d){6,}\D*" title="Escribí tu número completo" value="<?= e($cuenta['telefono']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="cuenta-ciudad">Ciudad <small>(opcional)</small></label>
                        <input type="text" id="cuenta-ciudad" name="ciudad" maxlength="100" autocomplete="address-level2" placeholder="Ej: Itauguá" value="<?= e($cuenta['ciudad']) ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-main">Guardar datos</button>
            </form>

            <section class="cuenta-bloque" id="acceso">
                <h2>Cómo entrás</h2>
                <ul class="cuenta-acceso">
                    <li><i class="fas fa-envelope"></i> <p>Correo <strong><?= e($cuenta['email']) ?></strong></p></li>
                    <li><i class="fas fa-user"></i> <p>Usuario <strong><?= e($cuenta['usuario']) ?></strong></p></li>
                    <?php if ($cuenta['con_google']): ?>
                    <li><i class="fab fa-google"></i> <p>Google <strong><?= $google ? 'Entrás con tu cuenta de Google, sin contraseña' : 'También entrás con tu cuenta de Google' ?></strong></p></li>
                    <?php endif; ?>
                    <?php if (!$google): ?>
                    <li id="clave">
                        <details<?= isset($errores['clave']) ? ' open' : '' ?>>
                            <summary><i class="fas fa-key"></i> <p>Contraseña <strong aria-hidden="true">••••••••</strong></p> <span class="cuenta-cambiar"></span></summary>
                            <form action="mi-cuenta#clave" method="POST">
                                <?= $error('clave') ?>
                                <?= csrf_campo() ?>
                                <input type="hidden" name="accion" value="clave">
                                <?php vista('partials/campo-clave', ['campo' => 'clave-actual', 'nombre' => 'actual', 'etiqueta' => 'Contraseña actual']); ?>
                                <?php vista('partials/campo-clave', ['campo' => 'clave-nueva', 'nombre' => 'password', 'etiqueta' => 'Contraseña nueva', 'nueva' => true, 'datos' => [$cuenta['nombre'], $cuenta['usuario'], $cuenta['email']]]); ?>
                                <?php vista('partials/campo-clave', ['campo' => 'clave-repetida', 'nombre' => 'password2', 'etiqueta' => 'Repetir contraseña nueva', 'repite' => 'clave-nueva']); ?>
                                <button type="submit" class="btn btn-main">Cambiar contraseña</button>
                            </form>
                        </details>
                    </li>
                    <?php endif; ?>
                </ul>
                <p class="cuenta-nota">El correo y el usuario no se pueden cambiar desde acá. Si lo necesitás, <a href="<?= e(enlace_whatsapp('Hola, quiero cambiar el correo o el usuario de mi cuenta.')) ?>" target="_blank" rel="noopener">escribinos</a>.</p>
            </section>

            <form action="mi-cuenta#borrar" method="POST" class="cuenta-bloque cuenta-borrar" id="borrar">
                <?php if ($cuenta['rol'] !== 'cliente'): ?>
                <h2>Borrar mi cuenta</h2>
                <p>Esta cuenta entra al panel, así que la tiene que borrar un administrador desde Usuarios.</p>
                <?php else: ?>
                <details<?= isset($errores['borrar']) || $confirmado === 'borrar' ? ' open' : '' ?>>
                    <summary><h2>Borrar mi cuenta</h2></summary>
                    <p>Se borran tus datos y ya no vas a poder entrar. <strong>No se puede deshacer.</strong></p>
                    <p>Los pedidos, presupuestos y consultas que hiciste quedan en la empresa, con los datos que pusiste en cada uno. Si querés que también los borremos, <a href="<?= e(enlace_whatsapp('Hola, quiero que borren mis datos de los pedidos, presupuestos y consultas que hice.')) ?>" target="_blank" rel="noopener">escribinos</a>.</p>
                    <?php if ($pendientes): ?>
                    <p><strong>Tenés <?= $pendientes === 1 ? '1 pedido pendiente' : "$pendientes pedidos pendientes" ?>.</strong> Borrar la cuenta no <?= $pendientes === 1 ? 'lo' : 'los' ?> cancela. Si ya no <?= $pendientes === 1 ? 'lo' : 'los' ?> querés, cancelá primero en <a href="mis-pedidos">Mis pedidos</a>.</p>
                    <?php endif; ?>
                    <?= $error('borrar') ?>
                    <?php if ($confirmar): ?>
                    <a href="google-callback?confirmar=borrar" class="btn cuenta-suave"><i class="fab fa-google"></i> Confirmar con Google que soy yo</a>
                    <?php else: ?>
                    <?= csrf_campo() ?>
                    <input type="hidden" name="accion" value="borrar">
                    <?php if (!$google): ?>
                    <?php vista('partials/campo-clave', ['campo' => 'borrar-actual', 'nombre' => 'actual', 'etiqueta' => 'Tu contraseña']); ?>
                    <?php else: ?>
                    <label class="casilla-datos"><input type="checkbox" name="entiendo" value="1" required> <span>Entiendo que mi cuenta se borra y no se puede recuperar.</span></label>
                    <?php endif; ?>
                    <button type="submit" class="btn cuenta-peligro">Borrar para siempre</button>
                    <?php endif; ?>
                </details>
                <?php endif; ?>
            </form>
            </div>
            <?php endif; ?>
        </div>
    </section>
