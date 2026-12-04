<?php
require_once dirname(__DIR__, 2) . '/app/core/Database.php';

$pdo = Database::obtenerConexion();
$pdo->exec('UPDATE ligas SET mostrar_en_portada = 1 WHERE activa = 1');
echo "✓ Ligas actualizadas para mostrar en portada\n";
