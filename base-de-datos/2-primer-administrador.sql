-- PRIMER ADMINISTRADOR. Se hace una sola vez.
--
-- 1. Antes, creá tu cuenta en la página, en "Registrate aquí".
-- 2. Cambiá el correo de la línea de UPDATE por el que usaste. Dejá las comillas.
-- 3. Tocá el rayo.

UPDATE bretes_cepos.usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';

-- Muestra los administradores que hay. Tenés que aparecer vos.
-- Si no sale nadie, el correo no es el mismo con el que te registraste.
SELECT nombre, usuario, email, rol FROM bretes_cepos.usuarios WHERE rol = 'admin';
