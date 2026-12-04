<?php
declare(strict_types=1);

/**
 * Inicializa la base SQLite local (desarrollo).
 * Uso: php database/inicializar.php
 * No destruye datos: ejecuta CREATE TABLE IF NOT EXISTS y luego actualiza el seed.
 */

require_once dirname(__DIR__) . '/app/core/Database.php';

$base = dirname(__DIR__) . '/database';
$pdo = Database::obtenerConexion();

function aplicarSql(PDO $pdo, string $archivo): void
{
    $sql = file_get_contents($archivo);
    if ($sql === false) {
        throw new RuntimeException('No se pudo leer ' . $archivo);
    }

    foreach (explode(';', $sql) as $sentencia) {
        // Quitar comentarios de línea antes de decidir si la sentencia está vacía.
        $sentencia = trim((string) preg_replace('/^\s*--.*$/m', '', $sentencia));
        if ($sentencia === '') {
            continue;
        }
        $pdo->exec($sentencia);
    }

    echo 'Aplicado: ' . basename($archivo) . "\n";
}

aplicarSql($pdo, $base . '/schema.sqlite.sql');

// Las bases creadas antes de añadir la variante o la espalda se actualizan sin perder datos.
$columnas = array_column($pdo->query('PRAGMA table_info(productos)')->fetchAll(PDO::FETCH_ASSOC), 'name');

// Las bases creadas antes de añadir el id del carrito se migran sin perder datos.
$columnasCarrito = array_column($pdo->query('PRAGMA table_info(carrito)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('id', $columnasCarrito, true)) {
    $pdo->exec('PRAGMA foreign_keys=OFF');
    $pdo->exec('CREATE TABLE IF NOT EXISTS carrito_nuevo (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
      producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
      talla_id INTEGER NOT NULL REFERENCES tallas(id),
      cantidad INTEGER NOT NULL DEFAULT 1,
      nombre_personalizado TEXT,
      dorsal INTEGER,
      fuente_personalizada TEXT
    )');
    $pdo->exec('INSERT INTO carrito_nuevo (usuario_id, producto_id, talla_id, cantidad, nombre_personalizado, dorsal, fuente_personalizada)
                SELECT usuario_id, producto_id, talla_id, cantidad, nombre_personalizado, dorsal, fuente_personalizada FROM carrito');
    $pdo->exec('DROP TABLE carrito');
    $pdo->exec('ALTER TABLE carrito_nuevo RENAME TO carrito');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_carrito_usuario_producto ON carrito(usuario_id, producto_id, talla_id)');
    $pdo->exec('PRAGMA foreign_keys=ON');
    echo "Migrado carrito a id autoincremental\n";
}
if (!in_array('variante', $columnas, true)) {
    $pdo->exec("ALTER TABLE productos ADD COLUMN variante TEXT NOT NULL DEFAULT 'local'");
    echo "Añadida columna variante a productos\n";
}
if (!in_array('imagen_espalda', $columnas, true)) {
    $pdo->exec('ALTER TABLE productos ADD COLUMN imagen_espalda TEXT NULL');
    echo "Añadida columna imagen_espalda a productos\n";
}
// Las bases creadas antes de añadir la fuente de personalización se actualizan
// sin perder datos.
foreach (['carrito', 'pedido_detalle'] as $tabla) {
    $columnasTabla = array_column($pdo->query('PRAGMA table_info(' . $tabla . ')')->fetchAll(PDO::FETCH_ASSOC), 'name');
    if (!in_array('fuente_personalizada', $columnasTabla, true)) {
        $pdo->exec('ALTER TABLE ' . $tabla . ' ADD COLUMN fuente_personalizada TEXT NULL');
        echo "Añadida columna fuente_personalizada a {$tabla}\n";
    }
}

// Agregar columna mostrar_en_portada a ligas
$columnasLigas = array_column($pdo->query('PRAGMA table_info(ligas)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('mostrar_en_portada', $columnasLigas, true)) {
    $pdo->exec('ALTER TABLE ligas ADD COLUMN mostrar_en_portada INTEGER NOT NULL DEFAULT 0');
    echo "Añadida columna mostrar_en_portada a ligas\n";
}

// Permitir múltiples personalizaciones del mismo producto/talla en carrito.
$columnasCarrito = array_column($pdo->query('PRAGMA table_info(carrito)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('id', $columnasCarrito, true)) {
    $pdo->beginTransaction();
    $pdo->exec('CREATE TABLE carrito_nuevo (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
        producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
        talla_id INTEGER NOT NULL REFERENCES tallas(id),
        cantidad INTEGER NOT NULL DEFAULT 1,
        nombre_personalizado TEXT,
        dorsal INTEGER,
        fuente_personalizada TEXT
    )');
    $pdo->exec('INSERT INTO carrito_nuevo (usuario_id, producto_id, talla_id, cantidad, nombre_personalizado, dorsal, fuente_personalizada)
                SELECT usuario_id, producto_id, talla_id, cantidad, nombre_personalizado, dorsal, fuente_personalizada FROM carrito');
    $pdo->exec('DROP TABLE carrito');
    $pdo->exec('ALTER TABLE carrito_nuevo RENAME TO carrito');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_carrito_usuario_producto ON carrito(usuario_id, producto_id, talla_id)');
    $pdo->commit();
    echo "Migrada tabla carrito con clave primaria propia (id)\n";
}

// Agregar columna consulta_id a notificaciones
$columnasNotificaciones = array_column($pdo->query('PRAGMA table_info(notificaciones)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('consulta_id', $columnasNotificaciones, true)) {
    $pdo->exec('ALTER TABLE notificaciones ADD COLUMN consulta_id INTEGER REFERENCES consultas(id) ON DELETE CASCADE');
    echo "Añadida columna consulta_id a notificaciones\n";
}

aplicarSql($pdo, $base . '/seed.sqlite.sql');

$tablas = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
    ->fetchAll(PDO::FETCH_COLUMN);

echo 'Base lista en: ' . DB_PATH . "\n";
echo 'Tablas (' . count($tablas) . '): ' . implode(', ', $tablas) . "\n";
