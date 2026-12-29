-- Para bases creadas antes del Historial del panel. Importar una sola vez, después de 014_codigos_clave_topes.sql.
CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'NULL: la cuenta ya se borró',
    nombre VARCHAR(100) NOT NULL COMMENT 'Copia: se sigue sabiendo quién fue aunque se borre la cuenta',
    usuario VARCHAR(50) NOT NULL,
    tipo VARCHAR(20) NOT NULL COMMENT 'Historial::TIPOS',
    que VARCHAR(255) NOT NULL,
    detalle TEXT NULL COMMENT 'Qué había y qué quedó, un dato por renglón',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_historial_fecha (fecha),
    INDEX idx_historial_usuario (usuario),
    CONSTRAINT fk_historial_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
