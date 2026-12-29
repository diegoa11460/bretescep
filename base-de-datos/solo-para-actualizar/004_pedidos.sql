-- Para bases creadas antes de los pedidos.
-- Pedidos de presupuesto enviados desde el carrito
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'Solo si la persona había iniciado sesión',
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    estado ENUM('pendiente', 'presupuestado', 'vendido', 'rechazado') NOT NULL DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pedidos_estado_fecha (estado, fecha),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- El nombre se copia para que el pedido no cambie si después se edita o borra el producto
CREATE TABLE IF NOT EXISTS pedido_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NULL,
    nombre VARCHAR(100) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    CONSTRAINT fk_pedido_productos_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos (id) ON DELETE CASCADE,
    CONSTRAINT fk_pedido_productos_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
