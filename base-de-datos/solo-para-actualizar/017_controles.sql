-- Para bases creadas antes de estos controles. Importar una sola vez, después de 016_descuento.sql.
-- La página ya revisa estos datos; con esto la base tampoco los acepta si alguien los carga por otro lado.
ALTER TABLE productos
    ADD CONSTRAINT chk_productos_precio CHECK (precio > 0),
    ADD CONSTRAINT chk_productos_descuento CHECK (descuento BETWEEN 1 AND 99);
ALTER TABLE pedido_productos
    ADD CONSTRAINT chk_pedido_productos_cantidad CHECK (cantidad > 0);
