<?php

/** Pago por transferencia o giro: adónde se paga y los comprobantes que suben los clientes. */
class Pagos
{
    /**
     * Muestra "Pagar en línea: Próximamente" al finalizar la compra. Todavía no hay un proveedor conectado:
     * si el sitio se abre a clientes antes de tenerlo, conviene ponerlo en false.
     */
    public const ANUNCIAR_EN_LINEA = true;

    /** Fuera de public/: solo se ven desde el panel. */
    private const CARPETA = BASE_PATH . '/storage/pagos/';
    private const TIPOS   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
    private const MAXIMO  = 5 * 1024 * 1024;

    /** Adónde puede pagar el cliente: [forma de pago => [dato => valor]]. Vacío si no se cargó ninguna en el panel. */
    public static function medios(): array
    {
        $medios = [];
        if (ajuste('pago_cuenta') !== '' || ajuste('pago_alias') !== '') {
            $medios['Transferencia bancaria'] = [
                'Banco'         => ajuste('pago_banco'),
                'Titular'       => ajuste('pago_titular'),
                'RUC o cédula'  => ajuste('pago_documento'),
                'N.º de cuenta' => ajuste('pago_cuenta'),
                'Alias'         => ajuste('pago_alias'),
            ];
        }
        if (ajuste('giro_linea') !== '') {
            $medios['Giro a ' . (ajuste('giro_billetera') ?: 'una línea')] = [
                'N.º de línea' => ajuste('giro_linea'),
                'A nombre de'  => ajuste('giro_titular'),
            ];
        }
        return array_map(fn($datos) => array_filter($datos, fn($valor) => $valor !== ''), $medios);
    }

    /** Guarda el comprobante subido y devuelve el nombre del archivo. */
    public static function guardar(array $archivo): string
    {
        if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $archivo['size'] > self::MAXIMO) {
            throw new InvalidArgumentException('El comprobante no puede pesar más de 5 MB.');
        }
        if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException('Elegí el comprobante: una foto, una captura o un PDF.');
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('No se pudo subir el comprobante. Intentá de nuevo.');
        }
        // El formato se decide por el contenido, no por el nombre del archivo
        $extension = self::TIPOS[(new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name'])] ?? null;
        if ($extension === null) {
            throw new InvalidArgumentException('El comprobante tiene que ser una foto (JPG, PNG o WEBP) o un PDF.');
        }
        $nombre = 'pago-' . bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($archivo['tmp_name'], self::CARPETA . $nombre)) {
            throw new InvalidArgumentException('No se pudo guardar el comprobante en el servidor. Intentá de nuevo.');
        }
        return $nombre;
    }

    /** Muestra un comprobante. Quien llama ya controló el permiso. */
    public static function mostrar(string $nombre): void
    {
        $archivo = self::CARPETA . basename($nombre);
        if (!is_file($archivo)) {
            http_response_code(404);
            exit('El comprobante ya no está.');
        }
        header('Content-Type: ' . array_search(pathinfo($archivo, PATHINFO_EXTENSION), self::TIPOS, true));
        header('Content-Length: ' . filesize($archivo));
        header('Content-Disposition: inline; filename="' . basename($archivo) . '"');
        header_remove('Content-Security-Policy'); // es un archivo, no una página: le impediría al navegador abrir los PDF
        header('Cache-Control: private, no-store');
        readfile($archivo);
        exit;
    }

    public static function borrar(?string $nombre): void
    {
        if ($nombre) {
            @unlink(self::CARPETA . basename($nombre));
        }
    }
}
