        <div class="titulo"><h1>Datos del sitio</h1></div>
        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><?= e($error) ?></p><?php endif; ?>

        <?php $faltan = array_column(array_filter(Ajustes::campos(), fn($campo, $clave) => !empty($campo['falta']) && ajuste($clave) === '', ARRAY_FILTER_USE_BOTH), 'etiqueta'); ?>
        <?php if ($faltan): ?><p class="aviso aviso-falta">Para vender en línea falta completar: <?= e(implode(', ', $faltan)) ?>.</p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="ajustes">
            <?= csrf_campo() ?>
            <?php foreach ($grupos as $grupo => $campos): ?>
            <section class="ficha">
                <h2><?= e($grupo) ?></h2>
                <?php foreach ($campos as $clave => $campo): ?>
                    <?php if ($campo['tipo'] === 'imagen'): ?>
                        <label><?= e($campo['etiqueta']) ?>
                            <img class="foto-actual" src="../assets/img/<?= e($valores[$clave]) ?>" alt="Foto actual">
                            <input type="file" name="<?= $clave ?>" accept="image/jpeg,image/png,image/webp">
                            <small>JPG, PNG o WEBP, hasta 5 MB. <?= e($campo['ayuda'] ?? '') ?></small>
                        </label>
                        <?php if ($valores[$clave] !== $campo['defecto']): ?>
                            <label class="casilla"><input type="checkbox" name="original[<?= $clave ?>]"> Volver a la foto original</label>
                        <?php endif; ?>
                    <?php else: ?>
                        <label><?= e($campo['etiqueta']) ?>
                            <?php if ($campo['tipo'] === 'parrafo'): ?>
                                <textarea name="<?= $clave ?>" maxlength="<?= $campo['max'] ?>" rows="<?= $campo['max'] > 1000 ? 9 : 3 ?>"><?= e($valores[$clave]) ?></textarea>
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
                <p class="nota">Si dejás un texto vacío, vuelve el original.</p>
            </div>
        </form>
