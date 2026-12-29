# Cómo funciona

Para quien vaya a tocar el código, manejar el panel o publicar la página. Las carpetas que se nombran (`app/`, `public/`, `resources/`...) están adentro de `sistema/`.

Es un sitio web en PHP y MySQL: muestra de equipamientos con consulta por WhatsApp, tienda con carrito, galería, formulario de contacto y cuentas de usuario (con acceso por Google).

## Instalar en XAMPP

La base de datos es **MySQL 8 o más nuevo** (también funciona con MariaDB, la que trae XAMPP). Paso a paso, para quien nunca lo hizo: [INSTALAR.md](INSTALAR.md). En resumen:

1. Colocá el proyecto en `C:\xampp\htdocs\bretescep`.
2. Copiá `sistema/config/config.example.php` como `config.local.php`, ahí mismo, y completá la clave de MySQL.
3. Ejecutá `base-de-datos/1-crear-la-base.sql` en MySQL Workbench.
4. Iniciá Apache y abrí <http://localhost/bretescep/>.

## Carpetas

El proyecto tiene tres: `sistema/`, `base-de-datos/` (los scripts) e `instrucciones/`. Adentro de `sistema/`:

| Carpeta | Contenido |
| --- | --- |
| `public/` | Lo único que se ve desde la web: `index.php`, que es la única entrada, y `assets/`, con los estilos, el JavaScript y las fotos |
| `routes/web.php` | La lista de todas las direcciones y qué controlador abre cada una |
| `app/Controllers/` | **Controladores:** uno por página. Reciben el pedido, revisan los datos y eligen la vista. Los del panel están en `admin/` |
| `app/Models/` | **Modelos:** lo que se guarda en la base y sus reglas: pedidos, catálogo, cuentas, presupuestos, historial... |
| `resources/views/` | **Vistas:** el HTML de cada página. `home/` es el inicio, `auth/` el ingreso, `admin/` el panel y `partials/` lo que se repite |
| `app/Services/` | Herramientas que usan los demás: sesión y permisos (`Auth`), base de datos, correo, límites, fotos y copias temporales |
| `app/helpers.php` | Funciones cortas que se usan en todos lados. El menú sale de `menu()` |
| `bootstrap/app.php` | El arranque: carga las clases, la configuración, los avisos de seguridad y la sesión |
| `config/` | Configuración y copia de respaldo del catálogo (`productos.php`), que se usa si la base no responde |
| `storage/logs/` | Registro de errores (`php.log`) |
| `storage/pagos/` | Comprobantes de pago de los clientes. Se ven solo desde el panel |
| `storage/cache/` | Copias de un minuto del catálogo, la galería y los datos del sitio. El panel las borra al guardar; se puede vaciar sin problema |
| `bin/` | Herramientas de consola |

Los nombres y la organización siguen los de Laravel, pero **no usa Laravel ni otro framework**: es PHP solo.

### Qué pasa cuando alguien abre una página

1. Pide `/tienda`. `.htaccess` manda todo a `public/index.php`, menos `assets/`.
2. `index.php` busca `tienda` en `routes/web.php` y abre su controlador, `app/Controllers/tienda.php`.
3. El controlador le pide los datos a un modelo, `Catalogo`, que los busca en la base.
4. Y muestra la vista, `resources/views/tienda.php`.

**Para agregar una página:** creá el controlador y la vista, y sumá la dirección a `routes/web.php`. Si hace falta una clase nueva, va en `app/Models/` o `app/Services/` y se agrega a la lista de `bootstrap/app.php`.

## Tareas comunes

- **Todo el contenido** se maneja en `/admin/`, según el rol de cada cuenta:

| Rol | Acceso |
| --- | --- |
| Cliente | Solo el sitio |
| Editor | Equipamientos, tienda, categorías, galería, pedidos, presupuestos y consultas |
| Administrador | Lo anterior, más usuarios y datos del sitio (teléfono, datos legales, condiciones de compra, textos y fotos del inicio), el correo que manda los códigos y el Historial |

Un producto **con precio** se vende en la Tienda y tiene su propia página (`/producto?id=`). **Sin precio**, se muestra en Equipamientos: "Me interesa" abre un formulario corto, que queda en el panel, en Presupuestos, y sigue en WhatsApp. Para comprar en la Tienda hay que iniciar sesión; para mirar y consultar, no.

**La compra en la Tienda** va del carrito a `comprar.php` (los datos y la forma de pago) y de ahí a `pago.php` (datos para transferir y comprobante). En el panel:

