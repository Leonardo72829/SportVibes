<?php
/**
 * Actualización puntual del catálogo del 2026-11-30 para una base SQLite ya poblada.
 *
 * Sustituye Flamengo, Borussia Dortmund, Bayer Leverkusen y Palmeiras por las
 * nuevas fotos entregadas, añade La Liga con tres equipos y guarda la espalda
 * real de cada producto. No borra pedidos ni reinicia existencias: solo inserta
 * lo que falta y actualiza los campos de catálogo de los códigos controls.
 *
 * Uso:
 *   php database/herramientas/actualizar_catalogo_2026_11_30.php
 *   php database/migrar_sqlite_a_mysql.php   # para regenerar migracion_datos.sql
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/core/Database.php';

$pdo = Database::obtenerConexion();

if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
    fwrite(STDERR, "Esta actualización es solo para la base SQLite local. En MySQL usa database/seed.sql.\n");
    exit(1);
}

/** Normaliza un nombre a minúsculas, sin acentos y con guiones. */
function slugCatalogo(string $texto): string
{
    $texto = mb_strtolower(trim(html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $mapa = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
        'ñ' => 'n', 'ç' => 'c', 'å' => 'a', 'ä' => 'a', 'ö' => 'o', 'ß' => 'ss',
    ];
    $texto = strtr($texto, $mapa);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '', '-');
}

/** Nombre canónico de la espalda deducido del frente. */
function espaldaPorFrente(string $imagen): string
{
    $sinExtension = pathinfo(basename($imagen), PATHINFO_FILENAME);
    $slug = preg_replace('/^camiseta-/i', '', $sinExtension) ?? $sinExtension;
    return 'espalda-' . slugCatalogo($slug) . '.webp';
}

$productos = [
    ['SV-LMX-001', 'Camiseta América Local', 'Jersey local del Club América, temporada 2026/27.', 899, 420, 1, 1, 'camiseta-america-local.webp', 'espalda-america-local.webp', 'local'],
    ['SV-LMX-002', 'Camiseta Cruz Azul Visitante', 'Jersey visitante de Cruz Azul, temporada 2026/27.', 899, 420, 1, 1, 'camiseta-cruz-azul-visitante.webp', 'espalda-cruz-azul-visitante.webp', 'visitante'],
    ['SV-PL-001', 'Camiseta Liverpool Local', 'Jersey local del Liverpool FC, temporada 2026/27.', 999, 480, 2, 2, 'camiseta-liverpool-local.webp', 'espalda-liverpool-local.webp', 'local'],
    ['SV-BL-001', 'Camiseta Bayern Múnich Local', 'Jersey local del Bayern Múnich, temporada 2026/27.', 999, 480, 3, 3, 'camiseta-bayern-munich-local.webp', 'espalda-bayern-munich-local.webp', 'local'],
    ['SV-L1-001', 'Camiseta PSG Local', 'Jersey local del Paris Saint-Germain, temporada 2026/27.', 949, 450, 4, 4, 'camiseta-psg-local.webp', 'espalda-psg-local.webp', 'local'],
    ['SV-SA-001', 'Camiseta Inter de Milán Local', 'Jersey local del Inter de Milán, temporada 2026/27.', 949, 450, 5, 5, 'camiseta-inter-local.webp', 'espalda-inter-local.webp', 'local'],
    ['SV-BR-001', 'Camiseta Flamengo Local', 'Jersey local del Flamengo, temporada 2026.', 899, 420, 6, 6, 'camiseta-flamengo-local.webp', 'espalda-flamengo-local.webp', 'local'],
    ['SV-PL-002', 'Camiseta Aston Villa Local', 'Jersey local del Aston Villa, temporada 2026/27.', 999, 480, 2, 2, 'camiseta-aston-villa-local.webp', 'espalda-aston-villa-local.webp', 'local'],
    ['SV-ES-001', 'Jersey Gen.G Esports', 'Jersey única de Gen.G Esports, temporada 2026.', 849, 380, 8, 8, 'camiseta-geng-esports.webp', 'espalda-geng-esports.webp', 'unica'],
    ['SV-ES-002', 'Jersey Leviatán Esports', 'Jersey única de Leviatán Esports, temporada 2026.', 849, 380, 8, 8, 'camiseta-leviatan-esports.png', 'espalda-leviatan-esports.webp', 'unica'],
    ['SV-PL-003', 'Camiseta Manchester City Visitante', 'Jersey visitante del Manchester City, temporada 2026/27.', 999, 480, 2, 2, 'camiseta-manchester-city-visitante.webp', 'espalda-manchester-city-visitante.webp', 'visitante'],
    ['SV-LMX-003', 'Camiseta Santos Laguna Local', 'Jersey local de Santos Laguna, temporada 2026/27.', 899, 420, 1, 1, 'camiseta-santos-laguna-local.webp', 'espalda-santos-laguna-local.webp', 'local'],
    ['SV-BL-002', 'Camiseta Borussia Dortmund Local', 'Jersey local del Borussia Dortmund, temporada 2026/27.', 999, 480, 3, 3, 'camiseta-dortmund-local.webp', 'espalda-dortmund-local.webp', 'local'],
    ['SV-BL-003', 'Camiseta Stuttgart Local', 'Jersey local del Stuttgart, temporada 2026/27.', 999, 480, 3, 3, 'camiseta-stuttgart-local.png', 'espalda-stuttgart-local.webp', 'local'],
    ['SV-L1-002', 'Camiseta RC Lens Local', 'Jersey local del RC Lens, temporada 2026/27.', 949, 450, 4, 4, 'camiseta-lens-local.png', 'espalda-lens-local.webp', 'local'],
    ['SV-L1-003', 'Camiseta Olympique Lyonnais Local', 'Jersey local del Olympique Lyonnais, temporada 2026/27.', 949, 450, 4, 4, 'camiseta-lyon-local.webp', 'espalda-lyon-local.webp', 'local'],
    ['SV-SA-002', 'Camiseta AC Milan Visitante', 'Jersey visitante del AC Milan, temporada 2026/27.', 949, 450, 5, 5, 'camiseta-milan-visitante.webp', 'espalda-milan-visitante.webp', 'visitante'],
    ['SV-SA-003', 'Camiseta AS Roma Local', 'Jersey local de la AS Roma, temporada 2026/27.', 949, 450, 5, 5, 'camiseta-roma-local.webp', 'espalda-roma-local.webp', 'local'],
    ['SV-BR-002', 'Camiseta Fluminense Local', 'Jersey local del Fluminense, temporada 2026.', 899, 420, 6, 6, 'camiseta-fluminense-local.webp', 'espalda-fluminense-local.webp', 'local'],
    ['SV-BR-003', 'Camiseta Bahia Local', 'Jersey local del Bahia, temporada 2026.', 899, 420, 6, 6, 'camiseta-bahia-local.webp', 'espalda-bahia-local.webp', 'local'],
    ['SV-ES-003', 'Jersey Faze Clan', 'Jersey única de Faze Clan, temporada 2026.', 849, 380, 8, 8, 'camiseta-faze-clan-esports.webp', 'espalda-faze-clan-esports.webp', 'unica'],
    ['SV-LL-001', 'Camiseta Barcelona Local', 'Jersey local del FC Barcelona, temporada 2026/27.', 949, 450, 7, 7, 'camiseta-barcelona-local.png', 'espalda-barcelona-local.webp', 'local'],
    ['SV-LL-002', 'Camiseta Betis Local', 'Jersey local del Real Betis, temporada 2026/27.', 949, 450, 7, 7, 'camiseta-betis-local.webp', 'espalda-betis-local.webp', 'local'],
    ['SV-LL-003', 'Camiseta Real Madrid Visitante', 'Jersey visitante del Real Madrid, temporada 2026/27.', 949, 450, 7, 7, 'camiseta-real-madrid-visitante.webp', 'espalda-real-madrid-visitante.webp', 'visitante'],
];

