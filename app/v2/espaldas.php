<?php
declare(strict_types=1);

/**
 * Configuración visual de la espalda de cada prenda en el tema v2.
 *
 * La clave es el slug del archivo de frente sin el prefijo `camiseta-` ni la
 * extensión; por ejemplo, `liverpool-local` usa `espalda-liverpool-local.webp`.
 * Las posiciones se refieren al lienzo 3:4 generado por normalizar_imagenes.php,
 * de modo que el texto cae siempre sobre la misma zona de la prenda. El color
 * se calibró sobre la espalda real: azul oscuro en fondos claros y blanco en
 * fondos oscuros. Los valores ausentes se completan en configuracionEspaldaV2().
 * Esta configuración solo afecta a la vista previa: no modifica la validación
 * de nombre y dorsal del servidor.
 */

return [
    'america-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '35.5%', 'dorsal_y' => '47.7%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '-1deg',
    ],
    'cruz-azul-visitante' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '35.2%', 'dorsal_y' => '47.7%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'liverpool-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7.5cqi', 'tamano_dorsal' => '18cqi', 'curvatura' => '-2deg',
    ],
    'bayern-munich-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '35.1%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'psg-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.2%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '18cqi', 'curvatura' => '-2deg',
    ],
    'inter-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.9%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'flamengo-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'aston-villa-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.6%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'geng-esports' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '38.6%', 'dorsal_y' => '48.2%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '18cqi', 'curvatura' => '0deg',
    ],
    'leviatan-esports' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.8%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '18cqi', 'curvatura' => '0deg',
    ],
    'manchester-city-visitante' => [
        'color_texto' => '#ffffff', 'nombre_y' => '36.7%', 'dorsal_y' => '47.9%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'santos-laguna-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '34.8%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'dortmund-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '36.6%', 'dorsal_y' => '47.9%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'stuttgart-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '35.2%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'lens-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '37.5%', 'dorsal_y' => '48%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'lyon-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '34.4%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'milan-visitante' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '37.2%', 'dorsal_y' => '48%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'roma-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.7%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'fluminense-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34.3%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'bahia-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '34.6%', 'dorsal_y' => '47.6%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'faze-clan-esports' => [
        'color_texto' => '#ffffff', 'nombre_y' => '35.6%', 'dorsal_y' => '47.7%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '18cqi', 'curvatura' => '0deg',
    ],
    'barcelona-local' => [
        'color_texto' => '#ffffff', 'nombre_y' => '35.6%', 'dorsal_y' => '47.7%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'betis-local' => [
        'color_texto' => '#0b1a3a', 'nombre_y' => '34%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
    'real-madrid-visitante' => [
        'color_texto' => '#ffffff', 'nombre_y' => '34%', 'dorsal_y' => '47.5%',
        'tamano_nombre' => '7cqi', 'tamano_dorsal' => '17cqi', 'curvatura' => '0deg',
    ],
];
