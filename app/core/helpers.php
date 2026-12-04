<?php
declare(strict_types=1);

/** Funciones auxiliares globales de SportVibes. */

function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function url(string $ruta = ''): string
{
    return APP_URL . '/' . ltrim($ruta, '/');
}

/**
 * URL de un recurso estático con sello de versión (fecha de modificación).
 *
 * Nginx sirve CSS, JS e imágenes con `expires 7d` e `immutable`, así que sin
 * este parámetro el navegador seguiría mostrando la versión anterior después
 * de un despliegue. El sello cambia solo cuando el archivo cambia.
 */
function asset_url(string $ruta): string
{
    static $versiones = [];
    $ruta = ltrim($ruta, '/');
    $base = url($ruta);

    if (!isset($versiones[$ruta])) {
        $archivo = dirname(__DIR__, 2) . '/public/' . $ruta;
        $versiones[$ruta] = is_file($archivo) ? (string) filemtime($archivo) : '';
    }

    return $versiones[$ruta] === '' ? $base : $base . '?v=' . $versiones[$ruta];
}

function redirect(string $ruta): never
{
    // Conserva códigos explícitos (403, 419, etc.) en lugar de sobrescribirlos con 302.
    $codigo = http_response_code();
    $codigo = ($codigo >= 300 && $codigo < 600) ? $codigo : 302;
    header('Location: ' . url($ruta), true, $codigo);
    exit;
}

function old(string $clave, string $porDefecto = ''): string
{
    return e($_SESSION['old'][$clave] ?? $porDefecto);
}

function guardarOld(array $datos): void
{
    $_SESSION['old'] = $datos;
}

function limpiarOld(): void
{
    unset($_SESSION['old']);
}

function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function tomarFlashes(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function validarCsrf(): void
{
    $enviado = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf_token(), $enviado)) {
        http_response_code(419);
        flash('error', 'La sesión expiró. Vuelve a intentarlo.');
        redirect($_SERVER['HTTP_REFERER'] ?? '');
    }
}

function requerirPost(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        exit('Método no permitido');
    }
}

function dinero(float $cantidad): string
{
    return '$' . number_format($cantidad, 2, '.', ',') . ' MXN';
}

function fecha(string $fecha): string
{
    $marca = strtotime($fecha);
    return $marca === false ? $fecha : date('d/m/Y H:i', $marca);
}

function estadoBadge(string $estado): string
{
    $etiquetas = [
        'pendiente' => 'Pendiente',
        'pagado' => 'Pagado',
        'en_preparacion' => 'En preparación',
        'enviado' => 'Enviado',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado',
    ];
    $texto = $etiquetas[$estado] ?? ucfirst($estado);
    return '<span class="badge badge--' . e($estado) . '">' . e($texto) . '</span>';
}

/**
 * Imagen del producto. Si hay foto real en `public/assets/img/`, la muestra con
 * una etiqueta LOCAL/VISITANTE; en Esports (variante 'unica') muestra la
 * insignia ESPORTS en la misma esquina. Si no hay foto, genera un SVG con el mismo diseño.
 * En todos los casos se mantiene el mismo encuadre.
 */