$existencias = [
    'SV-LMX-001' => [8, 12, 10, 5, 0], 'SV-LMX-002' => [6, 9, 7, 4, 3],
    'SV-PL-001' => [4, 8, 6, 0, 2], 'SV-BL-001' => [5, 7, 9, 3, 1],
    'SV-L1-001' => [3, 6, 8, 2, 0], 'SV-SA-001' => [7, 10, 6, 4, 2],
    'SV-BR-001' => [9, 11, 8, 5, 3], 'SV-PL-002' => [6, 7, 5, 3, 0],
    'SV-ES-001' => [10, 14, 12, 6, 4], 'SV-ES-002' => [8, 9, 7, 5, 2],
    'SV-PL-003' => [5, 8, 6, 3, 1], 'SV-LMX-003' => [7, 9, 8, 4, 2],
    'SV-BL-002' => [6, 8, 7, 3, 1], 'SV-BL-003' => [5, 7, 9, 4, 2],
    'SV-L1-002' => [4, 6, 5, 2, 1], 'SV-L1-003' => [6, 8, 7, 3, 2],
    'SV-SA-002' => [5, 7, 6, 3, 1], 'SV-SA-003' => [7, 9, 8, 4, 2],
    'SV-BR-002' => [8, 10, 7, 4, 1], 'SV-BR-003' => [6, 8, 9, 5, 2],
    'SV-ES-003' => [9, 11, 8, 5, 3], 'SV-LL-001' => [6, 10, 8, 4, 0],
    'SV-LL-002' => [5, 8, 7, 3, 2], 'SV-LL-003' => [7, 9, 6, 4, 1],
];

