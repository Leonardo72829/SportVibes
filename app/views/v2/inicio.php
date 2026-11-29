<?php
/** Inicio del tema v2: banner de campañas, compra por liga y colección. */
$coloresLigas = [
    'Liga MX' => colorEquipoV2('América'),
    'Premier League' => colorEquipoV2('Liverpool'),
    'Bundesliga' => colorEquipoV2('Bayern'),
    'Ligue 1' => colorEquipoV2('PSG'),
    'Serie A' => colorEquipoV2('Inter'),
    'Brasil A' => colorEquipoV2('Flamengo'),
    'Esports' => colorEquipoV2('Esports'),
];
$colorColeccion = $coleccion === null ? '#5aa0ff' : colorEquipoV2($coleccion['nombre']);
?>
<section class="hero-banner" data-carrusel aria-roledescription="carrusel" aria-label="Campañas SportVibes">
  <?php foreach ($campanas as $indice => $campana): ?>
    <?php
    $productoCampana = $campana['producto'];
    $archivoFrente = basename((string) ($productoCampana['imagen'] ?? ''));
    $slugEspalda = preg_replace('/^camiseta-/i', '', pathinfo($archivoFrente, PATHINFO_FILENAME)) ?? '';
    $configEspalda = configuracionEspaldaV2(slug_v2($slugEspalda));
    $estiloEspalda = '--texto-espalda:' . $configEspalda['color_texto']
        . ';--nombre-y:' . $configEspalda['nombre_y']
        . ';--dorsal-y:' . $configEspalda['dorsal_y']
        . ';--tamano-nombre:' . $configEspalda['tamano_nombre']
        . ';--tamano-dorsal:' . $configEspalda['tamano_dorsal']
        . ';--curvatura:' . $configEspalda['curvatura'];
    ?>
    <article class="hero-banner__diapositiva <?= $indice === 0 ? 'activa' : '' ?>"
             data-diapositiva
             role="group"
             aria-roledescription="diapositiva"
             aria-label="<?= e(($indice + 1) . ' de ' . count($campanas) . ': ' . $campana['titulo']) ?>"
             <?= $indice === 0 ? '' : 'aria-hidden="true"' ?>
             style="--color-equipo: <?= e($campana['color']) ?>">
      <div class="hero-banner__texto">
        <p class="etiqueta">Colección 2026/27 · Fútbol y Esports</p>
        <?php if ($indice === 0): ?>
          <h1 class="hero-banner__titulo"><?= e($campana['titulo']) ?></h1>
        <?php else: ?>
          <h2 class="hero-banner__titulo"><?= e($campana['titulo']) ?></h2>
        <?php endif; ?>
        <p class="hero-banner__copia"><?= e($campana['texto']) ?></p>
        <div class="hero-banner__acciones">
          <a class="boton" href="<?= e(url('catalogo?liga=' . (int) $campana['liga_id'])) ?>">Clic y compra</a>
        </div>
        <div class="confianza" aria-label="Ventajas de SportVibes">
          <span>Envío fijo en México</span>
          <span>Pago en línea (modo demo)</span>
          <span>Seguimiento con guía</span>
        </div>
      </div>

      <div class="hero-banner__visual">
        <span class="hero-banner__fondo-texto" aria-hidden="true">VIBES</span>
        <?php if ($campana['modo'] === 'espalda'): ?>
          <div class="espalda-v2" style="<?= e($estiloEspalda) ?>">
            <?= imagen_espalda_v2($archivoFrente, $campana['color']) ?>
            <span class="espalda-v2__nombre">TU NOMBRE</span>
            <span class="espalda-v2__dorsal">10</span>
          </div>
        <?php else: ?>
          <?= imagen_producto($productoCampana) ?>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>

  <div class="hero-banner__controles">
    <button class="hero-banner__flecha" type="button" data-flecha="anterior" aria-label="Diapositiva anterior">←</button>
    <div class="hero-banner__puntos" role="group" aria-label="Elegir campaña">
      <?php foreach ($campanas as $indice => $campana): ?>
        <button class="hero-banner__punto" type="button" data-punto
                aria-label="Mostrar campaña <?= $indice + 1 ?>: <?= e($campana['titulo']) ?>"
                <?= $indice === 0 ? 'aria-current="true"' : '' ?>></button>
      <?php endforeach; ?>
    </div>
    <button class="hero-banner__flecha" type="button" data-flecha="siguiente" aria-label="Diapositiva siguiente">→</button>
  </div>
</section>

<section class="seccion">
  <div class="seccion__cabecera">
    <div>
      <p class="etiqueta">Explora</p>
      <h2>Compra por liga</h2>
    </div>
    <a class="enlace-secundario" href="<?= url('catalogo') ?>">Ver todo →</a>
  </div>
  <div class="cuadricula cuadricula--ligas">
    <?php foreach ($ligas as $liga): ?>
      <a class="tarjeta-liga" href="<?= url('catalogo?liga=' . (int) $liga['id']) ?>"
         style="--color-equipo: <?= e($coloresLigas[$liga['nombre']] ?? '#5aa0ff') ?>">
        <span class="tarjeta-liga__icono"><?= logo_liga_v2((string) $liga['nombre']) ?></span>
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
    <a class="enlace-secundario" href="<?= url('catalogo') ?>">Ver catálogo completo →</a>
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

<?php if ($coleccion !== null): ?>
  <section class="seccion coleccion" style="--color-equipo: <?= e($colorColeccion) ?>">
    <div class="coleccion__visual"><?= imagen_producto($coleccion) ?></div>
    <div class="coleccion__texto">
      <p class="etiqueta">Nueva temporada</p>
      <h2>Colección 2026/27</h2>
      <p class="texto-suave">Los diseños de la temporada, listos para llevar tu nombre y tu dorsal.</p>
      <a class="boton" href="<?= url('catalogo') ?>">Ver la colección</a>
    </div>
  </section>
<?php endif; ?>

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
