<?php
/** Teléfono, textos y fotos del inicio. Solo administradores. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirAdmin();

$valores = [];
foreach (Ajustes::campos() as $clave => $campo) {
    $valores[$clave] = Ajustes::valor($clave);
}
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_valido()) {
            throw new InvalidArgumentException($_POST === [] ? 'Las fotos son demasiado pesadas.' : 'El formulario venció. Revisá los datos y guardá de nuevo.');
        }

        $cambios = [];
        $fotos   = [];
        foreach (Ajustes::campos() as $clave => $campo) {
            if ($campo['tipo'] === 'imagen') {
                if (is_array($_FILES[$clave] ?? null) && $_FILES[$clave]['error'] !== UPLOAD_ERR_NO_FILE) {
                    $fotos[$clave] = $_FILES[$clave];
                } elseif (isset($_POST['original'][$clave])) {
                    $cambios[$clave] = null;
                }
                continue;
            }

            $valor = str_replace("\r\n", "\n", campo($clave));
            $valores[$clave] = $valor;
        }
        foreach (Ajustes::campos() as $clave => $campo) {
            if ($campo['tipo'] === 'imagen') {
                continue;
            }
            $valor = $valores[$clave];
            if (mb_strlen($valor) > $campo['max']) {
                throw new InvalidArgumentException("{$campo['etiqueta']}: el texto es demasiado largo.");
            }
            if ($campo['tipo'] === 'telefono' && $valor !== '' && !preg_match('/^\+?[\d\s().-]+$/', $valor)
                || $campo['tipo'] === 'telefono' && $valor !== '' && !in_array(strlen(preg_replace('/\D/', '', $valor)), range(10, 15), true)) {
                throw new InvalidArgumentException('Escribí el teléfono con código de país, por ejemplo +595 971 167 772.');
            }
            if ($campo['tipo'] === 'correo' && $valor !== '' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('El correo de la empresa no es válido.');
            }
            // Vacío o igual al original: no hace falta guardarlo
            $cambios[$clave] = $valor === '' || $valor === $campo['defecto'] ? null : $valor;
        }
        // Es fácil escribir el teléfono en el casillero de la billetera: así, el cliente no lo vería
        if (preg_match('/\d{4}/', preg_replace('/\D/', '', $valores['giro_billetera']))) {
            throw new InvalidArgumentException('En "Nombre de la billetera" va solo el nombre, como Tigo Money. El teléfono va en "Número de línea para recibir giros".');
        }
        foreach ($fotos as $clave => $archivo) {
            $cambios[$clave] = 'portada/' . Imagenes::guardar($archivo, 'portada');
        }

        Ajustes::guardar($pdo, $cambios);
        // Borra del disco las fotos reemplazadas
        foreach (Ajustes::campos() as $clave => $campo) {
            if ($campo['tipo'] === 'imagen' && array_key_exists($clave, $cambios)) {
                Imagenes::borrar(basename($valores[$clave]), 'portada');
            }
        }
        avisar('Cambios guardados.');
        redirigir('ajustes.php');
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

vista('admin/inicio', ['titulo' => 'Datos del sitio', 'seccion' => 'ajustes']);
vista('admin/ajustes', ['grupos' => require BASE_PATH . '/config/ajustes.php', 'valores' => $valores, 'error' => $error]);
vista('admin/fin');