function imagen_producto(array $producto): string
{
    $id = (int) ($producto['id'] ?? 0);
    $nombre = (string) ($producto['nombre'] ?? 'SportVibes');
    $texto = mb_strtolower($nombre . ' ' . (string) ($producto['descripcion'] ?? ''));

    // Si el producto trae la variante guardada, esa manda; si no, se deduce del nombre.
    $guardada = mb_strtolower((string) ($producto['variante'] ?? ''));
    $unica = str_contains($guardada, 'unica');
    $visitante = !$unica && ($guardada !== ''
        ? str_contains($guardada, 'visitante')
        : str_contains($texto, 'visitante') && !str_contains($texto, 'local'));
    $etiqueta = $unica ? 'ESPORTS' : ($visitante ? 'VISITANTE' : 'LOCAL');

    $equipo = preg_replace('/^(camiseta|jersey)\s+/iu', '', $nombre) ?? $nombre;
    $equipo = preg_replace('/\s+(edici[oó]n\s+)?(local|visitante)\s*$/iu', '', $equipo) ?? $equipo;
    $equipo = mb_substr(trim($equipo), 0, 16);

    // Foto real del club: se guarda en productos.imagen y se sirve desde public/.
    $archivo = basename((string) ($producto['imagen'] ?? ''));
    $prefijoV2 = '';
    if ($archivo !== '' && $archivo !== '.') {
        $ruta = dirname(__DIR__, 2) . '/public/assets/img/' . $archivo;
        if (TEMA_V2) {
            // El tema v2 usa la versión normalizada; si falta, cae a la original.
            $carpetaV2 = dirname(__DIR__, 2) . '/public/assets/img/v2/';
            $sinExtension = pathinfo($archivo, PATHINFO_FILENAME);
            foreach ([$archivo, $sinExtension . '.webp'] as $candidato) {
                if (is_file($carpetaV2 . $candidato)) {
                    $archivo = $candidato;
                    $prefijoV2 = 'v2/';
                    $ruta = $carpetaV2 . $candidato;
                    break;
                }
            }
        }
        if (is_file($ruta)) {
            $alt = $unica
                ? e('Jersey ' . $equipo . ', Esports')
                : e('Camiseta ' . $equipo . ', versión ' . strtolower($etiqueta));
            $clase = $unica ? 'esports' : ($visitante ? 'visitante' : 'local');
            $html = '<span class="imagen-producto imagen-producto--foto">'
                . '<img src="' . e(url('assets/img/' . $prefijoV2 . rawurlencode($archivo))) . '" alt="' . $alt . '" loading="lazy">'
                . '<span class="etiqueta-variante etiqueta-variante--' . $clase . '">' . e($etiqueta) . '</span>';
            return $html . '</span>';
        }
    }

    $paletas = [
        'américa' => ['#f5d20a', '#143b8c', '#ffffff'],
        'america' => ['#f5d20a', '#143b8c', '#ffffff'],
        'cruz azul' => ['#1646b8', '#0b1a3a', '#ffffff'],
        'liverpool' => ['#c8102e', '#0b1a3a', '#ffffff'],
        'bayern' => ['#d30b2f', '#0b1a3a', '#ffffff'],
        'psg' => ['#102a63', '#d10b3c', '#ffffff'],
        'inter' => ['#0068a8', '#0b1a3a', '#ffffff'],
        'flamengo' => ['#d90b1c', '#111318', '#ffffff'],
        'dortmund' => ['#f5d400', '#0b1a3a', '#0b1a3a'],
        'stuttgart' => ['#e30613', '#0b1a3a', '#ffffff'],
        'bahia' => ['#1e6db5', '#ffffff', '#0b1a3a'],
        'barcelona' => ['#a50044', '#004d98', '#ffffff'],
        'betis' => ['#00954c', '#ffffff', '#0b1a3a'],
        'real madrid' => ['#00529f', '#ffffff', '#f5d20a'],
        'la liga' => ['#ff4b44', '#0b1020', '#ffffff'],
        'esports' => ['#00c8ff', '#0b1020', '#b6ff3c'],
    ];
    $colores = ['#b6ff3c', '#182238', '#0b1020'];
    foreach ($paletas as $clave => $paleta) {
        if (str_contains($texto, $clave)) {
            $colores = $paleta;
            break;
        }
    }

    // En visitante la camiseta es clara y la franja toma el color del equipo.
    $base = $visitante ? '#f2f5fb' : $colores[0];
    $franja = $visitante ? $colores[0] : $colores[1];
    // Elegir texto claro u oscuro según el fondo para que siempre se lea.
    $contraste = static function (string $hex): string {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 150 ? '#0b1020' : '#ffffff';
    };
    $colorTexto = $contraste($base);
    $colorFranjaTexto = $contraste($franja);
    $colorEtiqueta = $unica ? '#00c8ff' : ($visitante ? '#5aa0ff' : '#b6ff3c');
    $colorEtiquetaTexto = ($unica || $visitante) ? '#081226' : '#0d1408';
    $inicial = mb_substr($equipo, 0, 1);
    $tamanoEquipo = mb_strlen($equipo) > 12 ? 18 : 25;
    $clipId = 'jersey-' . $id;
    $forma = 'M150 70 L120 82 L86 130 L120 152 L136 132 L136 300 Q200 316 264 300 '
        . 'L264 132 L280 152 L314 130 L280 82 L250 70 Q236 92 200 92 Q164 92 150 70 Z';

    $equipoSeguro = e($equipo);
    $etiquetaSegura = e($etiqueta);
    $inicialSegura = e($inicial);
    $aria = $unica
        ? e('Jersey ' . $equipo . ', Esports')
        : e('Camiseta ' . $equipo . ', versión ' . strtolower($etiqueta));
    $bloqueEtiqueta = <<<SVG
  <rect x="126" y="292" width="148" height="28" rx="14" fill="{$colorEtiqueta}"/>
  <text x="200" y="311" text-anchor="middle" font-size="15" font-weight="800" letter-spacing="2" fill="{$colorEtiquetaTexto}">{$etiquetaSegura}</text>
SVG;

    return <<<SVG
<svg class="imagen-producto" viewBox="0 0 400 360" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{$aria}">
  <defs><clipPath id="{$clipId}"><path d="{$forma}"/></clipPath></defs>
  <rect width="400" height="360" rx="18" fill="#0e1628"/>
  <circle cx="200" cy="172" r="142" fill="{$franja}" opacity="0.10"/>
  <path d="{$forma}" fill="{$base}"/>
  <g clip-path="url(#{$clipId})">
    <rect x="120" y="156" width="160" height="38" fill="{$franja}" opacity="0.85"/>
    <rect x="120" y="274" width="160" height="9" fill="{$franja}" opacity="0.32"/>
  </g>
  <path d="{$forma}" fill="none" stroke="#ffffff" stroke-opacity="0.28" stroke-width="3"/>
  <circle cx="200" cy="127" r="17" fill="{$franja}" stroke="{$colorTexto}" stroke-width="2"/>
  <text x="200" y="134" text-anchor="middle" font-size="16" font-weight="800" fill="{$colorFranjaTexto}">{$inicialSegura}</text>
  <text x="200" y="226" text-anchor="middle" font-size="{$tamanoEquipo}" font-weight="900" fill="{$colorTexto}">{$equipoSeguro}</text>
{$bloqueEtiqueta}
</svg>
SVG;
}

