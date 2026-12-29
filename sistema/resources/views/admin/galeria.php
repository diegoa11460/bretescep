        <div class="titulo">
            <div>
                <h1>Galería <small><?= count($fotos) ?></small></h1>
                <p>Fotos de obras hechas. La descripción se ve debajo de cada foto. Las que marques salen también en el carrusel del inicio.</p>
            </div>
        </div>
        <form method="POST" enctype="multipart/form-data" class="panel subir">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="subir">
            <div class="zona" data-mb="<?= Imagenes::MB ?>">
                <input type="file" name="fotos[]" multiple required accept="image/jpeg,image/png,image/webp" aria-label="Elegir fotos para la galería">
                <p><i class="fas fa-images"></i> <strong data-elegido>Arrastrá fotos acá o tocá para elegirlas</strong> <small>Podés elegir varias. JPG, PNG o WEBP, hasta <?= Imagenes::MB ?> MB cada una.</small></p>
            </div>
            <button type="submit" class="boton"><i class="fas fa-upload"></i> Subir fotos</button>
        </form>
        <?php if (!$fotos): ?><p class="vacio">Todavía no hay fotos. Subí la primera.</p><?php endif; ?>
        <div class="fotos">
            <?php foreach ($fotos as $foto): ?>
                <form method="POST" class="panel foto">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $foto['id'] ?>">
                    <img src="../assets/img/galeria/<?= e(rawurlencode($foto['imagen'])) ?>" alt="<?= e($foto['descripcion'] ?: 'Foto sin descripción') ?>" loading="lazy">
                    <div class="campos">
                        <label>Descripción <input type="text" name="descripcion" maxlength="150" value="<?= e($foto['descripcion']) ?>" placeholder="Ej: Corral en Quiindy, 2026"></label>
                        <label>Orden <input type="number" name="orden" min="0" max="999999" value="<?= (int) $foto['orden'] ?>"></label>
                        <label class="interruptor"><input type="checkbox" name="en_portada"<?= $foto['en_portada'] ? ' checked' : '' ?>> Mostrar en el carrusel del inicio</label>
                        <div class="acciones">
                            <button name="accion" value="guardar" class="boton-suave">Guardar</button>
                            <button type="button" name="accion" value="eliminar" formnovalidate class="boton-icono" aria-label="Eliminar esta foto" title="Eliminar foto" data-pregunta="¿Eliminar esta foto?"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
