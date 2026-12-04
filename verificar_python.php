<?php
/**
 * Verificar que Python está configurado correctamente para generar gráficas.
 * 
 * Este script prueba:
 *   1. Si Python está instalado
 *   2. Si los módulos requeridos están disponibles
 *   3. Si proc_open() está habilitado en PHP
 *   4. Si el script graficas_admin.py es accesible
 */

echo "🐍 Verificador de Python - SportVibes\n";
echo "======================================\n\n";

// 1. Verificar proc_open()
echo "1️⃣  Verificando que proc_open() está disponible en PHP:\n";
if (function_exists('proc_open')) {
    echo "   ✓ proc_open() disponible\n\n";
} else {
    echo "   ❌ proc_open() NO está disponible\n";
    echo "   Solución: Contacta hosting para habilitar en php.ini\n\n";
    exit(1);
}

// 2. Detectar Python
echo "2️⃣  Detectando Python:\n";
$candidatos = [
    'python3',
    'python',
    '/usr/bin/python3',
    '/usr/bin/python',
    '/usr/local/bin/python3',
];

$python = null;
foreach ($candidatos as $cmd) {
    $output = shell_exec("which $cmd 2>/dev/null || command -v $cmd 2>/dev/null");
    if ($output) {
        $python = trim($output);
        echo "   ✓ Python encontrado: $python\n";
        break;
    }
}

if (!$python) {
    echo "   ❌ Python NO encontrado\n";
    echo "   Solución: Instala Python 3:\n";
    echo "   - Ubuntu/Debian: sudo apt-get install python3\n";
    echo "   - CentOS/RHEL: sudo yum install python3\n\n";
    exit(1);
}

echo "\n";

// 3. Verificar versión de Python
echo "3️⃣  Verificando versión de Python:\n";
$version = shell_exec("$python --version 2>&1");
echo "   " . trim($version) . "\n\n";

// 4. Verificar módulos de Python
echo "4️⃣  Verificando módulos requeridos:\n";
$modulos = ['matplotlib', 'mysql.connector'];
foreach ($modulos as $modulo) {
    $cmd = "$python -c \"import $modulo\" 2>&1";
    $salida = shell_exec($cmd);
    
    if ($salida === null || trim($salida) === '') {
        echo "   ✓ $modulo disponible\n";
    } else {
        echo "   ❌ $modulo NO está instalado\n";
        echo "      Error: " . trim($salida) . "\n";
    }
}

echo "\n";

// 5. Verificar script de gráficas
echo "5️⃣  Verificando archivo python/graficas_admin.py:\n";
$scriptPath = __DIR__ . '/python/graficas_admin.py';
if (file_exists($scriptPath)) {
    echo "   ✓ Archivo encontrado\n";
    echo "   Ruta: $scriptPath\n\n";
} else {
    echo "   ❌ Archivo NO encontrado en: $scriptPath\n\n";
    exit(1);
}

// 6. Prueba de ejecución
echo "6️⃣  Prueba de ejecución (mes actual):\n";
$mes = date('Y-m');
$descriptores = [
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w'],
];
$tuberias = [];
$proceso = proc_open([$python, $scriptPath, '--mes', $mes], $descriptores, $tuberias);

if (!is_resource($proceso)) {
    echo "   ❌ No se pudo ejecutar el script\n\n";
    exit(1);
}

stream_set_blocking($tuberias[1], false);
stream_set_blocking($tuberias[2], false);

$salida = '';
$error = '';
$inicio = microtime(true);

while (true) {
    $salida .= stream_get_contents($tuberias[1]);
    $error .= stream_get_contents($tuberias[2]);
    
    $estado = proc_get_status($proceso);
    if (!$estado['running']) {
        break;
    }
    
    if (microtime(true) - $inicio > 10) {
        proc_terminate($proceso);
        $error .= "Timeout\n";
        break;
    }
    
    usleep(50000);
}

$salida .= stream_get_contents($tuberias[1]);
$error .= stream_get_contents($tuberias[2]);
fclose($tuberias[1]);
fclose($tuberias[2]);
$codigo = proc_close($proceso);

if ($codigo === 0 && !empty($salida)) {
    echo "   ✓ Script ejecutado exitosamente\n";
    echo "   Output: " . substr($salida, 0, 100) . "...\n\n";
} else {
    echo "   ❌ Script falló (código: $codigo)\n";
    if (!empty($error)) {
        echo "   Error: " . trim($error) . "\n\n";
    }
    exit(1);
}

echo "✅ Todas las verificaciones pasaron\n";
echo "Las gráficas deberían funcionar correctamente\n";
?>
