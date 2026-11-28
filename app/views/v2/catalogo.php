<?php
/** Catálogo del tema v2: chips de liga, búsqueda, orden por precio y tarjetas. */
$imagenesLigas = [
    'Liga MX' => 'camiseta-america-local.webp',
    'Premier League' => 'camiseta-liverpool-local.webp',
    'Bundesliga' => 'camiseta-bayern-munich-local.webp',
    'Ligue 1' => 'camiseta-psg-local.webp',
    'Serie A' => 'camiseta-inter-local.webp',
    'Brasil A' => 'camiseta-flamengo-local.webp',
    'Esports' => 'camiseta-faze-clan-esports.webp',
];

/** Conserva liga y búsqueda al cambiar el orden o al filtrar. */
$urlCatalogo = static function (array $cambios = []) use ($liga_activa, $busqueda): string {
    $parametros = [];
    if ($liga_activa !== null) {
        $parametros['liga'] = (int) $liga_activa;
    }
    if ($busqueda !== '') {
        $parametros['q'] = $busqueda;
    }
    $parametros = array_merge($parametros, $cambios);
    $parametros = array_filter($parametros, static fn($valor) => $valor !== '' && $valor !== null);
    return url('catalogo' . ($parametros === [] ? '' : '?' . http_build_query($parametros)));
};

$textoStock = static function (int $stock): string {
    if ($stock <= 0) {
        return 'Agotado';
    }
    return $stock <= 5 ? 'Últimas ' . $stock . ' piezas' : $stock . ' disponibles';
};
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
  <a class="chip <?= $liga_activa === null ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['liga' => null])) ?>">Todas</a>
  <?php foreach ($ligas as $liga): ?>
    <a class="chip <?= $liga_activa === (int) $liga['id'] ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['liga' => (int) $liga['id']])) ?>">
      <?= e($liga['nombre']) ?>
    </a>
  <?php endforeach; ?>
</div>

<form method="get" action="<?= url('catalogo') ?>" class="catalogo-barra">
  <?php if ($orden_activo !== ''): ?>
    <input type="hidden" name="orden" value="<?= e($orden_activo) ?>">
  <?php endif; ?>
  <div class="catalogo-barra__buscar">
    <label for="q">Buscar</label>
    <input id="q" type="search" name="q" value="<?= e($busqueda) ?>" placeholder="Ej. América, Esports">
  </div>
  <button class="boton boton--pequeno boton--secundario" type="submit">Filtrar</button>
  <a class="enlace" href="<?= url('catalogo') ?>">Limpiar</a>
</form>

<div class="orden-precio" aria-label="Ordenar por precio">
  <span class="etiqueta">Ordenar</span>
  <a class="chip <?= $orden_activo === '' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => null])) ?>">Predeterminado</a>
  <a class="chip <?= $orden_activo === 'precio_asc' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => 'precio_asc'])) ?>">Precio: menor a mayor</a>
  <a class="chip <?= $orden_activo === 'precio_desc' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => 'precio_desc'])) ?>">Precio: mayor a menor</a>
</div>

<?php if ($productos === []): ?>
  <div class="aviso aviso--info">No hay productos con esos filtros. Prueba con otra liga o búsqueda.</div>
<?php else: ?>
  <div class="cuadricula">
    <?php foreach ($productos as $producto): ?>
      <?php
      $archivoLiga = $imagenesLigas[$producto['liga']] ?? 'camiseta-america-local.webp';
      $colorEquipo = colorEquipoV2($producto['nombre']);
      ?>
      <article class="tarjeta" style="--color-equipo: <?= e($colorEquipo) ?>">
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
            <p class="stock"><?= e($textoStock((int) $producto['stock'])) ?></p>
            <span class="boton boton--pequeno boton--secundario">Ver detalle</span>
          </div>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
