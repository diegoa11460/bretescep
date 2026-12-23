        <div class="titulo">
            <h1>Usuarios <small><?= count($usuarios) ?></small></h1>
            <form method="GET" class="buscador">
                <input type="search" name="buscar" value="<?= e($buscar) ?>" placeholder="Nombre, correo o usuario" aria-label="Buscar usuarios">
                <button type="submit" class="boton-suave">Buscar</button>
            </form>
        </div>
        <ul class="roles">
            <li><strong>Cliente:</strong> usa el sitio, sin acceso al panel.</li>
            <li><strong>Editor:</strong> maneja productos, categorías, galería y consultas.</li>
            <li><strong>Administrador:</strong> además, maneja usuarios y datos del sitio.</li>
        </ul>
        <?php if (!$usuarios): ?>
            <p class="vacio">No se encontraron usuarios.</p>
        <?php else: ?>
        <div class="tabla">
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
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
