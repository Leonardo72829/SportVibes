<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

/**
 * Diapositivas del banner principal del tema v2.
 *
 * Los textos, el orden y las variables CSS reproducen la referencia aprobada
 * (`Banners sportvibes/referencia/banners-referencia/index.html`). Las imágenes
 * se sirven desde `public/assets/img/banners/`; la carpeta de referencia es
 * solo de lectura y nunca se enlaza desde el sitio.
 */

/** Escapa el titular y convierte `{palabra}` en `<em>` resaltado. */
function titular_banner_v2(string $texto): string
{
    $escapado = e($texto);
    return preg_replace_callback(
        '/\{([^{}]+)\}/u',
        static fn(array $coincidencia): string => '<em>' . $coincidencia[1] . '</em>',
        $escapado
    ) ?? $escapado;
}

/**
 * Devuelve las diapositivas disponibles y los archivos omitidos.
 *
 * Si una imagen no existe se omite la diapositiva, sin romper la portada.
 * El enlace se resuelve buscando la liga por nombre con consulta preparada;
 * nunca se usa un identificador fijo.
 */
function banners_v2(): array
{
    $directorio = BASE_PATH . '/public/assets/img/banners/';
    $definiciones = [
        [
            'slug' => 'liga-mx',
            'clase' => 's-ligamx',
            'rotulo' => 'Liga MX',
            'etiqueta' => 'Liga MX · Colección 2026/27',
            'titular' => 'La mejor tienda de {jerseys} de México',
            'descripcion' => 'Camisetas de tus equipos favoritos. Compra en línea y recíbelas en casa.',
            'boton' => 'Explorar jerseys',
            'liga' => 'Liga MX',
            'imagen' => '01-liga-mx.png',
            'alt' => 'Jugadores de la Liga MX con las camisetas de sus clubes',
            'variables' => [
                '--fondo' => '#0c1220',
                '--glow1' => 'rgba(245,217,10,.30)',
                '--glow2' => 'rgba(31,86,196,.30)',
                '--foto-ancho' => '68%',
                '--fade-1' => '14%',
                '--fade-2' => '52%',
                '--pos' => '60% 18%',
            ],
        ],
        [
            'slug' => 'europa',
            'clase' => 's-europa',
            'rotulo' => 'Europa',
            'etiqueta' => 'Europa · Colección 2026/27',
            'titular' => 'Los grandes de {Europa}',
            // El espacio entre "Ligue" y "1" es un NBSP para evitar el salto.
            'descripcion' => "Camisetas de la Bundesliga, Serie A, Premier League, Ligue\u{00A0}1 y La Liga.",
            'boton' => 'Explorar jerseys',
            'liga' => null,
            'grupo' => 'europa',
            'imagen' => '02-europa.webp',
            'alt' => 'Jerseys de clubes europeos sobre un fondo azul',
            'variables' => [
                '--fondo' => '#021234',
                '--glow1' => 'rgba(44, 120, 255, .24)',
                '--glow2' => 'rgba(0, 180, 255, .16)',
                '--foto-ancho' => '66%',
                '--fade-1' => '8%',
                '--fade-2' => '42%',
                '--opaco' => '100%',
                '--pos' => '50% 50%',
            ],
        ],
        [
            'slug' => 'esports',
            'clase' => 's-esports',
            'rotulo' => 'Esports',
            'etiqueta' => 'Esports · Jerseys 2026',
            'titular' => 'El juego también se {viste}',
            'descripcion' => 'Representa a tu equipo con la camiseta oficial. Compite con estilo, destácate en cada partida.',
            'boton' => 'Explorar jerseys',
            'liga' => 'Esports',
            'imagen' => '03-esports.png',
            'alt' => 'Jugadores de esports con el jersey de Leviatán 2026',
            'variables' => [
                '--fondo' => '#06143a',
                '--glow1' => 'rgba(30,140,255,.30)',
                '--glow2' => 'rgba(120,200,255,.22)',
                '--foto-ancho' => '60%',
                '--fade-1' => '15%',
                '--fade-2' => '52%',
                '--opaco' => '100%',
                '--ang' => '72deg',
                '--pos' => '100% 30%',
            ],
        ],
        [
            'slug' => 'personaliza',
            'clase' => 's-personaliza',
            'rotulo' => 'Personaliza tu jersey',
            'etiqueta' => 'Personaliza · Colección 2026/27',
            'titular' => '¡Diseña y {personalízalos} como tú quieras!',
            'descripcion' => 'Elige tu jersey favorito, agrega tu nombre, dorsal y estilo de letra, y recíbelo en casa.',
            'boton' => 'Personalizar ahora',
            'liga' => null,
            'imagen' => '04-personaliza.png',
            'alt' => 'Jerseys personalizados por delante y por la espalda con nombre y dorsal',
            'variante' => '',
            'variables' => [
                '--fondo' => '#111726',
                '--glow1' => 'rgba(200, 255, 61, .10)',
                '--glow2' => 'rgba(30, 120, 255, .16)',
                '--foto-ancho' => '100%',
                '--fade-1' => '18%',
                '--fade-2' => '62%',
                '--opaco' => '92%',
                '--pos' => '100% 50%',
            ],
        ],
    ];

    $diapositivas = [];
    $omitidas = [];

    foreach ($definiciones as $definicion) {
        $archivo = $directorio . $definicion['imagen'];
        if (!is_file($archivo)) {
            $omitidas[] = $definicion['imagen'];
            continue;
        }

        $medidas = @getimagesize($archivo);
        $enlace = url('catalogo');
        if ($definicion['liga'] !== null) {
            try {
                $filaLiga = Database::uno(
                    'SELECT id FROM ligas WHERE nombre = ? LIMIT 1',
                    [$definicion['liga']]
                );
                if ($filaLiga !== null && isset($filaLiga['id'])) {
                    $enlace = url('catalogo?liga=' . (int) $filaLiga['id']);
                }
            } catch (Throwable $error) {
                // Sin base de datos disponible se mantiene el catálogo general.
                $enlace = url('catalogo');
            }
        } elseif (($definicion['grupo'] ?? '') === 'europa') {
            // El banner de Europa muestra solo las ligas europeas (sin Liga MX,
            // Esports ni Brasil A).
            $enlace = url('catalogo?grupo=europa');
        }

        $estilo = [];
        foreach ($definicion['variables'] as $propiedad => $valor) {
            $estilo[] = $propiedad . ':' . $valor;
        }

        $diapositivas[] = [
            'slug' => $definicion['slug'],
            'clase' => $definicion['clase'],
            'rotulo' => $definicion['rotulo'],
            'etiqueta' => $definicion['etiqueta'],
            'titular' => $definicion['titular'],
            'descripcion' => $definicion['descripcion'],
            'boton' => $definicion['boton'],
            'liga' => $definicion['liga'],
            'imagen' => url('assets/img/banners/' . $definicion['imagen']),
            'alt' => $definicion['alt'],
            'ancho' => (int) ($medidas[0] ?? 0),
            'alto' => (int) ($medidas[1] ?? 0),
            'enlace' => $enlace,
            'estilo' => implode(';', $estilo),
            'variante' => $definicion['variante'] ?? '',
        ];
    }

    return ['diapositivas' => $diapositivas, 'omitidas' => $omitidas];
}
