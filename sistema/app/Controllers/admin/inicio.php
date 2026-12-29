<?php
/** Portada del panel: qué hay que resolver, últimos pedidos y estado del catálogo. */
$pdo = Auth::exigirPanel();
Pedidos::cancelarVencidos($pdo);

// Cuántos esperan respuesta y desde hace cuánto espera el primero
$espera = fn(string $tabla, string $cuales, string $fecha = 'fecha') => $pdo->query(
    "SELECT COUNT(*) AS cantidad, MIN($fecha) AS fecha, COALESCE(TIMESTAMPDIFF(MINUTE, MIN($fecha), NOW()), 0) AS minutos FROM $tabla WHERE $cuales"
)->fetch();
$pagos        = $espera('pedidos', "estado = 'pendiente' AND pago_archivo IS NOT NULL", 'pago_fecha');
$entregas     = $espera('pedidos', "estado = 'pagado'", 'pagado_fecha');
$presupuestos = $espera('presupuestos', "estado = 'nuevo'");
$consultas    = $espera('consultas', "estado = 'nueva'");

$productos = $pdo->query('SELECT imagen, precio, stock, activo FROM productos')->fetchAll();
$tienda    = array_filter($productos, fn($p) => $p['precio'] !== null);
$a_pedido  = array_filter($productos, fn($p) => $p['precio'] === null);
$sin_foto  = fn(array $lista) => count(array_filter($lista, fn($p) => !Imagenes::existe($p['imagen'])));
$agotados  = count(array_filter($tienda, fn($p) => $p['activo'] && $p['stock'] === 0));

// Personas que esperan algo: [ícono, qué, cuántas, hace cuánto espera la primera, dónde se atiende]
$desde   = fn(array $e, string $primero = 'El primero') => match (true) {
    !$e['cantidad'] => 'Nada pendiente',
    !$e['fecha']    => 'Por resolver', // un pedido viejo puede no tener la fecha anotada
    default         => ucfirst(($e['cantidad'] > 1 ? "$primero, " : '') . hace($e['fecha'], $e['minutos'])),
};
$esperan = [
    ['fa-receipt', 'Pagos por revisar', (int) $pagos['cantidad'], $desde($pagos), 'pedidos'],
    ['fa-truck', 'Pedidos por entregar', (int) $entregas['cantidad'], $desde($entregas), 'pedidos?estado=pagado'],
    ['fa-file-invoice-dollar', 'Presupuestos nuevos', (int) $presupuestos['cantidad'], $desde($presupuestos), 'presupuestos'],
    ['fa-envelope', 'Consultas nuevas', (int) $consultas['cantidad'], $desde($consultas, 'La primera'), 'consultas'],
];

// Lo que falta en el sitio: [ícono, qué falta, detalle, dónde se resuelve, qué dice el botón, si es urgente, [hechos, total] o null]
$tareas = [];
if (Auth::esAdmin() && !Pagos::medios()) {
    $tareas[] = ajuste('giro_billetera') !== ''
        ? ['fa-wallet', 'Falta tu número de línea', 'Cargaste la billetera, pero no el teléfono adonde te giran', 'ajustes#pago', 'Cargar número', true, null]
        : ['fa-wallet', 'Cargá dónde te pagan', 'Sin tu cuenta o tu línea, el cliente no sabe adónde pagar', 'ajustes#pago', 'Cargar', true, null];
}
if (Auth::esAdmin() && !Correo::cuenta()) {
    $tareas[] = ['fa-paper-plane', 'Poné el correo que manda los códigos', 'Sin eso, quien olvida su contraseña tiene que escribirles', 'correo', 'Poner', false, null];
} elseif (Auth::esAdmin() && Correo::fallando()) {
    $tareas[] = ['fa-paper-plane', 'El correo dejó de funcionar', 'A los clientes no les llega el código para recuperar su contraseña', 'correo', 'Arreglar', true, null];
}
if ($agotados) {
    $tareas[] = ['fa-box-open', $agotados === 1 ? '1 producto agotado' : "$agotados productos agotados", 'En la Tienda aparece sin el botón de compra', 'tienda?ver=agotado', 'Reponer', true, null];
}
if (!$tienda) {
    $tareas[] = ['fa-store', 'La Tienda está vacía', 'Agregá un producto con precio para empezar a vender', 'producto?tienda=1', 'Agregar', false, null];
} elseif ($n = $sin_foto($tienda)) {
    $tareas[] = ['fa-camera', 'Fotos de la Tienda', count($tienda) - $n . ' de ' . count($tienda) . ' con foto', 'tienda?ver=sin-foto', 'Subir fotos', false, [count($tienda) - $n, count($tienda)]];
}
if ($n = $sin_foto($a_pedido)) {
    $tareas[] = ['fa-camera', 'Fotos de Equipamientos', count($a_pedido) - $n . ' de ' . count($a_pedido) . ' con foto', 'equipamientos?ver=sin-foto', 'Subir fotos', false, [count($a_pedido) - $n, count($a_pedido)]];
}
if (Auth::esAdmin() && $faltan = Ajustes::faltan()) {
    $total = count(array_filter(Ajustes::campos(), fn($campo) => !empty($campo['falta'])));
    $tareas[] = ['fa-file-signature', 'Datos de la empresa', 'Falta: ' . implode(', ', $faltan), 'ajustes#empresa', 'Completar', false, [$total - count($faltan), $total]];
}

// Ventas confirmadas: este mes y el anterior
$ventas = fn(string $desde, string $hasta) => $pdo->query(
    "SELECT COUNT(DISTINCT p.id) AS cantidad, COALESCE(SUM(x.cantidad * x.precio), 0) AS monto FROM pedidos p JOIN pedido_productos x ON x.pedido_id = p.id
     WHERE p.estado IN ('pagado', 'enviado', 'entregado') AND p.pagado_fecha >= $desde AND p.pagado_fecha < $hasta"
)->fetch();
$este_mes = "DATE_FORMAT(NOW(), '%Y-%m-01')";

vista('admin/inicio', ['titulo' => 'Inicio', 'seccion' => 'inicio']);
vista('admin/resumen', [
    'esperan'    => $esperan,
    'tareas'     => $tareas,
    'ultimos'    => Pedidos::ultimos($pdo, 5),
    'vendido'    => $ventas($este_mes, 'NOW() + INTERVAL 1 DAY'),
    'anterior'   => (int) $ventas("$este_mes - INTERVAL 1 MONTH", $este_mes)['monto'],
    'interes'    => Presupuestos::masPedidos($pdo),
    'cantidades' => [
        'equipamientos' => ['fa-tools', 'Equipamientos', count($a_pedido)],
        'tienda'        => ['fa-store', 'En la Tienda', count($tienda)],
        'categorias'    => ['fa-tags', 'Categorías', (int) $pdo->query('SELECT COUNT(*) FROM categorias')->fetchColumn()],
        'galeria'       => ['fa-images', 'En la Galería', (int) $pdo->query('SELECT COUNT(*) FROM galeria')->fetchColumn()],
    ],
]);
vista('admin/fin');
