<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/DatosReporte.php';

/** RF-15, RF-23 y RF-24: reporte mensual, catálogo base y cuentas del personal. */
final class AdminController
{
    public static function reporte(): void
    {
        Auth::requerirRol(['administrador']);
        $mes = self::mesSolicitado();

        $ventas = Database::uno(
            "SELECT COUNT(*) AS pedidos,
                    COALESCE(SUM(total), 0) AS ingresos,
                    COALESCE(SUM(envio), 0) AS envios
             FROM pedidos
             WHERE SUBSTRING(fecha_pedido, 1, 7) = ? AND estado <> 'cancelado'",
            [$mes]
        );

        $utilidad = Database::uno(
            "SELECT COALESCE(SUM((d.precio_unitario - p.costo) * d.cantidad), 0) AS utilidad
             FROM pedido_detalle d
             JOIN productos p ON p.id = d.producto_id
             JOIN pedidos pe ON pe.id = d.pedido_id
             WHERE SUBSTRING(pe.fecha_pedido, 1, 7) = ? AND pe.estado <> 'cancelado'",
            [$mes]
        );

        View::render('admin', [
            'mes' => $mes,
            'meses' => self::mesesDisponibles($mes),
            'ventas' => $ventas,
            'utilidad' => $utilidad,
            // La vista v2 muestra el acceso a las gráficas interactivas; los PNG
            // del reporte clásico solo se generan con el tema original.
            'graficas' => TEMA_V2 ? [] : ReporteGraficas::generar($mes),
            'porLiga' => Database::todos(
                "SELECT l.nombre AS liga, COUNT(d.id) AS unidades,
                        COALESCE(SUM(d.precio_unitario * d.cantidad), 0) AS ingresos
                 FROM pedido_detalle d
                 JOIN pedidos pe ON pe.id = d.pedido_id
                 JOIN productos p ON p.id = d.producto_id
                 LEFT JOIN ligas l ON l.id = p.liga_id
                 WHERE SUBSTRING(pe.fecha_pedido, 1, 7) = ? AND pe.estado <> 'cancelado'
                 GROUP BY l.id ORDER BY ingresos DESC",
                [$mes]
            ),
        ], 'Reporte mensual');
    }

    public static function reportes(): void
    {
        if (!TEMA_V2) {
            // La vista de gráficas es exclusiva del tema v2; sin él se vuelve al
            // reporte clásico para no incluir una plantilla inexistente.
            redirect('admin');
        }

        Auth::requerirRol(['administrador']);
        $mes = self::mesSolicitado();

        View::render('reportes_completo', [
            'mes' => $mes,
            'meses' => self::mesesDisponibles($mes),
            'reporte' => DatosReporte::obtener($mes),
        ], 'Gráficas del mes');
    }

    public static function ligas(): void
    {
        Auth::requerirRol(['administrador']);
        View::render('v2/admin_ligas', [
            'ligas' => Database::todos('SELECT * FROM ligas ORDER BY id'),
        ], 'Ligas');
    }

