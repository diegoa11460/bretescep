-- Para bases creadas antes de recuperar la contraseña por correo. Importar una sola vez, después de 012_seguridad.sql.
CREATE TABLE IF NOT EXISTS codigos_clave (
    usuario_id INT PRIMARY KEY,
    codigo VARCHAR(255) NOT NULL COMMENT 'Cifrado. Vacío: ya se usó o la cuenta entra solo con Google',
    vence DATETIME NOT NULL,
    intentos TINYINT NOT NULL DEFAULT 0,
    pedidos TINYINT NOT NULL DEFAULT 1 COMMENT 'Correos mandados en la última hora',
    desde DATETIME NOT NULL COMMENT 'Cuándo empezó a contar esa hora',
    enviado DATETIME NOT NULL,
    CONSTRAINT fk_codigos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
