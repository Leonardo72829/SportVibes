<?php
/**
 * Restaurar detalles de pedidos desde backup SQL.
 */
require_once __DIR__ . '/../app/core/Database.php';

try {
    echo "🗑️  Limpiando pedido_detalle...\n";
    Database::consultar('DELETE FROM pedido_detalle');
    
    echo "📥 Restaurando detalles de pedidos...\n";
    
    // Datos extraídos de datos_completos_local.sql
    $datos = [
        [1, 1, 1, 2, 2, 899, 'LEO', 10, null],
        [2, 2, 2, 1, 1, 899, 'LEO', 9, null],
        [3, 3, 2, 1, 2, 899, 'LEO', 9, null],
        [4, 4, 1, 1, 1, 899, 'LEO', 10, null],
        [5, 4, 2, 1, 2, 899, 'LEO', 9, null],
        [6, 5, 2, 2, 1, 899, 'ROBE', 5, null],
        [7, 6, 3, 2, 3, 999, 'Moni', 6, null],
        [8, 7, 9, 2, 1, 849, 'ijoij', 99, 'Oswald'],
        [9, 8, 22, 1, 1, 949, null, null, null],
        [10, 9, 2, 1, 1, 899, null, null, null],
        [11, 10, 2, 2, 1, 899, 'ewfw', 33, 'Barlow Condensed'],
        [12, 11, 4, 1, 1, 999, null, null, null],
        [13, 12, 1, 1, 1, 899, 'LEO', 9, 'Anton'],
    ];
    
    $insertados = 0;
    foreach ($datos as $fila) {
        Database::consultar(
            'INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            $fila
        );
        $insertados++;
    }
    
    echo "✅ $insertados detalles de pedidos restaurados.\n";
    
    // Verificar
    $total = Database::uno('SELECT COUNT(*) as cnt FROM pedido_detalle');
    echo "📊 Total en BD: " . ($total['cnt'] ?? 0) . "\n";
    
    // Verificar ventas por liga
    $ventasLiga = Database::todos('
        SELECT l.nombre AS liga, 
               SUM(d.cantidad) AS unidades,
               COALESCE(SUM(d.precio_unitario * d.cantidad), 0) AS ingresos
        FROM pedido_detalle d
        JOIN pedidos pe ON pe.id = d.pedido_id
        JOIN productos p ON p.id = d.producto_id
        LEFT JOIN ligas l ON l.id = p.liga_id
        WHERE pe.estado <> "cancelado"
        GROUP BY l.id
        ORDER BY ingresos DESC
    ');
    
    echo "\n📈 Ventas por liga después de restauración:\n";
    foreach ($ventasLiga as $v) {
        echo "  " . ($v['liga'] ?? 'Sin liga') . ": " . $v['unidades'] . " unidades, $" . $v['ingresos'] . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
