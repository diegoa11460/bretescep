        <div class="titulo"><h1>Crear cuenta</h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><?= e($error) ?></p><?php endif; ?>

        <form method="POST" class="ficha">
            <?= csrf_campo() ?>
            <label>Nombre completo
                <input type="text" name="nombre" maxlength="100" required autocomplete="off" value="<?= e($cuenta['nombre']) ?>">
            </label>
            <label>Correo
                <input type="email" name="email" maxlength="100" required autocomplete="off" value="<?= e($cuenta['email']) ?>">
            </label>
            <label>Usuario
                <input type="text" name="usuario" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" title="Letras sin acento, números, punto o guion" required autocomplete="off" value="<?= e($cuenta['usuario']) ?>" placeholder="Ej: juanperez">
                <small>Con esto o con el correo inicia sesión.</small>
            </label>
            <label>Rol
                <select name="rol" required>
                    <option value="">Elegí un rol</option>
                    <?php foreach (Auth::ROLES as $clave => [$nombre, $detalle]): ?>
                        <option value="<?= $clave ?>"<?= $clave === $cuenta['rol'] ? ' selected' : '' ?>><?= $nombre ?>: <?= $detalle ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <p class="nota">El sistema genera una contraseña temporal. La persona elige la suya la primera vez que entra.</p>
            <div class="acciones">
                <button type="submit" class="boton">Crear cuenta</button>
                <a href="usuarios.php" class="enlace">Cancelar</a>
            </div>
        </form>
