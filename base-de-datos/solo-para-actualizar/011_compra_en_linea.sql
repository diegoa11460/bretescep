-- Para bases creadas antes del pago en la Tienda. Importar una sola vez, después de 010_presupuestos.sql.
ALTER TABLE pedidos
    MODIFY COLUMN estado ENUM('pendiente', 'presupuestado', 'vendido', 'rechazado', 'pagado', 'enviado', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    ADD COLUMN latitud DECIMAL(9,6) NULL COMMENT 'Adónde entregar, si lo marcó en el mapa' AFTER telefono,
    ADD COLUMN longitud DECIMAL(9,6) NULL AFTER latitud,
    ADD COLUMN cancelado_por ENUM('cliente', 'sin_pago') NULL COMMENT 'NULL en un cancelado: lo canceló la empresa' AFTER estado,
    ADD COLUMN vence TIMESTAMP NULL COMMENT 'Si no paga hasta acá, se cancela solo. NULL: no vence' AFTER cancelado_por,
    ADD COLUMN pago_archivo VARCHAR(60) NULL COMMENT 'Comprobante, en storage/pagos/' AFTER vence,
    ADD COLUMN pago_fecha TIMESTAMP NULL COMMENT 'Cuándo subió el comprobante' AFTER pago_archivo,
    ADD COLUMN pago_rechazado BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Se le pidió otro comprobante' AFTER pago_fecha,
    ADD COLUMN pagado_fecha TIMESTAMP NULL COMMENT 'Cuándo la empresa confirmó el pago' AFTER pago_rechazado;

UPDATE pedidos SET estado = 'pendiente' WHERE estado = 'presupuestado';
UPDATE pedidos SET estado = 'entregado', pagado_fecha = fecha WHERE estado = 'vendido';
UPDATE pedidos SET estado = 'cancelado' WHERE estado = 'rechazado';

ALTER TABLE pedidos
    MODIFY COLUMN estado ENUM('pendiente', 'pagado', 'enviado', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente';
