        <div class="titulo"><h1>Galería <small><?= count($fotos) ?></small></h1></div>
        <form method="POST" enctype="multipart/form-data" class="subir">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="subir">
            <label>Agregar fotos
                <input type="file" name="fotos[]" multiple required accept="image/jpeg,image/png,image/webp">
                <small>Podés elegir varias. JPG, PNG o WEBP, hasta 5 MB cada una.</small>
            </label>
            <button type="submit" class="boton"><i class="fas fa-upload"></i> Subir fotos</button>
        </form>
        <?php if (!$fotos): ?><p class="vacio">Todavía no hay fotos. Subí la primera.</p><?php endif; ?>
        <div class="fotos">
            <?php foreach ($fotos as $foto): ?>
                <form method="POST" class="foto">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $foto['id'] ?>">
                    <img src="../assets/img/galeria/<?= e(rawurlencode($foto['imagen'])) ?>" alt="<?= e($foto['descripcion'] ?: 'Foto sin descripción') ?>" loading="lazy">
                    <label>Descripción <input type="text" name="descripcion" maxlength="150" value="<?= e($foto['descripcion']) ?>" placeholder="Ej: Corral en Quiindy, 2026"></label>
                    <label>Orden <input type="number" name="orden" min="0" max="999999" value="<?= (int) $foto['orden'] ?>"></label>
                    <label class="casilla"><input type="checkbox" name="en_portada"<?= $foto['en_portada'] ? ' checked' : '' ?>> Mostrar en el carrusel del inicio</label>
                    <div class="acciones">
                        <button name="accion" value="guardar" class="boton-suave">Guardar</button>
                        <button name="accion" value="eliminar" class="boton-peligro" onclick="return confirm('¿Eliminar esta foto? No se puede deshacer.')">Eliminar</button>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
