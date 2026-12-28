    <section class="section-texto">
        <div class="container compra">
            <a href="tienda.php#mi-pedido" class="producto-volver"><i class="fas fa-arrow-left"></i> Volver al carrito</a>
            <h1>Finalizar compra</h1>
            <?php if ($error): ?><p class="cuenta-aviso mal" role="alert"><?= e($error) ?></p><?php endif; ?>

            <form action="comprar.php" method="POST" class="compra-grilla" id="compra">
                <?= csrf_campo() ?>
                <input type="hidden" name="version" value="<?= $version ?>">
                <div>
                    <div class="cuenta-bloque compra-entrega">
                        <h2>Te lo llevamos nosotros</h2>
                        <p><i class="fas fa-truck"></i> <span><?= nl2br(e(ajuste('compra_entrega'))) ?></span></p>
                        <div class="compra-mapa" hidden>
                            <p class="compra-nota">Para facilitar la entrega, podés marcar en el mapa dónde estás.</p>
                            <div class="compra-mapa-botones">
                                <button type="button" class="btn cuenta-suave" data-mapa="aca"><i class="fas fa-location-arrow"></i> Usar mi ubicación</button>
                                <button type="button" class="btn cuenta-suave" data-mapa="abrir"><i class="fas fa-map-marked-alt"></i> Marcar en el mapa</button>
                                <button type="button" class="btn cuenta-suave" data-mapa="quitar" hidden><i class="fas fa-times"></i> Quitar el punto</button>
                            </div>
                            <p class="compra-mapa-estado" role="status"></p>
                            <div class="compra-mapa-lienzo" hidden></div>
                            <input type="hidden" name="latitud" value="<?= e($datos['latitud']) ?>">
                            <input type="hidden" name="longitud" value="<?= e($datos['longitud']) ?>">
                        </div>
                    </div>

                    <fieldset class="cuenta-bloque">
                        <legend>Tus datos</legend>
                        <div class="cuenta-dos">
                            <div class="form-group">
                                <label for="compra-nombre">Nombre *</label>
                                <input type="text" id="compra-nombre" name="nombre" maxlength="100" autocomplete="name" required value="<?= e($datos['nombre']) ?>">
                            </div>
                            <div class="form-group">
                                <label for="compra-telefono">Teléfono *</label>
                                <input type="tel" id="compra-telefono" name="telefono" maxlength="50" autocomplete="tel" required placeholder="0981 123 456" pattern="(\D*\d){6,}\D*" title="Escribí tu número completo" value="<?= e($datos['telefono']) ?>">
                                <?php if (($_SESSION['usuario_telefono'] ?? '') === ''): ?><small>Queda guardado en Mi cuenta para tu próxima compra.</small><?php endif; ?>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="cuenta-bloque">
                        <legend>¿Cómo querés pagar?</legend>
                        <label class="opcion">
                            <input type="radio" name="pago" value="giro" checked>
                            <i class="fas fa-money-bill-wave"></i>
                            <span><strong>Giro o transferencia</strong> <small><?= $medios ? e(str_replace(' o Giro', ' o giro', implode(' o ', $medios))) . '. Al confirmar te mostramos adónde enviarlo, y tenés ' . Pedidos::DIAS_PARA_PAGAR . ' días para hacerlo y subir el comprobante.' : 'Te guardamos los productos ' . Pedidos::DIAS_PARA_PAGAR . ' días. En la página de tu pedido vas a ver adónde enviarlo, y ahí subís el comprobante.' ?></small></span>
                        </label>
                        <?php if (Pagos::ANUNCIAR_EN_LINEA): ?>
                        <label class="opcion no-disponible">
                            <input type="radio" name="pago" value="en-linea" disabled>
                            <i class="fas fa-credit-card"></i>
                            <span><strong>Pagar en línea</strong> <small>Con tarjeta o QR. Se confirma al instante, sin comprobante.</small></span>
                            <b class="pronto">Próximamente</b>
                        </label>
                        <?php endif; ?>
                    </fieldset>
                </div>

                <aside class="cuenta-bloque compra-resumen">
                    <h2>Tu compra</h2>
                    <ul>
                        <?php foreach ($productos as $nombre => $p): ?>
                        <li><strong><?= $p['cantidad'] ?></strong> <span><?= e($nombre) ?></span> <span><?= guaranies($p['cantidad'] * $p['precio']) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <dl><div class="total"><dt>Total</dt><dd><?= guaranies(Pedidos::total($productos)) ?></dd></div></dl>
                    <?php if (ajuste('compra_impuestos') !== ''): ?><p class="compra-nota"><?= e(ajuste('compra_impuestos')) ?></p><?php endif; ?>
                    <?= casilla_datos('atender mi pedido') ?>
                    <button type="submit" class="btn btn-main btn-full">Confirmar pedido</button>
                    <p class="compra-nota">Al confirmar aceptás las <a href="condiciones.php" target="_blank">condiciones de compra</a>. Todavía no se te cobra nada.</p>
                </aside>
            </form>
        </div>
    </section>
