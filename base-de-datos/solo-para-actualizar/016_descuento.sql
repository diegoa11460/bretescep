-- Para bases creadas antes de los descuentos. Importar una sola vez, después de 015_historial.sql.
ALTER TABLE productos
    ADD COLUMN descuento TINYINT UNSIGNED NULL COMMENT 'Porcentaje que se le resta al precio en la tienda. NULL: sin descuento' AFTER precio;
