-- Para bases creadas antes del límite de envíos. Importar una sola vez, después de 011_compra_en_linea.sql.
CREATE TABLE IF NOT EXISTS envios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_envios (tipo, ip, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ahora todo pedido sin pagar tiene un plazo
UPDATE pedidos SET vence = NOW() + INTERVAL 3 DAY WHERE estado = 'pendiente' AND pago_archivo IS NULL AND vence IS NULL;
