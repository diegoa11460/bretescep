-- Para bases creadas antes de dar de alta cuentas desde el panel. Importar una sola vez.
ALTER TABLE usuarios
    ADD COLUMN cambiar_clave BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Tiene una contraseña temporal: debe elegir la suya al entrar' AFTER rol;
