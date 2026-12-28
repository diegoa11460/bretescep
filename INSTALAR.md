# Cómo instalar el proyecto en tu computadora

Guía para Windows con XAMPP. Lleva unos 15 minutos y no hace falta saber programar.

**Para instalar:** pasos 1 a 6. **Para dejarlo andando:** [probar una compra](#7-probar-una-compra) y [poner el correo](#8-poner-el-correo-que-manda-los-códigos). **Para después:** [cambiar datos](#cambiar-los-datos-del-sitio), [más administradores](#más-administradores-y-contraseñas-olvidadas), [copia de la base](#guardar-una-copia-de-la-base-de-datos) y [actualizar](#actualizar-una-versión-que-ya-tenías).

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

No hay que crearla antes: el archivo la crea sola, con todas sus tablas y los equipamientos de ejemplo.

1. Abrí <http://localhost/phpmyadmin>.
2. Tocá la pestaña **Importar**, sin elegir ninguna base de la izquierda.
3. En **Seleccionar archivo**, buscá `C:\xampp\htdocs\bretescep\database\schema.sql`.
4. Bajá del todo y tocá **Importar** (en algunas versiones dice **Continuar**).

A la izquierda tiene que aparecer la base `bretes_cepos`, con 12 tablas. No importes nada más: la carpeta `migraciones` es solo para [actualizar una versión que ya tenías](#actualizar-una-versión-que-ya-tenías).

## 5. Abrir la página

Entrá a <http://localhost/bretescep/>. Ya tendría que verse, con 20 equipamientos de ejemplo.

## 6. Crear el primer administrador

El proyecto no trae ninguna cuenta. Quien se registra en la página siempre queda como cliente, así que al primer administrador lo nombrás vos, una sola vez, desde la base de datos:

1. En la página, tocá el ícono de usuario, después **Registrate aquí**, y creá tu cuenta.
2. Volvé a <http://localhost/phpmyadmin>, elegí la base `bretes_cepos` y abrí la pestaña **SQL**.
3. Pegá esto, **cambiando el correo por el que usaste** al registrarte, y tocá **Continuar**:

```sql
UPDATE usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';
```

4. En la página, iniciá sesión con esa cuenta. Vas a ir directo al panel: <http://localhost/bretescep/admin/>.

Tiene que decir "1 fila afectada". Si dice 0, el correo no es el mismo con el que te registraste.

A los demás ya no hace falta nombrarlos así: se hace [desde el panel](#más-administradores-y-contraseñas-olvidadas).

## 7. Probar una compra

La Tienda empieza vacía. Para probarla:

1. En el panel, entrá a **Tienda** y tocá **Agregar a la tienda**. Poné un nombre, un título y un precio, y guardá.
2. En **Datos del sitio > Pago en la Tienda**, cargá un número de cuenta inventado. Si no, el cliente no ve adónde pagar.
3. Cerrá la sesión, registrá otra cuenta como si fueras un cliente, iniciá sesión con ella y comprá.
4. Entrá de nuevo como administrador: el pedido está en **Pedidos**.

## 8. Poner el correo que manda los códigos

Cuando un cliente olvida su contraseña, la página le manda un código a su correo. Para eso necesita **un Gmail que los envíe**. Es uno solo para todos y se pone una vez. Mientras no esté, la página ofrece recuperarla por WhatsApp.

En el panel, entrá a **Correo** y seguí los cuatro pasos que aparecen ahí:

1. **Elegí el Gmail.** Conviene uno de la empresa que nadie use a diario.
2. **Activá la verificación en dos pasos** de ese Gmail. Google la exige para esto.
3. **Creá la clave.** En la página de Google que se abre, poné un nombre y tocá **Crear**. Muestra 16 letras una sola vez: copialas.
4. **Pegalas en el panel** y tocá **Comprobar y guardar**. Si Google no las acepta, avisa y no cambia nada.

Después tocá **Probar**: te llega un correo a tu cuenta de administrador. Si no lo ves, mirá en Spam.

**Para cambiar de Gmail**, entrá a **Correo > Cambiar el Gmail o la clave** y repetí los pasos.

**Si un día dice "Dejó de funcionar"**, casi siempre es porque alguien cambió la contraseña de ese Gmail o apagó los dos pasos. Creá otra clave (paso 3) y pegala.

## Cambiar los datos del sitio

Todo se cambia desde el panel, sin tocar archivos:

| Qué | Dónde |
| --- | --- |
| Teléfono y WhatsApp, ubicación | **Datos del sitio > Contacto** |
| Banco, cuenta o línea donde pagan los clientes | **Datos del sitio > Pago en la Tienda** |
| Nombre de la empresa, RUC, garantía, entrega | **Datos del sitio > Empresa y condiciones de compra** |
| Textos y foto del Inicio | **Datos del sitio > Portada** |
| Gmail que manda los códigos | **Correo** |
| Tu nombre, tu teléfono y tu contraseña | **Mi cuenta**, abajo a la izquierda |

Con el correo de tu cuenta es distinto: no se cambia desde la página. En <http://localhost/phpmyadmin>, en la base `bretes_cepos`, pestaña **SQL**:

```sql
UPDATE usuarios SET email = 'correo-nuevo@ejemplo.com' WHERE email = 'correo-viejo@ejemplo.com';
```

## Más administradores y contraseñas olvidadas

Desde el panel, en **Usuarios**:

- **Nombrar a otro administrador:** elegí **Administrador** al lado de su nombre y tocá **Guardar**. Si todavía no tiene cuenta, usá **Crear cuenta**.
- **Alguien olvidó su contraseña:** tocá la **llave** al lado de su nombre. Te da una temporal y un botón para copiar el mensaje y pegárselo por WhatsApp. Las cuentas con una **G** entran con Google y no tienen contraseña.
- **Se la olvidó el único administrador:** en **Iniciar sesión**, tocá **¿Olvidaste tu contraseña?** y pedí el código por correo. Si el correo no está puesto, registrá otra cuenta y nombrala administradora como en el [paso 6](#6-crear-el-primer-administrador).

## Guardar una copia de la base de datos

Ahí están los productos, los pedidos y las cuentas. Las fotos no: están en `public\assets\img`, y los comprobantes de pago en `storage\pagos`.

- **Guardar:** en <http://localhost/phpmyadmin>, elegí `bretes_cepos`, pestaña **Exportar**, y tocá **Exportar** (o **Continuar**). Baja un archivo `.sql`. Tiene datos de personas: no lo subas a internet.
- **Recuperar, o pasarla a otra computadora:** instalá el proyecto hasta el paso 3. En phpMyAdmin creá una base vacía llamada `bretes_cepos`, entrá en ella y usá **Importar** con ese archivo, en lugar de `schema.sql`. Copiá también las dos carpetas de fotos y comprobantes.

## Actualizar una versión que ya tenías

1. Guardá una copia de la base, como se explica arriba.
2. Reemplazá los archivos del proyecto por los nuevos, **sin borrar** `config\config.local.php`, `public\assets\img` ni `storage`.
3. En phpMyAdmin, entrá en `bretes_cepos` e importá los archivos de `database\migraciones` que sean más nuevos que tu versión, en orden de número y uno por vez. El último es `013_codigos_clave.sql`.

El [README](README.md#publicar-en-el-hosting) dice cómo saber cuáles te faltan.

## Lo que no va a funcionar, y es normal

- **Entrar con Google:** necesita claves propias de Google Cloud. Registrate con correo y contraseña. Si igual querés activarlo, está explicado en el [README](README.md#acceso-con-google).
- **Los avisos por correo del formulario de contacto:** XAMPP no los manda. El mensaje igual queda guardado en el panel, en **Consultas**.
- **Los productos, fotos y pedidos del sitio original:** no vienen en el proyecto.

## Si algo falla

| Qué pasa | Qué hacer |
| --- | --- |
| Apache no prende | Otro programa usa el puerto 80. En XAMPP, tocá **Netstat** para ver cuál es, cerralo y probá de nuevo |
| MySQL no prende | Ya tenés otro MySQL instalado, que usa el puerto 3306. Apagalo desde **Servicios** de Windows, o usalo y poné su contraseña en `config.local.php` |
| "No se pudo conectar con la base de datos" | MySQL está apagado, la contraseña de `config.local.php` no es la correcta, o falta el paso 4 |
| No me deja entrar al panel, o voy al Inicio | Tu cuenta sigue como cliente. Repetí el paso 6, fijándote en el correo, y volvé a iniciar sesión |
| No llega el código por correo | En el panel, **Correo**, tocá **Probar**: ahí dice qué pasa. Mirá también en Spam |
| Error 404 o "Not Found" | La carpeta no se llama `bretescep` o quedó una dentro de otra (paso 1) |
| Se crea un archivo `config.local.php.php` | Windows esconde las terminaciones. En el Explorador: **Ver > Mostrar > Extensiones de nombre de archivo**, y corregí el nombre |
| No veo un cambio que hice | Apretá **Ctrl + F5** |
| Otra cosa | En `config.local.php`, cambiá `'debug' => false` por `true` para ver el error en pantalla. También queda anotado en `storage\logs\php.log` |

## Para tener en cuenta

- No le pases a nadie tu `config\config.local.php` ni tu `storage\correo.php`: ahí van las contraseñas.
- El [README](README.md) explica cómo está organizado el código y cómo se usa el panel.
