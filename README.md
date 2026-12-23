# Bretes y Cepos Paraguay

Sitio web en PHP y MySQL: catálogo con carrito de consultas por WhatsApp, galería, formulario de contacto y cuentas de usuario (con acceso por Google).

## Instalar en XAMPP

1. Colocá el proyecto en `C:\xampp\htdocs\bretescep`.
2. Copiá `config/config.example.php` como `config/config.local.php` y completá la clave de MySQL.
3. Importá `database/schema.sql` desde phpMyAdmin.
4. Iniciá Apache y MySQL, y abrí <http://localhost/bretescep/>.

## Carpetas

| Carpeta | Contenido |
| --- | --- |
| `public/` | Páginas, CSS, JS e imágenes. Es lo único accesible desde la web |
| `app/` | Lógica: arranque, base de datos, usuarios y correo |
| `views/` | HTML de cada sección |
| `config/` | Configuración y copia de respaldo del catálogo (`productos.php`), que se usa si la base no responde |
| `database/` | Estructura de la base de datos y catálogo inicial |
| `bin/` | Herramientas de consola |
| `storage/logs/` | Registro de errores (`php.log`) |

## Tareas comunes

- **Todo el contenido** se maneja en `/admin/`, según el rol de cada cuenta:

| Rol | Acceso |
| --- | --- |
| Cliente | Solo el sitio |
| Editor | Productos, categorías, galería y consultas |
| Administrador | Lo anterior, más usuarios y datos del sitio (teléfono, textos y fotos del inicio) |

Los valores originales de los datos del sitio están en `config/ajustes.php`.

## Crear el primer administrador

Los demás roles se asignan desde el panel, en Usuarios.

1. Registrá la cuenta en el sitio.
2. Ejecutá `C:\xampp\php\php.exe bin\hacer-admin.php correo@ejemplo.com`.

En el hosting, donde no hay consola, usá la pestaña SQL de phpMyAdmin:

```sql
UPDATE usuarios SET rol = 'admin' WHERE email = 'correo@ejemplo.com';
```

## Publicar en el hosting

1. Subí todo el proyecto a `htdocs`, incluidos los archivos `.htaccess`, pero no `.git/` ni tu `config/config.local.php`.
2. Creá allí `config/config.local.php` con los datos de producción y `'debug' => false`.
3. Si la base es nueva, importá `database/schema.sql` sin las líneas `CREATE DATABASE` y `USE`.
4. Si la base ya tenía la tabla `usuarios` sin la columna `rol`, importá después `001_rol_usuarios.sql` y `003_galeria_ajustes.sql`, de `database/migraciones/`.

Las fotos subidas desde el panel quedan en `public/assets/img/` del hosting (`productos/`, `galeria/` y `portada/`): no borres esas carpetas al actualizar el sitio.

El acceso con Google solo funciona desde la dirección indicada en `google.redirect_uri`, que además debe estar autorizada en Google Cloud.
