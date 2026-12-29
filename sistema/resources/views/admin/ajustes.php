<?php
$faltan = Ajustes::faltan();
// Una dirección corta para cada grupo, para llegar desde el índice
$anclas = [];
foreach (array_keys($grupos) as $grupo) {
    $anclas[$grupo] = strtolower(strtok(strtr($grupo, ['é' => 'e']), ' '));
}
?>
        <div class="titulo">
            <div>
                <h1>Datos del sitio</h1>
                <p>Los textos, fotos y datos de contacto que se ven en el sitio. Si dejás un texto vacío, vuelve el original.</p>
            </div>
        </div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span><?= e($error) ?></span></p><?php endif; ?>
        <?php if (!Pagos::medios()): ?><p class="aviso aviso-falta"><i class="fas fa-wallet"></i> <span>El cliente no sabe adónde pagar hasta que cargues tu cuenta o tu línea en <a href="#pago" class="enlace">Pago en la Tienda</a>. Los pedidos sin pagar se cancelan solos a los <?= Pedidos::DIAS_PARA_PAGAR ?> días.</span></p><?php endif; ?>
        <?php if ($faltan): ?><p class="aviso aviso-falta"><i class="fas fa-file-signature"></i> <span>Para vender en línea falta completar: <?= e(implode(', ', $faltan)) ?>.</span></p><?php endif; ?>

        <div class="con-indice">
            <nav class="indice" aria-label="Partes de esta página">
                <?php foreach ($grupos as $grupo => $campos): ?>
                <?php $vacios = count(array_intersect_key($faltan, $campos)); ?>
                <a href="#<?= $anclas[$grupo] ?>"><?= e($grupo) ?><?php if ($vacios): ?> <span class="cantidad" title="Datos que faltan"><?= $vacios ?></span><?php endif; ?></a>
                <?php endforeach; ?>
            </nav>
            <form method="POST" enctype="multipart/form-data" class="formulario" data-cambios>
                <?= csrf_campo() ?>
                <?php foreach ($grupos as $grupo => $campos): ?>
                <section class="panel campos" id="<?= $anclas[$grupo] ?>">
                    <h2><?= e($grupo) ?></h2>
                    <?php foreach ($campos as $clave => $campo): ?>
                        <?php if ($campo['tipo'] === 'imagen'): ?>
                            <div class="campo-foto">
                                <p><?= e($campo['etiqueta']) ?></p>
                                <img data-foto src="../assets/img/<?= e($valores[$clave]) ?>" alt="<?= e($campo['etiqueta']) ?> actual">
                                <div class="zona" data-mb="<?= Imagenes::MB ?>">
                                    <input type="file" name="<?= $clave ?>" accept="image/jpeg,image/png,image/webp" aria-label="Cambiar <?= e(mb_strtolower($campo['etiqueta'])) ?>">
                                    <p><i class="fas fa-camera"></i> <strong data-elegido>Cambiar la foto</strong> <small>JPG, PNG o WEBP, hasta <?= Imagenes::MB ?> MB. <?= e($campo['ayuda'] ?? '') ?></small></p>
                                </div>
                                <?php if ($valores[$clave] !== $campo['defecto']): ?>
                                    <label class="casilla"><input type="checkbox" name="original[<?= $clave ?>]"> Volver a la foto original</label>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <label<?= $campo['max'] <= 10 ? ' class="tercio"' : ($campo['max'] <= 60 ? ' class="medio"' : '') ?>><span><?= e($campo['etiqueta']) ?><?php if (isset($faltan[$clave])): ?> <span class="estado pendiente">Falta</span><?php endif; ?></span>
                                <?php if ($campo['tipo'] === 'parrafo'): ?>
                                    <textarea name="<?= $clave ?>" maxlength="<?= $campo['max'] ?>" rows="<?= $campo['max'] > 1000 ? 9 : ($campo['max'] <= 120 ? 2 : 3) ?>"><?= e($valores[$clave]) ?></textarea>
                                <?php else: ?>
                                    <input type="<?= ['telefono' => 'tel', 'correo' => 'email'][$campo['tipo']] ?? 'text' ?>" name="<?= $clave ?>" maxlength="<?= $campo['max'] ?>" value="<?= e($valores[$clave]) ?>">
                                <?php endif; ?>
                                <?php if (isset($campo['ayuda'])): ?><small><?= e($campo['ayuda']) ?></small><?php endif; ?>
                            </label>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </section>
                <?php endforeach; ?>
                <div class="guardar">
                    <button type="submit" class="boton">Guardar cambios</button>
                </div>
            </form>
        </div>
