        <div class="titulo"><h1><?= $id ? 'Editar producto' : 'Agregar producto' ?></h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><?= e($error) ?></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="ficha">
            <?= csrf_campo() ?>
            <label>Categoría
                <select name="categoria_id" required>
                    <option value="">Elegí una categoría</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"<?= $c['id'] == $producto['categoria_id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Nombre completo
                <input type="text" name="nombre" maxlength="100" required value="<?= e($producto['nombre']) ?>" placeholder="Ej: Cepo Modelo E">
                <small>Aparece en el carrito y en el mensaje de WhatsApp.</small>
            </label>
            <label>Título en la tarjeta
                <input type="text" name="titulo" maxlength="100" required value="<?= e($producto['titulo']) ?>" placeholder="Ej: MODELO E">
            </label>
            <label>Descripción (opcional)
                <textarea name="descripcion" maxlength="500" rows="3" placeholder="Medidas, materiales, capacidad..."><?= e($producto['descripcion']) ?></textarea>
            </label>
            <label>Foto
                <?php if (Imagenes::existe($producto['imagen'])): ?>
                    <img class="foto-actual" src="../assets/img/productos/<?= e(rawurlencode($producto['imagen'])) ?>" alt="Foto actual">
                <?php endif; ?>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
                <small>JPG, PNG o WEBP, hasta 5 MB.<?= Imagenes::existe($producto['imagen']) ? ' Si no elegís otra, queda la actual.' : '' ?></small>
            </label>
            <label>Orden (opcional)
                <input type="number" name="orden" min="0" max="999999" value="<?= e((string) $producto['orden']) ?>">
                <small>Los números más bajos aparecen primero.</small>
            </label>
            <label class="casilla"><input type="checkbox" name="activo"<?= $producto['activo'] ? ' checked' : '' ?>> Mostrar en el sitio</label>
            <div class="acciones">
                <button type="submit" class="boton">Guardar</button>
                <a href="index.php" class="enlace">Cancelar</a>
            </div>
        </form>

        <?php if ($id): ?>
        <form method="POST" class="eliminar" onsubmit="return confirm('¿Eliminar este producto? No se puede deshacer.')">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="eliminar">
            <button type="submit" class="boton-peligro"><i class="fas fa-trash"></i> Eliminar producto</button>
        </form>
        <?php endif; ?>
