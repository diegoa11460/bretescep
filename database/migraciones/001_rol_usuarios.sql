-- Para bases creadas antes del panel: agrega el rol de administrador.
ALTER TABLE usuarios
    ADD COLUMN rol ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente' AFTER password;