/**
 * Color dominante del equipo para el tema v2. Se usa como foco de fondo y como
 * tinte de la espalda en las vistas previas. Solo se llama desde las plantillas
 * de app/views/v2/, por lo que no altera la salida con TEMA_V2=0.
 */
function colorEquipoV2(string $texto): string
{
    $texto = mb_strtolower($texto);
    $colores = [
        'américa' => '#dfc748', 'america' => '#dfc748',
        'cruz azul' => '#2282c4', 'santos laguna' => '#39ac84',
        'liverpool' => '#b43243', 'aston villa' => '#ac3953', 'manchester city' => '#deb04a',
        'bayern' => '#e61d38', 'dortmund' => '#d29c17', 'stuttgart' => '#dc4c53',
        'psg' => '#185bce', 'lens' => '#7a7a7a', 'lyon' => '#384dad',
        'inter' => '#2b49ba', 'milan' => '#b0b0b0', 'roma' => '#c32335',
        'flamengo' => '#ea463e', 'fluminense' => '#b1343f', 'bahia' => '#b0b0b0',
        'barcelona' => '#bb2a4b', 'betis' => '#2cb969', 'real madrid' => '#2faab7',
        'la liga' => '#ff4b44',
        'geng' => '#c9a85e', 'leviatán' => '#1787cf', 'leviatan' => '#1787cf',
        'faze clan' => '#be363e', 'esports' => '#1787cf',
    ];
    foreach ($colores as $clave => $color) {
        if (str_contains($texto, $clave)) {
            return $color;
        }
    }
    return '#5aa0ff';
}

/**
 * Normaliza un nombre a minúsculas, sin acentos y con guiones. Se usa para
 * resolver los archivos de ligas y de espaldas del tema v2.
 */
function slug_v2(string $texto): string
{
    $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $texto = mb_strtolower(trim($texto));
    $mapa = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
        'ñ' => 'n', 'ç' => 'c', 'å' => 'a', 'ä' => 'a', 'ö' => 'o', 'ß' => 'ss',
    ];
    $texto = strtr($texto, $mapa);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
    return trim($texto, '-');
}

