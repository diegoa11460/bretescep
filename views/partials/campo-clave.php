<?php
/**
 * Campo de contraseña con el botón para verla. Recibe $campo (id), $nombre y $etiqueta.
 * Con $nueva dice si es segura, con $datos de la persona; con $repite avisa si no coincide con ese otro campo.
 */
$nueva  ??= false;
$repite ??= null;
$ayuda  = $nueva ? "$campo-fuerza" : ($repite ? "$campo-aviso" : null);
?>
<div class="form-group">
    <label for="<?= e($campo) ?>"><?= e($etiqueta) ?> *</label>
    <div class="pass-input-wrapper">
        <input type="password" id="<?= e($campo) ?>" name="<?= e($nombre) ?>"<?= $nueva ? ' placeholder="Usá mayúsculas y números" minlength="8"' : '' ?><?= $repite ? ' data-repite="' . e($repite) . '"' : '' ?> autocomplete="<?= $nueva || $repite ? 'new-password' : 'current-password' ?>"<?= $ayuda ? ' aria-describedby="' . e($ayuda) . '"' : '' ?> required>
        <button type="button" class="btn-toggle-pass" aria-label="Mostrar contraseña"><i class="fas fa-eye"></i></button>
    </div>
    <?php if ($nueva): ?><?php vista('auth/fuerza', ['campo' => $campo, 'datos' => $datos]); ?><?php endif; ?>
    <?php if ($repite): ?><p class="pass-aviso" id="<?= e($ayuda) ?>" role="status"></p><?php endif; ?>
</div>