- **Datos del sitio > Pago en la Tienda:** la cuenta bancaria y la línea para giros. Hace falta al menos una de las dos: sin eso, los pedidos entran pero el cliente no ve adónde pagar.
- **Pagar en línea** aparece como "Próximamente": falta conectar un proveedor. Para no mostrarlo, poné `Pagos::ANUNCIAR_EN_LINEA` en `false`, en `app/Models/Pagos.php`.
- **Pedidos:** Esperando pago → Pagado → En camino → Entregado. La entrega la hace la empresa, que se comunica con el cliente para coordinarla; si marcó el lugar en el mapa, se ve en su pedido. Hay que revisar en el banco que la plata entró antes de confirmar un pago.

A un producto de la Tienda se le puede poner un **descuento** del 1 al 90 %, al editarlo en el panel. El cliente ve el precio original tachado y el nuevo. El precio que se cobra se calcula en `Catalogo::conDescuento()`; un pedido ya hecho conserva el que tenía.

Cada pedido descuenta sus productos del **stock**. Cada cuenta puede tener hasta 2 pedidos sin confirmar (`Pedidos::MAXIMO_SIN_PAGAR`). Si no se paga en 3 días (`Pedidos::DIAS_PARA_PAGAR`) se cancela solo y vuelven a estar disponibles; también al cancelarlo o al eliminarlo sin haberlo cobrado. Los comprobantes quedan en `storage/pagos/`, que no se puede abrir desde la web.

Cada cliente maneja lo suyo en **Mi cuenta** (`mi-cuenta.php`): sus datos, su contraseña y el borrado de la cuenta. Editores y administradores la abren desde el panel, tocando su nombre. En Mis pedidos puede cancelar un pedido mientras no lo haya pagado; en el panel queda en Cancelados, con la aclaración de que lo canceló el cliente.

**El Historial** (`app/Controllers/admin/historial.php`) muestra a los administradores quién hizo qué en el panel y cuándo: productos, categorías, galería, pedidos, presupuestos, consultas, usuarios, datos del sitio, correo y cada entrada al panel. Es solo de lectura. Lo anota `Historial::anotar()`, en `app/Models/Historial.php`, después de cada cambio: si agregás una acción nueva al panel, llamala ahí. No guarda contraseñas ni claves, y lo que tiene más de 12 meses se borra solo (`Historial::MESES`).

**Las direcciones** van sin `.php`: `/tienda`, `/admin/pedidos`. Al enlazar una página, escribila así; las viejas, con `.php`, pasan solas a la nueva. La única que la conserva es `google-callback.php`, porque con ese nombre está autorizada en Google Cloud. Hace falta Apache, que lee el `.htaccess`: con el servidor de VS Code o `php -S` los enlaces no andan. Lo que no está en `routes/web.php` muestra "No encontramos esa página".

Los valores originales de los datos del sitio están en `config/ajustes.php`.

