<?php

/** Lee un valor de configuración: config('db.host'). */
function config(string $clave)
{
    static $config = null;
    if ($config === null) {
        $local  = BASE_PATH . '/config/config.local.php';
        $config = require is_file($local) ? $local : BASE_PATH . '/config/config.example.php';
    }

    $valor = $config;
    foreach (explode('.', $clave) as $parte) {
        $valor = $valor[$parte] ?? null;
    }
    return $valor;
}

/** Escapa texto para mostrarlo en HTML. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/** Dato del sitio editable desde el panel, sin escapar: usar con e(). */
function ajuste(string $clave): string
{
    return Ajustes::valor($clave);
}

/** Teléfono solo con dígitos, para enlaces de WhatsApp y llamadas. */
function whatsapp(): string
{
    return preg_replace('/\D/', '', ajuste('telefono'));
}

/** Muestra una vista de views/: vista('home/hero', ['dato' => 1]). */
function vista(string $__nombre, array $__datos = []): void
{
    extract($__datos, EXTR_SKIP);
    require BASE_PATH . '/views/' . $__nombre . '.php';
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Lee un campo de texto enviado por POST. */
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? trim(mb_scrub($valor, 'UTF-8')) : '';
}

/** Guarda un aviso para mostrarlo en la próxima página. */
function avisar(string $texto, string $tipo = 'ok'): void
{
    $_SESSION['aviso'] = ['texto' => $texto, 'tipo' => $tipo];
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Campo oculto que debe llevar todo formulario POST. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valido(): bool
{
    return hash_equals(csrf_token(), campo('csrf'));
}
