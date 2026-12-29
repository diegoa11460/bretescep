<?php
$tiene_foto = Imagenes::existe($producto['imagen']);
$precio     = is_int($producto['precio']) ? number_format($producto['precio'], 0, ',', '.') : (string) $producto['precio'];
?>
        <a href="<?= $lista ?>" class="volver"><i class="fas fa-arrow-left"></i> <?= $tienda ? 'Tienda' : 'Equipamientos' ?></a>
        <div class="titulo"><h1><?= $id ? e($producto['nombre'] ?: $titulo) : e($titulo) ?></h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span><?= e($error) ?></span></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="formulario con-vista" data-cambios>
            <?= csrf_campo() ?>
            <div class="secciones">
                <section class="panel campos">
                    <h2>Producto</h2>
                    <label>Categoría
                        <select name="categoria_id" required>
                            <option value="">Elegí una categoría</option>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" data-etiqueta="<?= e($c['etiqueta']) ?>"<?= $c['id'] == $producto['categoria_id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Nombre completo
                        <input type="text" name="nombre" maxlength="100" required value="<?= e($producto['nombre']) ?>" placeholder="Ej: Cepo Modelo E">
                        <small>Aparece en el carrito, en los pedidos y en los mensajes de WhatsApp.</small>
                    </label>
                    <label>Título en la tarjeta
                        <input type="text" name="titulo" maxlength="100" required value="<?= e($producto['titulo']) ?>" placeholder="Ej: MODELO E">
                    </label>
                    <label>Descripción (opcional)
                        <textarea name="descripcion" maxlength="500" rows="3" placeholder="Medidas, materiales, capacidad..."><?= e($producto['descripcion']) ?></textarea>
                    </label>
                </section>

                <section class="panel campos">
                    <h2>Precio y stock</h2>
                    <label class="medio">Precio en guaraníes<?= $tienda ? '' : ' (opcional)' ?>
                        <input type="text" name="precio"<?= $tienda && !$id ? ' required' : '' ?> inputmode="numeric" maxlength="20" value="<?= e($precio) ?>" placeholder="Ej: 1.500.000">
                        <small><?= $tienda ? ($id ? 'Si lo borrás, el producto pasa a Equipamientos.' : 'Por unidad, sin el descuento.') : 'Si le ponés precio, pasa a la Tienda.' ?></small>
                    </label>
                    <label class="medio">Descuento % (opcional)
                        <input type="number" name="descuento" min="0" max="<?= Catalogo::DESCUENTO_MAXIMO ?>" inputmode="numeric" value="<?= e((string) $producto['descuento']) ?>" placeholder="Ej: 30">
                        <small data-rebaja data-vacio="En la Tienda se ve el precio original tachado y el nuevo. Vacío: sin descuento.">En la Tienda se ve el precio original tachado y el nuevo. Vacío: sin descuento.</small>
                    </label>
                    <label class="medio">Cantidad disponible (solo Tienda)
                        <input type="number" name="stock" min="0" max="999999" value="<?= e((string) $producto['stock']) ?>" placeholder="Ej: 5">
                        <small>Baja sola con cada pedido. En 0 se muestra como Agotado. Vacío: no se controla.</small>
                    </label>
                    <input type="hidden" name="stock_anterior" value="<?= e(isset($_POST['stock_anterior']) ? campo('stock_anterior') : (string) $producto['stock']) ?>">
                </section>

                <section class="panel campos">
                    <h2>En el sitio</h2>
                    <label class="interruptor"><input type="checkbox" name="activo"<?= $producto['activo'] ? ' checked' : '' ?>> Mostrar en el sitio</label>
                    <label class="medio">Orden (opcional)
                        <input type="number" name="orden" min="0" max="999999" value="<?= e((string) $producto['orden']) ?>">
                        <small>Los números más bajos aparecen primero.</small>
                    </label>
                </section>
            </div>

            <aside>
                <section class="panel campos">
                    <h2>Foto</h2>
                    <div class="zona" id="foto" data-mb="<?= Imagenes::MB ?>">
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" aria-label="Elegir la foto del producto">
                        <p><i class="fas fa-camera"></i> <strong data-elegido><?= $tiene_foto ? 'Cambiar la foto' : 'Arrastrá una foto acá o tocá para elegirla' ?></strong> <small>JPG, PNG o WEBP, hasta <?= Imagenes::MB ?> MB.<?= $tiene_foto ? ' Si no elegís otra, queda la actual.' : '' ?></small></p>
                    </div>
                </section>
                <section class="vista-previa">
                    <h2>Así se ve en <span data-donde><?= $tienda ? 'la Tienda' : 'Equipamientos' ?></span></h2>
                    <div class="tarjeta" aria-hidden="true">
                        <img data-foto alt=""<?= $tiene_foto ? ' src="../assets/img/productos/' . e(rawurlencode($producto['imagen'])) . '"' : ' hidden' ?>>
                        <div class="tarjeta-sin-foto"<?= $tiene_foto ? ' hidden' : '' ?>><i class="fas fa-camera"></i> Foto próximamente</div>
                        <b class="tarjeta-descuento" data-descuento></b>
                        <div class="tarjeta-info">
                            <span data-etiqueta></span>
                            <p data-titulo></p>
                            <s data-antes></s>
                            <strong data-precio></strong>
                            <small data-stock></small>
                            <small data-descripcion></small>
                        </div>
                        <span class="tarjeta-boton" data-boton></span>
                    </div>
                    <p class="nota" data-oculto hidden>Está oculto: no aparece en el sitio.</p>
                </section>
            </aside>

            <div class="guardar">
                <button type="submit" class="boton">Guardar</button>
                <a href="<?= $lista ?>" class="boton-suave">Cancelar</a>
                <?php if ($id): ?><button type="button" form="eliminar" class="boton-peligro" data-pregunta="<?= e('¿Eliminar ' . $producto['nombre'] . '?') ?>"><i class="fas fa-trash"></i> Eliminar</button><?php endif; ?>
            </div>
        </form>

        <?php if ($id): ?>
        <form method="POST" id="eliminar">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="eliminar">
        </form>
        <?php endif; ?>
