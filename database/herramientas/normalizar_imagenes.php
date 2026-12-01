<?php
/**
 * Normaliza las imágenes de producto para el tema visual v2.
 *
 * El script solo escribe en public/assets/img/v2/ y nunca modifica las imágenes
 * originales. Para cada prenda calcula el bbox del canal alfa, recorta la
 * prenda, la centra en un lienzo transparente y exporta WebP con alfa. Los
 * frentes usan 1000×1000; las espaldas, 750×1000 (3:4) para que coincidan con
 * `.espalda-v2`. La prenda ocupa como máximo el 84 % del lienzo.
 *
 * Las tres imágenes originales de baja resolución se amplían con un remuestreo
 * Lanczos3 separable (implementado aquí, sin dependencias) hasta ese mismo
 * encuadre, con un límite de 2× el tamaño original. Se listan en
 * baja-resolucion.txt para dejar claro que el proceso no inventa detalle.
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

/** Devuelve true cuando el píxel tiene contenido visible según su canal alfa. */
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

/** Núcleo Lanczos3: lóbulo principal y dos lóbulos laterales. */
function lanczos3(float $distancia): float
{
    $x = abs($distancia);
    if ($x < 1e-6) {
        return 1.0;
    }
    if ($x >= 3.0) {
        return 0.0;
    }
    $pix = M_PI * $x;
    return 3.0 * sin($pix) * sin($pix / 3.0) / ($pix * $pix);
}

/**
 * Pesos normalizados de Lanczos3 para cada píxel de salida de un eje.
 *
 * @return array<int, array<int, array{0:int,1:float}>>
 */
function pesosLanczos(int $origen, int $destino): array
{
    $ejes = [];
    for ($i = 0; $i < $destino; $i++) {
        $centro = ($i + 0.5) * $origen / $destino - 0.5;
        $inicio = max(0, (int) floor($centro) - 3);
        $fin = min($origen - 1, (int) floor($centro) + 3);
        $muestras = [];
        $suma = 0.0;
        for ($s = $inicio; $s <= $fin; $s++) {
            $peso = lanczos3($centro - $s);
            if (abs($peso) < 1e-12) {
                continue;
            }
            $muestras[] = [$s, $peso];
            $suma += $peso;
        }
        if ($suma <= 0.0) {
            $indice = min($origen - 1, max(0, (int) round($centro)));
            $muestras = [[$indice, 1.0]];
            $suma = 1.0;
        }
        foreach ($muestras as &$muestra) {
            $muestra[1] /= $suma;
        }
        unset($muestra);
        $ejes[] = $muestras;
    }
    return $ejes;
}

/** Empaqueta un píxel truecolor con opacidad 0–127 (GD invierte el alfa). */
function pixelTruecolor(int $rojo, int $verde, int $azul, int $opacidad): int
{
    $rojo = max(0, min(255, $rojo));
    $verde = max(0, min(255, $verde));
    $azul = max(0, min(255, $azul));
    $opacidad = max(0, min(127, $opacidad));
    return ((127 - $opacidad) << 24) | ($rojo << 16) | ($verde << 8) | $azul;
}

/** Opacidad de GD (0 = transparente, 127 = opaco) a partir de un RGBA. */
function opacidadDe(int $rgba): int
{
    return 127 - (($rgba >> 24) & 0x7F);
}

/**
 * Reduce o amplía con Lanczos3 en dos pasadas separables, conservando el alfa
 * premultiplicado para evitar halos oscuros alrededor de la prenda.
 */
