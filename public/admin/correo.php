<?php
/** El Gmail que manda los códigos a quien olvida su contraseña: si funciona, probarlo y cambiarlo. Solo administradores. */
require __DIR__ . '/../../app/bootstrap.php';
$pdo = Auth::exigirAdmin();

$error   = '';
$usuario = Correo::cuenta()['usuario'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = campo('accion');
    if (!csrf_valido()) {
        $error = 'El formulario venció. Intentá de nuevo.';
    } elseif (!Limite::permite($pdo, 'correo')) {
        $error = 'Hiciste muchas pruebas seguidas. Esperá una hora y probá de nuevo.';
    } elseif ($accion === 'probar') {
        $para = $_SESSION['usuario_email'];
        ob_start();
        vista('emails/prueba');
        $html = ob_get_clean();
        if (Smtp::enviar($para, 'Prueba: el correo de tu página funciona', $html, 'Si te llegó este correo, los códigos para recuperar la contraseña también van a llegar.')) {
            avisar("Correo enviado. Te mandamos una prueba a $para. Si no la ves, mirá en Spam.");
        } else {
            avisar('No salió el correo de prueba. Abajo está qué hacer.', 'error');
        }
        redirigir('correo.php');
    } elseif ($accion === 'guardar') {
        $usuario = mb_strtolower(campo_linea('usuario', 100));
        $clave   = strtolower(preg_replace('/\s+/', '', campo('clave')));
        if (!filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
            $error = 'Escribí el Gmail completo, con @gmail.com.';
        } elseif (!preg_match('/^[a-z]{16}$/', $clave)) {
            $error = 'La clave tiene que ser las 16 letras que muestra Google. No es la contraseña con la que entrás a Gmail.';
        } elseif (($motivo = Smtp::probar($usuario, $clave)) !== '') {
            // No se guarda algo que no anda: sigue la cuenta que estaba
            $error = $motivo === 'clave'
                ? 'Google no aceptó esas letras para ese Gmail. Fijate que las hayas creado con esa misma cuenta, o creá otras.'
                : 'No pudimos conectar con Gmail. Puede ser internet: probá de nuevo en un rato.';
        } elseif (!Correo::guardar($usuario, $clave)) {
            $error = 'No se pudo guardar en el servidor. Avisale a quien te hizo la página.';
        } else {
            avisar("Correo guardado. Google lo aceptó: los códigos ya salen desde $usuario.");
            redirigir('correo.php');
        }
    }
}

vista('admin/inicio', ['titulo' => 'Correo', 'seccion' => 'correo']);
vista('admin/correo', ['cuenta' => Correo::cuenta(), 'estado' => Correo::estado()] + compact('usuario', 'error'));
vista('admin/fin');
