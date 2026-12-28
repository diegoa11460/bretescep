<?php
/** Recibe el formulario de Equipamientos, lo guarda y sigue en WhatsApp con los datos ya escritos. No hace falta tener cuenta. */
require __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mismo_origen()) {
    redirigir('equipamientos.php');
}

$datos = [
    'producto'    => campo_linea('producto', 100) ?: 'Equipamiento',
    'nombre'      => campo_linea('nombre', 100),
    'telefono'    => campo_linea('telefono', 50),
    'ciudad'      => campo_linea('ciudad', 100),
    'instalacion' => ['si' => 1, 'no' => 0][campo('instalacion')] ?? null,
];
if ($datos['nombre'] === '' || strlen(preg_replace('/\D/', '', $datos['telefono'])) < 6 || campo('acepto') !== '1') {
    redirigir('equipamientos.php');
}

// Si no se pudo guardar, el cliente igual llega a WhatsApp
$numero   = Presupuestos::guardar($datos);
$mensaje  = "Hola, soy {$datos['nombre']}. Quiero un presupuesto" . ($numero ? " (N.º $numero)" : '') . ".\n\nEquipamiento: {$datos['producto']}";
$mensaje .= "\nCiudad: {$datos['ciudad']}";
$mensaje .= "\n¿Con instalación?: " . ([1 => 'Sí', 0 => 'No'][$datos['instalacion'] ?? -1] ?? '');
redirigir(enlace_whatsapp($mensaje));
