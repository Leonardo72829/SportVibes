<?php
declare(strict_types=1);

/**
 * Material Design 3 Dark Theme HTML Email Templates for SportVibes
 * All CSS is inline; no external stylesheets or fonts.
 * Designed for maximum email client compatibility.
 * 
 * Implements the SportVibes Material Design 3 dark theme with these core colors:
 * - Surface: #0B0E16 (dark background)
 * - Surface Container: #141B2A (card background)
 * - Primary: #C8FF3D (lime accent for CTAs and highlights)
 * - On Surface: #F6F8FC (primary text)
 */
final class EmailTemplates
{
    // Dark theme surface colors
    private const COLOR_SURFACE = '#0B0E16';
    private const COLOR_SURFACE_CONTAINER_LOW = '#111726';
    private const COLOR_SURFACE_CONTAINER = '#141B2A';
    private const COLOR_SURFACE_CONTAINER_HIGH = '#293040';
    
    // Primary accent
    private const COLOR_PRIMARY = '#C8FF3D';
    private const COLOR_ON_PRIMARY = '#151F00';
    private const COLOR_PRIMARY_CONTAINER = '#394D00';
    
    // Secondary
    private const COLOR_SECONDARY = '#99B658';
    
    // On surface text
    private const COLOR_ON_SURFACE = '#F6F8FC';
    private const COLOR_ON_SURFACE_VARIANT = '#A4ABBF';
    
    // Semantic colors
    private const COLOR_OUTLINE = '#575E70';
    private const COLOR_OUTLINE_VARIANT = '#293040';
    private const COLOR_WARNING = '#F59E0B';
    private const COLOR_WARNING_CONTAINER = '#2A1E00';
    private const COLOR_WARNING_BORDER = '#7C5100';
    private const COLOR_SUCCESS = '#A3D700';
    private const COLOR_ERROR = '#FF5449';

