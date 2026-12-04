<?php
/**
 * Script para restaurar el inventario desde los datos base.
 * Limpia la tabla inventario y recarga los datos originales.
 */

require_once __DIR__ . '/../app/core/Database.php';

try {
    // Limpiar tabla
    echo "🗑️  Limpiando tabla inventario...\n";
    Database::consultar('DELETE FROM inventario');
    
    // Restaurar datos
    echo "📥 Restaurando datos de inventario...\n";
    
    $datos = [
        [1,1,8],[1,2,12],[1,3,10],[1,4,5],[1,5,0],
        [2,1,6],[2,2,9],[2,3,7],[2,4,4],[2,5,3],
        [3,1,4],[3,2,8],[3,3,6],[3,4,0],[3,5,2],
        [4,1,5],[4,2,7],[4,3,9],[4,4,3],[4,5,1],
        [5,1,3],[5,2,6],[5,3,8],[5,4,2],[5,5,0],
        [6,1,7],[6,2,10],[6,3,6],[6,4,4],[6,5,2],
        [7,1,9],[7,2,11],[7,3,8],[7,4,5],[7,5,3],
        [8,1,6],[8,2,7],[8,3,5],[8,4,3],[8,5,0],
        [9,1,10],[9,2,14],[9,3,12],[9,4,6],[9,5,4],
        [10,1,8],[10,2,9],[10,3,7],[10,4,5],[10,5,2],
        [11,1,5],[11,2,8],[11,3,6],[11,4,3],[11,5,1],
        [12,1,7],[12,2,9],[12,3,8],[12,4,4],[12,5,2],
        [13,1,6],[13,2,8],[13,3,7],[13,4,3],[13,5,1],
        [14,1,5],[14,2,7],[14,3,9],[14,4,4],[14,5,2],
        [15,1,4],[15,2,6],[15,3,5],[15,4,2],[15,5,1],
        [16,1,6],[16,2,8],[16,3,7],[16,4,3],[16,5,2],
        [17,1,5],[17,2,7],[17,3,6],[17,4,3],[17,5,1],
        [18,1,7],[18,2,9],[18,3,8],[18,4,4],[18,5,2],
        [19,1,8],[19,2,10],[19,3,7],[19,4,4],[19,5,1],
        [20,1,6],[20,2,8],[20,3,9],[20,4,5],[20,5,2],
        [21,1,9],[21,2,11],[21,3,8],[21,4,5],[21,5,3],
        [22,1,6],[22,2,10],[22,3,8],[22,4,4],[22,5,0],
        [23,1,5],[23,2,8],[23,3,7],[23,4,3],[23,5,2],
        [24,1,7],[24,2,9],[24,3,6],[24,4,4],[24,5,1],
    ];
    
    $insertados = 0;
    foreach ($datos as $fila) {
        Database::consultar(
            'INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (?, ?, ?)',
            $fila
        );
        $insertados++;
    }
    
    echo "✅ Inventario restaurado: $insertados registros insertados.\n";
    
    // Verificar
    $total = Database::uno('SELECT COUNT(*) as cnt FROM inventario');
    $stock = Database::uno('SELECT SUM(existencias) as total FROM inventario');
    echo "📊 Total de registros: " . ($total['cnt'] ?? 0) . "\n";
    echo "📦 Stock total: " . ($stock['total'] ?? 0) . " unidades\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
