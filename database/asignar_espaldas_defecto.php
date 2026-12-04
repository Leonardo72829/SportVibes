<?php
/**
 * Script para asignar imágenes de espalda por defecto a todos los productos
 * Usa imágenes estándar por liga o crea referencias genéricas
 */

require_once __DIR__ . '/../app/config/config.php';

echo "🎽 Asignando imágenes de espalda por defecto...\n\n";

// Obtener todos los productos
$productos = Database::todos('SELECT id, nombre, imagen, imagen_espalda, liga_id FROM productos ORDER BY id');

$actualizados = 0;
$skipped = 0;

foreach ($productos as $p) {
    // Si ya tiene espalda, skip
    if (!empty($p['imagen_espalda'])) {
        echo "⏭️  ID {$p['id']}: {$p['nombre']} (ya tiene espalda)\n";
        $skipped++;
        continue;
    }
    
    $imagenFrontal = (string) ($p['imagen'] ?? '');
    $espalda = '';
    
    // Estrategia 1: Si la frontal comienza con "camiseta-", usar "espalda-" del mismo nombre
    if (!empty($imagenFrontal) && strpos($imagenFrontal, 'camiseta-') === 0) {
        $imagenBase = basename($imagenFrontal, '.webp');
        $imagenBase = basename($imagenBase, '.png');
        $imagenBase = basename($imagenBase, '.jpg');
        $imagenBase = basename($imagenBase, '.jpeg');
        
        // Quitar prefijo "camiseta-"
        $imagenBase = substr($imagenBase, 9);
        $espalda = 'espaldas/espalda-' . $imagenBase . '.webp';
        
        // Verificar que existe
        $rutaEspalda = __DIR__ . '/../public/assets/img/' . $espalda;
        if (!file_exists($rutaEspalda)) {
            echo "   ⚠️  Archivo no existe: $espalda\n";
            $espalda = '';
        }
    }
    
    // Estrategia 2: Si es esports, usar una espalda de esports
    if (empty($espalda) && stripos($p['nombre'], 'esports') !== false) {
        // Buscar una espalda de esports disponible
        $espaldasEsports = glob(__DIR__ . '/../public/assets/img/espaldas/espalda-*-esports.webp');
        if (!empty($espaldasEsports)) {
            $espalda = 'espaldas/' . basename($espaldasEsports[0]);
            echo "   ✅ Asignada espalda genérica de esports\n";
        }
    }
    
    // Estrategia 3: Usar una espalda genérica de cualquier tipo
    if (empty($espalda)) {
        $todasLasEspaldas = glob(__DIR__ . '/../public/assets/img/espaldas/espalda-*.webp');
        if (!empty($todasLasEspaldas)) {
            $espalda = 'espaldas/' . basename($todasLasEspaldas[0]);
            echo "   ℹ️  Asignada espalda genérica: " . basename($todasLasEspaldas[0]) . "\n";
        }
    }
    
    if (!empty($espalda)) {
        Database::ejecutar('UPDATE productos SET imagen_espalda = ? WHERE id = ?', [$espalda, $p['id']]);
        echo "✅ ID {$p['id']}: {$p['nombre']}\n";
        echo "   Espalda: $espalda\n";
        $actualizados++;
    } else {
        echo "❌ ID {$p['id']}: {$p['nombre']} - No se pudo asignar espalda\n";
    }
}

echo "\n📊 Resumen:\n";
echo "   ✅ Actualizados: $actualizados\n";
echo "   ⏭️  Ya tenían espalda: $skipped\n";
echo "   Total procesados: " . count($productos) . "\n";
