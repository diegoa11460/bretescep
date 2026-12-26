        <?php if ($nueva): ?>
        <div class="cuenta-nueva" role="status">
            <h2>Cuenta creada para <?= e($nueva['nombre']) ?></h2>
            <p>Pasale estos datos. La contraseña no se vuelve a mostrar.</p>
            <dl>
                <dt>Usuario</dt><dd><?= e($nueva['usuario']) ?></dd>
                <dt>Contraseña temporal</dt><dd><?= e($nueva['clave']) ?></dd>
            </dl>
        </div>
        <?php endif; ?>
        <div class="titulo">
            <h1>Usuarios <small><?= count($usuarios) ?></small></h1>
            <form method="GET" class="buscador">
                <input type="search" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, correo o usuario" aria-label="Buscar usuarios">
                <button type="submit" class="boton-suave">Buscar</button>
            </form>
            <a href="usuario.php" class="boton"><i class="fas fa-user-plus"></i> Crear cuenta</a>
        </div>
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
        <div class="tabla tabla-usuarios">
            <table>
                <thead><tr><th>Nombre</th><th>Correo</th><th>Registro</th><th>Rol</th></tr></thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><strong><?= e($u['nombre']) ?></strong><br><small><?= e($u['usuario']) ?></small></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($u['fecha_registro']))) ?></td>
                        <td>
                            <?php if ($u['id'] == $_SESSION['usuario_id']): ?>
                                <?= $roles[$u['rol']] ?> (vos)
                            <?php else: ?>
                            <form method="POST" class="cambiar-rol">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <select name="rol" aria-label="Rol de <?= e($u['nombre']) ?>">
                                    <?php foreach ($roles as $clave => $nombre): ?>
                                        <option value="<?= $clave ?>"<?= $clave === $u['rol'] ? ' selected' : '' ?>><?= $nombre ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="boton-suave">Guardar</button>
                                <button name="accion" value="eliminar" class="boton-peligro" data-pregunta="<?= e('¿Eliminar la cuenta de ' . $u['nombre'] . '? Sus pedidos y consultas no se borran: eliminalos en sus secciones. No se puede deshacer.') ?>" onclick="return confirm(this.dataset.pregunta)">Eliminar</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
