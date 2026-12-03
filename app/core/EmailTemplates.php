<?php
declare(strict_types=1);

/**
 * Material Design 3 HTML Email Templates for SportVibes
 * All CSS is inline; no external stylesheets or fonts.
 * Designed for maximum email client compatibility.
 */
final class EmailTemplates
{
    private const COLOR_PRIMARY = '#1F41D6';
    private const COLOR_SUCCESS = '#4CAF50';
    private const COLOR_WARNING = '#FF9800';
    private const COLOR_ERROR = '#F44336';
    private const COLOR_TEXT = '#333333';
    private const COLOR_TEXT_SECONDARY = '#666666';
    private const COLOR_BACKGROUND = '#F5F5F5';
    private const COLOR_CARD = '#FFFFFF';
    private const COLOR_DIVIDER = '#E0E0E0';
    private const COLOR_DISABLED = '#BDBDBD';

    /**
     * Generate order confirmation email
     */
    public static function confirmacionPedido(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $fecha = htmlspecialchars($data['fecha'] ?? date('d/m/Y'), ENT_QUOTES, 'UTF-8');
        $items = $data['items'] ?? [];
        $subtotal = htmlspecialchars($data['subtotal'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $envio = htmlspecialchars($data['envio'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $total = htmlspecialchars($data['total'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $direccion = htmlspecialchars($data['direccion'] ?? '—', ENT_QUOTES, 'UTF-8');

        $itemsHtml = '';
        $alternate = false;
        foreach ($items as $item) {
            $nombre_item = htmlspecialchars($item['nombre'] ?? '—', ENT_QUOTES, 'UTF-8');
            $cantidad = (int)($item['cantidad'] ?? 0);
            $precio = htmlspecialchars($item['precio'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
            $bgColor = $alternate ? self::COLOR_BACKGROUND : self::COLOR_CARD;
            $itemsHtml .= sprintf(
                '<tr style="background-color:%s"><td style="padding:12px;border-bottom:1px solid %s;text-align:left;font-size:14px;color:%s">%s</td><td style="padding:12px;border-bottom:1px solid %s;text-align:center;font-size:14px;color:%s">%d</td><td style="padding:12px;border-bottom:1px solid %s;text-align:right;font-size:14px;color:%s">%s</td></tr>',
                $bgColor,
                self::COLOR_DIVIDER,
                self::COLOR_TEXT,
                $nombre_item,
                self::COLOR_DIVIDER,
                self::COLOR_TEXT,
                $cantidad,
                self::COLOR_DIVIDER,
                self::COLOR_TEXT,
                $precio
            );
            $alternate = !$alternate;
        }

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">¡Gracias por tu compra!</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Tu pedido <strong>#%s</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:%s;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:%s;margin:0;font-family:\'Courier New\',monospace">%s</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:%s"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s">Precio</th></tr></thead><tbody>%s</tbody></table><div style="border-top:1px solid %s;padding-top:16px;margin-top:16px"><div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px"><span style="color:%s">Subtotal:</span><span style="color:%s;font-weight:600">%s</span></div><div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px"><span style="color:%s">Envío:</span><span style="color:%s;font-weight:600">%s</span></div><div style="display:flex;justify-content:space-between;padding-top:12px;border-top:1px solid %s;font-size:16px"><span style="color:%s;font-weight:700">Total:</span><span style="color:%s;font-weight:700">%s</span></div></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s"><strong>Dirección de entrega:</strong><br>%s</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_TEXT,
            $pedidoId,
            self::COLOR_BACKGROUND,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_PRIMARY,
            $pedidoId,
            self::COLOR_TEXT,
            self::COLOR_BACKGROUND,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            $itemsHtml,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            $subtotal,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            $envio,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            $total,
            self::COLOR_TEXT,
            $direccion,
            self::COLOR_TEXT_SECONDARY
        );

        return self::layoutHTML($content, 'Confirmación de Pedido');
    }

    /**
     * Generate order status update email
     */
    public static function actualizacionEstado(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $estado = strtolower($data['estado'] ?? 'procesando');
        $fecha = htmlspecialchars($data['fecha'] ?? date('d/m/Y'), ENT_QUOTES, 'UTF-8');
        $mensaje = htmlspecialchars($data['mensaje'] ?? 'Tu pedido ha sido actualizado.', ENT_QUOTES, 'UTF-8');

        // Define status order
        $estados = ['procesando' => 0, 'enviado' => 1, 'entregado' => 2];
        $currentStep = $estados[$estado] ?? 0;
        $statesLabels = ['Procesando', 'Enviado', 'Entregado'];

        // Build 3-step progress bar using tables
        $stepsHtml = '<table style="width:100%;border-collapse:collapse;margin:24px 0"><tr>';
        for ($i = 0; $i < 3; $i++) {
            $isActive = $i <= $currentStep;
            $dotColor = $isActive ? self::COLOR_PRIMARY : self::COLOR_DISABLED;
            $lineColor = $i < 2 ? ($i < $currentStep ? self::COLOR_PRIMARY : self::COLOR_DISABLED) : 'transparent';

            $stepsHtml .= sprintf(
                '<td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%%;background-color:%s;border:2px solid %s;display:inline-flex;align-items:center;justify-content:center"><span style="color:white;font-weight:700;font-size:16px">%d</span></div><p style="font-size:12px;color:%s;margin:8px 0 0 0;font-weight:600;text-transform:uppercase">%s</p></td>',
                $dotColor,
                $dotColor,
                $i + 1,
                $isActive ? self::COLOR_TEXT : self::COLOR_TEXT_SECONDARY,
                $statesLabels[$i]
            );

            if ($i < 2) {
                $stepsHtml .= sprintf(
                    '<td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:%s;width:100%%"></div></td>',
                    $lineColor
                );
            }
        }
        $stepsHtml .= '</tr></table>';

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">Actualización de tu Pedido</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px">Pedido #%s</p>%s</div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s">%s</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s"><strong>Fecha:</strong> %s</p></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_BACKGROUND,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            $pedidoId,
            $stepsHtml,
            self::COLOR_TEXT,
            $mensaje,
            self::COLOR_TEXT_SECONDARY,
            $fecha
        );

        return self::layoutHTML($content, 'Actualización de Estado');
    }

    /**
     * Generate shipping guide email
     */
    public static function guiaEnvio(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $guia = htmlspecialchars($data['guia'] ?? '—', ENT_QUOTES, 'UTF-8');
        $paqueteria = htmlspecialchars($data['paqueteria'] ?? '—', ENT_QUOTES, 'UTF-8');
        $fechaEstimada = htmlspecialchars($data['fecha_estimada'] ?? '—', ENT_QUOTES, 'UTF-8');
        $direccion = htmlspecialchars($data['direccion'] ?? '—', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">Tu Paquete está en Camino</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Tu pedido #%s ha sido entregado a %s y está en camino hacia ti.</p><div style="background-color:%s;border:2px solid %s;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:%s;margin:0;font-family:\'Courier New\',monospace;letter-spacing:2px">%s</p><p style="font-size:12px;color:%s;margin:12px 0 0 0">%s</p></div><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:%s">Detalles de Envío</p><div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;border-bottom:1px solid %s;padding-bottom:12px"><span style="color:%s">Paquetería:</span><span style="color:%s;font-weight:600">%s</span></div><div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;border-bottom:1px solid %s;padding-bottom:12px"><span style="color:%s">Entrega estimada:</span><span style="color:%s;font-weight:600">%s</span></div><div style="display:flex;justify-content:space-between;font-size:14px"><span style="color:%s">Dirección:</span><span style="color:%s;font-weight:600;text-align:right;max-width:50%%">%s</span></div></div><div style="text-align:center;margin:24px 0"><a href="#" style="display:inline-block;background-color:%s;color:white;padding:12px 32px;border-radius:24px;text-decoration:none;font-weight:700;font-size:14px">Rastrear envío</a></div></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_TEXT,
            $pedidoId,
            $paqueteria,
            self::COLOR_BACKGROUND,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_PRIMARY,
            $guia,
            self::COLOR_TEXT_SECONDARY,
            $paqueteria,
            self::COLOR_BACKGROUND,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT,
            self::COLOR_PRIMARY
        );

        return self::layoutHTML($content, 'Guía de Envío');
    }

    /**
     * Generate support reply email
     */
    public static function respuestaSoporte(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $ticketId = htmlspecialchars($data['ticket_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $asunto = htmlspecialchars($data['asunto'] ?? '—', ENT_QUOTES, 'UTF-8');
        $mensaje = $data['mensaje'] ?? '—';
        $agente = htmlspecialchars($data['agente'] ?? 'Equipo de Soporte', ENT_QUOTES, 'UTF-8');

        // Sanitize message: allow basic HTML tags
        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u'];
        $mensaje = strip_tags($mensaje, '<' . implode('><', $allowed) . '>');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">Respuesta a tu Consulta</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:%s;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px">Ticket #%s</p><p style="font-size:14px;font-weight:700;color:%s;margin:0">%s</p></div><div style="background-color:%s;border-left:4px solid %s;border-radius:4px;padding:20px;margin:24px 0"><p style="font-size:14px;line-height:1.6;margin:0;color:%s">❝ %s</p><p style="font-size:12px;margin:12px 0 0 0;color:%s;text-align:right">— %s</p></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s">Si tienes más preguntas o necesitas más ayuda, no dudes en responder a este correo.</p></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_BACKGROUND,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            $ticketId,
            self::COLOR_TEXT,
            $asunto,
            self::COLOR_BACKGROUND,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT,
            $mensaje,
            self::COLOR_TEXT_SECONDARY,
            $agente,
            self::COLOR_TEXT_SECONDARY
        );

        return self::layoutHTML($content, 'Respuesta de Soporte');
    }

    /**
     * Generate password recovery email
     */
    public static function recuperacionContrasena(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($data['link'] ?? '#', ENT_QUOTES, 'UTF-8');
        $expira = htmlspecialchars($data['expira'] ?? '24 horas', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">Restablece tu Contraseña</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hemos recibido una solicitud para restablecer tu contraseña. Haz clic en el botón a continuación para crear una nueva.</p><a href="%s" style="display:inline-block;background-color:%s;color:white;padding:12px 32px;border-radius:24px;text-decoration:none;font-weight:700;font-size:14px;margin:0 auto">Restablecer contraseña</a><p style="font-size:12px;line-height:1.6;margin:24px 0 0 0;color:%s">O copia este enlace en tu navegador:<br><span style="word-break:break-all;font-family:\'Courier New\',monospace;font-size:11px">%s</span></p></div><div style="background-color:%s;border:1px solid %s;border-radius:8px;padding:16px;margin:24px 0"><p style="font-size:12px;margin:0;color:%s"><strong>⚠ Nota de seguridad:</strong> Este enlace expirará en %s. Si no solicitaste cambiar tu contraseña, puedes ignorar este correo de forma segura.</p></div><p style="font-size:12px;line-height:1.6;margin:24px 0;color:%s">El equipo de SportVibes</p></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_BACKGROUND,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT,
            $link,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $link,
            self::COLOR_WARNING,
            self::COLOR_DIVIDER,
            self::COLOR_TEXT_SECONDARY,
            $expira,
            self::COLOR_TEXT_SECONDARY
        );

        return self::layoutHTML($content, 'Restablecimiento de Contraseña');
    }

    /**
     * Generate registration confirmation email
     */
    public static function confirmacionRegistro(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($data['link'] ?? '#', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:18px;font-weight:700;margin:0 0 24px 0;color:%s">¡Bienvenido a SportVibes!</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Hola %s,</p><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s">Gracias por registrarte en SportVibes. Para activar tu cuenta y comenzar a disfrutar de nuestros servicios, haz clic en el botón a continuación.</p><div style="text-align:center;margin:24px 0"><a href="%s" style="display:inline-block;background-color:%s;color:white;padding:12px 32px;border-radius:24px;text-decoration:none;font-weight:700;font-size:14px">Activar mi cuenta</a></div><p style="font-size:14px;font-weight:700;margin:24px 0 12px 0;color:%s">¿Por qué elegir SportVibes?</p><ul style="margin:12px 0 24px 24px;padding:0;list-style-position:inside"><li style="font-size:14px;line-height:1.6;margin:0 0 8px 0;color:%s">✓ Amplio catálogo de artículos deportivos</li><li style="font-size:14px;line-height:1.6;margin:0 0 8px 0;color:%s">✓ Pagos 100%% seguros con encriptación</li><li style="font-size:14px;line-height:1.6;margin:0 0 8px 0;color:%s">✓ Envíos rápidos a toda la república</li></ul><p style="font-size:12px;line-height:1.6;margin:24px 0;color:%s">Si no creaste esta cuenta, por favor ignora este correo.</p></div>',
            self::COLOR_TEXT,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT_SECONDARY,
            $nombre,
            self::COLOR_TEXT,
            $link,
            self::COLOR_PRIMARY,
            self::COLOR_TEXT,
            self::COLOR_TEXT,
            self::COLOR_TEXT,
            self::COLOR_TEXT,
            self::COLOR_TEXT_SECONDARY
        );

        return self::layoutHTML($content, 'Confirmación de Registro');
    }

    /**
     * Shared layout wrapper for all templates
     * Wraps content in Material Design 3 HTML envelope with header, footer, responsive container
     */
    private static function layoutHTML(string $content, string $pageTitle = ''): string
    {
        return sprintf(
            '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>%s</title>
</head>
<body style="margin:0;padding:0;background-color:%s;font-family:\'Roboto\',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0">
        <!-- Outer container -->
        <table style="width:100%%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Banner -->
          <tr>
            <td style="background-color:%s;padding:32px 24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:28px;font-weight:700;color:white;letter-spacing:-0.5px">SportVibes</p>
              <p style="margin:4px 0 0 0;font-size:12px;color:rgba(255,255,255,0.8);text-transform:uppercase;letter-spacing:0.5px">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Card -->
          <tr>
            <td style="padding:32px 24px;background-color:%s;border-collapse:collapse">
              <div style="background-color:%s;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.12),0 1px 2px rgba(0,0,0,0.24);padding:32px;margin:0">
                %s
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:%s;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0 0 8px 0;font-size:12px;color:%s;line-height:1.5">© 2026 SportVibes. Todos los derechos reservados.</p>
              <p style="margin:0;font-size:11px;color:%s">Este es un mensaje automático, por favor no respondas a este correo.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>',
            htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'),
            self::COLOR_BACKGROUND,
            self::COLOR_PRIMARY,
            self::COLOR_BACKGROUND,
            self::COLOR_CARD,
            $content,
            self::COLOR_BACKGROUND,
            self::COLOR_TEXT_SECONDARY,
            self::COLOR_TEXT_SECONDARY
        );
    }
}
