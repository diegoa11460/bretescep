<?php
/** Atributos del botón de borrar una categoría. Con productos no se puede: el botón explica por qué. Recibe $nombre y $productos, cuántos tiene. */
if ($productos): ?>
data-impide data-pregunta="<?= e("No se puede eliminar $nombre") ?>" data-detalle="<?= e('Tiene ' . ($productos === 1 ? '1 producto. Primero eliminalo o pasalo' : "$productos productos. Primero eliminalos o pasalos") . ' a otra categoría. Si solo querés que no se vea en el sitio, apagá “Mostrar en el sitio” al editarla.') ?>"
<?php else: ?>
data-pregunta="<?= e("¿Eliminar la categoría $nombre?") ?>"
<?php endif; ?>
