<?php
/** Inicio del tema v2: mismo contenido, nuevo escenario visual. */
$imagenesLigas = [
    'Liga MX' => 'camiseta-america-local.webp',
    'Premier League' => 'camiseta-liverpool-local.webp',
    'Bundesliga' => 'camiseta-bayern-munich-local.webp',
    'Ligue 1' => 'camiseta-psg-local.webp',
    'Serie A' => 'camiseta-inter-local.webp',
    'Brasil A' => 'camiseta-flamengo-local.webp',
    'Esports' => 'camiseta-faze-clan-esports.webp',
];
$collage = [
    'camiseta-liverpool-local.webp',
    'camiseta-america-local.webp',
    'camiseta-flamengo-local.webp',
    'camiseta-faze-clan-esports.webp',
];
?>
<section class="hero">
  <div class="hero__contenido">
    <p class="etiqueta">Fútbol · Esports</p>
    <h1>Tu equipo, <span>tu estilo</span>, tu jersey.</h1>
    <p class="hero__texto">Elige tu liga favorita, personaliza nombre y dorsal y recibe tu prenda en casa. Sin filas, sin complicaciones.</p>
    <div class="hero__acciones">
      <a class="boton" href="<?= url('catalogo') ?>">Ver catálogo</a>
      <a class="boton boton--secundario" href="<?= url('registro') ?>">Crear mi cuenta</a>
    </div>
    <div class="confianza" aria-label="Ventajas de SportVibes">
      <span>Envío fijo en México</span>
      <span>Pago simulado seguro</span>
      <span>Seguimiento con guía</span>
    </div>
  </div>
  <div class="hero__collage" aria-hidden="true">
    <?php foreach ($collage as $archivo): ?>
      <img src="<?= e(url('assets/img/v2/' . $archivo)) ?>" alt="" loading="lazy">
    <?php endforeach; ?>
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
      <?php $archivoLiga = $imagenesLigas[$liga['nombre']] ?? 'camiseta-america-local.webp'; ?>
      <a class="tarjeta-liga" href="<?= url('catalogo?liga=' . (int) $liga['id']) ?>">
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
      <article class="tarjeta">
        <a class="tarjeta-enlace" href="<?= url('producto/' . (int) $producto['id']) ?>">
          <div class="tarjeta__imagen"><?= imagen_producto($producto) ?></div>
          <div class="tarjeta__cuerpo">
            <p class="tarjeta__liga"><?= e($producto['liga']) ?></p>
            <h3><?= e($producto['nombre']) ?></h3>
            <p class="precio"><?= dinero((float) $producto['precio']) ?></p>
            <span class="boton boton--pequeno">Ver detalle</span>
          </div>
        </a>
      </article>
    <?php endforeach; ?>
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
