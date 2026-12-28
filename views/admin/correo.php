<?php
[$clase, $icono, $titulo, $detalle] = match (true) {
    !$cuenta          => ['falta', 'fa-minus', 'Todavía no está puesto', 'Quien olvida su contraseña tiene que escribirles por WhatsApp. Con un Gmail, la recupera solo.'],
    !$estado          => ['bien', 'fa-check', 'Está puesto', 'Todavía no mandó ningún correo. Tocá Probar para ver que ande.'],
    $estado['bien']   => ['bien', 'fa-check', 'Funciona', 'El último control salió bien el ' . date('d/m/Y', $estado['fecha']) . ' a las ' . date('H:i', $estado['fecha']) . '. No tenés que hacer nada.'],
    $estado['motivo'] === 'clave' => ['mal', 'fa-times', 'Dejó de funcionar', 'Google ya no acepta la clave. Pasa cuando alguien cambia la contraseña de ese Gmail o apaga la verificación en dos pasos. Se arregla creando otra clave, acá abajo.'],
    $estado['motivo'] === 'conexion' => ['mal', 'fa-times', 'No pudo conectar con Gmail', 'Puede ser internet. Esperá unos minutos y tocá Probar.'],
    default           => ['mal', 'fa-times', 'El último correo no salió', 'Gmail lo rechazó. Puede ser que hoy se hayan mandado demasiados. Probá de nuevo mañana.'],
};
$abierto = $error !== '' || !$cuenta || ($estado['motivo'] ?? '') === 'clave';
?>
        <div class="titulo">
            <div>
                <h1>Correo</h1>
                <p>El Gmail que manda el código a los clientes que olvidan su contraseña.</p>
            </div>
        </div>

        <section class="panel correo-estado <?= $clase ?>">
            <span class="correo-icono"><i class="fas <?= $icono ?>"></i></span>
            <div>
                <h2><?= $titulo ?></h2>
                <?php if ($cuenta): ?><p class="correo-cuenta"><?= e($cuenta['usuario']) ?></p><?php endif; ?>
                <p><?= $detalle ?></p>
            </div>
            <?php if ($cuenta): ?>
            <form method="POST">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="probar">
                <button type="submit" class="boton-suave" title="Te manda un correo de prueba a <?= e($_SESSION['usuario_email']) ?>"><i class="fas fa-paper-plane"></i> Probar</button>
            </form>
            <?php endif; ?>
        </section>

        <?php if ($error): ?><p class="aviso aviso-error" role="alert"><i class="fas fa-exclamation-circle"></i> <span><?= e($error) ?></span></p><?php endif; ?>

        <details class="correo-cambiar"<?= $abierto ? ' open' : '' ?>>
            <summary><?= $cuenta ? 'Cambiar el Gmail o la clave' : 'Poner el Gmail' ?></summary>
            <form method="POST" class="panel">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="guardar">
                <ol class="correo-pasos">
                    <li>
                        <h3>Elegí el Gmail</h3>
                        <p>Conviene uno de la empresa que nadie use a diario: si alguien le cambia la contraseña, los códigos dejan de salir.</p>
                        <label>Gmail
                            <input type="email" name="usuario" maxlength="100" required autocomplete="off" value="<?= e($usuario) ?>">
                        </label>
                    </li>
                    <li>
                        <h3>Activá la verificación en dos pasos</h3>
                        <p>Google la pide para dejar mandar correos. Si ya la tenés activada, seguí al paso 3.</p>
                        <a href="https://myaccount.google.com/signinoptions/twosv" target="_blank" rel="noopener" class="boton-suave">Abrir en Google <i class="fas fa-external-link-alt"></i></a>
                    </li>
                    <li>
                        <h3>Creá la clave</h3>
                        <p>En la página que se abre, escribí un nombre, por ejemplo Bretes y Cepos, y tocá <strong>Crear</strong>. Google te muestra 16 letras: copialas. Se ven una sola vez.</p>
                        <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener" class="boton-suave">Abrir en Google <i class="fas fa-external-link-alt"></i></a>
                    </li>
                    <li>
                        <h3>Pegala acá</h3>
                        <label>Las 16 letras que te mostró Google
                            <input type="password" name="clave" required autocomplete="new-password" spellcheck="false" pattern="\s*([A-Za-z]\s*){16}" title="Son 16 letras, con o sin espacios">
                            <small>No es la contraseña con la que entrás a Gmail.</small>
                        </label>
                        <button type="submit" class="boton">Comprobar y guardar</button>
                    </li>
                </ol>
            </form>
        </details>