$pdo->beginTransaction();
try {
    $columnas = array_column($pdo->query('PRAGMA table_info(productos)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    if (!in_array('imagen_espalda', $columnas, true)) {
        $pdo->exec('ALTER TABLE productos ADD COLUMN imagen_espalda TEXT NULL');
        echo "Añadida columna imagen_espalda\n";
    }

    $ligas = [[7, 'La Liga']];
    $insertarLiga = $pdo->prepare('INSERT OR IGNORE INTO ligas (id, nombre, activa) VALUES (?, ?, 1)');
    foreach ($ligas as [$id, $nombre]) {
        $insertarLiga->execute([$id, $nombre]);
        $actual = $pdo->prepare('SELECT nombre FROM ligas WHERE id = ?');
        $actual->execute([$id]);
        if ($actual->fetchColumn() !== $nombre) {
            throw new RuntimeException("El id de liga {$id} ya está ocupado por otro nombre.");
        }
    }
    $pdo->prepare('INSERT OR IGNORE INTO categorias (id, liga_id, nombre) VALUES (7, 7, ?)')
        ->execute(['Fútbol español']);

    // Completa la espalda de los productos anteriores deduciéndola del frente.
    $filas = $pdo->query('SELECT id, imagen, imagen_espalda FROM productos')->fetchAll(PDO::FETCH_ASSOC);
    $actualizarEspalda = $pdo->prepare(
        'UPDATE productos SET imagen_espalda = ? WHERE id = ? AND (imagen_espalda IS NULL OR imagen_espalda = \'\')'
    );
    $deducidas = 0;
    foreach ($filas as $fila) {
        $imagen = (string) ($fila['imagen'] ?? '');
        if ($imagen === '') {
            continue;
        }
        $espalda = espaldaPorFrente($imagen);
        $ruta = dirname(__DIR__, 2) . '/public/assets/img/espaldas/' . $espalda;
        if (is_file($ruta)) {
            $actualizarEspalda->execute([$espalda, (int) $fila['id']]);
            $deducidas += $actualizarEspalda->rowCount() > 0 ? 1 : 0;
        }
    }

    $buscar = $pdo->prepare('SELECT id FROM productos WHERE codigo_barras = ?');
    $insertar = $pdo->prepare(
        'INSERT INTO productos
         (codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id,
          personalizable, imagen, imagen_espalda, variante, activo)
         VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, 1)'
    );
    $actualizar = $pdo->prepare(
        'UPDATE productos SET nombre = ?, descripcion = ?, liga_id = ?, categoria_id = ?,
         imagen = ?, imagen_espalda = ?, variante = ?, activo = 1 WHERE codigo_barras = ?'
    );
    $nuevos = 0;
    $actualizados = 0;
    foreach ($productos as [$codigo, $nombre, $descripcion, $precio, $costo, $ligaId, $categoriaId, $imagen, $espalda, $variante]) {
        $buscar->execute([$codigo]);
        $id = $buscar->fetchColumn();
        if ($id === false) {
            $insertar->execute([$codigo, $nombre, $descripcion, $precio, $costo, $ligaId, $categoriaId, $imagen, $espalda, $variante]);
            $nuevos++;
        } else {
            // Se conservan precio, costo y existencias por si el equipo ya los editó.
            $actualizar->execute([$nombre, $descripcion, $ligaId, $categoriaId, $imagen, $espalda, $variante, $codigo]);
            $actualizados++;
        }
    }

    $idPorCodigo = [];
    foreach ($pdo->query('SELECT id, codigo_barras FROM productos')->fetchAll(PDO::FETCH_ASSOC) as $fila) {
        $idPorCodigo[$fila['codigo_barras']] = (int) $fila['id'];
    }
    $insertarStock = $pdo->prepare(
        'INSERT OR IGNORE INTO inventario (producto_id, talla_id, existencias) VALUES (?, ?, ?)'
    );
    $stockNuevo = 0;
    foreach ($existencias as $codigo => $cantidades) {
        if (!isset($idPorCodigo[$codigo])) {
            continue;
        }
        foreach ($cantidades as $indice => $cantidad) {
            $insertarStock->execute([$idPorCodigo[$codigo], $indice + 1, $cantidad]);
            $stockNuevo += $insertarStock->rowCount() > 0 ? 1 : 0;
        }
    }

    $pdo->commit();
} catch (Throwable $error) {
    $pdo->rollBack();
    fwrite(STDERR, 'Actualización cancelada: ' . $error->getMessage() . "\n");
    exit(1);
}

printf(
    "Catálogo actualizado: %d producto(s) nuevo(s), %d actualizado(s), %d espalda(s) deducida(s), %d fila(s) de stock nueva(s).\n",
    $nuevos,
    $actualizados,
    $deducidas,
    $stockNuevo
);
echo 'Ligas: ' . $pdo->query('SELECT COUNT(*) FROM ligas WHERE activa = 1')->fetchColumn()
    . ' · Productos: ' . $pdo->query('SELECT COUNT(*) FROM productos WHERE activo = 1')->fetchColumn()
    . " · Pedidos conservados: " . $pdo->query('SELECT COUNT(*) FROM pedidos')->fetchColumn() . "\n";