/**
 * Logo de una liga para la portada v2. Busca public/assets/img/ligas/<slug>
 * (y su copia normalizada en v2/) en ese orden. Si no existe archivo, devuelve
 * el nombre de la liga como texto dentro de la cápsula.
 */
function logo_liga_v2(string $nombre): string
{
    $slug = slug_v2($nombre);
    $base = dirname(__DIR__, 2) . '/public/assets/img/';
    $extensiones = ['svg', 'png', 'webp', 'jpg', 'jpeg'];

    foreach ($extensiones as $extension) {
        foreach (['ligas/', 'v2/ligas/'] as $carpeta) {
            $ruta = $carpeta . $slug . '.' . $extension;
            if (is_file($base . $ruta)) {
                return '<img class="logo-liga" src="' . e(url('assets/img/' . $ruta))
                    . '" alt="' . e($nombre) . '" loading="lazy">';
            }
        }
    }

    return '<span class="tarjeta-liga__texto' . ($slug === 'esports' ? ' tarjeta-liga__texto--esports' : '')
        . '" role="img" aria-label="' . e($nombre) . '">' . e($nombre) . '</span>';
}

/**
 * Configuración visual de la espalda de cada prenda. Las prendas sin entrada
 * usan los valores por defecto. Solo se invoca desde plantillas v2.
 */
function configuracionEspaldaV2(string $slug): array
{
    $porDefecto = [
        'color_texto' => '#ffffff',
        'color_dorsal' => '',
        'nombre_y' => '31%',
        'dorsal_y' => '47%',
        'tamano_nombre' => '7cqi',
        'tamano_dorsal' => '17cqi',
        'curvatura' => '0deg',
    ];
    $archivo = dirname(__DIR__, 2) . '/app/v2/espaldas.php';
    $configuraciones = is_file($archivo) ? (require $archivo) : [];
    if (!is_array($configuraciones)) {
        $configuraciones = [];
    }

    return array_merge($porDefecto, $configuraciones[$slug] ?? []);
}

/**
 * Color dominante de la prenda en formato [r, g, b] para el destello del
 * escenario 3D. Usa el mapa calculado en app/v2/colores.php y, si la prenda no
 * está ahí, cae al color del equipo. Solo se invoca desde plantillas v2.
 */
function colorDestelloV2(string $slug, string $colorEquipo = '#c8ff3d'): array
{
    $archivo = dirname(__DIR__, 2) . '/app/v2/colores.php';
    $colores = is_file($archivo) ? (require $archivo) : [];
    if (!is_array($colores)) {
        $colores = [];
    }

    $hex = $colores[$slug] ?? $colorEquipo;
    if (!is_string($hex) || !preg_match('/^#([0-9a-f]{6})$/i', $hex, $partes)) {
        $hex = '#c8ff3d';
        $partes = [1 => 'c8ff3d'];
    }

    return [
        hexdec(substr($partes[1], 0, 2)),
        hexdec(substr($partes[1], 2, 2)),
        hexdec(substr($partes[1], 4, 2)),
    ];
}

/**
 * Factor de escala de la cara trasera para que la prenda mida el mismo alto que
 * el frente en el estudio 3D. Usa el mapa medido en app/v2/encuadre.php y cae a
 * 1 (sin escala) cuando la prenda no aparece.
 */
function escalaEspaldaV2(string $slug): float
{
    $archivo = dirname(__DIR__, 2) . '/app/v2/encuadre.php';
    $escalas = is_file($archivo) ? (require $archivo) : [];
    if (!is_array($escalas)) {
        $escalas = [];
    }

    $escala = (float) ($escalas[$slug] ?? 1.0);

    return $escala > 0.5 && $escala < 2.0 ? $escala : 1.0;
}

/**
 * Genera un número de guía único en formato TRACK-YYYYMMDD-XXXXXXXX
 * donde XXXXXXXX son 8 caracteres alfanuméricos aleatorios.
 */
