        <a href="usuarios.php" class="volver"><i class="fas fa-arrow-left"></i> Usuarios</a>
        <div class="titulo"><h1>Crear cuenta</h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span><?= e($error) ?></span></p><?php endif; ?>

        <form method="POST" class="formulario angosto">
            <?= csrf_campo() ?>
            <section class="panel campos">
                <label>Nombre completo
                    <input type="text" name="nombre" maxlength="100" required autocomplete="off" value="<?= e($cuenta['nombre']) ?>">
                </label>
                <label>Correo
                    <input type="email" name="email" maxlength="100" required autocomplete="off" value="<?= e($cuenta['email']) ?>">
                </label>
                <label>Usuario
                    <input type="text" name="usuario" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" title="Letras sin acento, números, punto o guion" required autocomplete="off" autocapitalize="none" value="<?= e($cuenta['usuario']) ?>" placeholder="Ej: juanperez">
                    <small>Con esto o con el correo inicia sesión.</small>
                </label>
                <fieldset class="opciones">
                    <legend>Rol</legend>
                    <?php foreach (Auth::ROLES as $clave => [$nombre, $detalle]): ?>
                    <label><input type="radio" name="rol" value="<?= $clave ?>" required<?= $clave === $cuenta['rol'] ? ' checked' : '' ?>> <span><strong><?= $nombre ?></strong> <small><?= e(mb_strtoupper(mb_substr($detalle, 0, 1)) . mb_substr($detalle, 1)) ?>.</small></span></label>
                    <?php endforeach; ?>
                </fieldset>
            </section>
            <div class="guardar">
                <button type="submit" class="boton">Crear cuenta</button>
                <a href="usuarios.php" class="boton-suave">Cancelar</a>
                <p class="nota">Se genera una contraseña temporal. La persona elige la suya la primera vez que entra.</p>
            </div>
        </form>
