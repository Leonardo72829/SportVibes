<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

/** RF-05, RF-06 y RF-23: catálogo por liga, detalle de prenda y Esports. */
final class CatalogoController
{
    public static function inicio(): void
    {
        $ligas = Database::todos('SELECT id, nombre FROM ligas WHERE activa = 1 AND mostrar_en_portada = 1 ORDER BY id');
        $destacados = Database::todos(
            'SELECT p.*, l.nombre AS liga, COALESCE(SUM(i.existencias), 0) AS stock
             FROM productos p
             LEFT JOIN ligas l ON l.id = p.liga_id
             LEFT JOIN inventario i ON i.producto_id = p.id
             WHERE p.activo = 1
             GROUP BY p.id
             ORDER BY p.id
             LIMIT 4'
        );

        // El tema v2 necesita además las campañas del banner y una colección que
        // no repita las playeras ya mostradas arriba. Con el interruptor apagado
        // la respuesta es exactamente la misma de siempre.
        if (TEMA_V2) {
            $campanasIds = [3, 21, 1, 6];
            $marcadores = implode(',', array_fill(0, count($campanasIds), '?'));
            $filasCampanas = Database::todos(
                'SELECT p.*, l.nombre AS liga, l.id AS liga_id
                 FROM productos p
                 LEFT JOIN ligas l ON l.id = p.liga_id
                 WHERE p.activo = 1 AND p.id IN (' . $marcadores . ')',
                $campanasIds
            );
            $porId = [];
            foreach ($filasCampanas as $fila) {
                $porId[(int) $fila['id']] = $fila;
            }

            $definiciones = [
                [3, 'espalda', 'Personaliza tu jersey', 'Pon tu nombre y tu dorsal en la espalda de tu prenda favorita.'],
                [21, 'frente', 'Esports', 'Equipos de competencia con identidad propia y estilo propio.'],
                [1, 'frente', 'Liga MX', 'Las camisetas de tus equipos de siempre, listas para personalizar.'],
                [6, 'frente', 'Clásicos de Europa', 'Diseños de la temporada para los grandes clubes europeos.'],
            ];
            $campanas = [];
            $idsBanner = [];
            foreach ($definiciones as [$id, $modo, $titulo, $texto]) {
                if (!isset($porId[$id])) {
                    continue;
                }
                $producto = $porId[$id];
                $campanas[] = [
                    'producto' => $producto,
                    'modo' => $modo,
                    'titulo' => $titulo,
                    'texto' => $texto,
                    'liga_id' => (int) ($producto['liga_id'] ?? 0),
                    'color' => colorEquipoV2((string) $producto['nombre']),
                ];
                $idsBanner[] = $id;
            }

            $marcadoresBanner = $idsBanner === []
                ? '0'
                : implode(',', array_fill(0, count($idsBanner), '?'));
            $destacadosIds = [1, 4, 10, 24];
            $marcadoresDestacados = implode(',', array_fill(0, count($destacadosIds), '?'));
            $destacados = Database::todos(
                'SELECT p.*, l.nombre AS liga, COALESCE(SUM(i.existencias), 0) AS stock
                 FROM productos p
                 LEFT JOIN ligas l ON l.id = p.liga_id
                 LEFT JOIN inventario i ON i.producto_id = p.id
                 WHERE p.activo = 1 AND p.id IN (' . $marcadoresDestacados . ')
                 GROUP BY p.id
                 ORDER BY CASE p.id WHEN 1 THEN 1 WHEN 4 THEN 2 WHEN 10 THEN 3 WHEN 24 THEN 4 ELSE 5 END',
                $destacadosIds
            );

            $idsOcupados = array_merge($idsBanner, $destacadosIds);
            $marcadoresOcupados = $idsOcupados === []
                ? '0'
                : implode(',', array_fill(0, count($idsOcupados), '?'));
            $coleccion = Database::todos(
                'SELECT p.*, l.nombre AS liga, COALESCE(SUM(i.existencias), 0) AS stock
                 FROM productos p
                 LEFT JOIN ligas l ON l.id = p.liga_id
                 LEFT JOIN inventario i ON i.producto_id = p.id
                 WHERE p.activo = 1 AND p.id NOT IN (' . $marcadoresOcupados . ')
                 GROUP BY p.id
                 ORDER BY p.id
                 LIMIT 1',
                $idsOcupados
            );

            View::render('inicio', [
                'ligas' => $ligas,
                'destacados' => $destacados,
                'campanas' => $campanas,
                'coleccion' => $coleccion[0] ?? null,
            ], 'Inicio');
            return;
        }

        View::render('inicio', ['ligas' => $ligas, 'destacados' => $destacados], 'Inicio');
    }

