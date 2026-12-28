# Cómo instalar el proyecto en tu computadora

Guía para Windows con XAMPP. Lleva unos 15 minutos y no hace falta saber programar.

## Lo que necesitás

- **XAMPP con PHP 8.2 o más nuevo.** Se baja gratis de <https://www.apachefriends.org/es/>. Instalalo en `C:\xampp`, la carpeta que ya viene puesta.
- **El proyecto**, en un archivo ZIP.

## 1. Poner el proyecto en su lugar

1. Descomprimí el ZIP.
2. Si la carpeta se llama `bretescep-main`, cambiale el nombre a `bretescep`.
3. Movela a `C:\xampp\htdocs\`.

Tiene que quedar así, con las carpetas directamente adentro:

```
C:\xampp\htdocs\bretescep\
    app
    config
    database
    public
    ...
```

> **Error común:** que quede una carpeta dentro de otra, como `bretescep\bretescep\app`. Si te pasó, sacá la de adentro.

## 2. Prender XAMPP

Abrí **XAMPP Control Panel** y tocá **Start** en **Apache** y en **MySQL**. Los dos tienen que ponerse en verde.

## 3. Crear la configuración

1. Entrá a `C:\xampp\htdocs\bretescep\config`.
2. Copiá el archivo `config.example.php` y pegalo ahí mismo.
3. A la copia ponele de nombre `config.local.php`.

Si XAMPP está recién instalado, **no hay que cambiar nada adentro**: ya viene con el usuario `root` y sin contraseña. Si tu MySQL tiene contraseña, abrí el archivo con el Bloc de notas y escribila en `'password' => ''`, entre las comillas.

## 4. Crear la base de datos

1. Abrí <http://localhost/phpmyadmin>.
2. Tocá la pestaña **Importar**, sin elegir ninguna base de la izquierda.
3. En **Seleccionar archivo**, buscá `C:\xampp\htdocs\bretescep\database\schema.sql`.
4. Bajá del todo y tocá **Importar** (en algunas versiones dice **Continuar**).

A la izquierda tiene que aparecer la base `bretes_cepos`, con 11 tablas. No importes nada más: la carpeta `migraciones` es solo para actualizar bases viejas.

## 5. Abrir la página

Entrá a <http://localhost/bretescep/>. Ya tendría que verse, con 20 equipamientos de ejemplo.

## 6. Crear tu administrador

El proyecto no trae ninguna cuenta: la primera la creás vos.

1. En la página, tocá el ícono de usuario, después **Registrate aquí**, y creá tu cuenta.
2. Volvé a <http://localhost/phpmyadmin>, elegí la base `bretes_cepos` y abrí la pestaña **SQL**.
3. Pegá esto, con el correo que usaste, y tocá **Continuar**:

```sql
UPDATE usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';
```

4. En la página, cerrá la sesión y volvé a entrar. Vas a ir directo al panel: <http://localhost/bretescep/admin/>.

## 7. Probar una compra

La Tienda empieza vacía. Para probarla:

1. En el panel, entrá a **Tienda** y tocá **Agregar a la tienda**. Poné un nombre, un título y un precio, y guardá.
2. En **Datos del sitio > Pago en la Tienda**, cargá un número de cuenta inventado. Si no, el cliente no ve adónde pagar.
3. Cerrá la sesión, registrá otra cuenta como si fueras un cliente, y comprá.
4. Entrá de nuevo como administrador: el pedido está en **Pedidos**.

## Lo que no va a funcionar, y es normal

- **Entrar con Google:** necesita claves propias de Google Cloud. Registrate con correo y contraseña. Si igual querés activarlo, está explicado en el [README](README.md#acceso-con-google).
- **Los correos del formulario de contacto:** XAMPP no manda correos. El mensaje igual queda guardado en el panel, en **Consultas**.
- **Los productos, fotos y pedidos del sitio original:** no vienen en el proyecto.

## Si algo falla

| Qué pasa | Qué hacer |
| --- | --- |
| Apache no prende | Otro programa usa el puerto 80. En XAMPP, tocá **Netstat** para ver cuál es, cerralo y probá de nuevo |
| MySQL no prende | Ya tenés otro MySQL instalado, que usa el puerto 3306. Apagalo desde **Servicios** de Windows, o usalo y poné su contraseña en `config.local.php` |
| "No se pudo conectar con la base de datos" | MySQL está apagado, la contraseña de `config.local.php` no es la correcta, o falta el paso 4 |
| Error 404 o "Not Found" | La carpeta no se llama `bretescep` o quedó una dentro de otra (paso 1) |
| Se crea un archivo `config.local.php.php` | Windows esconde las terminaciones. En el Explorador: **Ver > Mostrar > Extensiones de nombre de archivo**, y corregí el nombre |
| No veo un cambio que hice | Apretá **Ctrl + F5** |
| Otra cosa | En `config.local.php`, cambiá `'debug' => false` por `true` para ver el error en pantalla. También queda anotado en `storage\logs\php.log` |

## Para tener en cuenta

- No le pases a nadie tu `config.local.php`: ahí van las contraseñas.
- El [README](README.md) explica cómo está organizado el código y cómo se usa el panel.
