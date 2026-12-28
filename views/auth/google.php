<?php /** Botón de Google con su aviso de datos personales. Recibe $texto. */ ?>
<a href="google-callback.php" class="btn-google">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="">
    <?= e($texto) ?>
</a>
<p class="nota-privacidad">Si seguís con Google, aceptás que guardemos tu nombre y tu correo para tu cuenta. <a href="privacidad.php">Cómo los cuidamos</a></p>