    public static function index(): void
    {
        $ligaId = Validator::entero($_GET['liga'] ?? null, 1);
        
        // Validar que la liga existe y está activa
        if ($ligaId !== null) {
            $ligaValidada = Database::uno('SELECT id FROM ligas WHERE id = ? AND activa = 1', [$ligaId]);
            if ($ligaValidada === null) {
                $ligaId = null; // Descartar liga inválida o desactivada
            }
        }
        
        $busqueda = trim((string) ($_GET['q'] ?? ''));
        if (mb_strlen($busqueda) > 80) {
            $busqueda = mb_substr($busqueda, 0, 80);
        }

        // Grupo de ligas: 'europa' filtra por las ligas europeas excluyendo
        // Liga MX, Esports y Brasil A. Se resuelve por nombre desde la BD.
        $grupoSolicitado = $_GET['grupo'] ?? null;
        $grupoSolicitado = is_string($grupoSolicitado) ? $grupoSolicitado : '';
        $grupoActivo = '';
        $idsGrupo = [];
        if ($grupoSolicitado === 'europa' && $ligaId === null) {
            $grupoActivo = 'europa';
            $excluidas = ['Liga MX', 'Esports', 'Brasil A'];
            $marcadoresExcl = implode(',', array_fill(0, count($excluidas), '?'));
            $filasEuropa = Database::todos(
                'SELECT id FROM ligas WHERE activa = 1 AND nombre NOT IN (' . $marcadoresExcl . ') ORDER BY id',
                $excluidas
            );
            foreach ($filasEuropa as $fila) {
                $idsGrupo[] = (int) $fila['id'];
            }
        }

        // Orden opcional por precio. Lista blanca: cualquier otro valor se ignora
        // y mantiene el orden histórico por identificador.
        $ordenSolicitado = $_GET['orden'] ?? null;
        $ordenSolicitado = is_string($ordenSolicitado) ? $ordenSolicitado : '';
        $ordenes = [
            'precio_asc' => 'p.precio ASC, p.id ASC',
            'precio_desc' => 'p.precio DESC, p.id ASC',
        ];
        $ordenActivo = isset($ordenes[$ordenSolicitado]) ? $ordenSolicitado : '';
        $ordenSql = $ordenes[$ordenSolicitado] ?? 'p.id';

        $where = ['p.activo = 1', 'l.activa = 1'];
        $parametros = [];
        if ($idsGrupo !== []) {
            $marcadoresGrupo = implode(',', array_fill(0, count($idsGrupo), '?'));
            $where[] = 'p.liga_id IN (' . $marcadoresGrupo . ')';
            foreach ($idsGrupo as $id) {
                $parametros[] = $id;
            }
        } elseif ($ligaId !== null) {
            $where[] = 'p.liga_id = ?';
            $parametros[] = $ligaId;
        }
        if ($busqueda !== '') {
            $where[] = '(p.nombre LIKE ? OR p.descripcion LIKE ?)';
            $parametros[] = '%' . $busqueda . '%';
            $parametros[] = '%' . $busqueda . '%';
        }

        $productos = Database::todos(
            'SELECT p.*, l.nombre AS liga, COALESCE(SUM(i.existencias), 0) AS stock
             FROM productos p
             LEFT JOIN ligas l ON l.id = p.liga_id
             LEFT JOIN inventario i ON i.producto_id = p.id
             WHERE ' . implode(' AND ', $where) . '
             GROUP BY p.id
             ORDER BY ' . $ordenSql,
            $parametros
        );
        $ligas = Database::todos('SELECT id, nombre FROM ligas WHERE activa = 1 ORDER BY id');

        View::render('catalogo', [
            'productos' => $productos,
            'ligas' => $ligas,
            'liga_activa' => $ligaId,
            'grupo_activo' => $grupoActivo,
            'busqueda' => $busqueda,
            'orden_activo' => $ordenActivo,
        ], $grupoActivo === 'europa' ? 'Catálogo · Europa' : 'Catálogo');
    }

    public static function detalle(array $parametros): void
    {
        $id = Validator::entero($parametros[0] ?? null, 1);
        $producto = $id === null ? null : Database::uno(
            'SELECT p.*, l.nombre AS liga, c.nombre AS categoria
             FROM productos p
             LEFT JOIN ligas l ON l.id = p.liga_id
             LEFT JOIN categorias c ON c.id = p.categoria_id
             WHERE p.id = ? AND p.activo = 1',
            [$id]
        );

        if ($producto === null) {
            http_response_code(404);
            View::render('404', [], 'Producto no encontrado');
            return;
        }

        $tallas = Database::todos(
            'SELECT t.id, t.etiqueta, COALESCE(i.existencias, 0) AS existencias
             FROM tallas t
             LEFT JOIN inventario i ON i.talla_id = t.id AND i.producto_id = ?
             ORDER BY t.id',
            [$id]
        );

        View::render('producto', ['producto' => $producto, 'tallas' => $tallas], $producto['nombre']);
    }
}
