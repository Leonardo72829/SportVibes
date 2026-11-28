<?php
/** Inicio del tema v2: hero protagonista, demostración, marquee y colección. */
$imagenesLigas = [
    'Liga MX' => 'camiseta-america-local.webp',
    'Premier League' => 'camiseta-liverpool-local.webp',
    'Bundesliga' => 'camiseta-bayern-munich-local.webp',
    'Ligue 1' => 'camiseta-psg-local.webp',
    'Serie A' => 'camiseta-inter-local.webp',
    'Brasil A' => 'camiseta-flamengo-local.webp',
    'Esports' => 'camiseta-faze-clan-esports.webp',
];
$coloresLigas = [
    'Liga MX' => colorEquipoV2('América'),
    'Premier League' => colorEquipoV2('Liverpool'),
    'Bundesliga' => colorEquipoV2('Bayern'),
    'Ligue 1' => colorEquipoV2('PSG'),
    'Serie A' => colorEquipoV2('Inter'),
    'Brasil A' => colorEquipoV2('Flamengo'),
    'Esports' => colorEquipoV2('Esports'),
];
$heroJerseys = [
    ['archivo' => 'camiseta-liverpool-local.webp', 'color' => colorEquipoV2('Liverpool'), 'nombre' => 'Liverpool'],
    ['archivo' => 'camiseta-america-local.webp', 'color' => colorEquipoV2('América'), 'nombre' => 'América'],
    ['archivo' => 'camiseta-flamengo-local.webp', 'color' => colorEquipoV2('Flamengo'), 'nombre' => 'Flamengo'],
    ['archivo' => 'camiseta-faze-clan-esports.webp', 'color' => colorEquipoV2('Esports'), 'nombre' => 'Faze Clan'],
];
$heroSecundarias = [
    'camiseta-psg-local.webp',
    'camiseta-bayern-munich-local.webp',
    'camiseta-inter-local.webp',
];
$colorColeccion = colorEquipoV2('Flamengo');
?>
<section class="hero">
  <div class="hero__contenido">
    <p class="etiqueta">Fútbol · Esports · 2026/27</p>
    <h1>Tu equipo, <span>tu estilo</span>, tu jersey.</h1>
    <p class="hero__texto">Elige tu liga favorita, personaliza nombre y dorsal y recibe tu prenda en casa. Sin filas, sin complicaciones.</p>
    <div class="hero__acciones">
      <a class="boton" href="<?= url('catalogo') ?>">Ver catálogo</a>
      <a class="boton boton--secundario" href="<?= url('registro') ?>">Crear mi cuenta</a>
    </div>

    <div class="hero__demo">
      <label for="hero_nombre">Escribe tu nombre</label>
      <input id="hero_nombre" type="text" maxlength="12" placeholder="Ej. LEO" data-hero-nombre>
      <label for="hero_dorsal">Dorsal</label>
      <input id="hero_dorsal" type="number" min="0" max="99" inputmode="numeric" placeholder="10" data-hero-dorsal>
      <a class="boton" href="<?= url('catalogo') ?>">Personalizar el mío</a>
    </div>

    <div class="confianza" aria-label="Ventajas de SportVibes">
      <span>Envío fijo en México</span>
      <span>Pago en línea (modo demo)</span>
      <span>Seguimiento con guía</span>
    </div>
  </div>

  <div class="hero__escenario" style="--color-equipo: <?= e($heroJerseys[0]['color']) ?>" data-hero-escenario>
    <span class="hero__foco" aria-hidden="true"></span>
    <span class="hero__fondo-texto" aria-hidden="true">VIBES</span>

    <?php foreach ($heroSecundarias as $indice => $archivo): ?>
      <img class="hero__secundaria hero__secundaria--<?= $indice + 1 ?>" src="<?= e(url('assets/img/v2/' . $archivo)) ?>" alt="" aria-hidden="true" loading="lazy">
    <?php endforeach; ?>

    <div class="hero__principal" aria-label="Playera destacada de la temporada">
      <?php foreach ($heroJerseys as $indice => $jersey): ?>
        <img class="hero__principal-img <?= $indice === 0 ? 'activo' : '' ?>"
             src="<?= e(url('assets/img/v2/' . $jersey['archivo'])) ?>"
             alt="Jersey <?= e($jersey['nombre']) ?>"
             data-color="<?= e($jersey['color']) ?>"
             data-hero-jersey
             loading="<?= $indice === 0 ? 'eager' : 'lazy' ?>">
      <?php endforeach; ?>
      <svg class="hero__espalda" viewBox="0 0 300 400" aria-hidden="true">
        <path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 L210 80 L230 104 L268 78 L225 30 L195 18 Q180 40 150 40 Q120 40 105 18 Z" fill="currentColor" opacity=".94"/>
        <path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 L210 80 L230 104 L268 78 L225 30 L195 18" fill="none" stroke="#ffffff" stroke-opacity=".24" stroke-width="3"/>
        <rect x="62" y="298" width="176" height="24" rx="12" fill="#0d1408" opacity=".28"/>
      </svg>
      <span class="hero__nombre" data-hero-vista-nombre>TU NOMBRE</span>
      <span class="hero__dorsal" data-hero-vista-dorsal>00</span>
    </div>
  </div>
