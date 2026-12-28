        <a href="categorias.php" class="volver"><i class="fas fa-arrow-left"></i> Categorías</a>
        <div class="titulo"><h1><?= $id ? 'Editar categoría' : 'Agregar categoría' ?></h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span><?= e($error) ?></span></p><?php endif; ?>

        <form method="POST" class="formulario angosto" data-cambios>
            <?= csrf_campo() ?>
            <section class="panel campos">
                <label>Nombre
                    <input type="text" name="nombre" maxlength="50" required value="<?= e($categoria['nombre']) ?>" placeholder="Ej: Bretes">
                </label>
                <label>Descripción
                    <textarea name="descripcion" maxlength="500" rows="3" required><?= e($categoria['descripcion']) ?></textarea>
                </label>
                <fieldset class="iconos">
                    <legend>Ícono</legend>
                    <?php foreach ($iconos as $valor => $nombre): ?>
                    <label title="<?= $nombre ?>"><input type="radio" name="icono" value="<?= $valor ?>" aria-label="<?= $nombre ?>"<?= $valor === $categoria['icono'] ? ' checked' : '' ?>> <i class="fas <?= $valor ?>"></i></label>
                    <?php endforeach; ?>
                </fieldset>
                <label class="medio">Orden (opcional)
                    <input type="number" name="orden" min="0" max="999999" value="<?= e((string) $categoria['orden']) ?>">
                    <small>Los números más bajos aparecen primero.</small>
                </label>
                <label class="interruptor"><input type="checkbox" name="activo"<?= $categoria['activo'] ? ' checked' : '' ?>> Mostrar en el sitio</label>
            </section>
            <div class="guardar">
                <button type="submit" class="boton">Guardar</button>
                <a href="categorias.php" class="boton-suave">Cancelar</a>
                <?php if ($id && $cantidad === 0): ?><button type="button" form="eliminar" class="boton-peligro" data-pregunta="<?= e('¿Eliminar la categoría ' . $categoria['nombre'] . '?') ?>"><i class="fas fa-trash"></i> Eliminar</button><?php endif; ?>
            </div>
        </form>

        <?php if ($id && $cantidad === 0): ?>
        <form method="POST" id="eliminar">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="eliminar">
        </form>
        <?php endif; ?>
