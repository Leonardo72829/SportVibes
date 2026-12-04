<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';

/** RF-03 y RF-04: registro de artículos y control de existencias por talla. */
final class InventarioController
{
    /**
     * Valida un nombre de archivo de imagen ya guardado en public/assets/img/.
     * Solo acepta nombres simples con extensión de imagen y que existan en
     * disco; devuelve null cuando el campo está vacío o no es seguro.
     */
    private static function archivoImagen(mixed $valor, string $carpeta): ?string
    {
        $nombre = trim((string) $valor);
        if ($nombre === '' || strpbrk($nombre, "/\\") !== false) {
            return null;
        }
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]*$/', $nombre)) {
            return null;
        }
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        if (!in_array($extension, ['webp', 'png', 'jpg', 'jpeg'], true)) {
            return null;
        }
        $ruta = dirname(__DIR__, 2) . '/public/assets/img/' . $carpeta . $nombre;
        return is_file($ruta) ? $nombre : null;
    }

    /**
     * Procesa un archivo subido desde formulario o cae al nombre escrito si no se subió archivo.
     * Devuelve [nombreArchivo|null, mensajeError|null].
     */
    private static function resolverImagen(string $campoArchivo, mixed $valorTexto, string $carpeta, string $prefijo): array
    {
        $archivo = $_FILES[$campoArchivo] ?? null;
        if (is_array($archivo) && ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                return [null, 'No se pudo recibir el archivo de imagen.'];
            }
            if (($archivo['size'] ?? 0) > 4 * 1024 * 1024) {
                return [null, 'La imagen no debe superar los 4 MB.'];
            }
            $tmp = (string) ($archivo['tmp_name'] ?? '');
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $tmp !== '' ? $finfo->file($tmp) : false;
            $extensiones = [
                'image/webp' => 'webp',
                'image/png' => 'png',
                'image/jpeg' => 'jpg',
            ];
            if (!is_string($mime) || !isset($extensiones[$mime])) {
                return [null, 'Formato de imagen no válido. Usa WebP, PNG o JPG.'];
            }
            $directorio = dirname(__DIR__, 2) . '/public/assets/img/' . $carpeta;
            if (!is_dir($directorio)) {
                mkdir($directorio, 0775, true);
            }
            $nombreFinal = $prefijo . '-' . bin2hex(random_bytes(5)) . '.' . $extensiones[$mime];
            if (!move_uploaded_file($tmp, $directorio . $nombreFinal)) {
                return [null, 'No se pudo guardar la imagen subida en el servidor.'];
            }
            return [$nombreFinal, null];
        }

        $enviado = trim((string) $valorTexto);
        if ($enviado === '') {
            return [null, null];
        }
        $existente = self::archivoImagen($enviado, $carpeta);
        if ($existente === null) {
            return [null, 'Revisa las imágenes: sube un archivo válido o usa un nombre existente en public/assets/img/.'];
        }
        return [$existente, null];
    }

    /** Valida campos comunes al crear o editar un producto. */
    private static function validarProducto(?int $ignorarId = null): ?array
    {
        $codigo = Validator::texto($_POST['codigo_barras'] ?? '', 3, 64);
        $nombre = Validator::texto($_POST['nombre'] ?? '', 3, 150);
        $precio = Validator::decimal($_POST['precio'] ?? null, 1);
        $costo = Validator::decimal($_POST['costo'] ?? 0, 0);
        $ligaId = Validator::entero($_POST['liga_id'] ?? null, 1);
        $categoriaId = Validator::entero($_POST['categoria_id'] ?? null, 1);
        $variante = mb_strtolower(trim((string) ($_POST['variante'] ?? 'local')));
        $variante = in_array($variante, ['local', 'visitante', 'unica'], true) ? $variante : 'local';

        if ($codigo === null || $nombre === null || $precio === null || $costo === null) {
            flash('error', 'Revisa el código, nombre, precio y costo del artículo.');
            return null;
        }
        
        // Validar que la categoría pertenece a la liga, pero permitir si ambas son null
        // Esto permite editar productos sin liga/categoría (útil para productos orfandos)
        if (($ligaId !== null || $categoriaId !== null)) {
            // Si hay liga O categoría, validar que la categoría pertenezca a la liga
            if ($ligaId === null || $categoriaId === null) {
                flash('error', 'Debes seleccionar tanto liga como categoría, o ninguna.');
                return null;
            }
            if (Database::uno('SELECT id FROM categorias WHERE id = ? AND liga_id = ?', [$categoriaId, $ligaId]) === null) {
                flash('error', 'La categoría seleccionada no pertenece a la liga elegida.');
                return null;
            }
        }
        
        $duplicado = $ignorarId === null
            ? Database::uno('SELECT id FROM productos WHERE codigo_barras = ?', [$codigo])
            : Database::uno('SELECT id FROM productos WHERE codigo_barras = ? AND id <> ?', [$codigo, $ignorarId]);
        if ($duplicado !== null) {
            flash('error', 'Ese código de barras ya está registrado.');
            return null;
        }
        if ($costo > $precio) {
            flash('error', 'El costo no puede ser mayor que el precio de venta.');
            return null;
        }

        [$imagen, $errImg] = self::resolverImagen('imagen_archivo', $_POST['imagen'] ?? '', '', 'camiseta');
        if ($errImg !== null) {
            flash('error', $errImg);
            return null;
        }
        [$imagenEspalda, $errEsp] = self::resolverImagen('espalda_archivo', $_POST['imagen_espalda'] ?? '', 'espaldas/', 'espalda');
        if ($errEsp !== null) {
            flash('error', $errEsp);
            return null;
        }

        return [
            'codigo_barras' => $codigo,
            'nombre' => $nombre,
            'descripcion' => Validator::texto($_POST['descripcion'] ?? '', 0, 1000),
            'precio' => $precio,
            'costo' => $costo,
            'liga_id' => $ligaId,
            'categoria_id' => $categoriaId,
            'personalizable' => isset($_POST['personalizable']) ? 1 : 0,
            'imagen' => $imagen,
            'imagen_espalda' => $imagenEspalda,
            'variante' => $variante,
        ];
    }

    public static function index(): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        $busqueda = trim((string) ($_GET['q'] ?? ''));
        $where = '';
        $parametros = [];
        if ($busqueda !== '') {
            $where = 'WHERE p.codigo_barras LIKE ? OR p.nombre LIKE ? OR l.nombre LIKE ?';
            $like = '%' . $busqueda . '%';
            $parametros = [$like, $like, $like];
        }

        View::render('inventario', [
            'productos' => Database::todos(
                'SELECT p.id, p.codigo_barras, p.nombre, p.precio, p.costo, p.activo,
                        l.nombre AS liga, COALESCE(SUM(i.existencias), 0) AS stock
                 FROM productos p
                 LEFT JOIN ligas l ON l.id = p.liga_id
                 LEFT JOIN inventario i ON i.producto_id = p.id
                 ' . $where . '
                 GROUP BY p.id ORDER BY p.id',
                $parametros
            ),
            'busqueda' => $busqueda,
        ], 'Inventario');
    }

    public static function crearForm(): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        View::render('inventario_crear', [
            'ligas' => Database::todos('SELECT id, nombre FROM ligas WHERE activo = 1 ORDER BY id'),
            'categorias' => Database::todos('SELECT id, liga_id, nombre FROM categorias ORDER BY id'),
            'tallas' => Database::todos('SELECT id, etiqueta FROM tallas ORDER BY id'),
        ], 'Registrar artículo');
    }

    public static function guardar(): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        requerirPost();
        validarCsrf();

        guardarOld($_POST);
        $datos = self::validarProducto();
        if ($datos === null) {
            redirect('inventario/crear');
        }

        Database::ejecutar(
            'INSERT INTO productos
             (codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id,
              personalizable, imagen, imagen_espalda, variante, activo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)',
            [
                $datos['codigo_barras'],
                $datos['nombre'],
                $datos['descripcion'],
                $datos['precio'],
                $datos['costo'],
                $datos['liga_id'],
                $datos['categoria_id'],
                $datos['personalizable'],
                $datos['imagen'],
                $datos['imagen_espalda'],
                $datos['variante'],
            ]
        );
        $productoId = (int) Database::obtenerConexion()->lastInsertId();

        foreach (Database::todos('SELECT id FROM tallas ORDER BY id') as $talla) {
            $existencias = Validator::entero($_POST['stock_' . $talla['id']] ?? 0, 0, 9999) ?? 0;
            Database::ejecutar(
                'INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (?, ?, ?)',
                [$productoId, (int) $talla['id'], $existencias]
            );
        }

        limpiarOld();
        flash('exito', 'Artículo registrado con sus existencias.');
        redirect('inventario');
    }

    public static function editarForm(array $parametros): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        $id = Validator::entero($parametros[0] ?? null, 1);
        $producto = $id === null ? null : Database::uno('SELECT * FROM productos WHERE id = ?', [$id]);

        if ($producto === null) {
            http_response_code(404);
            View::render('404', [], 'Artículo no encontrado');
            return;
        }

        View::render('inventario_editar', [
            'producto' => $producto,
            'ligas' => Database::todos('SELECT id, nombre FROM ligas ORDER BY id'),
            'categorias' => Database::todos('SELECT id, liga_id, nombre FROM categorias ORDER BY id'),
        ], 'Editar ' . $producto['nombre']);
    }

    public static function actualizar(array $parametros): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id === null || Database::uno('SELECT id FROM productos WHERE id = ?', [$id]) === null) {
            flash('error', 'Artículo no encontrado.');
            redirect('inventario');
        }

        $datos = self::validarProducto($id);
        if ($datos === null) {
            redirect('inventario/editar/' . $id);
        }

        Database::ejecutar(
            'UPDATE productos
             SET codigo_barras = ?, nombre = ?, descripcion = ?, precio = ?, costo = ?,
                 liga_id = ?, categoria_id = ?, personalizable = ?, imagen = ?, imagen_espalda = ?, variante = ?
             WHERE id = ?',
            [
                $datos['codigo_barras'],
                $datos['nombre'],
                $datos['descripcion'],
                $datos['precio'],
                $datos['costo'],
                $datos['liga_id'],
                $datos['categoria_id'],
                $datos['personalizable'],
                $datos['imagen'],
                $datos['imagen_espalda'],
                $datos['variante'],
                $id,
            ]
        );

        flash('exito', 'Datos del artículo actualizados.');
        redirect('inventario');
    }

    public static function cambiarEstado(array $parametros): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id !== null && Database::uno('SELECT id FROM productos WHERE id = ?', [$id]) !== null) {
            Database::ejecutar(
                'UPDATE productos SET activo = CASE WHEN activo = 1 THEN 0 ELSE 1 END WHERE id = ?',
                [$id]
            );
            flash('exito', 'Estado del artículo actualizado.');
        }
        redirect('inventario');
    }

    public static function stockForm(array $parametros): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        $id = Validator::entero($parametros[0] ?? null, 1);
        $producto = $id === null ? null : Database::uno('SELECT * FROM productos WHERE id = ?', [$id]);

        if ($producto === null) {
            http_response_code(404);
            View::render('404', [], 'Artículo no encontrado');
            return;
        }

        $tallas = Database::todos(
            'SELECT t.id, t.etiqueta, COALESCE(i.existencias, 0) AS existencias
             FROM tallas t
             LEFT JOIN inventario i ON i.talla_id = t.id AND i.producto_id = ?
             ORDER BY t.id',
            [$id]
        );

        // Obtener liga para mostrar en vista
        $liga = Database::uno('SELECT nombre FROM ligas WHERE id = ?', [(int) $producto['liga_id']]);
        
        // Calcular total
        $total = array_reduce($tallas, function($acc, $talla) {
            return $acc + (int)$talla['existencias'];
        }, 0);

        View::render('inventario_stock', [
            'producto' => $producto,
            'liga' => $liga,
            'tallas' => $tallas,
            'total' => $total,
        ], 'Existencias de ' . $producto['nombre']);
    }

    public static function actualizarStock(array $parametros): void
    {
        Auth::requerirRol(['inventario', 'administrador']);
        requerirPost();
        validarCsrf();

        $id = Validator::entero($parametros[0] ?? null, 1);
        if ($id === null || Database::uno('SELECT id FROM productos WHERE id = ?', [$id]) === null) {
            flash('error', 'Artículo no encontrado.');
            redirect('inventario');
        }

        foreach (Database::todos('SELECT id FROM tallas') as $talla) {
            $cantidad = Validator::entero($_POST['stock_' . $talla['id']] ?? null, 0, 9999);
            if ($cantidad === null) {
                continue;
            }
            $existe = Database::uno(
                'SELECT producto_id FROM inventario WHERE producto_id = ? AND talla_id = ?',
                [$id, (int) $talla['id']]
            );
            if ($existe === null) {
                Database::ejecutar(
                    'INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (?, ?, ?)',
                    [$id, (int) $talla['id'], $cantidad]
                );
            } else {
                Database::ejecutar(
                    'UPDATE inventario SET existencias = ? WHERE producto_id = ? AND talla_id = ?',
                    [$cantidad, $id, (int) $talla['id']]
                );
            }
        }

        flash('exito', 'Existencias actualizadas.');
        redirect('inventario/stock/' . $id);
    }
}
