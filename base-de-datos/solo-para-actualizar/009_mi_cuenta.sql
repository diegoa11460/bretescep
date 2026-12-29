-- Para bases creadas antes de la página "Mi cuenta". Importar una sola vez, después de 008_google.sql.
ALTER TABLE usuarios
    ADD COLUMN telefono VARCHAR(50) NULL COMMENT 'Lo completa el cliente; se usa para llenar la compra' AFTER email,
    ADD COLUMN ciudad VARCHAR(100) NULL AFTER telefono;
