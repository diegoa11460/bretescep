        <div class="titulo"><h1><?= $id ? 'Editar categoría' : 'Agregar categoría' ?></h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><?= e($error) ?></p><?php endif; ?>

        <form method="POST" class="ficha">
            <?= csrf_campo() ?>
            <label>Nombre
                <input type="text" name="nombre" maxlength="50" required value="<?= e($categoria['nombre']) ?>" placeholder="Ej: Bretes">
            </label>
            <label>Descripción
                <textarea name="descripcion" maxlength="500" rows="3" required><?= e($categoria['descripcion']) ?></textarea>
            </label>
            <label>Ícono
                <select name="icono">
                    <?php foreach ($iconos as $valor => $nombre): ?>
                        <option value="<?= $valor ?>"<?= $valor === $categoria['icono'] ? ' selected' : '' ?>><?= $nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Orden (opcional)
                <input type="number" name="orden" min="0" max="999999" value="<?= e((string) $categoria['orden']) ?>">
                <small>Los números más bajos aparecen primero.</small>
            </label>
            <label class="casilla"><input type="checkbox" name="activo"<?= $categoria['activo'] ? ' checked' : '' ?>> Mostrar en el sitio</label>
            <div class="acciones">
                <button type="submit" class="boton">Guardar</button>
                <a href="categorias.php" class="enlace">Cancelar</a>
            </div>
        </form>

        <?php if ($id && $cantidad === 0): ?>
        <form method="POST" class="eliminar" onsubmit="return confirm('¿Eliminar esta categoría? No se puede deshacer.')">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="eliminar">
            <button type="submit" class="boton-peligro"><i class="fas fa-trash"></i> Eliminar categoría</button>
        </form>
        <?php endif; ?>
