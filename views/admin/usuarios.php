        <?php if ($nueva): ?>
        <div class="cuenta-nueva" role="status">
            <?php if (!empty($nueva['olvido'])): ?>
            <h2>Contraseña nueva para <?= e($nueva['nombre']) ?></h2>
            <p>Pasale estos datos. La contraseña no se vuelve a mostrar: al entrar, va a elegir la suya. La anterior ya no sirve.</p>
            <?php else: ?>
            <h2>Cuenta creada para <?= e($nueva['nombre']) ?></h2>
            <p>Pasale estos datos. La contraseña no se vuelve a mostrar.</p>
            <?php endif; ?>
            <dl>
                <dt>Usuario</dt><dd><?= e($nueva['usuario']) ?></dd>
                <dt>Contraseña temporal</dt><dd><?= e($nueva['clave']) ?></dd>
            </dl>
            <button type="button" class="boton" data-copiar="<?= e("Hola, {$nueva['nombre']}. Ya podés entrar a tu cuenta de Bretes y Cepos.\n\nUsuario: {$nueva['usuario']}\nContraseña temporal: {$nueva['clave']}\n\nEntrá acá: {pagina}\nTe va a pedir que elijas tu propia contraseña.") ?>"><i class="fas fa-copy"></i> Copiar mensaje para WhatsApp</button>
        </div>
        <?php endif; ?>
        <div class="titulo">
            <div>
                <h1>Usuarios <small><?= count($usuarios) ?></small></h1>
                <p>Las cuentas del sitio y lo que puede hacer cada una.</p>
            </div>
            <a href="usuario.php" class="boton"><i class="fas fa-user-plus"></i> Crear cuenta</a>
        </div>
        <form method="GET" class="herramientas">
            <label class="busqueda"><i class="fas fa-search"></i><input type="search" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, correo o usuario" aria-label="Buscar usuarios"></label>
            <button type="submit" class="boton-suave">Buscar</button>
            <?php if ($buscar !== ''): ?><a href="usuarios.php" class="enlace">Ver todos</a><?php endif; ?>
        </form>
        <details class="roles">
            <summary>Qué puede hacer cada rol</summary>
            <ul>
            <?php foreach (Auth::ROLES as [$nombre, $detalle]): ?>
                <li><strong><?= $nombre ?>:</strong> <?= $detalle ?>.</li>
            <?php endforeach; ?>
            </ul>
        </details>
        <?php if (!$usuarios): ?>
            <p class="vacio">No se encontraron usuarios.</p>
        <?php else: ?>
        <ul class="lista usuarios">
            <?php foreach ($usuarios as $u): ?>
            <li>
                <span class="inicial <?= e($u['rol']) ?>"><?= e(mb_strtoupper(mb_substr($u['nombre'], 0, 1))) ?></span>
                <span class="lista-nombre">
                    <strong><?= e($u['nombre']) ?></strong>
                    <small title="<?= e($u['email']) ?>"><?= e($u['usuario']) ?> · <?= e($u['email']) ?></small>
                </span>
                <small class="desde">Desde el <?= e(date('d/m/Y', strtotime($u['fecha_registro']))) ?></small>
                <?php if ($u['id'] == $_SESSION['usuario_id']): ?>
                    <p class="cambiar-rol"><?= $roles[$u['rol']] ?> <span class="estado">Vos</span></p>
                <?php else: ?>
                <form method="POST" class="cambiar-rol">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <select name="rol" aria-label="Rol de <?= e($u['nombre']) ?>">
                        <?php foreach ($roles as $clave => $nombre): ?>
                            <option value="<?= $clave ?>"<?= $clave === $u['rol'] ? ' selected' : '' ?>><?= $nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="boton">Guardar</button>
                    <?php if ($u['con_clave']): ?>
                    <button type="button" name="accion" value="clave" class="boton-icono clave" aria-label="Dar una contraseña nueva a <?= e($u['nombre']) ?>" title="Dar contraseña nueva" data-pregunta="<?= e('¿Darle una contraseña nueva a ' . $u['nombre'] . '?') ?>" data-detalle="Es para quien olvidó la suya. Confirmá antes que sea la persona, por ejemplo preguntándole por un pedido. La que tiene ahora deja de servir." data-boton="Dar contraseña"><i class="fas fa-key"></i></button>
                    <?php else: ?>
                    <span class="boton-icono clave sin-clave" role="img" aria-label="Entra con Google: no tiene contraseña" title="Entra con Google: no tiene contraseña"><i class="fab fa-google"></i></span>
                    <?php endif; ?>
                    <button type="button" name="accion" value="eliminar" class="boton-icono" aria-label="Eliminar la cuenta de <?= e($u['nombre']) ?>" title="Eliminar cuenta" data-pregunta="<?= e('¿Eliminar la cuenta de ' . $u['nombre'] . '?') ?>" data-detalle="Sus pedidos y consultas no se borran: eliminalos en sus secciones. No se puede deshacer."><i class="fas fa-trash"></i></button>
                </form>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
