<?php
declare(strict_types=1);

/**
 * Convierte a WebP las dos imágenes entregadas el 2026-12-02.
 *
 * Solo lee `"Banners sportvibes/banner prueba europa.jpg"` e
 * `"Imagenes Sportvibes/equipaciones.jpg"` y escribe en `public/assets/img/`.
 * Los archivos originales no se modifican.
 *
 * Uso:
 *   php -d extension=gd database/herramientas/convertir_imagenes_2026_12_02.php
 */

function cargar(string $ruta)
{
    $info = getimagesize($ruta);
    if ($info === false) {
        throw new RuntimeException('No se pudo leer ' . $ruta);
    }
    $img = match ($info[2]) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($ruta),
        IMAGETYPE_PNG  => imagecreatefrompng($ruta),
        IMAGETYPE_WEBP => imagecreatefromwebp($ruta),
        default        => throw new RuntimeException('Formato no soportado: ' . $ruta),
    };
    if ($img === false) {
        throw new RuntimeException('No se pudo decodificar ' . $ruta);
    }
    return [$img, $info[0], $info[1]];
}

function redimensionar($origen, int $anchoDestino, int $altoDestino, string $destino, int $calidad = 82): void
{
    [$img, $ancho, $alto] = cargar($origen);
    $destinoImg = imagecreatetruecolor($anchoDestino, $altoDestino);
    imagealphablending($destinoImg, false);
    imagesavealpha($destinoImg, true);
    $transparente = imagecolorallocatealpha($destinoImg, 0, 0, 0, 127);
    imagefilledrectangle($destinoImg, 0, 0, $anchoDestino, $altoDestino, $transparente);
    imagealphablending($destinoImg, true);
    imagecopyresampled(
        $destinoImg,
        $img,
        0, 0, 0, 0,
        $anchoDestino, $altoDestino,
        $ancho, $alto
    );
    if (!imagewebp($destinoImg, $destino, $calidad)) {
        throw new RuntimeException('No se pudo escribir ' . $destino);
    }
    imagedestroy($destinoImg);
    imagedestroy($img);
    $bytes = filesize($destino);
    printf("%s => %dx%d, %s KB\n", $destino, $anchoDestino, $altoDestino, number_format($bytes / 1024, 1));
}

$raiz = dirname(__DIR__, 2);

redimensionar(
    $raiz . '/Banners sportvibes/banner prueba europa.jpg',
    1920,
    1072,
    $raiz . '/public/assets/img/banners/02-europa.webp'
);

redimensionar(
    $raiz . '/Imagenes Sportvibes/equipaciones.jpg',
    1128,
    1400,
    $raiz . '/public/assets/img/coleccion-grupal-2026.webp'
);
