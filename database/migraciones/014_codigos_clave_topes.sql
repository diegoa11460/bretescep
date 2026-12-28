-- Para bases que ya importaron 013_codigos_clave.sql. Los topes de envío pasaron a la tabla envios. Importar una sola vez.
ALTER TABLE codigos_clave
    DROP COLUMN pedidos,
    DROP COLUMN desde,
    DROP COLUMN enviado;