    /**
     * Generate order confirmation email
     * 
     * @param array $data Keys: nombre, pedido_id, fecha, items (array of {nombre, cantidad, precio}), 
     *                     subtotal, envio, total, direccion
     */
    public static function confirmacionPedido(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['numero_pedido'] ?? $data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        // Show "Pendiente por asignar" if no guía/tracking number assigned (since confirmation is sent before guía is assigned)
        $guiaDisplay = 'Pendiente por asignar';
        $items = $data['items'] ?? [];
        $subtotal = htmlspecialchars($data['subtotal'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $envio = htmlspecialchars($data['envio'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $total = htmlspecialchars($data['total'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
        $direccion = htmlspecialchars($data['direccion'] ?? '—', ENT_QUOTES, 'UTF-8');

        // Build items table rows with alternating backgrounds
        $itemsHtml = '';
        $alternate = false;
        foreach ($items as $item) {
            $nombre_item = htmlspecialchars($item['nombre'] ?? '—', ENT_QUOTES, 'UTF-8');
            $cantidad = (int)($item['cantidad'] ?? 0);
            $precio = htmlspecialchars($item['precio'] ?? '$0.00', ENT_QUOTES, 'UTF-8');
            $bgColor = $alternate ? self::COLOR_SURFACE_CONTAINER : self::COLOR_SURFACE_CONTAINER_LOW;
            $itemsHtml .= sprintf(
                '<tr style="background-color:%s"><td style="padding:12px;border-bottom:1px solid %s;text-align:left;font-size:15px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td><td style="padding:12px;border-bottom:1px solid %s;text-align:center;font-size:15px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%d</td><td style="padding:12px;border-bottom:1px solid %s;text-align:right;font-size:15px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr>',
                $bgColor,
                self::COLOR_OUTLINE_VARIANT,
                self::COLOR_ON_SURFACE,
                $nombre_item,
                self::COLOR_OUTLINE_VARIANT,
                self::COLOR_ON_SURFACE,
                $cantidad,
                self::COLOR_OUTLINE_VARIANT,
                self::COLOR_ON_SURFACE,
                $precio
            );
            $alternate = !$alternate;
        }

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Tu pedido <strong>#%s</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:%s;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Número de Guía</p><p style="font-size:24px;font-weight:700;color:%s;margin:0;font-family:\'Courier New\',monospace">%s</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:%s"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s;font-family:\'Barlow Condensed\',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s;font-family:\'Barlow Condensed\',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:%s;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid %s;font-family:\'Barlow Condensed\',Arial,sans-serif">Precio</th></tr></thead><tbody>%s</tbody></table><div style="border-top:1px solid %s;padding-top:16px;margin-top:16px;background-color:%s"><table style="width:100%%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr><tr style="border-top:1px solid %s"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>%s</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_ON_SURFACE,
            $pedidoId,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_PRIMARY,
            $guiaDisplay,
            self::COLOR_ON_SURFACE,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_ON_SURFACE,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE,
            self::COLOR_OUTLINE_VARIANT,
            $itemsHtml,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_SURFACE_CONTAINER,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_ON_SURFACE,
            $subtotal,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_ON_SURFACE,
            $envio,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            $total,
            self::COLOR_ON_SURFACE,
            $direccion,
            self::COLOR_ON_SURFACE_VARIANT
        );

        return self::layoutHTML($content, 'Confirmación de Pedido');
    }

    /**
     * Generate order status update email
     * 
     * @param array $data Keys: nombre, numero_pedido, estado (procesando|enviado|entregado), fecha, 
     *                     numero_guia (optional tracking number for enviado state)
     */
    public static function actualizacionEstado(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? $data['cliente_nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['numero_pedido'] ?? $data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $estado = strtolower($data['estado'] ?? $data['estado_nuevo'] ?? 'procesando');
        $fecha = htmlspecialchars($data['fecha'] ?? date('d/m/Y'), ENT_QUOTES, 'UTF-8');
        $numeroGuia = htmlspecialchars($data['numero_guia'] ?? $data['guia'] ?? '', ENT_QUOTES, 'UTF-8');
        $mensaje = htmlspecialchars($data['mensaje_personalizado'] ?? $data['mensaje'] ?? 'Tu pedido ha sido actualizado.', ENT_QUOTES, 'UTF-8');

        // Define status order and labels
        $estados = ['en_preparacion' => 0, 'enviado' => 1, 'entregado' => 2];
        $currentStep = $estados[$estado] ?? 0;
        $statesLabels = ['En Preparación', 'Enviado', 'Entregado'];

        // Build 3-step progress stepper using tables
        $stepsHtml = '<table style="width:100%;border-collapse:collapse;margin:24px 0"><tr>';
        for ($i = 0; $i < 3; $i++) {
            $isActive = $i <= $currentStep;
            $dotColor = $isActive ? self::COLOR_PRIMARY : self::COLOR_OUTLINE_VARIANT;
            $textColor = $isActive ? self::COLOR_ON_SURFACE : self::COLOR_ON_SURFACE_VARIANT;
            $connectorColor = $i < 2 ? ($i < $currentStep ? self::COLOR_PRIMARY : self::COLOR_OUTLINE_VARIANT) : 'transparent';

            // Step circle cell
            $stepsHtml .= sprintf(
                '<td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%%;background-color:%s;border:2px solid %s;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:%s;font-weight:700;font-size:16px;font-family:\'Commissioner\',Arial,sans-serif">%d</span></div><p style="font-size:12px;color:%s;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:\'Barlow Condensed\',Arial,sans-serif">%s</p></td>',
                $dotColor,
                $dotColor,
                $isActive ? self::COLOR_ON_PRIMARY : self::COLOR_ON_SURFACE_VARIANT,
                $i + 1,
                $textColor,
                $statesLabels[$i]
            );

            // Connector line between steps
            if ($i < 2) {
                $stepsHtml .= sprintf(
                    '<td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:%s;width:100%%"></div></td>',
                    $connectorColor
                );
            }
        }
        $stepsHtml .= '</tr></table>';

        // Build state-specific details section
        $detallesHtml = '';
        if ($estado === 'en_preparacion') {
            $detallesHtml = sprintf(
                '<div style="background-color:%s;border-left:4px solid %s;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:%s;margin:0 0 8px 0;font-family:\'Commissioner\',Arial,sans-serif">📦 Empacando tu pedido</p><p style="font-size:13px;color:%s;margin:0;line-height:1.5;font-family:\'Commissioner\',Arial,sans-serif">Estamos preparando cuidadosamente tus artículos. Pronto recibirás el número de rastreo.</p></div>',
                self::COLOR_PRIMARY_CONTAINER,
                self::COLOR_PRIMARY,
                self::COLOR_ON_SURFACE,
                self::COLOR_ON_SURFACE_VARIANT
            );
        } elseif ($estado === 'enviado' && $numeroGuia !== '') {
            $detallesHtml = sprintf(
                '<div style="background-color:%s;border:2px solid %s;border-radius:12px;padding:20px;margin:16px 0;text-align:center"><p style="font-size:12px;color:%s;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Tu número de rastreo</p><p style="font-size:28px;font-weight:700;color:%s;margin:0;font-family:\'Courier New\',monospace;letter-spacing:2px">%s</p></div>',
                self::COLOR_SURFACE_CONTAINER_LOW,
                self::COLOR_PRIMARY,
                self::COLOR_ON_SURFACE_VARIANT,
                self::COLOR_PRIMARY,
                $numeroGuia
            );
        } elseif ($estado === 'entregado') {
            $detallesHtml = sprintf(
                '<div style="background-color:%s;border-left:4px solid %s;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:%s;margin:0 0 8px 0;font-family:\'Commissioner\',Arial,sans-serif">✓ Entregado</p><p style="font-size:13px;color:%s;margin:0;line-height:1.5;font-family:\'Commissioner\',Arial,sans-serif">¡Tu pedido ha llegado! Gracias por tu compra en SportVibes.</p></div>',
                self::COLOR_SUCCESS,
                self::COLOR_SUCCESS,
                self::COLOR_ON_SURFACE,
                self::COLOR_ON_SURFACE_VARIANT
            );
        }

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Pedido #%s</p>%s</div>%s<p style="font-size:15px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif"><strong>Fecha:</strong> %s</p></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            $pedidoId,
            $stepsHtml,
            $detallesHtml,
            self::COLOR_ON_SURFACE,
            $mensaje,
            self::COLOR_ON_SURFACE_VARIANT,
            $fecha
        );

        return self::layoutHTML($content, 'Actualización de Estado');
    }

    /**
     * Generate shipping guide email
     * 
     * @param array $data Keys: nombre, pedido_id, guia (tracking number), paqueteria (carrier name), 
     *                     fecha_estimada, direccion, tracking_url (optional carrier tracking URL)
     */
    public static function guiaEnvio(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $pedidoId = htmlspecialchars($data['pedido_id'] ?? '—', ENT_QUOTES, 'UTF-8');
        $guia = htmlspecialchars($data['guia'] ?? '—', ENT_QUOTES, 'UTF-8');
        $paqueteria = htmlspecialchars($data['paqueteria'] ?? '—', ENT_QUOTES, 'UTF-8');
        $fechaEstimada = htmlspecialchars($data['fecha_estimada'] ?? '—', ENT_QUOTES, 'UTF-8');
        $direccion = htmlspecialchars($data['direccion'] ?? '—', ENT_QUOTES, 'UTF-8');
        $trackingUrl = htmlspecialchars($data['tracking_url'] ?? '#', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Tu pedido <strong>#%s</strong> ha sido entregado a %s y está en camino hacia ti.</p><div style="background-color:%s;border:2px solid %s;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:%s;margin:0;font-family:\'Courier New\',monospace;letter-spacing:2px">%s</p><p style="font-size:12px;color:%s;margin:12px 0 0 0;font-family:\'Commissioner\',Arial,sans-serif">%s</p></div><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Detalles de Envío</p><table style="width:100%%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr><tr style="border-top:1px solid %s"><td style="padding:12px 0;text-align:left;font-size:14px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</td></tr><tr style="border-top:1px solid %s"><td style="padding:12px 0;text-align:left;font-size:14px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:%s;font-family:\'Commissioner\',Arial,sans-serif;word-break:break-word">%s</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="%s" style="display:inline-block;background-color:%s;color:%s;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:\'Barlow Condensed\',Arial,sans-serif">Rastrear envío</a></div></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_ON_SURFACE,
            $pedidoId,
            $paqueteria,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_PRIMARY,
            $guia,
            self::COLOR_ON_SURFACE_VARIANT,
            $paqueteria,
            self::COLOR_SURFACE_CONTAINER,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_ON_SURFACE,
            $paqueteria,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_ON_SURFACE,
            $fechaEstimada,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_ON_SURFACE,
            $direccion,
            $trackingUrl,
            self::COLOR_PRIMARY,
            self::COLOR_ON_PRIMARY
        );

        return self::layoutHTML($content, 'Guía de Envío');
    }

    /**
     * Generate support reply email
     * 
     * @param array $data Keys: nombre, ticket_id, asunto, mensaje (can include <p>, <br>, <strong>, <b>, <em>, <i>, <u>), agente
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
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Soporte</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">Respuesta a tu Consulta</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:%s;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Ticket #%s</p><p style="font-size:14px;font-weight:700;color:%s;margin:0;font-family:\'Commissioner\',Arial,sans-serif">%s</p></div><div style="background-color:%s;border-left:4px solid %s;border-radius:4px;padding:20px;margin:24px 0"><p style="font-size:14px;line-height:1.6;margin:0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</p><p style="font-size:12px;margin:12px 0 0 0;color:%s;text-align:right;font-family:\'Commissioner\',Arial,sans-serif">— %s</p></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Si tienes más preguntas o necesitas más ayuda, no dudes en responder a este correo.</p></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            $ticketId,
            self::COLOR_ON_SURFACE,
            $asunto,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            $mensaje,
            self::COLOR_ON_SURFACE_VARIANT,
            $agente,
            self::COLOR_ON_SURFACE_VARIANT
        );

        return self::layoutHTML($content, 'Respuesta de Soporte');
    }

    /**
     * Generate password recovery email
     * 
     * @param array $data Keys: nombre, link, expira (default '1 hora')
     */
    public static function recuperacionContrasena(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($data['link'] ?? '#', ENT_QUOTES, 'UTF-8');
        $expira = htmlspecialchars($data['expira'] ?? '1 hora', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">Seguridad de cuenta</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">Restablece tu Contraseña</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hemos recibido una solicitud para restablecer tu contraseña. Haz clic en el botón a continuación para crear una nueva.</p><a href="%s" style="display:inline-block;background-color:%s;color:%s;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:\'Barlow Condensed\',Arial,sans-serif">Restablecer contraseña</a><div style="border-top:1px solid %s;padding-top:16px;margin-top:16px"><p style="font-size:12px;line-height:1.6;margin:0 0 8px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">O copia este enlace en tu navegador:</p><div style="word-break:break-all;font-family:\'Courier New\',monospace;font-size:13px;color:%s;font-family:\'Commissioner\',Arial,sans-serif">%s</div></div></div><div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:16px;margin:24px 0"><p style="font-size:12px;margin:0;color:%s;line-height:1.6;font-family:\'Commissioner\',Arial,sans-serif"><strong style="color:%s">⚠ Nota de seguridad:</strong> Este enlace expirará en %s. Si no solicitaste cambiar tu contraseña, puedes ignorar este correo de forma segura.</p></div><p style="font-size:12px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">El equipo de SportVibes</p></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            $link,
            self::COLOR_PRIMARY,
            self::COLOR_ON_PRIMARY,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_PRIMARY,
            $link,
            self::COLOR_WARNING_CONTAINER,
            self::COLOR_WARNING_BORDER,
            self::COLOR_ON_SURFACE,
            self::COLOR_WARNING,
            $expira,
            self::COLOR_ON_SURFACE_VARIANT
        );

        return self::layoutHTML($content, 'Restablecimiento de Contraseña');
    }

    /**
     * Generate registration confirmation email
     * 
     * @param array $data Keys: nombre, link
     */
    public static function confirmacionRegistro(array $data): string
    {
        $nombre = htmlspecialchars($data['nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($data['link'] ?? '#', ENT_QUOTES, 'UTF-8');

        $content = sprintf(
            '<div style="color:%s"><p style="font-size:12px;color:%s;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:\'Barlow Condensed\',Arial,sans-serif">¡Bienvenido!</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:%s;font-family:\'Barlow Condensed\',Arial,sans-serif;text-transform:uppercase">Bienvenido a SportVibes</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Hola %s,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Gracias por registrarte en SportVibes. Para activar tu cuenta y comenzar a disfrutar de nuestros servicios, haz clic en el botón a continuación.</p><div style="text-align:center;margin:24px 0"><a href="%s" style="display:inline-block;background-color:%s;color:%s;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:\'Barlow Condensed\',Arial,sans-serif">Activar mi cuenta</a></div><p style="font-size:14px;font-weight:700;margin:24px 0 12px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">¿Por qué elegir SportVibes?</p><table style="margin:12px 0 24px 0;border-collapse:collapse"><tr><td style="padding:0 12px 8px 0;font-size:16px;color:%s;font-family:\'Commissioner\',Arial,sans-serif;vertical-align:top">✓</td><td style="padding:0 0 8px 0;font-size:14px;line-height:1.6;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Amplio catálogo de artículos deportivos</td></tr><tr><td style="padding:0 12px 8px 0;font-size:16px;color:%s;font-family:\'Commissioner\',Arial,sans-serif;vertical-align:top">✓</td><td style="padding:0 0 8px 0;font-size:14px;line-height:1.6;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Pagos 100%% seguros con encriptación</td></tr><tr><td style="padding:0 12px 8px 0;font-size:16px;color:%s;font-family:\'Commissioner\',Arial,sans-serif;vertical-align:top">✓</td><td style="padding:0 0 8px 0;font-size:14px;line-height:1.6;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Envíos rápidos a toda la república</td></tr></table><p style="font-size:12px;line-height:1.6;margin:24px 0;color:%s;font-family:\'Commissioner\',Arial,sans-serif">Si no creaste esta cuenta, por favor ignora este correo.</p></div>',
            self::COLOR_ON_SURFACE,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            $nombre,
            self::COLOR_ON_SURFACE,
            $link,
            self::COLOR_PRIMARY,
            self::COLOR_ON_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_SUCCESS,
            self::COLOR_ON_SURFACE,
            self::COLOR_SUCCESS,
            self::COLOR_ON_SURFACE,
            self::COLOR_SUCCESS,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT
        );

        return self::layoutHTML($content, 'Confirmación de Registro');
    }

    /**
     * Shared layout wrapper for all templates
     * Wraps content in Material Design 3 dark theme HTML envelope with header, footer, responsive container
     * 
     * @param string $content HTML content (already formatted)
     * @param string $pageTitle Browser title (optional)
     * @return string Complete HTML email document
     */
    private static function layoutHTML(string $content, string $pageTitle = ''): string
    {
        $pageTitle = htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');
        
        return sprintf(
            '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>%s</title>
</head>
<body style="margin:0;padding:0;background-color:%s;font-family:\'Commissioner\',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:%s">
        <!-- Outer container -->
        <table style="width:100%%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:%s;padding:24px;text-align:center;border:1px solid %s;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:%s;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:\'Barlow Condensed\',Arial,sans-serif;font-size:24px;font-weight:700;color:%s;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:%s;text-transform:uppercase;letter-spacing:0.5px;font-family:\'Barlow Condensed\',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:%s;border-collapse:collapse">
              <div style="background-color:%s;border:1px solid %s;border-radius:12px;padding:32px;margin:0">
                %s
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:%s;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:%s;line-height:1.5;font-family:\'Commissioner\',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>',
            $pageTitle,
            self::COLOR_SURFACE,
            self::COLOR_SURFACE,
            self::COLOR_SURFACE_CONTAINER_LOW,
            self::COLOR_OUTLINE_VARIANT,
            self::COLOR_PRIMARY,
            self::COLOR_ON_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT,
            self::COLOR_SURFACE,
            self::COLOR_SURFACE_CONTAINER,
            self::COLOR_OUTLINE_VARIANT,
            $content,
            self::COLOR_SURFACE,
            self::COLOR_ON_SURFACE_VARIANT
        );
    }
}
