<?php
/**
 * Script de migración para actualizar restricciones ON DELETE en SQLite
 * De: ON DELETE SET NULL
 * A: ON DELETE CASCADE
 * 
 * Esto hace que al borrar una liga/categoría, se eliminen sus productos.
 * 
 * Uso: php database/migrar_cascade.php
 */

require_once __DIR__ . '/../app/config/config.php';

if (DB_DRIVER !== 'sqlite') {
    echo "⚠️ Este script solo aplica a SQLite. Tu BD usa: " . DB_DRIVER . "\n";
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "🔄 Iniciando migración de restricciones ON DELETE CASCADE...\n\n";
    
    // Desabilitar foreign keys temporalmente
    echo "1️⃣  Deshabilitando restricciones de clave foránea temporalmente...\n";
    $pdo->exec('PRAGMA foreign_keys = OFF');
    
    // Paso 2: Guardar datos en tablas temporales
    echo "2️⃣  Guardando datos en tablas temporales...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS productos_backup AS SELECT * FROM productos');
    $pdo->exec('CREATE TABLE IF NOT EXISTS categorias_backup AS SELECT * FROM categorias');
    
    // Paso 3: Eliminar tablas antiguas
    echo "3️⃣  Eliminando tablas antiguas...\n";
    $pdo->exec('DROP TABLE IF EXISTS inventario');
    $pdo->exec('DROP TABLE IF EXISTS pedido_detalle');
    $pdo->exec('DROP TABLE IF EXISTS productos');
    $pdo->exec('DROP TABLE IF EXISTS categorias');
    
    // Paso 4: Recrear categorias CON CASCADE
    echo "4️⃣  Recreando tabla categorías CON ON DELETE CASCADE...\n";
    $pdo->exec('
        CREATE TABLE categorias (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          liga_id INTEGER REFERENCES ligas(id) ON DELETE CASCADE,
          nombre TEXT NOT NULL UNIQUE
        )
    ');
    $pdo->exec('CREATE INDEX idx_categorias_liga ON categorias(liga_id)');
    
    // Paso 5: Recrear productos CON CASCADE
    echo "5️⃣  Recreando tabla productos CON ON DELETE CASCADE...\n";
    $pdo->exec('
        CREATE TABLE productos (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          codigo_barras TEXT NOT NULL UNIQUE,
          nombre TEXT NOT NULL,
          descripcion TEXT,
          precio REAL NOT NULL,
          costo REAL NOT NULL DEFAULT 0,
          liga_id INTEGER REFERENCES ligas(id) ON DELETE CASCADE,
          categoria_id INTEGER REFERENCES categorias(id) ON DELETE CASCADE,
          personalizable INTEGER NOT NULL DEFAULT 0,
          imagen TEXT,
          imagen_espalda TEXT,
          variante TEXT NOT NULL DEFAULT "local",
          activo INTEGER NOT NULL DEFAULT 1,
          fecha_alta TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ');
    $pdo->exec('CREATE INDEX idx_productos_liga ON productos(liga_id)');
    $pdo->exec('CREATE INDEX idx_productos_categoria ON productos(categoria_id)');
    
    // Paso 6: Recrear pedido_detalle
    echo "6️⃣  Recreando tabla pedido_detalle...\n";
    $pdo->exec('
        CREATE TABLE pedido_detalle (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          pedido_id INTEGER NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
          producto_id INTEGER NOT NULL REFERENCES productos(id),
          talla_id INTEGER NOT NULL REFERENCES tallas(id),
          cantidad INTEGER NOT NULL,
          precio_unitario REAL NOT NULL,
          nombre_personalizado TEXT,
          dorsal INTEGER,
          fuente_personalizada TEXT
        )
    ');
    $pdo->exec('CREATE INDEX idx_detalle_pedido ON pedido_detalle(pedido_id)');
    
    // Paso 7: Recrear inventario
    echo "7️⃣  Recreando tabla inventario...\n";
    $pdo->exec('
        CREATE TABLE inventario (
          producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
          talla_id INTEGER NOT NULL REFERENCES tallas(id),
          existencias INTEGER NOT NULL DEFAULT 0,
          PRIMARY KEY (producto_id, talla_id)
        )
    ');
    
    // Paso 8: Restaurar datos
    echo "8️⃣  Restaurando datos...\n";
    $pdo->exec('INSERT INTO categorias SELECT * FROM categorias_backup');
    $pdo->exec('INSERT INTO productos SELECT * FROM productos_backup');
    
    // Paso 9: Limpiar backups
    echo "9️⃣  Limpiando archivos temporales...\n";
    $pdo->exec('DROP TABLE IF EXISTS productos_backup');
    $pdo->exec('DROP TABLE IF EXISTS categorias_backup');
    
    // Paso 10: Reabilitar foreign keys
    echo "🔟 Rehabilitando restricciones de clave foránea...\n";
    $pdo->exec('PRAGMA foreign_keys = ON');
    
    echo "\n✅ ¡Migración completada exitosamente!\n";
    echo "📋 Cambios realizados:\n";
    echo "   • categorias.liga_id: ON DELETE CASCADE\n";
    echo "   • productos.liga_id: ON DELETE CASCADE\n";
    echo "   • productos.categoria_id: ON DELETE CASCADE\n";
    echo "\n🎯 Ahora al eliminar una liga, se borrarán automáticamente:\n";
    echo "   • Todas sus categorías\n";
    echo "   • Todos sus productos\n";
    
} catch (PDOException $e) {
    echo "❌ Error durante la migración:\n";
    echo $e->getMessage() . "\n";
    // Intentar reabilitar las foreign keys
    try {
        $pdo->exec('PRAGMA foreign_keys = ON');
    } catch (Exception $ex) {
        // Ignorar
    }
    exit(1);
}
