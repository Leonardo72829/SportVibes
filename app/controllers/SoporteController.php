<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Mailer.php';

/** RF-21 y RF-22: atención y respuesta de consultas. */
final class SoporteController
{
    public static function index(): void
    {
        Auth::requerirRol(['soporte']);
        $filtro = (string) ($_GET['filtro'] ?? 'todas');
        if (!in_array($filtro, ['todas', 'pendientes', 'respondidas'], true)) {
            $filtro = 'todas';
        }
        $busqueda = trim((string) ($_GET['q'] ?? ''));

        $where = [];
        $parametros = [];
        if ($filtro === 'pendientes') {
            $where[] = 'c.atendida = 0';
        } elseif ($filtro === 'respondidas') {
            $where[] = 'c.atendida = 1';
        }
        if ($busqueda !== '') {
            $where[] = '(c.folio LIKE ? OR u.nombre LIKE ? OR c.mensaje LIKE ?)';
            $like = '%' . $busqueda . '%';
            $parametros[] = $like;
            $parametros[] = $like;
            $parametros[] = $like;
        }

        $sqlWhere = $where === [] ? '' : (' WHERE ' . implode(' AND ', $where));
        View::render('soporte', [
            'consultas' => Database::todos(
                'SELECT c.*, u.nombre AS cliente, u.correo,
                        (SELECT COUNT(*) FROM consulta_respuestas r WHERE r.consulta_id = c.id) AS respuestas
                 FROM consultas c JOIN usuarios u ON u.id = c.usuario_id' .
                 $sqlWhere .
                 ' ORDER BY c.atendida ASC, c.id DESC',
                $parametros
            ),
            'filtro' => $filtro,
            'busqueda' => $busqueda,
        ], 'Soporte');
    }

    public static function detalle(array $parametros): void
    {
        Auth::requerirRol(['soporte']);
        $id = Validator::entero($parametros[0] ?? null, 1);
        $consulta = $id === null ? null : Database::uno(
            'SELECT c.*, u.nombre AS cliente, u.correo, p.numero_pedido
             FROM consultas c
             JOIN usuarios u ON u.id = c.usuario_id
             LEFT JOIN pedidos p ON p.id = c.pedido_id
             WHERE c.id = ?',
            [$id]
        );

        if ($consulta === null) {
            http_response_code(404);
            View::render('404', [], 'Consulta no encontrada');
            return;
        }

        $pedido = null;
        $pedidoItems = [];
        if ($consulta['pedido_id'] !== null) {
            $pedidoId = (int) $consulta['pedido_id'];
            $pedido = Database::uno(
                'SELECT p.*, d.calle, d.numero_ext, d.colonia, d.codigo_postal, d.ciudad, d.estado AS estado_envio
                 FROM pedidos p
                 JOIN direcciones d ON d.id = p.direccion_id
                 WHERE p.id = ?',
                [$pedidoId]
            );
            if ($pedido !== null) {
                $pedidoItems = Database::todos(
                    'SELECT pd.*, p.nombre, t.etiqueta AS talla
                     FROM pedido_detalle pd
                     JOIN productos p ON p.id = pd.producto_id
                     JOIN tallas t ON t.id = pd.talla_id
                     WHERE pd.pedido_id = ? ORDER BY pd.id',
                    [$pedidoId]
                );
            }
        }

        View::render('soporte_detalle', [
            'consulta' => $consulta,
            'pedido' => $pedido,
            'pedidoItems' => $pedidoItems,
            'respuestas' => Database::todos(
                'SELECT r.*, u.nombre AS autor FROM consulta_respuestas r
                 JOIN usuarios u ON u.id = r.usuario_id
                 WHERE r.consulta_id = ? ORDER BY r.id',
                [$id]
            ),
        ], 'Consulta ' . $consulta['folio']);
    }

    public static function responder(array $parametros): void
    {
        Auth::requerirRol(['soporte']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $mensaje = Validator::texto($_POST['mensaje'] ?? '', 5, 2000);
        $consulta = $id === null ? null : Database::uno(
            'SELECT c.*, u.nombre AS cliente, u.correo FROM consultas c
             JOIN usuarios u ON u.id = c.usuario_id WHERE c.id = ?',
            [$id]
        );

        if ($consulta === null || $mensaje === null) {
            flash('error', 'Escribe una respuesta de al menos 5 caracteres.');
            redirect('soporte');
        }

        Database::ejecutar(
            'INSERT INTO consulta_respuestas (consulta_id, usuario_id, mensaje) VALUES (?, ?, ?)',
            [$id, (int) Auth::id(), $mensaje]
        );
        Database::ejecutar('UPDATE consultas SET atendida = 1 WHERE id = ?', [$id]);

        Mailer::enviarConPlantilla(
            (string) $consulta['correo'],
            (string) $consulta['cliente'],
            'Respuesta a tu consulta ' . $consulta['folio'],
            'respuesta_soporte',
            [
                'nombre'        => $consulta['cliente'],
                'ticket_id'     => $consulta['folio'],
                'asunto'        => $consulta['mensaje'],
                'mensaje'       => $mensaje,
                'agente'        => Auth::usuario()['nombre'] ?? 'Equipo de Soporte'
            ],
            $consulta['pedido_id'] !== null ? (int) $consulta['pedido_id'] : null,  // pedidoId
            true,  // guardarNotificacion
            $id    // consultaId
        );

        flash('exito', 'Respuesta enviada al cliente por correo.');
        redirect('soporte/' . $id);
    }
}