function generarNumeroGuia(): string
{
    require_once __DIR__ . '/Database.php';
    
    $fecha = date('Ymd');
    
    do {
        // Generar 8 caracteres alfanuméricos aleatorios
        $caracteres = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $aleatorio = '';
        for ($i = 0; $i < 8; $i++) {
            $aleatorio .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }
        $numeroGuia = 'TRACK-' . $fecha . '-' . $aleatorio;
        
        // Verificar que sea único en la base de datos
        $existe = Database::uno(
            'SELECT id FROM pedidos WHERE numero_guia = ?',
            [$numeroGuia]
        );
    } while ($existe !== null);
    
    return $numeroGuia;
}

/**
 * Espalda real de una prenda del tema v2. Prefiere el archivo guardado en
 * productos.imagen_espalda; si no hay, deduce espalda-<slug> del frente. Busca
 * primero la copia normalizada en v2/espaldas/ y después el original. Si no hay
 * foto, entrega un SVG genérico teñido con el color del equipo.
 */
function imagen_espalda_v2(string $archivoFrente, string $colorEquipo, string $archivoEspalda = ''): string
{
    $base = dirname(__DIR__, 2) . '/public/assets/img/';
    $candidatos = [];

    $explicito = basename($archivoEspalda);
    if ($explicito !== '' && $explicito !== '.') {
        $sinExtension = pathinfo($explicito, PATHINFO_FILENAME);
        foreach ([$explicito, $sinExtension . '.webp'] as $nombre) {
            $candidatos[] = 'v2/espaldas/' . $nombre;
            $candidatos[] = 'espaldas/' . $nombre;
        }
    }

    $archivoFrente = basename($archivoFrente);
    $slug = preg_replace('/^camiseta-/i', '', pathinfo($archivoFrente, PATHINFO_FILENAME)) ?? '';
    $slug = slug_v2($slug);
    if ($slug !== '') {
        foreach (['webp', 'png', 'jpg', 'jpeg'] as $extension) {
            foreach (['v2/espaldas/', 'espaldas/'] as $carpeta) {
                $candidatos[] = $carpeta . 'espalda-' . $slug . '.' . $extension;
            }
        }
    }

    foreach (array_unique($candidatos) as $ruta) {
        if (is_file($base . $ruta)) {
            return '<img class="espalda-v2__img" src="' . e(url('assets/img/' . $ruta))
                . '" alt="Espalda de la prenda" loading="lazy">';
        }
    }

    $color = e($colorEquipo);
    return '<svg class="espalda-v2__img espalda-v2__img--svg" viewBox="0 0 300 400" '
        . 'style="color:' . $color . '" role="img" aria-label="Espalda genérica de la prenda">'
        . '<path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 '
        . 'L210 80 L230 104 L268 78 L225 30 L195 18 Q180 40 150 40 Q120 40 105 18 Z" '
        . 'fill="currentColor" opacity=".94"/>'
        . '<path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 '
        . 'L210 80 L230 104 L268 78 L225 30 L195 18" fill="none" stroke="#ffffff" '
        . 'stroke-opacity=".24" stroke-width="3"/></svg>';
}

/** Indicador accesible de los tres pasos del checkout v2. */
function pasos_checkout_v2(int $pasoActual): string
{
    $pasos = [
        1 => ['numero' => '1', 'texto' => 'Dirección'],
        2 => ['numero' => '2', 'texto' => 'Pago'],
        3 => ['numero' => '3', 'texto' => 'Confirmación']
    ];
    
    $html = '<nav aria-label="Progreso del checkout" class="checkout-v2__pasos">';
    $html .= '<div class="checkout-v2__pasos-contenedor">';
    
    foreach ($pasos as $numero => $paso) {
        $esActivo = $numero === $pasoActual;
        $claseEstado = $esActivo ? 'checkout-v2__paso--activo' : 'checkout-v2__paso--inactivo';
        $ariaCurrent = $esActivo ? ' aria-current="step"' : '';
        
        $html .= '<div class="checkout-v2__paso ' . $claseEstado . '"' . $ariaCurrent . '>';
        $html .= '<span class="checkout-v2__paso-numero">' . e($paso['numero']) . '</span>';
        $html .= '<span class="checkout-v2__paso-texto">' . e($paso['texto']) . '</span>';
        $html .= '</div>';
    }
    
    $html .= '</div>';
    $html .= '</nav>';
    
    return $html;
}

