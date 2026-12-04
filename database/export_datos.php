<?php
/**
 * Exporta todos los datos de prueba desde SQLite local a un archivo SQL compatible con MySQL
 * Uso: php database/export_datos.php > database/datos_exportados.sql
 */

require_once __DIR__ . '/../app/config/config.php';

$tablas = [
    'pedidos',
    'pedido_detalle',
    'notificaciones',
    'consultas',
    'respuestas_consultas',
    'direcciones',
    'carrito',
    'carrito_items',
    // NO exportamos ligas para evitar sobrescribir con mostrar_en_portada=0
];

echo "-- Datos exportados desde SQLite local\n";
echo "-- Importar en VPS: mysql -u sportvibes sportvibes < datos_exportados.sql\n\n";

foreach ($tablas as $tabla) {
    $filas = Database::todos("SELECT * FROM $tabla");
    
    if (empty($filas)) {
        echo "-- Tabla $tabla vacía\n\n";
        continue;
    }
    
    echo "-- Tabla: $tabla\n";
    
    foreach ($filas as $fila) {
        $columnas = array_keys($fila);
        $valores = array_values($fila);
        
        // Escapar valores para SQL
        $valoresEscapados = array_map(function($v) {
            if ($v === null) return 'NULL';
            if (is_numeric($v) && !is_string($v)) return $v;
            if (is_string($v)) return "'" . addslashes($v) . "'";
            if ($v === true) return '1';
            if ($v === false) return '0';
            return "'" . addslashes((string)$v) . "'";
        }, $valores);
        
        $columnasStr = implode(', ', $columnas);
        $valoresStr = implode(', ', $valoresEscapados);
        
        echo "INSERT INTO $tabla ($columnasStr) VALUES ($valoresStr) ON DUPLICATE KEY UPDATE ";
        
        $updates = [];
        foreach ($columnas as $col) {
            $updates[] = "$col = VALUES($col)";
        }
        echo implode(', ', $updates) . ";\n";
    }
    echo "\n";
}

echo "-- Fin de datos\n";
