<?php
/** Catálogo del tema v2: chips de liga, búsqueda, orden por precio y tarjetas. */
$liga_activa = $liga_activa ?? null;
$grupo_activo = $grupo_activo ?? '';
$busqueda = $busqueda ?? '';
$orden_activo = $orden_activo ?? '';
$imagenesLigas = [
    'Liga MX' => 'camiseta-america-local.webp',
    'Premier League' => 'camiseta-liverpool-local.webp',
    'Bundesliga' => 'camiseta-bayern-munich-local.webp',
    'Ligue 1' => 'camiseta-psg-local.webp',
    'Serie A' => 'camiseta-inter-local.webp',
    'Brasil A' => 'camiseta-flamengo-local.webp',
    'La Liga' => 'camiseta-barcelona-local.webp',
    'Esports' => 'camiseta-faze-clan-esports.webp',
];

/** Conserva grupo, liga y búsqueda al cambiar el orden o al filtrar. */
$urlCatalogo = static function (array $cambios = []) use ($liga_activa, $grupo_activo, $busqueda, $orden_activo): string {
    $parametros = [];
    if ($grupo_activo !== '') {
        $parametros['grupo'] = $grupo_activo;
    }
    if ($liga_activa !== null) {
        $parametros['liga'] = (int) $liga_activa;
    }
    if ($busqueda !== '') {
        $parametros['q'] = $busqueda;
    }
    if ($orden_activo !== '') {
        $parametros['orden'] = $orden_activo;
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
    <h1>Catálogo</h1>
    <p class="texto-suave" style="font-size:1.25rem;">Encuentra el jersey de tu liga favorita y personalízalo con tu nombre y dorsal.</p>
  </div>
</div>

<div class="catalogo-barra">
  <div class="catalogo-barra__buscar">
    <form method="get" action="<?= url('catalogo') ?>" class="catalogo-busqueda" data-catalogo-busqueda>
      <?php if ($grupo_activo !== ''): ?>
        <input type="hidden" name="grupo" value="<?= e($grupo_activo) ?>">
      <?php endif; ?>
      <?php if ($liga_activa !== null): ?>
        <input type="hidden" name="liga" value="<?= (int) $liga_activa ?>">
      <?php endif; ?>
      <?php if ($orden_activo !== ''): ?>
        <input type="hidden" name="orden" value="<?= e($orden_activo) ?>">
      <?php endif; ?>
      <div class="catalogo-busqueda__campo">
        <svg class="catalogo-busqueda__icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"></circle>
          <path d="m20 20-3.5-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
        </svg>
        <input id="q" type="search" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar por equipo, liga o prenda..." aria-label="Buscar" autocomplete="off" data-busqueda-input>
        <button type="button" class="catalogo-busqueda__limpiar" data-limpiar-busqueda aria-label="Limpiar búsqueda" <?= $busqueda === '' ? 'hidden' : '' ?>>×</button>
      </div>
    </form>
  </div>

  <div class="orden-precio" aria-label="Ordenar por precio">
    <span class="etiqueta">Ordenar</span>
    <a class="chip <?= $orden_activo === '' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => null])) ?>">Predeterminado</a>
    <a class="chip <?= $orden_activo === 'precio_asc' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => 'precio_asc'])) ?>">Menor precio</a>
    <a class="chip <?= $orden_activo === 'precio_desc' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['orden' => 'precio_desc'])) ?>">Mayor precio</a>
  </div>

  <div class="chips" aria-label="Filtrar por liga">
    <a class="chip <?= $liga_activa === null && $grupo_activo === '' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['liga' => null, 'grupo' => null])) ?>">Todas</a>
    <a class="chip <?= $grupo_activo === 'europa' ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['liga' => null, 'grupo' => 'europa'])) ?>">Europa</a>
    <?php foreach ($ligas as $liga): ?>
      <a class="chip <?= $liga_activa === (int) $liga['id'] ? 'chip--activo' : '' ?>" href="<?= e($urlCatalogo(['liga' => (int) $liga['id'], 'grupo' => null])) ?>">
        <?= e($liga['nombre']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($productos === []): ?>
  <div class="aviso aviso--info">No hay productos con esos filtros. Prueba con otra liga o búsqueda.</div>
<?php else: ?>
  <div class="cuadricula">
    <?php foreach ($productos as $producto): ?>
      <?php
      $archivoLiga = $imagenesLigas[$producto['liga']] ?? 'camiseta-america-local.webp';
      $colorEquipo = colorEquipoV2($producto['nombre']);
      $slugProducto = slug_v2(preg_replace('/^camiseta-/i', '', pathinfo((string)($producto['imagen'] ?? ''), PATHINFO_FILENAME)) ?: '');
      $destello = colorDestelloV2($slugProducto, $colorEquipo);
      $colorDestello = sprintf('#%02x%02x%02x', $destello[0], $destello[1], $destello[2]);
      ?>
      <article class="tarjeta" style="--color-equipo: <?= e($colorDestello) ?>">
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
