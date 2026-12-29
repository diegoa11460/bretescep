-- Para bases creadas antes de la tienda. Importar una sola vez, después de 004_pedidos.sql.
ALTER TABLE productos
    ADD COLUMN precio INT UNSIGNED NULL COMMENT 'En guaraníes. Con precio se vende en la tienda; sin precio va a presupuesto' AFTER descripcion;

ALTER TABLE pedido_productos
    ADD COLUMN precio INT UNSIGNED NULL COMMENT 'Precio por unidad al momento del pedido' AFTER nombre;
