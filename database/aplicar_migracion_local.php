<?php
/**
 * Script para aplicar migración local: agregar columna consulta_id a notificaciones
 * Ejecutar desde línea de comandos: php database/aplicar_migracion_local.php
 */

$dbPath = __DIR__ . '/sportvibes.sqlite';

if (!file_exists($dbPath)) {
    echo "❌ Error: Base de datos no encontrada en $dbPath\n";
    exit(1);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar si la columna ya existe
    $result = $db->query("PRAGMA table_info(notificaciones)");
    $columnas = $result->fetchAll(PDO::FETCH_ASSOC);
    $existeConsultaId = false;
    
    foreach ($columnas as $col) {
        if ($col['name'] === 'consulta_id') {
            $existeConsultaId = true;
            break;
        }
    }
    
    if ($existeConsultaId) {
        echo "✅ La columna consulta_id ya existe en notificaciones\n";
        exit(0);
    }
    
    // Agregar columna
    echo "⏳ Agregando columna consulta_id a notificaciones...\n";
    $db->exec("ALTER TABLE notificaciones ADD COLUMN consulta_id INTEGER NULL");
    
    echo "✅ Migración completada exitosamente\n";
    
    // Verificar que se agregó
    $result = $db->query("PRAGMA table_info(notificaciones)");
    $columnas = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\n📋 Estructura actual de notificaciones:\n";
    foreach ($columnas as $col) {
        $nullable = $col['notnull'] ? 'NOT NULL' : 'NULL';
        echo "  - {$col['name']}: {$col['type']} ($nullable)\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
