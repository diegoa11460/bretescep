<?php

class Mailer
{
    /** Envía una consulta del formulario. Devuelve false si el servidor no la aceptó. */
    public static function enviarConsulta(array $datos): bool
    {
        $destinatario = config('correo.destinatario');
        if (!$destinatario) {
            error_log('Falta configurar correo.destinatario');
            return false;
        }

        ob_start();
        vista('emails/consulta', $datos);
        $html = ob_get_clean();

        $asunto  = "Nueva Consulta Web: {$datos['nombre']} [{$datos['servicio_texto']}]";
        $dominio = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['SERVER_NAME'] ?? 'localhost');

        $cabeceras = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: Web Bretes y Cepos <no-reply@' . $dominio . '>',
        ];
        if ($datos['email'] !== '') {
            $cabeceras[] = 'Reply-To: ' . $datos['email'];
        }

        $enviado = @mail(
            $destinatario,
            mb_encode_mimeheader($asunto, 'UTF-8', 'B'),
            $html,
            implode("\r\n", $cabeceras)
        );
        if (!$enviado) {
            error_log('No se pudo enviar una consulta: ' . (error_get_last()['message'] ?? 'mail() devolvió false'));
        }
        return $enviado;
    }
}
