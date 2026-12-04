<?php
/**
 * Diagnóstico completo del VPS de SportVibes.
 * Verifica:
 *   - Configuración PHP
 *   - Conexión a BD MySQL
 *   - Disponibilidad de Python
 *   - Permisos de directorios
 *   - Datos en BD
 */

echo "🔧 Diagnóstico Completo - SportVibes VPS\n";
echo "=========================================\n\n";

require_once __DIR__ . '/app/config/config.php';

// 1. Información del servidor
echo "1️⃣  INFORMACIÓN DEL SERVIDOR\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   OS: " . PHP_OS_FAMILY . "\n";
echo "   SAPI: " . php_sapi_name() . "\n";
echo "   Memory Limit: " . ini_get('memory_limit') . "\n";
echo "   Max Execution Time: " . ini_get('max_execution_time') . "s\n";
echo "   Temp Dir: " . sys_get_temp_dir() . "\n\n";

// 2. Funciones críticas
echo "2️⃣  FUNCIONES CRÍTICAS\n";
$funciones = ['proc_open', 'proc_close', 'proc_get_status', 'shell_exec', 'json_encode', 'json_decode'];
foreach ($funciones as $fn) {
    $status = function_exists($fn) ? '✓' : '❌';
    echo "   $status $fn\n";
}
echo "\n";

// 3. Configuración de BD
echo "3️⃣  CONFIGURACIÓN DE BD\n";
echo "   Driver: " . DB_DRIVER . "\n";
if (DB_DRIVER === 'mysql') {
    echo "   Host: " . DB_HOST . "\n";
    echo "   Port: " . DB_PORT . "\n";
    echo "   Database: " . DB_NAME . "\n";
    echo "   User: " . DB_USER . "\n";
} else {
    echo "   Path: " . DB_PATH . "\n";
}
echo "\n";

// 4. Conexión a BD
echo "4️⃣  PRUEBA DE CONEXIÓN\n";
try {
    require_once __DIR__ . '/app/core/Database.php';
    $conn = Database::obtenerConexion();
    
    // Probar conexión
    $result = Database::uno('SELECT 1 AS test');
    if ($result) {
        echo "   ✓ Conexión exitosa\n";
        
        // Contar datos
        $stats = [
            'usuarios' => Database::uno('SELECT COUNT(*) as cnt FROM usuarios')['cnt'] ?? 0,
            'productos' => Database::uno('SELECT COUNT(*) as cnt FROM productos')['cnt'] ?? 0,
            'pedidos' => Database::uno('SELECT COUNT(*) as cnt FROM pedidos')['cnt'] ?? 0,
            'categorias' => Database::uno('SELECT COUNT(*) as cnt FROM categorias')['cnt'] ?? 0,
        ];
        
        echo "\n   📊 Datos en BD:\n";
        foreach ($stats as $tabla => $cantidad) {
            $status = $cantidad > 0 ? '✓' : '❌';
            echo "      $status $tabla: $cantidad\n";
        }
        
        // Alerta si datos están vacíos
        if (array_sum($stats) === 0) {
            echo "\n   ⚠️  ALERTA: BD está vacía. Necesita sincronización.\n";
        }
        
    } else {
        echo "   ❌ Conexión falló\n";
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "   ❌ Error: " . $e->getMessage() . "\n\n";
}

// 5. Python
echo "5️⃣  PYTHON\n";
$pythonFound = false;
foreach (['python3', 'python', 'python2'] as $cmd) {
    $check = shell_exec("which $cmd 2>/dev/null");
    if ($check) {
        $version = shell_exec("$cmd --version 2>&1");
        echo "   ✓ " . trim($cmd) . ": " . trim($version) . "\n";
        $pythonFound = true;
    }
}
if (!$pythonFound) {
    echo "   ❌ Python NO instalado\n";
}
echo "\n";

// 6. Permisos de directorios
echo "6️⃣  PERMISOS DE DIRECTORIOS\n";
$directorios = [
    'storage/correos' => 'Almacenar correos',
    'public/uploads' => 'Subidas de usuarios',
    'python' => 'Scripts Python',
    'database' => 'Base de datos',
    sys_get_temp_dir() => 'Temporal (gráficas)',
];

foreach ($directorios as $dir => $desc) {
    if (strpos($dir, '/') === 0 || (strlen($dir) > 1 && $dir[1] === ':')) {
        // Ruta absoluta
        $ruta = $dir;
    } else {
        $ruta = __DIR__ . '/' . $dir;
    }
    
    if (is_dir($ruta)) {
        $perms = substr(sprintf('%o', fileperms($ruta)), -3);
        $writable = is_writable($ruta) ? '✓' : '❌';
        echo "   $writable $dir ($perms) - $desc\n";
    } else {
        echo "   ❌ $dir (no existe) - $desc\n";
    }
}
echo "\n";

// 7. Logs
echo "7️⃣  LOGS\n";
$logFiles = [
    '/var/log/php-fpm.log' => 'PHP-FPM',
    '/var/log/apache2/error.log' => 'Apache Error',
    '/var/log/nginx/error.log' => 'Nginx Error',
];

$logFound = false;
foreach ($logFiles as $ruta => $desc) {
    if (file_exists($ruta) && is_readable($ruta)) {
        $lines = max(1, (int)trim(shell_exec("wc -l < '$ruta' 2>/dev/null") ?: '0'));
        echo "   ✓ $desc ($lines líneas): $ruta\n";
        $logFound = true;
    }
}
if (!$logFound) {
    echo "   ⚠️  Logs no encontrados o no legibles\n";
}
echo "\n";

echo "=========================================\n";
echo "✅ Diagnóstico completado\n";
?>
