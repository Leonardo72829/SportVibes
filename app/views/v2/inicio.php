<?php
/** Inicio del tema v2: carrusel de campañas, compra por liga y colección. */
require_once __DIR__ . '/../../v2/banners.php';

$coloresLigas = [
    'Liga MX' => colorEquipoV2('América'),
    'Premier League' => colorEquipoV2('Liverpool'),
    'Bundesliga' => colorEquipoV2('Bayern'),
    'Ligue 1' => colorEquipoV2('PSG'),
    'Serie A' => colorEquipoV2('Inter'),
    'Brasil A' => colorEquipoV2('Flamengo'),
    'La Liga' => colorEquipoV2('La Liga'),
    'Esports' => colorEquipoV2('Esports'),
];
$colorColeccion = $coleccion === null ? '#5aa0ff' : colorEquipoV2($coleccion['nombre']);

$datosBanners = banners_v2();
$diapositivas = $datosBanners['diapositivas'];
$omitidasBanners = $datosBanners['omitidas'];
$totalDiapositivas = count($diapositivas);
?>
<h1 class="solo-lector">SportVibes — jerseys de fútbol y Esports</h1>

<?php if ($omitidasBanners !== []): ?>
  <!-- Imágenes de banner omitidas por no estar disponibles: <?= e(implode(', ', $omitidasBanners)) ?> -->
<?php endif; ?>

<section class="hero-banner" data-carrusel aria-roledescription="carrusel" aria-label="Campañas SportVibes">
  <?php foreach ($diapositivas as $indice => $banner): ?>
    <?php
    $esCompleta = $banner['variante'] === 'completa';
    $claseOculta = $esCompleta ? ' solo-lector' : '';
    ?>
    <section class="slide <?= e($banner['clase']) ?> <?= $indice === 0 ? 'activa' : '' ?>"
             data-diapositiva
             role="group"
             aria-roledescription="diapositiva"
             aria-label="<?= e(($indice + 1) . ' de ' . $totalDiapositivas . ': ' . $banner['rotulo']) ?>"
             <?= $indice === 0 ? '' : 'aria-hidden="true" inert' ?>
             style="<?= e($banner['estilo']) ?>">
      <div class="slide__texto">
        <p class="slide__eyebrow<?= $claseOculta ?>"><?= e($banner['etiqueta']) ?></p>
        <h2<?= $esCompleta ? ' class="solo-lector"' : '' ?>><?= titular_banner_v2($banner['titular']) ?></h2>
        <p class="slide__desc<?= $claseOculta ?>"><?= e($banner['descripcion']) ?></p>
        <a class="slide__boton" href="<?= e($banner['enlace']) ?>">
          <?= e($banner['boton']) ?>
          <?php if ($banner['slug'] === 'personaliza'): ?>
            <span class="material-symbols-outlined" aria-hidden="true">edit</span>
          <?php endif; ?>
        </a>
      </div>
      <div class="slide__foto">
        <img src="<?= e($banner['imagen']) ?>"
             alt="<?= e($banner['alt']) ?>"
             width="<?= (int) $banner['ancho'] ?>"
             height="<?= (int) $banner['alto'] ?>"
             <?= $indice === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
      </div>
    </section>
  <?php endforeach; ?>

  <?php if ($totalDiapositivas > 1): ?>
    <div class="hero-banner__controles">
      <button class="slide__flecha slide__flecha--anterior" type="button" data-flecha="anterior" aria-label="Diapositiva anterior">←</button>
      <button class="slide__flecha slide__flecha--siguiente" type="button" data-flecha="siguiente" aria-label="Diapositiva siguiente">→</button>
      <div class="slide__puntos" role="group" aria-label="Elegir diapositiva">
        <?php for ($i = 0; $i < $totalDiapositivas; $i++): ?>
          <button type="button" data-punto
                  aria-label="Ir a la diapositiva <?= $i + 1 ?>"
                  <?= $i === 0 ? 'aria-current="true"' : '' ?>></button>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</section>


<section class="seccion">
  <div class="seccion__cabecera">
    <div>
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
    <div class="coleccion__visual">
      <img src="<?= e(url('assets/img/coleccion-grupal-2026.webp')) ?>" alt="Equipaciones de la colección 2026/27" loading="lazy">
    </div>
    <div class="coleccion__texto">
      <!-- Número dorsal gigante de fondo -->
      <span class="coleccion__dorsal-bg" aria-hidden="true">10</span>

      <!-- Badge esquina -->
      <span class="coleccion__badge">Personalizable</span>

      <p class="coleccion__eyebrow">— Nueva temporada</p>

      <h2 class="coleccion__titulo">
        <span class="coleccion__titulo--blanco">Colección</span>
        <span class="coleccion__titulo--acento">2026/27</span>
      </h2>

      <p class="coleccion__desc">Los diseños de la temporada, listos para llevar tu nombre y tu dorsal.</p>

      <ul class="coleccion__lista">
        <li>
          <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
          Nombre y dorsal personalizados
        </li>
        <li>
          <span class="material-symbols-outlined" aria-hidden="true">straighten</span>
          Tallas CH a XXG
        </li>
        <li>
          <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
          Envío a todo México
        </li>
      </ul>

      <a class="boton coleccion__cta" href="<?= url('catalogo') ?>">
        Ver la colección
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
      </a>
    </div>
  </section>
<?php endif; ?>