El **Inicio** (`resources/views/home/`, estilos en `inicio.css`) muestra los equipos con la foto del primer modelo que tenga una de 600 píxeles de ancho o más. Mientras no haya, usa las de `Catalogo::FOTOS_INICIO`. Es la única página que usa [GSAP](https://gsap.com) (`gsap.min.js`, versión 3.15.1), para la entrada de la portada. Las animaciones están en `inicio.js`; para sacarlas, borrá la parte `'js' => [...]` de `app/Controllers/inicio.php`.

Las **notificaciones** ("Agregado al carrito", "Cambios guardados") están en `assets/js/notificar.js` y `assets/css/notificar.css`, sin librerías; las usan el sitio y el panel. Son para avisar que algo salió bien; los errores van fijos en la página, para que dé tiempo a leerlos.

## Crear el primer administrador

Las demás cuentas se crean desde el panel, en Usuarios, con el rol que corresponda. Quien se registra en el sitio siempre queda como cliente. Si alguien olvida su contraseña y no puede recuperarla por correo, ahí mismo se le da una temporal (el botón de la llave), que tiene que cambiar al entrar.

1. Registrá la cuenta en el sitio.
2. Ejecutá `base-de-datos/2-primer-administrador.sql` con tu correo o, desde la consola, `C:\xampp\php\php.exe sistema\bin\hacer-admin.php correo@ejemplo.com`.

En el hosting, donde no hay consola, usá la pestaña SQL de phpMyAdmin:

```sql
UPDATE usuarios SET rol = 'admin' WHERE email = 'correo@ejemplo.com';
```

## Publicar en el hosting

1. Subí a `htdocs` la carpeta `sistema/` y el `.htaccess` que está al lado, pero no tu `sistema/config/config.local.php`. No hace falta subir `base-de-datos/`, `instrucciones/` ni `.git/`.
2. Creá allí `sistema/config/config.local.php` con los datos de producción y `'debug' => false`.
3. Si la base es nueva, importá `base-de-datos/1-crear-la-base.sql` sin las líneas `CREATE DATABASE` y `USE`.
4. Si la base ya tenía la tabla `usuarios` sin la columna `rol`, importá después `001_rol_usuarios.sql` y `003_galeria_ajustes.sql`, de `base-de-datos/solo-para-actualizar/`. Si no tenía la tabla `pedidos`, importá también `004_pedidos.sql`. Si `productos` no tenía la columna `precio`, importá `005_precios.sql`. Si `usuarios` no tenía la columna `cambiar_clave`, importá `006_cuentas_desde_panel.sql`. Si `productos` no tenía la columna `stock`, importá `007_stock.sql`. Si `usuarios` no tenía la columna `google_id`, importá `008_google.sql`. Si `usuarios` no tenía la columna `telefono`, importá `009_mi_cuenta.sql`. Si no existía la tabla `presupuestos`, importá `010_presupuestos.sql`. Si `pedidos` no tenía la columna `pago_archivo`, importá `011_compra_en_linea.sql`. Si no existía la tabla `envios`, importá `012_seguridad.sql`. Si no existía la tabla `codigos_clave`, importá `013_codigos_clave.sql` y `014_codigos_clave_topes.sql`. Si ya la tenías con la columna `pedidos`, importá solo `014_codigos_clave_topes.sql`. Si no existía la tabla `historial`, importá `015_historial.sql`. Si `productos` no tenía la columna `descuento`, importá `016_descuento.sql`. Por último, importá `017_controles.sql`.
5. Activá el certificado SSL gratuito del dominio en el panel del hosting **antes** de subir el sitio: `.htaccess` manda todas las visitas a `https://`, menos en `localhost` y en la red de tu casa.

Las fotos subidas desde el panel quedan en `sistema/public/assets/img/` del hosting (`productos/`, `galeria/` y `portada/`) y los comprobantes de pago en `sistema/storage/pagos/`: no borres esas carpetas al actualizar el sitio.

## Seguridad

- **Contraseñas:** se guardan cifradas (`app/Services/Clave.php`). Al cambiarla, la cuenta se cierra en los otros aparatos (`Auth::controlarSesion()`).
- **Inicio de sesión:** 10 intentos fallidos desde una conexión lo bloquean 15 minutos.
- **Formularios:** desde una misma conexión se aceptan 10 cuentas, 10 consultas y 10 presupuestos por hora (`app/Services/Limite.php`). Pasado ese límite, el presupuesto igual sigue en WhatsApp, pero no queda en el panel.
- **Navegador:** `bootstrap/app.php` manda los avisos de seguridad. El navegador solo ejecuta el código de `assets/js/`: un `<script>` o un `onclick` dentro del HTML no funcionan, y lo que se cargue de otro sitio hay que sumarlo a esa lista.
- **Cookies:** el aviso (`resources/views/partials/cookies.php`, `cookies.js`) deja elegir. Lo único optativo es el mapa de Google de Contacto, que se carga solo si `acepta_mapa()`. Si se agrega algo de otro sitio que use cookies, hay que sumarlo al aviso y a `resources/views/privacidad.php`.
- **Compras:** los precios y el stock se controlan en el servidor, y cada persona ve solo sus pedidos.

## Recuperar la contraseña por correo

En "¿Olvidaste tu contraseña?" (`app/Controllers/olvide.php`) el cliente elige: por WhatsApp, y un administrador le da una temporal con la llave de Usuarios, o por correo, con un código de 6 números (`app/Services/Recuperar.php`). Vence a los 3 minutos, sirve una vez y admite 5 intentos. Para un mismo correo se puede pedir 1 por minuto y 5 por día, y la página dice cuánto falta. Los correos salen de una cuenta de Gmail (`app/Services/Smtp.php`) que se pone en el panel, en **Correo**: ahí están los pasos, se prueba y avisa si deja de funcionar. Queda en `storage/correo.php`, que no se sube a Git. Si no se puso ninguna, usa `correo.smtp_usuario` y `correo.smtp_clave` de la configuración. Sin cuenta, o si Google anula su clave, el sitio ofrece solo WhatsApp.

## Acceso con Google

Sirve para registrarse y para iniciar sesión. En [Google Cloud](https://console.cloud.google.com/apis/credentials), el cliente de OAuth tiene que tener entre sus "URIs de redireccionamiento autorizados" la misma dirección que `google.redirect_uri` en la configuración:

- En XAMPP: `http://localhost/bretescep/google-callback.php`. Hay que abrir el sitio con `localhost`, no con `127.0.0.1`.
- En el hosting: `https://` + el dominio + `/google-callback.php`.

Cada ingreso vale una sola vez y vence a los 10 minutos, y lleva una comprobación (PKCE) para que un código robado no sirva. El token de Google se usa para leer el nombre y el correo, y se descarta: no se guarda en la sesión, en la base ni en los registros.

Si el correo de Google ya tenía una cuenta con contraseña, se pide esa contraseña una vez para unirlas (`unir-google.php`). Así, quien se haya registrado con un correo ajeno no termina compartiendo la cuenta con su dueño.
