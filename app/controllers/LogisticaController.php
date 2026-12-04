<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Mailer.php';

/**
 * RF-12, RF-18 y RF-19: preparación, envío y seguimiento.
 * SP07: aviso por correo con número de guía. SP09: solo logística cambia el estado.
 */
final class LogisticaController
{
    private const ESTADOS = ['en_preparacion', 'enviado', 'entregado'];

    public static function index(): void
    {
        Auth::requerirRol(['logistica']);
        $filtro = (string) ($_GET['filtro'] ?? 'activos');
        if (!in_array($filtro, ['activos', 'entregados', 'todos'], true)) {
            $filtro = 'activos';
        }
        $busqueda = trim((string) ($_GET['q'] ?? ''));

        $where = [];
        $parametros = [];
        if ($filtro === 'activos') {
            $where[] = "p.estado IN ('pagado','en_preparacion','enviado')";
        } elseif ($filtro === 'entregados') {
            $where[] = "p.estado = 'entregado'";
        } else {
            $where[] = "p.estado IN ('pagado','en_preparacion','enviado','entregado')";
        }

        if ($busqueda !== '') {
            $where[] = '(p.numero_pedido LIKE ? OR u.nombre LIKE ? OR p.numero_guia LIKE ?)';
            $like = '%' . $busqueda . '%';
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        View::render('logistica', [
            'pedidos' => Database::todos(
                'SELECT p.id, p.numero_pedido, p.estado, p.total, p.numero_guia, p.fecha_pago,
                        u.nombre AS cliente, u.correo, d.ciudad, d.estado AS estado_envio,
                        d.calle, d.numero_ext, d.colonia, d.codigo_postal, d.referencia,
                        (SELECT COALESCE(SUM(d2.cantidad), 0) FROM pedido_detalle d2 WHERE d2.pedido_id = p.id) AS articulos
                 FROM pedidos p
                 JOIN usuarios u ON u.id = p.usuario_id
                 JOIN direcciones d ON d.id = p.direccion_id
                 WHERE ' . implode(' AND ', $where) . '
                 ORDER BY p.id DESC',
                $parametros
            ),
            'estados' => self::ESTADOS,
            'filtro' => $filtro,
            'busqueda' => $busqueda,
        ], 'Logística');
    }

    public static function detalle(array $parametros): void
    {
        Auth::requerirRol(['logistica']);
        $id = Validator::entero($parametros[0] ?? null, 1);
        $pedido = $id === null ? null : Database::uno(
            'SELECT p.*, u.nombre AS cliente, u.correo,
                    d.calle, d.numero_ext, d.colonia, d.codigo_postal, d.ciudad, d.estado AS estado_envio, d.referencia
             FROM pedidos p
             JOIN usuarios u ON u.id = p.usuario_id
             JOIN direcciones d ON d.id = p.direccion_id
             WHERE p.id = ?',
            [$id]
        );

        if ($pedido === null) {
            http_response_code(404);
            View::render('404', [], 'Pedido no encontrado');
            return;
        }

        View::render('logistica_detalle', [
            'pedido' => $pedido,
            'items' => Database::todos(
                'SELECT pd.*, p.nombre, t.etiqueta AS talla
                 FROM pedido_detalle pd
                 JOIN productos p ON p.id = pd.producto_id
                 JOIN tallas t ON t.id = pd.talla_id
                 WHERE pd.pedido_id = ? ORDER BY pd.id',
                [$id]
            ),
            'historial' => Database::todos(
                'SELECT h.*, u.nombre AS usuario FROM historial_estados h
                 JOIN usuarios u ON u.id = h.usuario_id
                 WHERE h.pedido_id = ? ORDER BY h.id',
                [$id]
            ),
            'estados' => self::ESTADOS,
        ], 'Envío ' . $pedido['numero_pedido']);
    }

    public static function registrarGuia(array $parametros): void
    {
        Auth::requerirRol(['logistica']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $guia = Validator::texto($_POST['numero_guia'] ?? '', 4, 60);
        $pedido = $id === null ? null : self::pedido($id);

        if ($pedido === null || $guia === null) {
            flash('error', 'Revisa el pedido y el número de guía.');
            redirect('logistica');
        }
        if (!in_array($pedido['estado'], ['pagado', 'en_preparacion'], true)) {
            flash('error', 'Ese pedido ya tiene guía o no está listo para envío.');
            redirect('logistica');
        }

        Database::ejecutar('UPDATE pedidos SET numero_guia = ? WHERE id = ?', [$guia, $id]);
        flash('exito', 'Número de guía registrado.');
        redirect('logistica');
    }

    public static function cambiarEstado(array $parametros): void
    {
        Auth::requerirRol(['logistica']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $estado = (string) ($_POST['estado'] ?? '');
        $numeroGuia = trim((string) ($_POST['numero_guia'] ?? ''));
        $pedido = $id === null ? null : self::pedido($id);

        if ($pedido === null || !in_array($estado, self::ESTADOS, true)) {
            flash('error', 'Estado no válido.');
            redirect('logistica');
        }

        // Validar que se ingrese guía cuando cambia a "enviado"
        if ($estado === 'enviado' && $numeroGuia === '') {
            flash('error', 'Debes ingresar un número de guía para cambiar a "Enviado".');
            redirect('logistica/' . $id . '/estado');
        }

        // Usar guía existente si no se ingresa una nueva
        $numeroGuiaFinal = $numeroGuia !== '' ? $numeroGuia : $pedido['numero_guia'];

        Database::ejecutar(
            'UPDATE pedidos SET estado = ?, numero_guia = ? WHERE id = ?',
            [$estado, $numeroGuiaFinal !== '' ? $numeroGuiaFinal : null, $id]
        );
        Database::ejecutar(
            'INSERT INTO historial_estados (pedido_id, estado, usuario_id) VALUES (?, ?, ?)',
            [$id, $estado, (int) Auth::id()]
        );

        // Generar mensaje personalizado según el estado
        $mensajesPorEstado = [
            'en_preparacion' => 'Tu pedido está siendo empacado cuidadosamente en nuestro almacén. Pronto recibirás el número de rastreo.',
            'enviado' => 'Tu pedido está en camino hacia ti. Número de rastreo: ' . ($numeroGuiaFinal !== '' ? $numeroGuiaFinal : '—'),
            'entregado' => 'Tu pedido ha sido entregado. Gracias por tu compra en SportVibes.',
            'pagado' => 'Tu pago ha sido confirmado. Comenzaremos a preparar tu pedido.',
        ];
        $mensajePersonalizado = $mensajesPorEstado[$estado] ?? 'Tu pedido ha sido actualizado.';

        // SP07: el cliente recibe el aviso con la actualización de estado.
        Mailer::enviarConPlantilla(
            (string) $pedido['correo'],
            (string) $pedido['cliente'],
            'Actualización de tu pedido ' . $pedido['numero_pedido'],
            'actualizacion_estado',
            [
                'nombre'                  => $pedido['cliente'],
                'cliente_nombre'          => $pedido['cliente'],
                'numero_pedido'           => $pedido['numero_pedido'],
                'estado'                  => $estado,
                'estado_nuevo'            => $estado,
                'numero_guia'             => $numeroGuiaFinal !== '' ? $numeroGuiaFinal : null,
                'guia'                    => $numeroGuiaFinal !== '' ? $numeroGuiaFinal : null,
                'mensaje_personalizado'   => $mensajePersonalizado,
                'fecha'                   => date('d/m/Y')
            ],
            $id
        );

        // Si se cambió a "enviado" y hay guía, enviar email con la guía de envío
        if ($estado === 'enviado' && $numeroGuiaFinal !== '') {
            Mailer::enviarConPlantilla(
                (string) $pedido['correo'],
                (string) $pedido['cliente'],
                'Tu número de guía: ' . $numeroGuiaFinal,
                'guia_envio',
                [
                    'nombre'         => $pedido['cliente'],
                    'pedido_id'      => $pedido['numero_pedido'],
                    'guia'           => $numeroGuiaFinal,
                    'paqueteria'     => 'En proceso',
                    'fecha_estimada' => 'Próximos días',
                    'direccion'      => $pedido['calle'] . ' ' . ($pedido['numero_ext'] ?? '') . ', ' . $pedido['colonia'] . ', ' . $pedido['ciudad'],
                    'tracking_url'   => url('pedidos')
                ],
                $id
            );
        }

        flash('exito', 'Estado del pedido actualizado y cliente notificado.');
        redirect('logistica');
    }

    private static function pedido(int $id): ?array
    {
        return Database::uno(
            'SELECT p.*, u.nombre AS cliente, u.correo,
                    d.calle, d.numero_ext, d.colonia, d.ciudad, d.codigo_postal, d.estado AS estado_entrega
             FROM pedidos p 
             JOIN usuarios u ON u.id = p.usuario_id
             LEFT JOIN direcciones d ON d.id = p.direccion_id
             WHERE p.id = ?',
            [$id]
        );
    }
}
