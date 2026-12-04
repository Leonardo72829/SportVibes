<?php
/**
 * Script para restaurar datos exportados en la BD local.
 * 
 * Uso: php database/restaurar_bd.php
 * 
 * Esto cargará todos los datos desde database/datos_exportados.sql
 * en la BD local SQLite, reemplazando los datos existentes.
 */

require_once __DIR__ . '/../app/config/config.php';

echo "🔄 SportVibes - Restaurador de Base de Datos\n";
echo "============================================\n\n";

try {
    $dbPath = DB_PATH;
    $sqlFile = __DIR__ . '/datos_exportados.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("Archivo de exportación no encontrado: $sqlFile");
    }
    
    echo "1. Conectando a la BD local...\n";
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');
    echo "   ✓ Conectado\n\n";
    
    echo "2. Leyendo datos desde archivo...\n";
    $sql = file_get_contents($sqlFile);
    echo "   ✓ Archivo cargado (" . strlen($sql) . " bytes)\n\n";
    
    echo "3. Ejecutando restauración...\n";
    $pdo->exec($sql);
    echo "   ✓ Datos restaurados\n\n";
    
    // Verificación
    echo "4. Verificando integridad...\n";
    $stmt = $pdo->query("
        SELECT 
            (SELECT COUNT(*) FROM usuarios) as usuarios,
            (SELECT COUNT(*) FROM productos) as productos,
            (SELECT COUNT(*) FROM pedidos) as pedidos,
            (SELECT COUNT(*) FROM inventario) as inventario
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "   ✓ Usuarios: " . $stats['usuarios'] . "\n";
    echo "   ✓ Productos: " . $stats['productos'] . "\n";
    echo "   ✓ Pedidos: " . $stats['pedidos'] . "\n";
    echo "   ✓ Registros de inventario: " . $stats['inventario'] . "\n\n";
    
    echo "✅ Restauración completada con éxito\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
?>
