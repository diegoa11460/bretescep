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

/** Ruta de un archivo de assets/. La versión cambia con cada edición, así el navegador no usa una copia vieja. */
function asset(string $ruta): string
{
    return 'assets/' . $ruta . '?v=' . filemtime(BASE_PATH . '/public/assets/' . $ruta);
}

/** Si aceptó las cookies del mapa de Google. La elección la guarda assets/js/cookies.js. */
function acepta_mapa(): bool
{
    return ($_COOKIE['cookies_elegidas'] ?? '') === 'todas';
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

/** Teléfono de un cliente en formato de WhatsApp: 0981 123 456 pasa a 595981123456. */
function telefono_whatsapp(string $telefono): string
{
    $digitos = preg_replace('/^00/', '', preg_replace('/\D/', '', $telefono));
    return preg_match('/^0?(9\d{8})$/', $digitos, $m) ? '595' . $m[1] : $digitos;
}

/** Datos que el cliente completa en el chat al pedir un presupuesto. */
function datos_presupuesto(): string
{
    return "Ciudad: \n¿Con instalación?: ";
}

/** Enlace al WhatsApp de la empresa con el mensaje ya escrito. */
function enlace_whatsapp(string $mensaje): string
{
    return 'https://wa.me/' . whatsapp() . '?text=' . rawurlencode($mensaje);
}

/** Igual, con los datos que hacen falta para un presupuesto. */
function enlace_presupuesto(string $mensaje): string
{
    return enlace_whatsapp($mensaje . "\n" . datos_presupuesto());
}

/** Muestra una vista de views/: vista('home/hero', ['dato' => 1]). */
function vista(string $__nombre, array $__datos = []): void
{
    extract($__datos, EXTR_SKIP);
    require BASE_PATH . '/views/' . $__nombre . '.php';
}

/** 1500000 se muestra como Gs. 1.500.000 */
function guaranies(int $monto): string
{
    return 'Gs. ' . number_format($monto, 0, ',', '.');
}

/** Hace cuánto pasó algo. Los minutos los calcula MySQL, que es quien puso la fecha. */
function hace(string $fecha, int $minutos): string
{
    if ($minutos >= 7 * 1440) {
        return 'el ' . date('d/m/Y', strtotime($fecha));
    }
    foreach ([1440 => 'día', 60 => 'hora', 1 => 'minuto'] as $unidad => $nombre) {
        if ($minutos >= $unidad) {
            $n = intdiv($minutos, $unidad);
            return "hace $n $nombre" . ($n === 1 ? '' : 's');
        }
    }
    return 'recién';
}

/** Cuánto falta, en palabras: "45 segundos", "12 minutos", "3 horas". login.js hace lo mismo para la cuenta regresiva. */
function cuanto_falta(int $segundos): string
{
    [$n, $nombre] = $segundos <= 60 ? [$segundos, 'segundo'] : ($segundos <= 3600 ? [(int) ceil($segundos / 60), 'minuto'] : [(int) ceil($segundos / 3600), 'hora']);
    return "$n $nombre" . ($n === 1 ? '' : 's');
}

/** Páginas del menú principal: archivo => nombre. */
function menu(): array
{
    return [
        'index.php'         => 'Inicio',
        'nosotros.php'      => 'Nosotros',
        'equipamientos.php' => 'Equipamientos',
        'tienda.php'        => 'Tienda',
        'galeria.php'       => 'Galería',
        'contacto.php'      => 'Contacto',
    ];
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Adónde seguir después de entrar: lo que la persona quería hacer o, si no había nada, $defecto. */
function volver(string $defecto): string
{
    $url = $_SESSION['volver'] ?? $defecto;
    unset($_SESSION['volver']);
    return $url;
}

/** Lee un campo de texto enviado por POST. */
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? trim(mb_scrub($valor, 'UTF-8')) : '';
}

/** Igual, en una sola línea y con un largo máximo. */
function campo_linea(string $nombre, int $largo): string
{
    return mb_substr(trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', campo($nombre))), 0, $largo);
}

/**
 * true si el formulario se envió desde este mismo sitio. Reemplaza a csrf_valido() en la compra y el presupuesto:
 * pueden quedar abiertos más tiempo que la sesión, y no se tienen que perder por eso.
 */
function mismo_origen(): bool
{
    $origen = parse_url($_SERVER['HTTP_ORIGIN'] ?? '');
    return ($origen['host'] ?? '') . (isset($origen['port']) ? ':' . $origen['port'] : '') === $_SERVER['HTTP_HOST'];
}

/** Casilla obligatoria para guardar datos personales (Decreto 1165/2014, art. 13). */
function casilla_datos(string $uso): string
{
    return '<label class="casilla-datos"><input type="checkbox" name="acepto" value="1" required> <span>Acepto que guarden mis datos para '
        . $uso . '. <a href="privacidad.php" target="_blank">Cómo los cuidamos</a></span></label>';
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
