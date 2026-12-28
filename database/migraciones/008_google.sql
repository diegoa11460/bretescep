-- Para bases creadas antes de unir las cuentas con Google. Importar una sola vez.
ALTER TABLE usuarios
    ADD COLUMN google_id VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NULL UNIQUE COMMENT 'Cuenta de Google con la que entra. NULL: solo con contraseña' AFTER cambiar_clave;
