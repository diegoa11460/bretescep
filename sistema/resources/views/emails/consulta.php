<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Consulta - Bretes y Cepos PY</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 20px; color: #1e293b; }
        .card { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .header { background: #057C3E; color: #ffffff; padding: 24px 20px; text-align: center; border-bottom: 4px solid #E0D205; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: 0.5px; }
        .header p { margin: 6px 0 0; color: #E9F9A7; font-size: 14px; font-weight: 600; }
        .body { padding: 28px 24px; }
        .campo { margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; }
        .campo:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .campo-label { font-size: 12px; font-weight: bold; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .campo-valor { font-size: 16px; color: #0f172a; font-weight: 600; }
        .mensaje-box { background: #f8fafc; border-left: 4px solid #057C3E; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; padding: 14px 16px; border-radius: 6px; font-size: 15px; line-height: 1.6; color: #334155; margin-top: 6px; }
        .footer { background: #f8fafc; text-align: center; padding: 16px 20px; font-size: 13px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
        .badge { display: inline-block; background: #E0D205; color: #111111; font-weight: 800; padding: 4px 10px; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h1>BRETES Y CEPOS PARAGUAY</h1>
            <p>Nueva consulta recibida desde el sitio web</p>
        </div>
        <div class="body">
            <div class="campo">
                <div class="campo-label">Cliente / Remitente:</div>
                <div class="campo-valor"><?= htmlspecialchars($nombre) ?></div>
            </div>
            <div class="campo">
                <div class="campo-label">Teléfono / WhatsApp:</div>
                <div class="campo-valor"><?= htmlspecialchars($telefono ?: 'No especificado') ?></div>
            </div>
            <div class="campo">
                <div class="campo-label">Correo Electrónico:</div>
                <div class="campo-valor"><?= (!empty($email) ? htmlspecialchars($email) : '<span style="color:#94a3b8;font-weight:normal;">No proporcionado</span>') ?></div>
            </div>
            <div class="campo">
                <div class="campo-label">Equipamiento de Interés:</div>
                <div class="campo-valor"><span class="badge"><?= htmlspecialchars($servicio_texto) ?></span></div>
            </div>
            <div class="campo">
                <div class="campo-label">Mensaje / Detalle del Proyecto:</div>
                <div class="mensaje-box"><?= nl2br(htmlspecialchars($mensaje)) ?></div>
            </div>
        </div>
        <div class="footer">
            Consulta enviada desde el formulario de <strong>Bretes y Cepos PY</strong> &bull; <?= date("d/m/Y H:i") ?>
        </div>
    </div>
</body>
</html>
