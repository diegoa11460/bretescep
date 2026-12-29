-- Para bases creadas antes del control de stock. Importar una sola vez, después de 005_precios.sql.
ALTER TABLE productos
    ADD COLUMN stock INT UNSIGNED NULL COMMENT 'Unidades para vender en la tienda. NULL: no se controla' AFTER precio;

ALTER TABLE pedido_productos
    ADD COLUMN reservado INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Unidades descontadas del stock por este pedido' AFTER cantidad;