    public static function guardarLiga(): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 80);
        $activo = isset($_POST['activa']) ? 1 : 0;
        $mostrarEnPortada = isset($_POST['mostrar_en_portada']) ? 1 : 0;
        
        if ($nombre === null) {
            flash('error', 'El nombre de la liga no es válido.');
            redirect('admin/ligas');
        }
        if (Database::uno('SELECT id FROM ligas WHERE nombre = ?', [$nombre])) {
            flash('error', 'Esa liga ya existe.');
            redirect('admin/ligas');
        }

        Database::ejecutar(
            'INSERT INTO ligas (nombre, activa, mostrar_en_portada) VALUES (?, ?, ?)',
            [$nombre, $activo, $mostrarEnPortada]
        );
        flash('exito', 'Liga agregada al catálogo.');
        redirect('admin/ligas');
    }

    public static function editarLiga(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 80);
        $activo = isset($_POST['activa']) ? 1 : 0;
        $mostrarEnPortada = isset($_POST['mostrar_en_portada']) ? 1 : 0;
        
        if ($id === null || $nombre === null) {
            flash('error', 'El nombre de la liga no es válido.');
            redirect('admin/ligas');
        }
        if (Database::uno('SELECT id FROM ligas WHERE nombre = ? AND id <> ?', [$nombre, $id])) {
            flash('error', 'Ya existe otra liga con ese nombre.');
            redirect('admin/ligas');
        }

        Database::ejecutar('UPDATE ligas SET nombre = ?, activa = ?, mostrar_en_portada = ? WHERE id = ?', [$nombre, $activo, $mostrarEnPortada, $id]);
        flash('exito', 'Liga actualizada.');
        redirect('admin/ligas');
    }

    public static function cambiarEstadoLiga(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id !== null && Database::uno('SELECT id FROM ligas WHERE id = ?', [$id]) !== null) {
            Database::ejecutar(
                'UPDATE ligas SET activa = CASE WHEN activa = 1 THEN 0 ELSE 1 END WHERE id = ?',
                [$id]
            );
            flash('exito', 'Estado de la liga actualizado.');
        }
        redirect('admin/ligas');
    }

    public static function contarProductosLiga(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        
        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id === null) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['count' => 0, 'error' => 'ID inválido']);
            return;
        }

        $result = Database::uno('SELECT COUNT(*) as count FROM productos WHERE liga_id = ?', [$id]);
        $count = (int) ($result['count'] ?? 0);
        
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
    }

    public static function eliminarLiga(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $liga = $id !== null ? Database::uno('SELECT id, nombre FROM ligas WHERE id = ?', [$id]) : null;

        if ($liga === null) {
            flash('error', 'La liga no existe.');
            redirect('admin/ligas');
        }

        // Count related products that will be deleted
        $productosCount = Database::uno(
            'SELECT COUNT(*) as count FROM productos WHERE liga_id = ?',
            [$id]
        );
        $count = (int) ($productosCount['count'] ?? 0);

        // Eliminate the league (ON DELETE CASCADE will delete related products)
        Database::ejecutar('DELETE FROM ligas WHERE id = ?', [$id]);
        
        if ($count > 0) {
            flash('exito', 'Liga "' . $liga['nombre'] . '" eliminada. Se eliminaron ' . $count . ' producto(s) asociado(s).');
        } else {
            flash('exito', 'Liga "' . $liga['nombre'] . '" eliminada.');
        }
        redirect('admin/ligas');
    }

    public static function categorias(): void
    {
        Auth::requerirRol(['administrador']);
        View::render('admin_categorias', [
            'categorias' => Database::todos(
                'SELECT c.*, l.nombre AS liga FROM categorias c
                 LEFT JOIN ligas l ON l.id = c.liga_id 
                 WHERE c.activo = 1 ORDER BY c.id'
            ),
            'ligas' => Database::todos('SELECT id, nombre FROM ligas WHERE activa = 1 ORDER BY id'),
        ], 'Categorías');
    }

    public static function guardarCategoria(): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 80);
        $ligaId = Validator::entero($_POST['liga_id'] ?? null, 1);
        if ($nombre === null || $ligaId === null) {
            flash('error', 'Revisa el nombre y la liga de la categoría.');
            redirect('admin/categorias');
        }
        if (Database::uno('SELECT id FROM categorias WHERE nombre = ?', [$nombre])) {
            flash('error', 'Esa categoría ya existe.');
            redirect('admin/categorias');
        }

        Database::ejecutar(
            'INSERT INTO categorias (liga_id, nombre) VALUES (?, ?)',
            [$ligaId, $nombre]
        );
        flash('exito', 'Categoría agregada.');
        redirect('admin/categorias');
    }

    public static function editarCategoria(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 80);
        $ligaId = Validator::entero($_POST['liga_id'] ?? null, 1);
        if ($id === null || $nombre === null || $ligaId === null) {
            flash('error', 'Revisa el nombre y la liga de la categoría.');
            redirect('admin/categorias');
        }
        if (Database::uno('SELECT id FROM categorias WHERE nombre = ? AND id <> ?', [$nombre, $id])) {
            flash('error', 'Ya existe otra categoría con ese nombre.');
            redirect('admin/categorias');
        }

        Database::ejecutar('UPDATE categorias SET nombre = ?, liga_id = ? WHERE id = ?', [$nombre, $ligaId, $id]);
        flash('exito', 'Categoría actualizada.');
        redirect('admin/categorias');
    }

    public static function contarProductosCategoria(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        
        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id === null) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['count' => 0, 'error' => 'ID inválido']);
            return;
        }

        $result = Database::uno('SELECT COUNT(*) as count FROM productos WHERE categoria_id = ?', [$id]);
        $count = (int) ($result['count'] ?? 0);
        
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
    }

    public static function eliminarCategoria(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        $categoria = $id !== null ? Database::uno('SELECT id, nombre FROM categorias WHERE id = ?', [$id]) : null;

        if ($categoria === null) {
            flash('error', 'La categoría no existe.');
            redirect('admin/categorias');
        }

        // Count related products
        $productosCount = Database::uno(
            'SELECT COUNT(*) as count FROM productos WHERE categoria_id = ? AND activo = 1',
            [$id]
        );
        $count = (int) ($productosCount['count'] ?? 0);

        if ($count > 0) {
            flash('error', 'No puedes eliminar esta categoría porque tiene ' . $count . ' producto(s) activo(s). Desactívalos primero.');
            redirect('admin/categorias');
        }

        // FIX: Soft-delete en lugar de hard-delete
        // Desactivar categoría en lugar de eliminarla
        Database::ejecutar('UPDATE categorias SET activo = 0 WHERE id = ?', [$id]);
        
        flash('exito', 'Categoría "' . $categoria['nombre'] . '" desactivada.');
        redirect('admin/categorias');
    }

    public static function usuarios(): void
    {
        Auth::requerirRol(['administrador']);
        $busqueda = trim((string) ($_GET['q'] ?? ''));
        $where = '';
        $parametros = [];
        if ($busqueda !== '') {
            $where = 'WHERE u.nombre LIKE ? OR u.correo LIKE ? OR r.nombre LIKE ?';
            $like = '%' . $busqueda . '%';
            $parametros = [$like, $like, $like];
        }

        View::render('admin_usuarios', [
            'usuarios' => Database::todos(
                'SELECT u.id, u.nombre, u.correo, u.activo, u.fecha_registro, r.nombre AS rol
                 FROM usuarios u JOIN roles r ON r.id = u.rol_id ' . $where . ' ORDER BY u.id',
                $parametros
            ),
            'roles' => Database::todos("SELECT id, nombre FROM roles WHERE nombre <> 'cliente' ORDER BY id"),
            'busqueda' => $busqueda,
        ], 'Cuentas del personal');
    }

    public static function guardarUsuario(): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 100);
        $correo = Validator::correo($_POST['correo'] ?? '');
        $clave = (string) ($_POST['clave'] ?? '');
        $rolId = Validator::entero($_POST['rol_id'] ?? null, 2, 5);

        if ($nombre === null || $correo === null || $rolId === null || mb_strlen($clave) < 8) {
            flash('error', 'Revisa los datos: nombre, correo, rol y contraseña de al menos 8 caracteres.');
            redirect('admin/usuarios');
        }
        if (Database::uno('SELECT id FROM usuarios WHERE correo = ?', [$correo])) {
            flash('error', 'Ese correo ya está registrado.');
            redirect('admin/usuarios');
        }

        Database::ejecutar(
            'INSERT INTO usuarios (rol_id, nombre, correo, contrasena_hash, activo) VALUES (?, ?, ?, ?, 1)',
            [$rolId, $nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]
        );
        flash('exito', 'Cuenta del personal creada.');
        redirect('admin/usuarios');
    }

    public static function cambiarEstadoUsuario(array $parametros): void
    {
        Auth::requerirRol(['administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id !== null && $id !== (int) Auth::id()) {
            Database::ejecutar(
                'UPDATE usuarios SET activo = CASE WHEN activo = 1 THEN 0 ELSE 1 END WHERE id = ?',
                [$id]
            );
            flash('exito', 'Estado de la cuenta actualizado.');
        } else {
            flash('error', 'No puedes desactivar tu propia cuenta.');
        }
        redirect('admin/usuarios');
    }

    /** Bandeja de correos capturados en modo local (solo administrador). */
    public static function correos(): void
    {
        Auth::requerirRol(['administrador']);
        View::render('correos', [
            'archivos' => CorreoLocal::listar(),
            'modo' => SMTP_HOST === '' ? 'local' : 'smtp',
        ], 'Correos enviados');
    }

    /** Muestra un .eml capturado como texto plano. */
    public static function verCorreo(array $parametros = []): void
    {
        Auth::requerirRol(['administrador']);
        $ruta = CorreoLocal::ruta((string) ($_GET['archivo'] ?? ''));

        if ($ruta === null) {
            http_response_code(404);
            View::render('404', [], 'Correo no encontrado');
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: inline; filename="' . basename($ruta) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($ruta);
    }

    /** Mes solicitado (AAAA-MM); si no es una fecha real, se usa el actual. */
    private static function mesSolicitado(): string
    {
        $mes = (string) ($_GET['mes'] ?? date('Y-m'));
        if (!preg_match('/^(\d{4})-(\d{2})$/', $mes, $partes)) {
            return date('Y-m');
        }
        if (!checkdate((int) $partes[2], 1, (int) $partes[1])) {
            return date('Y-m');
        }

        return $mes;
    }

    /**
     * Meses ofrecidos en el selector: los que tienen pedidos, el mes actual y el
     * solicitado, del más reciente al más antiguo.
     *
     * @return list<string>
     */
    private static function mesesDisponibles(string $mes): array
    {
        $meses = [];
        foreach (Database::todos('SELECT DISTINCT SUBSTRING(fecha_pedido, 1, 7) AS mes FROM pedidos') as $fila) {
            $valor = (string) ($fila['mes'] ?? '');
            if (preg_match('/^\d{4}-\d{2}$/', $valor)) {
                $meses[$valor] = true;
            }
        }
        $meses[date('Y-m')] = true;
        $meses[$mes] = true;

        $lista = array_keys($meses);
        rsort($lista);

        return $lista;
    }
}
