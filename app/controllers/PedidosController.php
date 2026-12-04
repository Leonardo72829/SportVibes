<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Mailer.php';
require_once __DIR__ . '/../core/PagoSimulado.php';
require_once __DIR__ . '/CarritoController.php';

/**
 * RF-10 a RF-14, RF-16, RF-17 y RF-19: dirección, pedido, pago simulado,
 * desconto automático de existencias (SP08) y correo de confirmación (RF-14).
 */
final class PedidosController
{
    public static function checkout(): void
    {
        Auth::requerirCliente();
        $usuarioId = (int) Auth::id();
        $items = CarritoController::obtenerItems($usuarioId);
        if ($items === []) {
            flash('error', 'Tu carrito está vacío.');
            redirect('carrito');
        }

        View::render('checkout', [
            'items' => $items,
            'direcciones' => Database::todos(
                'SELECT * FROM direcciones WHERE usuario_id = ? ORDER BY id DESC',
                [$usuarioId]
            ),
        ] + CarritoController::calcularTotales($items), 'Finalizar compra');
    }

    /**
     * Paso 2 del checkout v2. Solo lectura: valida la dirección y el carrito y
     * muestra el resumen antes del POST a /pedidos. Con el tema apagado, la ruta
     * vuelve al checkout clásico.
     */
    public static function checkoutPago(): void
    {
        if (!TEMA_V2) {
            redirect('checkout');
        }

        Auth::requerirCliente();
        $usuarioId = (int) Auth::id();
        $items = CarritoController::obtenerItems($usuarioId);
        if ($items === []) {
            flash('error', 'Tu carrito está vacío.');
            redirect('checkout');
        }

        $direccionId = Validator::entero($_GET['direccion'] ?? null, 1);
        $direccion = $direccionId === null
            ? null
            : Database::uno(
                'SELECT * FROM direcciones WHERE id = ? AND usuario_id = ?',
                [$direccionId, $usuarioId]
            );
        if ($direccion === null) {
            flash('error', 'Selecciona una dirección de entrega válida.');
            redirect('checkout');
        }

        View::render('checkout/pago', [
            'items' => $items,
            'direccion' => $direccion,
        ] + CarritoController::calcularTotales($items), 'Pago del pedido');
    }

    public static function guardarDireccion(): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $datos = self::validarDireccion($_POST);
        if ($datos === null) {
            flash('error', 'Revisa los datos de la dirección. El código postal debe tener 5 dígitos.');
            redirect('checkout');
        }

