<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';

/** RF-08 y RF-09: carrito de compras y personalización (RF-07). */
final class CarritoController
{
    public static function index(): void
    {
        Auth::requerirCliente();
        $items = self::obtenerItems((int) Auth::id());
        $totales = self::calcularTotales($items);

        View::render('carrito', ['items' => $items] + $totales, 'Mi carrito');
    }

    public static function agregar(): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $productoId = Validator::entero($_POST['producto_id'] ?? null, 1);
        $tallaId = Validator::entero($_POST['talla_id'] ?? null, 1);
        $cantidad = Validator::entero($_POST['cantidad'] ?? 1, 1, 20);
        $nombre = trim((string) ($_POST['nombre_personalizado'] ?? ''));
        $dorsalBruto = trim((string) ($_POST['dorsal'] ?? ''));
        $dorsal = null;
        if ($dorsalBruto !== '') {
            if (!preg_match('/^\d{1,2}$/', $dorsalBruto)) {
                flash('error', 'El dorsal debe ser un número de hasta 2 dígitos (0 a 99).');
                redirect('producto/' . (int) $productoId);
            }
            $dorsal = (int) $dorsalBruto;
        }
        $fuentesPermitidas = ['Barlow Condensed', 'Oswald', 'Bebas Neue', 'Anton'];
        $fuente = trim((string) ($_POST['fuente_personalizada'] ?? ''));
        $fuente = in_array($fuente, $fuentesPermitidas, true) ? $fuente : null;

        if ($productoId === null || $tallaId === null || $cantidad === null) {
            flash('error', 'Revisa la talla y la cantidad seleccionadas.');
            redirect('producto/' . (int) $productoId);
        }

        $producto = Database::uno(
            'SELECT id, nombre, personalizable FROM productos WHERE id = ? AND activo = 1',
            [$productoId]
        );
        $inventario = Database::uno(
            'SELECT existencias FROM inventario WHERE producto_id = ? AND talla_id = ?',
            [$productoId, $tallaId]
        );

        if ($producto === null || $inventario === null) {
            flash('error', 'Ese producto o talla no está disponible.');
            redirect('catalogo');
        }

        $usuarioId = (int) Auth::id();
        $enCarritoFila = Database::uno(
            'SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE usuario_id = ? AND producto_id = ? AND talla_id = ?',
            [$usuarioId, $productoId, $tallaId]
        );
        $enCarrito = (int) ($enCarritoFila['total'] ?? 0);
        if ((int) $inventario['existencias'] < $enCarrito + $cantidad) {
            $restante = max(0, (int) $inventario['existencias'] - $enCarrito);
            flash('error', $restante > 0
                ? 'Solo quedan ' . $restante . ' piezas disponibles para agregar de esa talla.'
                : 'Ya tienes todas las piezas disponibles de esa talla en tu carrito.');
            redirect('producto/' . $productoId);
        }

        $nombre = mb_substr($nombre, 0, 10);
        if ($nombre !== '' && preg_match('/\d/', $nombre)) {
            flash('error', 'El nombre personalizado no puede contener números.');
            redirect('producto/' . $productoId);
        }
        if ($nombre !== '' && !Validator::palabraSegura($nombre)) {
            flash('error', 'El nombre personalizado contiene una palabra no permitida.');
            redirect('producto/' . $productoId);
        }
        if ((int) $producto['personalizable'] === 0) {
            $nombre = '';
            $dorsal = null;
            $fuente = null;
        }

        $nombreFinal = $nombre !== '' ? $nombre : null;
        $fuenteFinal = ($nombreFinal !== null || $dorsal !== null) ? $fuente : null;

