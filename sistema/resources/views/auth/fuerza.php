<?php
/**
 * Dice si la contraseña nueva es segura mientras se escribe (login.js).
 * Recibe $campo, el id del campo, y $datos de la persona que no estén en el mismo formulario.
 */
?>
<div class="fuerza" data-campo="<?= e($campo) ?>" data-datos="<?= e(json_encode($datos)) ?>" data-comunes="<?= e(json_encode(Clave::COMUNES)) ?>">
    <div class="fuerza-barra" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <p class="fuerza-texto" id="<?= e($campo) ?>-fuerza" role="status">Combiná mayúsculas y números.</p>
    <ul class="fuerza-reglas">
        <li>8 caracteres o más</li>
        <li>Una mayúscula</li>
        <li>Un número</li>
        <li>Difícil de adivinar</li>
    </ul>
</div>
