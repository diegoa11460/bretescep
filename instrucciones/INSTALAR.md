# Cómo instalar el proyecto en tu computadora

Guía para Windows, con **XAMPP** para la página y **MySQL** para la base de datos. No hace falta saber programar.

**Para instalar:** pasos 1 a 6. **Para dejarlo andando:** [probar una compra](#7-probar-una-compra) y [poner el correo](#8-poner-el-correo-que-manda-los-códigos). **Para después:** [cambiar datos](#cambiar-los-datos-del-sitio), [más administradores](#más-administradores-y-contraseñas-olvidadas), [copia de la base](#guardar-una-copia-de-la-base-de-datos) y [actualizar](#actualizar-una-versión-que-ya-tenías).

## Lo que necesitás

- **XAMPP con PHP 8.2 o más nuevo.** Se baja gratis de <https://www.apachefriends.org/es/>. Instalalo en `C:\xampp`, la carpeta que ya viene puesta.
- **MySQL 8 o más nuevo.** Se baja gratis de <https://dev.mysql.com/downloads/mysql/>. Al instalarlo te hace elegir una contraseña para el usuario `root`: anotala, se usa en el paso 3.
- **MySQL Workbench**, el programa para manejar la base: <https://dev.mysql.com/downloads/workbench/>.
- **El proyecto**, en un archivo ZIP.

¿No querés instalar MySQL? Se puede usar [el que trae XAMPP](#si-usás-la-base-que-trae-xampp).

## 1. Poner el proyecto en su lugar

1. Descomprimí el ZIP.
2. Si la carpeta se llama `bretescep-main`, cambiale el nombre a `bretescep`.
3. Movela a `C:\xampp\htdocs\`.

Tiene que quedar así, con las tres carpetas directamente adentro:

```
C:\xampp\htdocs\bretescep\
    base-de-datos      los scripts de la base
    instrucciones      esta guía
    sistema            la página
    .htaccess
```

> **Error común:** que quede una carpeta dentro de otra, como `bretescep\bretescep\sistema`. Si te pasó, sacá la de adentro.

## 2. Prender Apache

Abrí **XAMPP Control Panel** y tocá **Start** solo en **Apache**. Tiene que ponerse en verde.

MySQL ya se prende solo con Windows. **No toques Start en el MySQL de XAMPP**: los dos usan el mismo puerto y chocan.

## 3. Crear la configuración

1. Entrá a `C:\xampp\htdocs\bretescep\sistema\config`.
2. Copiá el archivo `config.example.php` y pegalo ahí mismo.
3. A la copia ponele de nombre `config.local.php`.
4. Abrila con el Bloc de notas y poné **la contraseña de tu MySQL** en `'password' => ''`, entre las comillas. Lo demás dejalo igual.
5. Guardá.

## 4. Crear la base de datos

No hay que crearla antes: el archivo la crea sola, con todas sus tablas y los equipamientos de ejemplo.

1. Abrí **MySQL Workbench** y entrá a tu conexión, que se llama **Local instance**. Te pide la contraseña de `root`. Si avisa que la versión no es compatible, tocá **Continue Anyway**.
2. En el menú, tocá **File > Open SQL Script** y elegí `C:\xampp\htdocs\bretescep\base-de-datos\1-crear-la-base.sql`.
3. Tocá el **rayo** ⚡ de arriba del texto, el primero, que ejecuta todo.
4. A la izquierda, en **Schemas**, tocá las flechitas para actualizar.

Tiene que aparecer la base `bretes_cepos`, con 13 tablas. No importes nada más: la carpeta `solo-para-actualizar` es para [actualizar una versión que ya tenías](#actualizar-una-versión-que-ya-tenías).

## 5. Abrir la página

Entrá a <http://localhost/bretescep/>. Ya tendría que verse, con 20 equipamientos de ejemplo. Abrila siempre con esa dirección: con el servidor de VS Code (`localhost:3000`) los enlaces no andan.

## 6. Crear el primer administrador

El proyecto no trae ninguna cuenta. Quien se registra en la página siempre queda como cliente, así que al primer administrador lo nombrás vos, una sola vez, desde la base de datos:

1. En la página, tocá el ícono de usuario, después **Registrate aquí**, y creá tu cuenta.
2. En MySQL Workbench, tocá **File > Open SQL Script** y elegí `base-de-datos\2-primer-administrador.sql`.
3. **Cambiá el correo por el que usaste** al registrarte, y tocá el rayo ⚡. Es esta línea:

```sql
UPDATE bretes_cepos.usuarios SET rol = 'admin' WHERE email = 'tu-correo@ejemplo.com';
```

   Abajo tenés que aparecer vos, con rol `admin`. Si no sale nadie, el correo no es el mismo con el que te registraste.

4. En la página, iniciá sesión con esa cuenta. Vas a ir directo al panel: <http://localhost/bretescep/admin/>.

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

Con el correo de tu cuenta es distinto: no se cambia desde la página. En MySQL Workbench, en una hoja nueva:

```sql
UPDATE bretes_cepos.usuarios SET email = 'correo-nuevo@ejemplo.com' WHERE email = 'correo-viejo@ejemplo.com';
```

## Más administradores y contraseñas olvidadas

Desde el panel, en **Usuarios**:

- **Nombrar a otro administrador:** elegí **Administrador** al lado de su nombre y tocá **Guardar**. Si todavía no tiene cuenta, usá **Crear cuenta**.
- **Alguien olvidó su contraseña:** tocá la **llave** al lado de su nombre. Te da una temporal y un botón para copiar el mensaje y pegárselo por WhatsApp. Las cuentas con una **G** entran con Google y no tienen contraseña.
- **Se la olvidó el único administrador:** en **Iniciar sesión**, tocá **¿Olvidaste tu contraseña?** y pedí el código por correo. Si el correo no está puesto, registrá otra cuenta y nombrala administradora como en el [paso 6](#6-crear-el-primer-administrador).

## Guardar una copia de la base de datos

Ahí están los productos, los pedidos y las cuentas. Las fotos no: están en `sistema\public\assets\img`, y los comprobantes de pago en `sistema\storage\pagos`.

- **Guardar:** en MySQL Workbench, **Server > Data Export**. Marcá `bretes_cepos`, elegí **Export to Self-Contained File** para que quede en un solo archivo, y tocá **Start Export**. Tiene datos de personas: no lo subas a internet.
- **Recuperar, o pasarla a otra computadora:** instalá el proyecto hasta el paso 3. En **Server > Data Import**, elegí **Import from Self-Contained File** y buscá ese archivo. En **Default Target Schema** tocá **New**, escribí `bretes_cepos`, y tocá **Start Import**. Reemplaza al paso 4. Copiá también las dos carpetas de fotos y comprobantes.

## Actualizar una versión que ya tenías

1. Guardá una copia de la base, como se explica arriba.
2. Reemplazá los archivos del proyecto por los nuevos, **sin borrar** `config\config.local.php`, `public\assets\img` ni `storage`, que están en `sistema`.
3. En MySQL Workbench, hacé doble clic en `bretes_cepos` para que quede en negrita. Después abrí con **File > Open SQL Script** los archivos de `base-de-datos\solo-para-actualizar` que sean más nuevos que tu versión, en orden de número y uno por vez, y ejecutá cada uno con el rayo ⚡. El último es `017_controles.sql`.

**Si tu versión no tenía la carpeta `sistema`**, pasá esas tres cosas a la nueva: `config\config.local.php` a `sistema\config`, las fotos a `sistema\public\assets\img` y los comprobantes a `sistema\storage\pagos`.

En [Cómo funciona](COMO-FUNCIONA.md#publicar-en-el-hosting) dice cómo saber qué archivos de la base te faltan.

## Si usás la base que trae XAMPP

XAMPP trae la suya, **MariaDB**, que es compatible con MySQL. El proyecto funciona igual con las dos. Cambian estos pasos:

| Paso | Cómo es con XAMPP |
| --- | --- |
| 2. Prender | Tocá **Start** en Apache y también en **MySQL** |
| 3. Configuración | Dejá la contraseña vacía: el `root` de XAMPP no tiene |
| 4. Base de datos | En <http://localhost/phpmyadmin>, pestaña **Importar**, elegí `1-crear-la-base.sql` y tocá **Importar**, sin elegir ninguna base de la izquierda |
| 6. Administrador | En phpMyAdmin, pestaña **SQL**, pegá lo mismo y tocá **Continuar** |
| Copia de la base | En phpMyAdmin, elegí `bretes_cepos` y usá **Exportar**. Para recuperarla, creá la base vacía y usá **Importar** |

Usá una sola de las dos. Si ya tenés MySQL instalado, seguí con ese.

## Lo que no va a funcionar, y es normal

- **Entrar con Google:** necesita claves propias de Google Cloud. Registrate con correo y contraseña. Si igual querés activarlo, está explicado en [Cómo funciona](COMO-FUNCIONA.md#acceso-con-google).
- **Los avisos por correo del formulario de contacto:** XAMPP no los manda. El mensaje igual queda guardado en el panel, en **Consultas**.
- **Los productos, fotos y pedidos del sitio original:** no vienen en el proyecto.

## Si algo falla

| Qué pasa | Qué hacer |
| --- | --- |
| Apache no prende | Otro programa usa el puerto 80. En XAMPP, tocá **Netstat** para ver cuál es, cerralo y probá de nuevo |
| MySQL está apagado | Abrí **Servicios** de Windows, buscá el que empieza con **MySQL** y tocá **Iniciar** |
| El MySQL de XAMPP no prende | Es normal si instalaste MySQL aparte: ya ocupa el puerto 3306. No hace falta prenderlo |
| Workbench dice "Access denied" | La contraseña de `root` no es esa. Es la que elegiste al instalar MySQL |
| "No se pudo conectar con la base de datos" | MySQL está apagado, la contraseña de `config.local.php` no es la de tu MySQL, o falta el paso 4 |
| No me deja entrar al panel, o voy al Inicio | Tu cuenta sigue como cliente. Repetí el paso 6, fijándote en el correo, y volvé a iniciar sesión |
| No llega el código por correo | En el panel, **Correo**, tocá **Probar**: ahí dice qué pasa. Mirá también en Spam |
| Error 404 o "Not Found" | La carpeta no se llama `bretescep` o quedó una dentro de otra (paso 1) |
| Se crea un archivo `config.local.php.php` | Windows esconde las terminaciones. En el Explorador: **Ver > Mostrar > Extensiones de nombre de archivo**, y corregí el nombre |
| No veo un cambio que hice | Apretá **Ctrl + F5** |
| Otra cosa | En `config.local.php`, cambiá `'debug' => false` por `true` para ver el error en pantalla. También queda anotado en `sistema\storage\logs\php.log` |

## Para tener en cuenta

- No le pases a nadie tu `sistema\config\config.local.php` ni tu `sistema\storage\correo.php`: ahí van las contraseñas.
- [Cómo funciona](COMO-FUNCIONA.md) explica cómo está organizado el código y cómo se usa el panel.
