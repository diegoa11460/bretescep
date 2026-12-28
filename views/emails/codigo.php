<?php /** Código para cambiar la contraseña. Con $codigo vacío avisa que la cuenta entra con Google. Los estilos van en cada etiqueta: algunos correos ignoran <style>. */ ?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Tu cuenta de Bretes y Cepos Paraguay</title></head>
<body style="margin:0;padding:24px 12px;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#1e293b;">
    <div style="max-width:480px;margin:0 auto;background:#ffffff;border:1px solid #cbd5e1;border-radius:10px;overflow:hidden;">
        <div style="background:#057C3E;border-bottom:4px solid #E0D205;padding:20px;text-align:center;color:#ffffff;font-size:18px;font-weight:800;">BRETES Y CEPOS PARAGUAY</div>
        <div style="padding:26px 24px;font-size:16px;line-height:1.55;">
            <p style="margin:0 0 14px;">Hola, <?= e($nombre) ?>:</p>
            <?php if ($codigo === ''): ?>
            <p style="margin:0;">Pidieron cambiar la contraseña de tu cuenta, pero <strong>tu cuenta entra con Google</strong> y no tiene contraseña. Para entrar, tocá el botón de Google en la página.</p>
            <?php else: ?>
            <p style="margin:0 0 18px;">Este es tu código para cambiar la contraseña:</p>
            <p style="margin:0 0 18px;padding:14px;background:#E9F9A7;border-radius:8px;text-align:center;font:800 32px Consolas,monospace;letter-spacing:8px;color:#035c2e;"><?= e($codigo) ?></p>
            <p style="margin:0 0 14px;">Vence en <?= Recuperar::MINUTOS ?> minutos. <strong>No se lo pases a nadie</strong>, tampoco a nosotros.</p>
            <p style="margin:0;color:#475569;font-size:14px;">¿No lo pediste vos? No hagas nada: tu contraseña sigue igual.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
