<?php
/** Catálogo del tema v2: filtros GET y tarjetas idénticas en datos a las originales. */
$imagenesLigas = [
    'Liga MX' => 'camiseta-america-local.webp',
    'Premier League' => 'camiseta-liverpool-local.webp',
    'Bundesliga' => 'camiseta-bayern-munich-local.webp',
    'Ligue 1' => 'camiseta-psg-local.webp',
    'Serie A' => 'camiseta-inter-local.webp',
    'Brasil A' => 'camiseta-flamengo-local.webp',
    'Esports' => 'camiseta-faze-clan-esports.webp',
];
?>
<div class="seccion__cabecera">
  <div>
    <p class="etiqueta">Tienda</p>
    <h1>Catálogo</h1>
    <p class="texto-suave">Encuentra la prenda de tu liga favorita y hazla tuya.</p>
  </div>
  <p class="texto-suave"><?= count($productos) ?> prendas</p>
</div>

<div class="chips" aria-label="Filtrar por liga">
  <a class="chip <?= $liga_activa === null ? 'chip--activo' : '' ?>" href="<?= url('catalogo') ?>">Todas</a>
  <?php foreach ($ligas as $liga): ?>
    <a class="chip <?= $liga_activa === (int) $liga['id'] ? 'chip--activo' : '' ?>" href="<?= url('catalogo?liga=' . (int) $liga['id']) ?>">
      <?= e($liga['nombre']) ?>
    </a>
  <?php endforeach; ?>
</div>

<form method="get" action="<?= url('catalogo') ?>" class="catalogo-barra">
  <div>
    <label for="liga">Liga</label>
    <select id="liga" name="liga">
      <option value="">Todas las ligas</option>
      <?php foreach ($ligas as $liga): ?>
        <option value="<?= (int) $liga['id'] ?>" <?= $liga_activa === (int) $liga['id'] ? 'selected' : '' ?>>
          <?= e($liga['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="q">Buscar</label>
    <input id="q" type="search" name="q" value="<?= e($busqueda) ?>" placeholder="Ej. América, Esports">
  </div>
  <button class="boton boton--pequeno" type="submit">Filtrar</button>
  <a class="enlace" href="<?= url('catalogo') ?>">Limpiar</a>
</form>

<?php if ($productos === []): ?>
  <div class="aviso aviso--info">No hay productos con esos filtros. Prueba con otra liga o búsqueda.</div>
<?php else: ?>
  <div class="cuadricula">
    <?php foreach ($productos as $producto): ?>
      <?php $archivoLiga = $imagenesLigas[$producto['liga']] ?? 'camiseta-america-local.webp'; ?>
      <article class="tarjeta">
        <a class="tarjeta-enlace" href="<?= url('producto/' . (int) $producto['id']) ?>">
          <div class="tarjeta__imagen">
            <img class="tarjeta__marca" src="<?= e(url('assets/img/v2/' . $archivoLiga)) ?>" alt="" aria-hidden="true" loading="lazy">
            <?= imagen_producto($producto) ?>
          </div>
          <div class="tarjeta__cuerpo">
            <p class="tarjeta__liga"><?= e($producto['liga']) ?></p>
            <h3><?= e($producto['nombre']) ?></h3>
            <p class="tarjeta__descripcion"><?= e(mb_substr((string) $producto['descripcion'], 0, 90)) ?></p>
            <p class="precio"><?= dinero((float) $producto['precio']) ?></p>
            <p class="stock"><?= (int) $producto['stock'] > 0 ? (int) $producto['stock'] . ' disponibles' : 'Agotado' ?></p>
            <span class="boton boton--pequeno">Ver detalle</span>
          </div>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