        $actual = Database::uno(
            'SELECT id, cantidad FROM carrito
             WHERE usuario_id = ? AND producto_id = ? AND talla_id = ?
               AND COALESCE(nombre_personalizado, \'\') = ?
               AND COALESCE(CAST(dorsal AS CHAR), \'\') = ?
               AND COALESCE(fuente_personalizada, \'\') = ?',
            [$usuarioId, $productoId, $tallaId, $nombreFinal ?? '', $dorsal === null ? '' : (string) $dorsal, $fuenteFinal ?? '']
        );

        if ($actual !== null) {
            Database::ejecutar(
                'UPDATE carrito SET cantidad = cantidad + ? WHERE id = ? AND usuario_id = ?',
                [$cantidad, (int) $actual['id'], $usuarioId]
            );
        } else {
            Database::ejecutar(
                'INSERT INTO carrito (usuario_id, producto_id, talla_id, cantidad, nombre_personalizado, dorsal, fuente_personalizada)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$usuarioId, $productoId, $tallaId, $cantidad, $nombreFinal, $dorsal, $fuenteFinal]
            );
        }

        flash('exito', 'Agregaste ' . $producto['nombre'] . ' al carrito.');
        redirect('carrito');
    }

    public static function actualizar(): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $carritoId = Validator::entero($_POST['carrito_id'] ?? null, 1);
        $productoId = Validator::entero($_POST['producto_id'] ?? null, 1);
        $tallaId = Validator::entero($_POST['talla_id'] ?? null, 1);
        $cantidad = Validator::entero($_POST['cantidad'] ?? null, 0, 20);
        $usuarioId = (int) Auth::id();

        if ($cantidad === null) {
            flash('error', 'No se pudo actualizar el carrito.');
            redirect('carrito');
        }

        $fila = $carritoId !== null
            ? Database::uno('SELECT id, producto_id, talla_id FROM carrito WHERE id = ? AND usuario_id = ?', [$carritoId, $usuarioId])
            : ($productoId !== null && $tallaId !== null
                ? Database::uno('SELECT id, producto_id, talla_id FROM carrito WHERE usuario_id = ? AND producto_id = ? AND talla_id = ? LIMIT 1', [$usuarioId, $productoId, $tallaId])
                : null);

        if ($fila === null) {
            flash('error', 'No se encontró ese artículo en tu carrito.');
            redirect('carrito');
        }

        $itemId = (int) $fila['id'];
        $prodId = (int) $fila['producto_id'];
        $talId = (int) $fila['talla_id'];

        if ($cantidad === 0) {
            self::eliminarItemPorId($usuarioId, $itemId);
            flash('exito', 'El artículo se quitó del carrito.');
            redirect('carrito');
        }

        $inventario = Database::uno(
            'SELECT existencias FROM inventario WHERE producto_id = ? AND talla_id = ?',
            [$prodId, $talId]
        );
        $otrasFilas = Database::uno(
            'SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE usuario_id = ? AND producto_id = ? AND talla_id = ? AND id <> ?',
            [$usuarioId, $prodId, $talId, $itemId]
        );
        $totalSolicitado = $cantidad + (int) ($otrasFilas['total'] ?? 0);

        if ($inventario === null || (int) $inventario['existencias'] < $totalSolicitado) {
            flash('error', 'No hay existencias suficientes para esa cantidad.');
            redirect('carrito');
        }

        Database::ejecutar(
            'UPDATE carrito SET cantidad = ? WHERE id = ? AND usuario_id = ?',
            [$cantidad, $itemId, $usuarioId]
        );
        flash('exito', 'Cantidad actualizada.');
        redirect('carrito');
    }

    public static function quitar(): void
    {
        Auth::requerirCliente();
        requerirPost();
        validarCsrf();

        $usuarioId = (int) Auth::id();
        $carritoId = Validator::entero($_POST['carrito_id'] ?? null, 1);
        $productoId = Validator::entero($_POST['producto_id'] ?? null, 1);
        $tallaId = Validator::entero($_POST['talla_id'] ?? null, 1);

        if ($carritoId !== null) {
            self::eliminarItemPorId($usuarioId, $carritoId);
            flash('exito', 'El artículo se quitó del carrito.');
        } elseif ($productoId !== null && $tallaId !== null) {
            Database::ejecutar(
                'DELETE FROM carrito WHERE usuario_id = ? AND producto_id = ? AND talla_id = ?',
                [$usuarioId, $productoId, $tallaId]
            );
            flash('exito', 'El artículo se quitó del carrito.');
        }
        redirect('carrito');
    }

    public static function obtenerItems(int $usuarioId): array
    {
        return Database::todos(
            'SELECT c.*, p.nombre, p.precio, p.imagen, t.etiqueta AS talla,
                    l.nombre AS liga,
                    COALESCE(i.existencias, 0) AS existencias
             FROM carrito c
             JOIN productos p ON p.id = c.producto_id
             JOIN tallas t ON t.id = c.talla_id
             LEFT JOIN ligas l ON l.id = p.liga_id
             LEFT JOIN inventario i ON i.producto_id = c.producto_id AND i.talla_id = c.talla_id
             WHERE c.usuario_id = ?
             ORDER BY c.id',
            [$usuarioId]
        );
    }

    public static function calcularTotales(array $items): array
    {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) $item['precio'] * (int) $item['cantidad'];
        }
        $envio = $subtotal > 0 ? COSTO_ENVIO : 0.0;

        return ['subtotal' => $subtotal, 'envio' => $envio, 'total' => $subtotal + $envio];
    }

    private static function eliminarItemPorId(int $usuarioId, int $carritoId): void
    {
        Database::ejecutar(
            'DELETE FROM carrito WHERE id = ? AND usuario_id = ?',
            [$carritoId, $usuarioId]
        );
    }
}