</section>

<section class="marca-ligas" aria-label="Ligas disponibles">
  <div class="marca-ligas__pista">
    <?php for ($copia = 0; $copia < 2; $copia++): ?>
      <div class="marca-ligas__grupo" <?= $copia === 1 ? 'aria-hidden="true"' : '' ?>>
        <?php foreach ($ligas as $liga): ?>
          <span class="marca-ligas__item" style="--color-equipo: <?= e($coloresLigas[$liga['nombre']] ?? '#5aa0ff') ?>"><?= e($liga['nombre']) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endfor; ?>
  </div>
</section>

<section class="seccion">
  <div class="seccion__cabecera">
    <div>
      <p class="etiqueta">Explora</p>
      <h2>Compra por liga</h2>
    </div>
    <a class="enlace" href="<?= url('catalogo') ?>">Ver todo →</a>
  </div>
  <div class="cuadricula cuadricula--ligas">
    <?php foreach ($ligas as $liga): ?>
      <?php
      $archivoLiga = $imagenesLigas[$liga['nombre']] ?? 'camiseta-america-local.webp';
      $colorLiga = $coloresLigas[$liga['nombre']] ?? '#5aa0ff';
      ?>
      <a class="tarjeta-liga" href="<?= url('catalogo?liga=' . (int) $liga['id']) ?>" style="--color-equipo: <?= e($colorLiga) ?>">
        <span class="tarjeta-liga__icono" aria-hidden="true">
          <img src="<?= e(url('assets/img/v2/' . $archivoLiga)) ?>" alt="" loading="lazy">
        </span>
        <span><?= e($liga['nombre']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="seccion">
  <div class="seccion__cabecera">
    <div>
      <p class="etiqueta">Lo más buscado</p>
      <h2>Destacados</h2>
    </div>
    <a class="enlace" href="<?= url('catalogo') ?>">Ver catálogo completo →</a>
  </div>
  <div class="cuadricula">
    <?php foreach ($destacados as $producto): ?>
      <article class="tarjeta" style="--color-equipo: <?= e(colorEquipoV2($producto['nombre'])) ?>">
        <a class="tarjeta-enlace" href="<?= url('producto/' . (int) $producto['id']) ?>">
          <div class="tarjeta__imagen"><?= imagen_producto($producto) ?></div>
          <div class="tarjeta__cuerpo">
            <p class="tarjeta__liga"><?= e($producto['liga']) ?></p>
            <h3><?= e($producto['nombre']) ?></h3>
            <p class="precio"><?= dinero((float) $producto['precio']) ?></p>
            <span class="boton boton--pequeno boton--secundario">Ver detalle</span>
          </div>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="seccion coleccion" style="--color-equipo: <?= e($colorColeccion) ?>">
  <div class="coleccion__visual">
    <img src="<?= e(url('assets/img/v2/camiseta-flamengo-local.webp')) ?>" alt="Jersey Flamengo de la colección 2026/27" loading="lazy">
  </div>
  <div class="coleccion__texto">
    <p class="etiqueta">Nueva temporada</p>
    <h2>Colección 2026/27</h2>
    <p class="texto-suave">Los diseños de la temporada, listos para llevar tu nombre y tu dorsal.</p>
    <a class="boton" href="<?= url('catalogo') ?>">Ver la colección</a>
  </div>
</section>

<section class="seccion bloque-info">
  <div>
    <p class="etiqueta">Cómo funciona</p>
    <h2>De tu liga a tu puerta en 3 pasos</h2>
  </div>
  <ol class="pasos">
    <li><strong>1. Elige</strong><span>Selecciona tu liga, prenda y talla.</span></li>
    <li><strong>2. Personaliza</strong><span>Agrega nombre y dorsal (hasta 12 caracteres).</span></li>
    <li><strong>3. Recibe</strong><span>Paga en línea y sigue tu pedido con número de guía.</span></li>
  </ol>
</section>
