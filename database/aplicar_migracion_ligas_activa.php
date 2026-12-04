<?php
/**
 * Script para aplicar la migración: renombrar ligas.activo a ligas.activa
 * 
 * Uso: php database/aplicar_migracion_ligas_activa.php
 */

require_once __DIR__ . '/../app/core/Database.php';

echo "🔍 Verificando estructura actual de tabla ligas...\n";

// Verificar si la columna activo existe (antigua)
try {
    $result = Database::uno('SELECT activo FROM ligas LIMIT 1');
    if ($result !== null && isset($result['activo'])) {
        echo "✅ Columna 'activo' encontrada (estructura antigua)\n";
        echo "⚠️  Necesita migración a 'activa'\n\n";
    }
} catch (Throwable $e) {
    echo "❌ Error verificando columna activo: " . $e->getMessage() . "\n";
    exit(1);
}

echo "▶️  Iniciando migración: activo → activa\n";

try {
    // Leer el SQL de migración
    $sqlFile = __DIR__ . '/migrations/rename_ligas_activo_to_activa.sql';
    if (!is_file($sqlFile)) {
        echo "❌ Archivo de migración no encontrado: $sqlFile\n";
        exit(1);
    }

    $sql = file_get_contents($sqlFile);
    
    // Separar por statements (SQLite requiere ejecutar por separado en transacciones)
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    if (empty($statements)) {
        echo "❌ No hay statements SQL en la migración\n";
        exit(1);
    }

    echo "📋 Encontrados " . count($statements) . " statements SQL\n\n";

    // Ejecutar statements
    foreach ($statements as $i => $statement) {
        if (empty(trim($statement))) {
            continue;
        }
        
        echo "  [$i] Ejecutando: " . (strlen($statement) > 60 ? substr($statement, 0, 60) . '...' : $statement) . "\n";
        
        try {
            Database::obtenerConexion()->exec($statement);
            echo "       ✅ OK\n";
        } catch (Throwable $e) {
            echo "       ❌ Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }

    echo "\n✅ Migración completada exitosamente\n";

    // Verificar que la nueva columna existe
    echo "\n🔍 Verificando nueva estructura...\n";
    $result = Database::uno('SELECT activa FROM ligas LIMIT 1');
    if ($result !== null && isset($result['activa'])) {
        echo "✅ Columna 'activa' verificada correctamente\n";
        echo "✅ Migración validada\n";
    } else {
        echo "⚠️  No se pudo verificar la columna 'activa'\n";
    }

} catch (Throwable $e) {
    echo "❌ Error en migración: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n✨ Listo. Ahora localhost y VPS usan la misma nomenclatura: ligas.activa\n";