function redimensionarLanczos(GdImage $imagen, int $nuevoAncho, int $nuevoAlto): GdImage
{
    $ancho = imagesx($imagen);
    $alto = imagesy($imagen);

    $horizontal = imagecreatetruecolor($nuevoAncho, $alto);
    imagealphablending($horizontal, false);
    imagesavealpha($horizontal, true);
    $pesosX = pesosLanczos($ancho, $nuevoAncho);

    for ($x = 0; $x < $nuevoAncho; $x++) {
        $muestrasX = $pesosX[$x];
        for ($y = 0; $y < $alto; $y++) {
            $sumaR = $sumaG = $sumaB = $sumaA = 0.0;
            foreach ($muestrasX as [$sx, $peso]) {
                $rgba = imagecolorat($imagen, $sx, $y);
                $a = opacidadDe($rgba);
                if ($a === 0) {
                    continue;
                }
                $sumaR += (($rgba >> 16) & 0xFF) * $a * $peso;
                $sumaG += (($rgba >> 8) & 0xFF) * $a * $peso;
                $sumaB += ($rgba & 0xFF) * $a * $peso;
                $sumaA += $a * $peso;
            }
            $pix = $sumaA < 0.5
                ? pixelTruecolor(0, 0, 0, 0)
                : pixelTruecolor((int) round($sumaR / $sumaA), (int) round($sumaG / $sumaA), (int) round($sumaB / $sumaA), (int) round($sumaA));
            imagesetpixel($horizontal, $x, $y, $pix);
        }
    }

    $vertical = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
    imagealphablending($vertical, false);
    imagesavealpha($vertical, true);
    $pesosY = pesosLanczos($alto, $nuevoAlto);

    for ($y = 0; $y < $nuevoAlto; $y++) {
        $muestrasY = $pesosY[$y];
        for ($x = 0; $x < $nuevoAncho; $x++) {
            $sumaR = $sumaG = $sumaB = $sumaA = 0.0;
            foreach ($muestrasY as [$sy, $peso]) {
                $rgba = imagecolorat($horizontal, $x, $sy);
                $a = opacidadDe($rgba);
                if ($a === 0) {
                    continue;
                }
                $sumaR += (($rgba >> 16) & 0xFF) * $a * $peso;
                $sumaG += (($rgba >> 8) & 0xFF) * $a * $peso;
                $sumaB += ($rgba & 0xFF) * $a * $peso;
                $sumaA += $a * $peso;
            }
            $pix = $sumaA < 0.5
                ? pixelTruecolor(0, 0, 0, 0)
                : pixelTruecolor((int) round($sumaR / $sumaA), (int) round($sumaG / $sumaA), (int) round($sumaB / $sumaA), (int) round($sumaA));
            imagesetpixel($vertical, $x, $y, $pix);
        }
    }

    imagedestroy($horizontal);
    return $vertical;
}

/**
 * Normaliza un archivo de imagen recortando por alfa y centrando la prenda en
 * un lienzo transparente. Los frentes usan 1000×1000 y las espaldas 750×1000
 * (3:4), que es la proporción de `.espalda-v2`; así el nombre y el dorsal caen
 * siempre sobre la misma zona de la foto. En ambos casos la prenda ocupa como
 * máximo el 84 % del lienzo y se conserva el canal alfa.
 *
 * Devuelve el nombre del archivo escrito o null cuando se omite.
 */