        Database::ejecutar(
            'INSERT INTO direcciones (usuario_id, calle, numero_ext, colonia, codigo_postal, ciudad, estado, referencia)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            array_merge([(int) Auth::id()], $datos)
        );
        flash('exito', 'Dirección guardada.');
        redirect(($_POST['origen'] ?? '') === 'perfil' ? 'perfil' : 'checkout');
    }

    public static function eliminarDireccion(array $parametros): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $usuarioId = (int) Auth::id();
        if ($id !== null) {
            $enUso = Database::uno('SELECT id FROM pedidos WHERE direccion_id = ? LIMIT 1', [$id]);
            if ($enUso !== null) {
                flash('error', 'No puedes eliminar esa dirección porque ya está asociada a un pedido.');
                redirect('perfil');
            }
            Database::ejecutar('DELETE FROM direcciones WHERE id = ? AND usuario_id = ?', [$id, $usuarioId]);
            flash('exito', 'Dirección eliminada.');
        }
        redirect('perfil');
    }

    public static function crear(): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $usuarioId = (int) Auth::id();
        
        // FIX: Validar que carrito existe ANTES de procesar
        // Esto evita que se creen pedidos vacíos
        $cartItems = CarritoController::obtenerItems($usuarioId);
        if ($cartItems === []) {
            flash('error', 'Tu carrito está vacío. Por favor, agrega productos antes de continuar.');
            redirect('carrito');
        }
        
        $items = $cartItems;

        // Agrupar cantidades solicitadas por (producto_id, talla_id) para validar existencias totales.
        $porTalla = [];
        foreach ($items as $item) {
            $clave = (int) $item['producto_id'] . ':' . (int) $item['talla_id'];
            if (!isset($porTalla[$clave])) {
                $porTalla[$clave] = [
                    'nombre' => $item['nombre'],
                    'talla' => $item['talla'],
                    'existencias' => (int) $item['existencias'],
                    'cantidad' => 0,
                ];
            }
            $porTalla[$clave]['cantidad'] += (int) $item['cantidad'];
        }
        foreach ($porTalla as $grupo) {
            if ($grupo['existencias'] < $grupo['cantidad']) {
                flash('error', 'Ya no hay suficientes existencias de ' . $grupo['nombre'] . ' (talla ' . $grupo['talla'] . ').');
                redirect('carrito');
            }
        }

        $direccionId = Validator::entero($_POST['direccion_id'] ?? null, 1);
        if ($direccionId === null) {
            $datos = self::validarDireccion($_POST);
            if ($datos === null) {
                flash('error', 'Captura una dirección de entrega válida.');
                redirect('checkout');
            }
        } else {
            $pertenece = Database::uno(
                'SELECT id FROM direcciones WHERE id = ? AND usuario_id = ?',
                [$direccionId, $usuarioId]
            );
            if ($pertenece === null) {
                flash('error', 'La dirección seleccionada no es válida.');
                redirect('checkout');
            }
            $datos = null;
        }

        $totales = CarritoController::calcularTotales($items);
        $numeroPedido = 'SV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $resultado = (string) ($_POST['resultado'] ?? 'aprobado');
        $pago = PagoSimulado::procesar($totales['total'], $resultado);

        $pdo = Database::obtenerConexion();
        try {
            $pdo->beginTransaction();

            if ($direccionId === null && $datos !== null) {
                Database::ejecutar(
                    'INSERT INTO direcciones (usuario_id, calle, numero_ext, colonia, codigo_postal, ciudad, estado, referencia)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    array_merge([$usuarioId], $datos)
                );
                $direccionId = (int) $pdo->lastInsertId();
            }

            Database::ejecutar(
                'INSERT INTO pedidos (numero_pedido, usuario_id, direccion_id, estado, subtotal, envio, total)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$numeroPedido, $usuarioId, $direccionId, 'pendiente', $totales['subtotal'], $totales['envio'], $totales['total']]
            );
            $pedidoId = (int) $pdo->lastInsertId();

            foreach ($items as $item) {
                Database::ejecutar(
                    'INSERT INTO pedido_detalle
                     (pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $pedidoId,
                        (int) $item['producto_id'],
                        (int) $item['talla_id'],
                        (int) $item['cantidad'],
                        (float) $item['precio'],
                        $item['nombre_personalizado'] !== null && $item['nombre_personalizado'] !== '' ? $item['nombre_personalizado'] : null,
                        $item['dorsal'] !== null ? (int) $item['dorsal'] : null,
                        $item['fuente_personalizada'] ?? null,
                    ]
                );
            }
            
            // FIX: Validar que se insertaron todos los items
            $itemsInsertados = Database::uno(
                'SELECT COUNT(*) as cnt FROM pedido_detalle WHERE pedido_id = ?',
                [$pedidoId]
            );
            if ((int) $itemsInsertados['cnt'] !== count($items)) {
                throw new RuntimeException('Error crítico: No se guardaron todos los items del pedido. Por favor, inténtalo de nuevo.');
            }

            Database::ejecutar(
                'INSERT INTO pagos (pedido_id, pasarela, referencia, monto, estado) VALUES (?, ?, ?, ?, ?)',
                [$pedidoId, 'simulada', $pago['referencia'], $pago['monto'], $pago['aprobado'] ? 'aprobado' : 'rechazado']
            );

            if ($pago['aprobado']) {
                Database::ejecutar(
                    "UPDATE pedidos SET estado = 'pagado', fecha_pago = CURRENT_TIMESTAMP WHERE id = ?",
                    [$pedidoId]
                );

                // SP08: descontar existencias atómicamente al confirmar el pago.
                foreach ($items as $item) {
                    $stmt = Database::consultar(
                        'UPDATE inventario SET existencias = existencias - ?
                         WHERE producto_id = ? AND talla_id = ? AND existencias >= ?',
                        [(int) $item['cantidad'], (int) $item['producto_id'], (int) $item['talla_id'], (int) $item['cantidad']]
                    );
                    if ($stmt->rowCount() !== 1) {
                        throw new RuntimeException('Sin existencias suficientes para ' . $item['nombre'] . ' (talla ' . $item['talla'] . ').');
                    }
                }

                Database::ejecutar('DELETE FROM carrito WHERE usuario_id = ?', [$usuarioId]);
                self::registrarHistorial($pedidoId, 'pagado', $usuarioId);
            } else {
                Database::ejecutar("UPDATE pedidos SET estado = 'cancelado' WHERE id = ?", [$pedidoId]);
                self::registrarHistorial($pedidoId, 'cancelado', $usuarioId);
            }

            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', $error instanceof RuntimeException ? $error->getMessage() : 'No se pudo procesar tu pedido. Inténtalo de nuevo.');
            redirect('carrito');
        }

        $usuario = Auth::usuario();
        if ($pago['aprobado']) {
            // Fetch the actual address for the email
            $direccion = Database::uno(
                'SELECT calle, numero_ext, colonia, codigo_postal, ciudad, estado FROM direcciones WHERE id = ?',
                [$direccionId]
            );
            $direccionTexto = $direccion 
                ? ($direccion['calle'] . ' ' . ($direccion['numero_ext'] ?? '') . ', ' . $direccion['colonia'] . ', ' . $direccion['codigo_postal'] . ', ' . $direccion['ciudad'] . ', ' . $direccion['estado'])
                : '—';

            Mailer::enviarConPlantilla(
                (string) $usuario['correo'],
                (string) $usuario['nombre'],
                'Confirmación de tu pedido ' . $numeroPedido,
                'confirmacion_pedido',
                [
                    'nombre'         => $usuario['nombre'],
                    'numero_pedido'  => $numeroPedido,
                    'fecha'          => date('d/m/Y H:i:s'),
                    'items'          => array_map(fn($item) => [
                        'nombre' => $item['nombre'],
                        'talla'  => $item['talla'],
                        'cantidad' => (int) $item['cantidad'],
                        'precio' => dinero((float) $item['precio']),
                    ], $items),
                    'subtotal'       => dinero($totales['subtotal']),
                    'envio'          => dinero($totales['envio']),
                    'total'          => dinero($totales['total']),
                    'direccion'      => $direccionTexto
                ],
                $pedidoId,
                true
            );

            flash('exito', '¡Pedido confirmado! Revisa el seguimiento y tu correo.');
        } else {
            Mailer::enviar(
                (string) $usuario['correo'],
                (string) $usuario['nombre'],
                'Pedido rechazado ' . $numeroPedido,
                '<p>Hola ' . e($usuario['nombre']) . ':</p><p>El pago de tu pedido <strong>' . $numeroPedido .
                '</strong> fue rechazado. Tu carrito se conserva para que puedas intentarlo de nuevo.</p>',
                'cambio_estado',
                $pedidoId
            );
            flash('error', 'El pago fue rechazado. Tu carrito se conserva para intentarlo otra vez.');
        }

        // El comportamiento del pedido no cambia: aprobado muestra el detalle
        // (paso 3). Solo el rechazo vuelve al paso 2 en el tema v2, para que el
        // cliente pueda elegir otro resultado sin rehacer su dirección.
        $destino = TEMA_V2 && !$pago['aprobado']
            ? 'checkout/pago?direccion=' . (int) $direccionId
            : 'checkout/confirmacion/' . $pedidoId;
        redirect($destino);
    }

    /**
     * Muestra la página de confirmación (paso 3) del checkout v2.
     * Solo accesible si el pedido existe y pertenece al usuario autenticado.
     */
    public static function confirmacion(array $parametros): void
    {
        Auth::requerirCliente();
        $id = Validator::entero($parametros[0] ?? null, 1);
        $usuarioId = (int) Auth::id();

        $pedido = $id === null ? null : Database::uno(
            'SELECT p.*, d.calle, d.numero_ext, d.colonia, d.codigo_postal, d.ciudad, d.estado, d.referencia
             FROM pedidos p JOIN direcciones d ON d.id = p.direccion_id
             WHERE p.id = ? AND p.usuario_id = ? AND p.estado = "pagado"',
            [$id, $usuarioId]
        );

        if ($pedido === null) {
            http_response_code(404);
            View::render('404', [], 'Pedido no encontrado');
            return;
        }

        // Renderizar la vista confirmación (autónoma, sin layout.php)
        require __DIR__ . '/../views/v2/checkout/confirmacion.php';
    }

    public static function cancelar(array $parametros): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $usuarioId = (int) Auth::id();
        $pedido = $id === null ? null : Database::uno(
            'SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?',
            [$id, $usuarioId]
        );

        if ($pedido === null) {
            flash('error', 'Pedido no encontrado.');
            redirect('pedidos');
        }
        if (!in_array($pedido['estado'], ['pendiente', 'pagado'], true)) {
            flash('error', 'Solo puedes cancelar pedidos que aún no entran a preparación o envío.');
            redirect('pedidos/' . $id);
        }

        $pdo = Database::obtenerConexion();
        try {
            $pdo->beginTransaction();
            if ($pedido['estado'] === 'pagado') {
                $detalles = Database::todos(
                    'SELECT producto_id, talla_id, cantidad FROM pedido_detalle WHERE pedido_id = ?',
                    [$id]
                );
                foreach ($detalles as $detalle) {
                    Database::ejecutar(
                        'UPDATE inventario SET existencias = existencias + ? WHERE producto_id = ? AND talla_id = ?',
                        [(int) $detalle['cantidad'], (int) $detalle['producto_id'], (int) $detalle['talla_id']]
                    );
                }
            }
            Database::ejecutar("UPDATE pedidos SET estado = 'cancelado' WHERE id = ?", [$id]);
            self::registrarHistorial($id, 'cancelado', $usuarioId);
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', 'No se pudo cancelar el pedido.');
            redirect('pedidos/' . $id);
        }

        $usuario = Auth::usuario();
        Mailer::enviar(
            (string) $usuario['correo'],
            (string) $usuario['nombre'],
            'Pedido cancelado ' . $pedido['numero_pedido'],
            '<p>Hola ' . e($usuario['nombre']) . ':</p><p>Tu pedido <strong>' . e($pedido['numero_pedido']) .
            '</strong> fue cancelado correctamente.</p>',
            'cambio_estado',
            $id
        );

        flash('exito', 'Pedido cancelado y existencias restauradas.');
        redirect('pedidos/' . $id);
    }

    public static function historial(): void
    {
        Auth::requerirCliente();
        $pedidos = Database::todos(
            'SELECT id, numero_pedido, estado, total, fecha_pedido, numero_guia
             FROM pedidos WHERE usuario_id = ? ORDER BY id DESC',
            [(int) Auth::id()]
        );
        View::render('pedidos', ['pedidos' => $pedidos], 'Mis pedidos');
    }

    public static function detalle(array $parametros): void
    {
        Auth::requerirCliente();
        $id = Validator::entero($parametros[0] ?? null, 1);
        $pedido = $id === null ? null : Database::uno(
            'SELECT p.*, d.calle, d.numero_ext, d.colonia, d.codigo_postal, d.ciudad, d.estado, d.referencia
             FROM pedidos p JOIN direcciones d ON d.id = p.direccion_id
             WHERE p.id = ? AND p.usuario_id = ?',
            [$id, (int) Auth::id()]
        );

        if ($pedido === null) {
            http_response_code(404);
            View::render('404', [], 'Pedido no encontrado');
            return;
        }

        View::render('pedido_detalle', [
            'pedido' => $pedido,
            'items' => Database::todos(
                'SELECT pd.id, pd.pedido_id, pd.producto_id, pd.talla_id, pd.cantidad, pd.precio_unitario, pd.nombre_personalizado, pd.dorsal, pd.fuente_personalizada,
                        p.nombre, p.imagen, t.etiqueta AS talla
                 FROM pedido_detalle pd
                 JOIN productos p ON p.id = pd.producto_id
                 JOIN tallas t ON t.id = pd.talla_id
                 WHERE pd.pedido_id = ? ORDER BY pd.id',
                [$id]
            ),
            'pagos' => Database::todos('SELECT * FROM pagos WHERE pedido_id = ?', [$id]),
            'historial' => Database::todos(
                'SELECT h.*, u.nombre AS usuario FROM historial_estados h
                 JOIN usuarios u ON u.id = h.usuario_id
                 WHERE h.pedido_id = ? ORDER BY h.id',
                [$id]
            ),
        ], 'Pedido ' . $pedido['numero_pedido']);
    }

    private static function registrarHistorial(int $pedidoId, string $estado, int $usuarioId): void
    {
        Database::ejecutar(
            'INSERT INTO historial_estados (pedido_id, estado, usuario_id) VALUES (?, ?, ?)',
            [$pedidoId, $estado, $usuarioId]
        );
    }

    private static function validarDireccion(array $datos): ?array
    {
        $calle = Validator::texto($datos['calle'] ?? '', 3, 150);
        $colonia = Validator::texto($datos['colonia'] ?? '', 2, 100);
        $cp = Validator::codigoPostal($datos['codigo_postal'] ?? '');
        $ciudad = Validator::texto($datos['ciudad'] ?? '', 2, 100);
        $estado = Validator::texto($datos['estado'] ?? '', 2, 100);

        if ($calle === null || $colonia === null || $cp === null || $ciudad === null || $estado === null) {
            return null;
        }

        return [
            $calle,
            Validator::texto($datos['numero_ext'] ?? '', 0, 20) ?? null,
            $colonia,
            $cp,
            $ciudad,
            $estado,
            Validator::texto($datos['referencia'] ?? '', 0, 200) ?? null,
        ];
    }
}
