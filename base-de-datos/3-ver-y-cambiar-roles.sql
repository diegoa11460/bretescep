-- VER Y CAMBIAR ROLES
-- Es más fácil desde la página: Panel > Usuarios. Usá esto solo si no podés entrar al panel.

-- Todas las cuentas y su rol. Así como está, este archivo solo muestra: no cambia nada.
SELECT id, nombre, usuario, email, rol, IF(password = '', 'Google', 'Contraseña') AS entra_con, fecha_registro
FROM bretes_cepos.usuarios
ORDER BY FIELD(rol, 'admin', 'editor', 'cliente'), nombre;

-- Para cambiar un rol: borrá los dos guiones del principio de UNA de estas líneas, cambiá el correo y tocá el rayo.

-- UPDATE bretes_cepos.usuarios SET rol = 'admin'   WHERE email = 'su-correo@ejemplo.com';
-- UPDATE bretes_cepos.usuarios SET rol = 'editor'  WHERE email = 'su-correo@ejemplo.com';
-- UPDATE bretes_cepos.usuarios SET rol = 'cliente' WHERE email = 'su-correo@ejemplo.com';

-- Cuidado: no dejes la página sin ningún administrador.
