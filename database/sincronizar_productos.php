<?php
/**
 * Script para sincronizar nombres de imagenes de productos en SQLite local
 * Actualiza los datos de acuerdo a seed.sql
 */

require __DIR__ . '/../app/core/Database.php';

$productos = [
    1 => 'camiseta-america-local.webp',
    2 => 'camiseta-cruz-azul-visitante.webp',
    3 => 'camiseta-liverpool-local.webp',
    4 => 'camiseta-bayern-munich-local.webp',
    5 => 'camiseta-psg-local.webp',
    6 => 'camiseta-inter-local.webp',
    7 => 'camiseta-flamengo-local.webp',
    8 => 'camiseta-aston-villa-local.webp',
    9 => 'camiseta-geng-esports.webp',
    10 => 'camiseta-leviatan-esports.png',
    11 => 'camiseta-manchester-city-visitante.webp',
    12 => 'camiseta-santos-laguna-local.webp',
    13 => 'camiseta-dortmund-local.webp',
    14 => 'camiseta-stuttgart-local.png',
    15 => 'camiseta-lens-local.png',
    16 => 'camiseta-lyon-local.webp',
    17 => 'camiseta-milan-visitante.webp',
    18 => 'camiseta-roma-local.webp',
    19 => 'camiseta-fluminense-local.webp',
    20 => 'camiseta-bahia-local.webp',
    21 => 'camiseta-faze-clan-esports.webp',
    22 => 'camiseta-barcelona-local.png',
    23 => 'camiseta-betis-local.webp',
    24 => 'camiseta-real-madrid-visitante.webp',
];

$db = new Database();
$contador = 0;

foreach ($productos as $id => $imagen) {
    $db->ejecutar(
        'UPDATE productos SET imagen = ? WHERE id = ?',
        [$imagen, $id]
    );
    $contador++;
}

echo "✅ Sincronizados $contador productos con nombres de imagen correctos\n";
?>
