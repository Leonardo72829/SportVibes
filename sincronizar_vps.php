<?php
/**
 * Script para sincronizar datos de desarrollo (SQLite) a producción (MySQL) en VPS.
 * 
 * Uso:
 *   1. Coloca este archivo en la raíz de SportVibes en el VPS
 *   2. En terminal SSH: php sincronizar_vps.php
 * 
 * Este script:
 *   - Lee database/datos_exportados.sql
 *   - Restaura todos los datos en la BD MySQL del VPS
 *   - Verifica integridad
 *   - Genera reporte de sincronización
 */

echo "🔄 SportVibes - Sincronizador de Datos (Dev → Prod)\n";
echo "====================================================\n\n";

// Cargar configuración
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

try {
    // Verificar que estamos en MySQL, no SQLite
    if (DB_DRIVER !== 'mysql') {
        throw new Exception("❌ DB_DRIVER no es MySQL. Actual: " . DB_DRIVER);
    }
    
    echo "✓ BD configurada como: " . DB_DRIVER . "\n";
    echo "  Host: " . DB_HOST . "\n";
    echo "  BD: " . DB_NAME . "\n";
    echo "  Usuario: " . DB_USER . "\n\n";
    
    // Verificar que el archivo existe
    $rutaExport = __DIR__ . '/database/datos_exportados.sql';
    if (!file_exists($rutaExport)) {
        throw new Exception("❌ Archivo no encontrado: $rutaExport");
    }
    
    echo "✓ Archivo de exportación encontrado (" . filesize($rutaExport) . " bytes)\n\n";
    
    // Leer el archivo
    echo "📖 Leyendo datos exportados...\n";
    $sql = file_get_contents($rutaExport);
    if ($sql === false) {
        throw new Exception("❌ No se pudo leer: $rutaExport");
    }
    
    // Conectar a BD
    echo "🔌 Conectando a BD MySQL...\n";
    $conexion = Database::obtenerConexion();
    $conexion->exec('SET FOREIGN_KEY_CHECKS=0');
    
    // Ejecutar SQL
    echo "⚙️  Restaurando datos...\n";
    $conexion->exec($sql);
    echo "✓ Datos restaurados exitosamente\n\n";
    
    // Verificación
    echo "📊 Verificando integridad:\n";
    $stats = [
        'usuarios' => Database::uno('SELECT COUNT(*) as total FROM usuarios')['total'],
        'productos' => Database::uno('SELECT COUNT(*) as total FROM productos')['total'],
        'pedidos' => Database::uno('SELECT COUNT(*) as total FROM pedidos')['total'],
        'categorias' => Database::uno('SELECT COUNT(*) as total FROM categorias')['total'],
        'ligas' => Database::uno('SELECT COUNT(*) as total FROM ligas')['total'],
        'inventario' => Database::uno('SELECT COUNT(*) as total FROM inventario')['total'],
    ];
    
    foreach ($stats as $tabla => $cantidad) {
        echo "  ✓ $tabla: $cantidad registros\n";
    }
    
    // Re-habilitar restricciones
    $conexion->exec('SET FOREIGN_KEY_CHECKS=1');
    
    echo "\n✅ Sincronización completada\n";
    echo "====================================================\n";
    echo "Los datos están listos en BD MySQL del VPS.\n";
    echo "Accede al panel: https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host/admin\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
?>