function procesarImagen(
    string $archivo,
    string $carpetaDestino,
    array $extensiones,
    string $prefijoLista,
    array &$bajaResolucion,
    bool $esEspalda = false
): ?string {
    $nombre = basename($archivo);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($archivo);
    $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
    $tipos = ['png' => 'image/png', 'webp' => 'image/webp', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];

    if (!in_array($extension, $extensiones, true) || ($tipos[$extension] ?? '') !== $mime) {
        fwrite(STDERR, "Omitido (MIME inesperado {$mime}): {$nombre}\n");
        return null;
    }

    $origenGd = match ($extension) {
        'png' => imagecreatefrompng($archivo),
        'webp' => imagecreatefromwebp($archivo),
        default => imagecreatefromjpeg($archivo),
    };
    if ($origenGd === false) {
        fwrite(STDERR, "No se pudo leer: {$nombre}\n");
        return null;
    }

    if (!imageistruecolor($origenGd)) {
        imagepalettetotruecolor($origenGd);
    }
    imagealphablending($origenGd, false);
    imagesavealpha($origenGd, true);

    $anchoOriginal = imagesx($origenGd);
    $altoOriginal = imagesy($origenGd);
    [$recorteX, $recorteY, $anchoRecorte, $altoRecorte] = bboxAlfa($origenGd);

    $esBaja = $anchoOriginal < 600 || $altoOriginal < 600;
    // 8 % de margen uniforme: la prenda ocupa como máximo el 84 % del lienzo.
    // En imágenes pequeñas se limita la ampliación a 2× el original.
    $lienzoAncho = $esEspalda ? 750 : 1000;
    $lienzoAlto = 1000;
    $maxAncho = (int) round($lienzoAncho * 0.84);
    $maxAlto = (int) round($lienzoAlto * 0.84);
    $escala = min(2.0, $maxAncho / $anchoRecorte, $maxAlto / $altoRecorte);
    $nuevoAncho = max(1, (int) round($anchoRecorte * $escala));
    $nuevoAlto = max(1, (int) round($altoRecorte * $escala));

    $lienzo = imagecreatetruecolor($lienzoAncho, $lienzoAlto);
    imagealphablending($lienzo, false);
    imagesavealpha($lienzo, true);
    $transparente = imagecolorallocatealpha($lienzo, 0, 0, 0, 127);
    imagefilledrectangle($lienzo, 0, 0, $lienzoAncho - 1, $lienzoAlto - 1, $transparente);

    $destinoX = intdiv($lienzoAncho - $nuevoAncho, 2);
    $destinoY = intdiv($lienzoAlto - $nuevoAlto, 2);

    if ($esBaja) {
        $recorte = imagecrop($origenGd, [
            'x' => $recorteX,
            'y' => $recorteY,
            'width' => $anchoRecorte,
            'height' => $altoRecorte,
        ]);
        if ($recorte === false) {
            fwrite(STDERR, "No se pudo recortar: {$nombre}\n");
            imagedestroy($lienzo);
            imagedestroy($origenGd);
            return null;
        }
        $redimensionado = redimensionarLanczos($recorte, $nuevoAncho, $nuevoAlto);
        imagecopy($lienzo, $redimensionado, $destinoX, $destinoY, 0, 0, $nuevoAncho, $nuevoAlto);
        imagedestroy($redimensionado);
        imagedestroy($recorte);
        $bajaResolucion[] = sprintf(
            '%s%s (%d×%d px → %d×%d px en v2, ×%.2f, Lanczos3)',
            $prefijoLista,
            $nombre,
            $anchoOriginal,
            $altoOriginal,
            $nuevoAncho,
            $nuevoAlto,
            $escala
        );
    } else {
        imagecopyresampled(
            $lienzo,
            $origenGd,
            $destinoX,
            $destinoY,
            $recorteX,
            $recorteY,
            $nuevoAncho,
            $nuevoAlto,
            $anchoRecorte,
            $altoRecorte
        );
    }

    $salida = $carpetaDestino . '/' . pathinfo($nombre, PATHINFO_FILENAME) . '.webp';
    $guardado = imagewebp($lienzo, $salida, 90);
    imagedestroy($lienzo);
    imagedestroy($origenGd);

    if (!$guardado) {
        fwrite(STDERR, "No se pudo escribir: {$salida}\n");
        return null;
    }

    return basename($salida);
}

$archivos = glob($origen . '/camiseta-*');
if ($archivos === false || $archivos === []) {
    fwrite(STDERR, "No se encontraron imágenes camiseta-* en {$origen}\n");
    exit(1);
}

sort($archivos, SORT_STRING);
$procesadas = [];
$bajaResolucion = [];

foreach ($archivos as $archivo) {
    $salida = procesarImagen($archivo, $destino, ['png', 'webp'], '', $bajaResolucion);
    if ($salida !== null) {
        $procesadas[] = $salida;
    }
}

// Las fotos de espalda entregadas por el usuario se normalizan igual que las de
// frente, pero se escriben en v2/espaldas/ y no se versionan aquí si faltan.
$origenEspaldas = $origen . '/espaldas';
$destinoEspaldas = $destino . '/espaldas';
$espaldasProcesadas = [];
if (is_dir($origenEspaldas)) {
    $archivosEspaldas = glob($origenEspaldas . '/espalda-*');
    if ($archivosEspaldas !== false && $archivosEspaldas !== []) {
        if (!is_dir($destinoEspaldas) && !mkdir($destinoEspaldas, 0775, true) && !is_dir($destinoEspaldas)) {
            fwrite(STDERR, "No se pudo crear el directorio: {$destinoEspaldas}\n");
            exit(1);
        }
        sort($archivosEspaldas, SORT_STRING);
        foreach ($archivosEspaldas as $archivo) {
            $salida = procesarImagen($archivo, $destinoEspaldas, ['webp', 'png', 'jpg', 'jpeg'], 'espaldas/', $bajaResolucion, true);
            if ($salida !== null) {
                $espaldasProcesadas[] = $salida;
            }
        }
    }
}

$lista = $bajaResolucion === []
    ? "Ninguna imagen original mide menos de 600 px de lado.\n"
    : "Imágenes originales de baja resolución (amplificadas con Lanczos3, máximo 2×; el resultado no añade detalle real):\n- " . implode("\n- ", $bajaResolucion) . "\n";
file_put_contents($destino . '/baja-resolucion.txt', $lista);

echo json_encode([
    'procesadas' => count($procesadas),
    'espaldas' => count($espaldasProcesadas),
    'destino' => 'public/assets/img/v2/',
    'bajaResolucion' => $bajaResolucion,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), PHP_EOL;
