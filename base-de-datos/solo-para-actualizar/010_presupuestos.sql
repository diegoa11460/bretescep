-- Para bases creadas antes de guardar los pedidos de presupuesto. Importar una sola vez.
CREATE TABLE IF NOT EXISTS presupuestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NULL COMMENT 'NULL si preguntó por una categoría o si el producto ya no está',
    producto VARCHAR(100) NOT NULL COMMENT 'El nombre se copia, por si después se edita o borra',
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    ciudad VARCHAR(100) NULL,
    instalacion BOOLEAN NULL COMMENT 'NULL: todavía no sabe',
    estado ENUM('nuevo', 'presupuestado', 'aceptado', 'perdido') NOT NULL DEFAULT 'nuevo',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_presupuestos_estado_fecha (estado, fecha),
    CONSTRAINT fk_presupuestos_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
