<?php
/** Alta de una cuenta con el rol elegido. Solo administradores. */
$pdo = Auth::exigirAdmin();

$cuenta = ['nombre' => '', 'email' => '', 'usuario' => '', 'rol' => ''];
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($cuenta as $campo => $_) {
        $cuenta[$campo] = campo($campo);
    }
    if (!csrf_valido()) {
        $error = 'El formulario venció. Revisá los datos y guardá de nuevo.';
    } elseif ($cuenta['nombre'] === '' || mb_strlen($cuenta['nombre']) > 100) {
        $error = 'Completá el nombre, de hasta 100 letras.';
    } elseif (!filter_var($cuenta['email'], FILTER_VALIDATE_EMAIL) || strlen($cuenta['email']) > 100) {
        $error = 'El correo no es válido.';
    } elseif (!preg_match(Auth::FORMATO_USUARIO, $cuenta['usuario'])) {
        $error = 'El usuario tiene que tener al menos 3 letras o números, sin espacios ni acentos.';
    } elseif (!isset(Auth::ROLES[$cuenta['rol']])) {
        $error = 'Elegí un rol.';
    } else {
        $clave = (new Auth($pdo))->crear($cuenta['nombre'], $cuenta['email'], $cuenta['usuario'], $cuenta['rol']);
        if ($clave !== null) {
            Historial::anotar($pdo, 'usuario', "Creó la cuenta de {$cuenta['nombre']} ({$cuenta['usuario']})", 'Rol: ' . Auth::ROLES[$cuenta['rol']][0]);
            // La contraseña no se guarda en ningún lado: se muestra una vez en la lista
            $_SESSION['cuenta_nueva'] = ['nombre' => $cuenta['nombre'], 'usuario' => $cuenta['usuario'], 'clave' => $clave];
            redirigir('usuarios');
        }
        $error = 'Ese usuario o correo ya tiene una cuenta. Podés cambiarle el rol en la lista de usuarios.';
    }
}

vista('admin/inicio', ['titulo' => 'Crear cuenta', 'seccion' => 'usuarios']);
vista('admin/usuario', compact('cuenta', 'error'));
vista('admin/fin');
