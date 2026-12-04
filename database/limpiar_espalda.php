<?php
/**
 * Script para limpiar campos imagen_espalda que contienen valores no válidos (como "1")
 * Estos valores fueron guardados por error al usar el nombre de campo incorrecto
 */

require_once __DIR__ . '/../app/config/config.php';

echo "🔧 Limpiando campos imagen_espalda corruptos...\n\n";

// Encontrar productos con valores no válidos en imagen_espalda
$productos = Database::todos('SELECT id, nombre, imagen, imagen_espalda FROM productos WHERE imagen_espalda IS NOT NULL AND (imagen_espalda = "1" OR imagen_espalda = "0" OR imagen_espalda = "")');

echo "Encontrados " . count($productos) . " producto(s) con imagen_espalda inválida:\n\n";

foreach ($productos as $p) {
    echo "ID: {$p['id']}, Nombre: {$p['nombre']}\n";
    echo "  Imagen: {$p['imagen']}\n";
    echo "  Espalda (antes): {$p['imagen_espalda']}\n";
    
    // Intentar construir el nombre de la espalda basado en la imagen frontal
    $imagenBase = basename($p['imagen'] ?? '', '.webp');
    $imagenBase = basename($imagenBase, '.png');
    $imagenBase = basename($imagenBase, '.jpg');
    $imagenBase = basename($imagenBase, '.jpeg');
    
    $nuevoEspalda = '';
    if (!empty($imagenBase) && strpos($imagenBase, 'camiseta-') === 0) {
        $imagenBase = substr($imagenBase, 9); // quitar "camiseta-"
        $nuevoEspalda = 'espaldas/espalda-' . $imagenBase . '.webp';
    }
    
    // Verificar que el archivo exista
    if (!empty($nuevoEspalda)) {
        $ruta = __DIR__ . '/../public/assets/img/' . $nuevoEspalda;
        if (!file_exists($ruta)) {
            $nuevoEspalda = '';
            echo "  ⚠️ Archivo de espalda no existe: $ruta\n";
        }
    }
    
    echo "  Espalda (después): " . ($nuevoEspalda ?: 'vacío') . "\n";
    
    // Actualizar en la BD
    Database::ejecutar('UPDATE productos SET imagen_espalda = ? WHERE id = ?', [$nuevoEspalda, $p['id']]);
    echo "  ✅ Actualizado\n\n";
}

echo "✅ Limpieza completada.\n";
