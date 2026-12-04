<?php
/**
 * Script para verificar y corregir ligas en la portada
 * Uso: php database/fix_ligas.php
 */

require_once __DIR__ . '/../app/config/config.php';

echo "🔍 Verificando ligas en la BD...\n";

$ligas = Database::todos('SELECT id, nombre, activa, mostrar_en_portada FROM ligas');

if (empty($ligas)) {
    echo "❌ No hay ligas en la BD. Necesitas importar seed.sql primero.\n";
    echo "   ssh root@27.0.173.132\n";
    echo "   mysql -u sportvibes sportvibes < /var/www/sportvibes/database/seed.sql\n";
    exit(1);
}

echo "\n📋 Ligas actuales:\n";
foreach ($ligas as $liga) {
    $activa = $liga['activa'] ? '✅' : '❌';
    $portada = $liga['mostrar_en_portada'] ? '✅' : '❌';
    echo "   ID {$liga['id']}: {$liga['nombre']} | Activa: $activa | Portada: $portada\n";
}

// Contar ligas para portada
$paraPortada = count(array_filter($ligas, fn($l) => $l['mostrar_en_portada']));
echo "\n📊 Ligas para portada: $paraPortada\n";

if ($paraPortada === 0) {
    echo "\n⚠️  Ninguna liga está marcada para mostrar en portada.\n";
    echo "✅ Corrigiendo...\n";
    
    Database::ejecutar('UPDATE ligas SET activa = 1, mostrar_en_portada = 1');
    
    echo "✅ Hecho. Recarga el sitio.\n";
} else {
    echo "\n✅ Las ligas están bien configuradas.\n";
}
