<?php
/**
 * Normaliza las imágenes de producto para el tema visual v2.
 *
 * El script solo escribe en public/assets/img/v2/ y nunca modifica las imágenes
 * originales. Para cada camiseta calcula el bbox del canal alfa, recorta la
 * prenda, la centra en un lienzo cuadrado transparente de 1000×1000 y exporta
 * WebP con alfa. Las imágenes originales con menos de 600 px de alto no se
 * amplían: se centran a tamaño natural y se listan en baja-resolucion.txt.
 *
 * Uso:
 *   php -d extension=gd database/herramientas/normalizar_imagenes.php
 *
 * Requiere la extensión GD con soporte WebP (incluida en el PHP portátil del
 * proyecto, pero no activada por defecto en php.ini).
 */

declare(strict_types=1);

$raiz = dirname(__DIR__, 2);
$origen = $raiz . '/public/assets/img';
$destino = $origen . '/v2';

if (!extension_loaded('gd') || !function_exists('imagewebp')) {
    fwrite(STDERR, "Se necesita GD con soporte WebP. Ejecuta: php -d extension=gd database/herramientas/normalizar_imagenes.php\n");
    exit(1);
}

if (!is_dir($origen)) {
    fwrite(STDERR, "No existe el directorio de imágenes: {$origen}\n");
    exit(1);
}

if (!is_dir($destino) && !mkdir($destino, 0775, true) && !is_dir($destino)) {
    fwrite(STDERR, "No se pudo crear el directorio: {$destino}\n");
    exit(1);
}

/**
 * Devuelve true cuando el píxel tiene contenido visible según su canal alfa.
 * GD guarda el alfa en los 7 bits superiores: 0 = opaco, 127 = transparente.
 */
function pixelVisible(int $rgba): bool
{
    return (($rgba & 0x7F000000) >> 24) < 100;
}

/**
 * Calcula la caja delimitadora de los píxeles visibles.
 *
 * @return array{0:int,1:int,2:int,3:int} x, y, ancho y alto del recorte
 */
function bboxAlfa(GdImage $imagen): array
{
    $ancho = imagesx($imagen);
    $alto = imagesy($imagen);
    $minX = $ancho;
    $minY = $alto;
    $maxX = -1;
    $maxY = -1;

    for ($y = 0; $y < $alto; $y++) {
        for ($x = 0; $x < $ancho; $x++) {
            if (!pixelVisible(imagecolorat($imagen, $x, $y))) {
                continue;
            }
            if ($x < $minX) {
                $minX = $x;
            }
            if ($x > $maxX) {
                $maxX = $x;
            }
            if ($y < $minY) {
                $minY = $y;
            }
            if ($y > $maxY) {
                $maxY = $y;
            }
        }
    }

    if ($maxX < 0) {
        return [0, 0, $ancho, $alto];
    }

    return [$minX, $minY, $maxX - $minX + 1, $maxY - $minY + 1];
}

$archivos = glob($origen . '/camiseta-*');
if ($archivos === false || $archivos === []) {
    fwrite(STDERR, "No se encontraron imágenes camiseta-* en {$origen}\n");
    exit(1);
}

sort($archivos, SORT_STRING);
$finfo = new finfo(FILEINFO_MIME_TYPE);
$procesadas = [];
$bajaResolucion = [];

foreach ($archivos as $archivo) {
    $nombre = basename($archivo);
    $mime = (string) $finfo->file($archivo);
    $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

    if ($extension === 'png' && $mime === 'image/png') {
        $origenGd = imagecreatefrompng($archivo);
    } elseif ($extension === 'webp' && $mime === 'image/webp') {
        $origenGd = imagecreatefromwebp($archivo);
    } else {
        fwrite(STDERR, "Omitido (MIME inesperado {$mime}): {$nombre}\n");
        continue;
    }

    if ($origenGd === false) {
        fwrite(STDERR, "No se pudo leer: {$nombre}\n");
        continue;
    }

    if (!imageistruecolor($origenGd)) {
        imagepalettetotruecolor($origenGd);
    }
    imagealphablending($origenGd, false);
    imagesavealpha($origenGd, true);

    $anchoOriginal = imagesx($origenGd);
    $altoOriginal = imagesy($origenGd);
    [$recorteX, $recorteY, $anchoRecorte, $altoRecorte] = bboxAlfa($origenGd);

    $esBaja = $altoOriginal < 600;
    // 8 % de margen uniforme: la prenda ocupa como máximo el 84 % del lienzo.
    $escala = $esBaja ? 1.0 : 840 / max($anchoRecorte, $altoRecorte);
    $nuevoAncho = max(1, (int) round($anchoRecorte * $escala));
    $nuevoAlto = max(1, (int) round($altoRecorte * $escala));

    $lienzo = imagecreatetruecolor(1000, 1000);
    imagealphablending($lienzo, false);
    imagesavealpha($lienzo, true);
    $transparente = imagecolorallocatealpha($lienzo, 0, 0, 0, 127);
    imagefilledrectangle($lienzo, 0, 0, 999, 999, $transparente);
    imagecopyresampled(
        $lienzo,
        $origenGd,
        intdiv(1000 - $nuevoAncho, 2),
        intdiv(1000 - $nuevoAlto, 2),
        $recorteX,
        $recorteY,
        $nuevoAncho,
        $nuevoAlto,
        $anchoRecorte,
        $altoRecorte
    );

    $salida = $destino . '/' . pathinfo($nombre, PATHINFO_FILENAME) . '.webp';
    $guardado = imagewebp($lienzo, $salida, 90);
    imagedestroy($lienzo);
    imagedestroy($origenGd);

    if (!$guardado) {
        fwrite(STDERR, "No se pudo escribir: {$salida}\n");
        continue;
    }

    $procesadas[] = basename($salida);
    if ($esBaja) {
        $bajaResolucion[] = sprintf('%s (%d×%d px)', $nombre, $anchoOriginal, $altoOriginal);
    }
}

$lista = $bajaResolucion === []
    ? "Ninguna imagen original mide menos de 600 px de alto.\n"
    : "Imágenes originales de baja resolución (no se ampliaron):\n- " . implode("\n- ", $bajaResolucion) . "\n";
file_put_contents($destino . '/baja-resolucion.txt', $lista);

echo json_encode([
    'procesadas' => count($procesadas),
    'destino' => 'public/assets/img/v2/',
    'bajaResolucion' => $bajaResolucion,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), PHP_EOL;
