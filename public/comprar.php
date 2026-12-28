<?php
/** Finalizar la compra: adónde se entrega, los datos y la confirmación. Recibe el carrito por POST y lo guarda en la sesión. */
require __DIR__ . '/../app/bootstrap.php';

// Viene del carrito
if (isset($_POST['productos']) && mismo_origen()) {
    $lista   = Pedidos::productos(campo('productos'));
    $elegido = array_map(fn($nombre, $p) => ['nombre' => (string) $nombre, 'cantidad' => $p['cantidad']], array_keys($lista), $lista);
    if (!Auth::autenticado()) {
        // La sesión venció con el carrito abierto: entra de nuevo y sigue con lo que había elegido
        $_SESSION['carrito'] = $elegido;
        $_SESSION['volver']  = Pedidos::CARRITO;
        redirigir('login.php');
    }
    $_SESSION['compra'] = $elegido;
    redirigir('comprar.php');
}
if (!Auth::autenticado()) {
    $_SESSION['volver'] = Pedidos::CARRITO;
    redirigir('login.php');
}

$pdo       = Database::conectar();
$productos = $pdo ? Pedidos::productos(json_encode($_SESSION['compra'] ?? [])) : [];
if (!$productos) {
    // Tocó dos veces "Confirmar": el pedido ya está hecho
    if (!empty($_SESSION['pedido_nuevo'])) {
        redirigir('pago.php?pedido=' . $_SESSION['pedido_nuevo']);
    }
    if ($pdo === null) {
        avisar('Ahora no podemos tomar pedidos. Probá de nuevo en un rato.', 'error');
    }
    redirigir('tienda.php');
}

$medios = array_keys(Pagos::medios());
// Si algún precio cambia mientras completa el formulario, tiene que volver a ver el total
$version = md5(json_encode($productos));
$error   = '';
$datos   = ['nombre' => $_SESSION['usuario_nombre'] ?? '', 'telefono' => $_SESSION['usuario_telefono'] ?? '', 'latitud' => '', 'longitud' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = ['nombre' => campo_linea('nombre', 100), 'telefono' => campo_linea('telefono', 50), 'latitud' => campo_linea('latitud', 20), 'longitud' => campo_linea('longitud', 20)];
    if (!csrf_valido()) {
        $error = 'El formulario venció. Revisá los datos y confirmá de nuevo.';
    } elseif ($datos['nombre'] === '' || strlen(preg_replace('/\D/', '', $datos['telefono'])) < 6) {
        $error = 'Escribí tu nombre y tu teléfono completo.';
    } elseif (campo('acepto') !== '1') {
        $error = 'Para tomar tu pedido necesitamos que aceptes que guardemos tus datos.';
    } elseif (campo('version') !== $version) {
        $error = 'Cambió un precio mientras comprabas. Revisá el total y confirmá de nuevo.';
    } else {
        try {
            $id = Pedidos::guardar($pdo, (int) $_SESSION['usuario_id'], $datos['nombre'], $datos['telefono'], Pedidos::punto($datos['latitud'], $datos['longitud']), $productos);
            if ($id) {
                unset($_SESSION['compra']);
                $_SESSION['pedido_nuevo'] = $id;
                $_SESSION['vaciar_carrito'] = true;
                // La próxima compra ya tiene el teléfono puesto
                if (($_SESSION['usuario_telefono'] ?? '') === '') {
                    Cuenta::recordarTelefono($pdo, (int) $_SESSION['usuario_id'], $datos['telefono']);
                }
                redirigir('pago.php?pedido=' . $id);
            }
            $error = 'No pudimos guardar tu pedido. Probá de nuevo en un rato.';
        } catch (SinStock | SinPagar $e) {
            $error = 'No pudimos tomar tu pedido. ' . $e->getMessage();
        }
    }
}

vista('partials/head', ['titulo' => 'Finalizar compra | Bretes Y Cepos Py', 'css' => ['compra.css']]);
vista('partials/header');
vista('comprar', compact('productos', 'medios', 'version', 'error', 'datos'));
vista('partials/footer');
vista('partials/scripts', ['js' => ['compra.js']]);
