<?php
/** Catálogo del tema v2 en Tailwind Stitch. */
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
$urlCatalogo = static function (array $cambios = []) use ($liga_activa, $busqueda, $orden_activo): string {
    $parametros = [];
    if ($liga_activa !== null) $parametros['liga'] = (int) $liga_activa;
    if ($busqueda !== '') $parametros['q'] = $busqueda;
    if ($orden_activo !== '') $parametros['orden'] = $orden_activo;
    $parametros = array_merge($parametros, $cambios);
    $parametros = array_filter($parametros, static fn($valor) => $valor !== '' && $valor !== null);
    return url('catalogo' . ($parametros === [] ? '' : '?' . http_build_query($parametros)));
};
$textoStock = static function (int $stock): string {
    if ($stock <= 0) return 'Agotado';
    return $stock <= 5 ? 'Últimas ' . $stock . ' piezas' : $stock . ' disponibles';
};
?>
<main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
  <section class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Tienda oficial</p>
      <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface">Catálogo</h1>
      <p class="font-body text-body-md text-on-surface-variant max-w-prose">Encuentra el jersey de tu liga favorita y personalízalo con tu nombre y dorsal.</p>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant"><?= count($productos) ?> prendas</p>
  </section>

  <section aria-label="Filtros y búsqueda" class="flex flex-col gap-gutter-md bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
      <form method="get" action="<?= url('catalogo') ?>" class="relative flex items-center flex-1 max-w-md bg-surface-container border border-outline-variant rounded-md focus-within:border-primary transition-colors duration-state-change" role="search">
        <?php if ($liga_activa !== null): ?><input type="hidden" name="liga" value="<?= (int) $liga_activa ?>"><?php endif; ?>
        <?php if ($orden_activo !== ''): ?><input type="hidden" name="orden" value="<?= e($orden_activo) ?>"><?php endif; ?>
        <span class="material-symbols-outlined text-on-surface-variant pl-gutter-md pr-gutter-sm text-title-md" aria-hidden="true">search</span>
        <input id="q" type="search" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar equipo, liga o prenda..." aria-label="Buscar por equipo, liga o prenda" class="w-full bg-transparent border-0 py-gutter-sm pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0">
        <button type="submit" aria-label="Buscar" class="sr-only">Buscar</button>
      </form>

      <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Ordenar por precio">
        <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider pr-gutter-xs">Ordenar</span>
        <a href="<?= e($urlCatalogo(['orden' => null])) ?>" class="inline-flex items-center gap-gutter-xs <?= $orden_activo === '' ? 'bg-surface-container-high text-on-surface border border-outline' : 'bg-surface-container text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-outline' ?> px-gutter-md py-gutter-xs rounded-full font-body text-label-sm transition-colors duration-state-change">Destacados</a>
        <a href="<?= e($urlCatalogo(['orden' => 'precio_asc'])) ?>" class="inline-flex items-center gap-gutter-xs <?= $orden_activo === 'precio_asc' ? 'bg-surface-container-high text-on-surface border border-outline' : 'bg-surface-container text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-outline' ?> px-gutter-md py-gutter-xs rounded-full font-body text-label-sm transition-colors duration-state-change">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_upward</span>
          <span>Menor precio</span>
        </a>
        <a href="<?= e($urlCatalogo(['orden' => 'precio_desc'])) ?>" class="inline-flex items-center gap-gutter-xs <?= $orden_activo === 'precio_desc' ? 'bg-surface-container-high text-on-surface border border-outline' : 'bg-surface-container text-on-surface-variant border border-outline-variant hover:text-on-surface hover:border-outline' ?> px-gutter-md py-gutter-xs rounded-full font-body text-label-sm transition-colors duration-state-change">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_downward</span>
          <span>Mayor precio</span>
        </a>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs border-t border-outline-variant" role="group" aria-label="Filtrar por liga">
      <a href="<?= e($urlCatalogo(['liga' => null])) ?>" class="inline-flex items-center gap-gutter-xs <?= $liga_activa === null ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface border border-outline-variant hover:bg-surface-container-high hover:border-outline' ?> px-gutter-md py-gutter-xs rounded-full font-body text-label-sm transition-colors duration-state-change">Todas</a>
      <?php foreach ($ligas as $liga): ?>
        <a href="<?= e($urlCatalogo(['liga' => (int) $liga['id']])) ?>" class="inline-flex items-center gap-gutter-xs <?= $liga_activa === (int) $liga['id'] ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface border border-outline-variant hover:bg-surface-container-high hover:border-outline' ?> px-gutter-md py-gutter-xs rounded-full font-body text-label-sm transition-colors duration-state-change"><?= e($liga['nombre']) ?></a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($productos === []): ?>
    <div class="bg-surface-container border border-outline-variant rounded-lg p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">search_off</span>
      <p class="font-title text-title-md text-on-surface">No encontramos playeras con esos filtros</p>
      <p class="font-body text-body-md text-on-surface-variant">Prueba con otra liga o limpia el texto de búsqueda.</p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
      <?php foreach ($productos as $producto): ?>
        <?php $colorEquipo = colorEquipoV2($producto['nombre']); ?>
        <article class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden flex flex-col">
          <a href="<?= url('producto/' . (int) $producto['id']) ?>" class="block">
            <div class="aspect-[4/5] bg-surface-container-low flex items-center justify-center p-gutter-sm relative">
              <?= imagen_producto($producto) ?>
            </div>
          </a>
          <div class="p-gutter-md flex flex-col gap-gutter-xs flex-1">
            <p class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant"><?= e($producto['liga']) ?></p>
            <h3 class="font-headline text-title-md uppercase text-on-surface"><?= e($producto['nombre']) ?></h3>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2"><?= e(mb_substr((string) $producto['descripcion'], 0, 90)) ?></p>
            <p class="font-mono text-label-lg text-primary mt-auto"><?= dinero((float) $producto['precio']) ?></p>
            <p class="font-body text-body-sm text-on-surface-variant"><?= e($textoStock((int) $producto['stock'])) ?></p>
            <a href="<?= url('producto/' . (int) $producto['id']) ?>" class="mt-gutter-sm inline-flex items-center justify-center gap-gutter-xs bg-surface-container-low border border-outline-variant px-gutter-md py-gutter-xs rounded-md font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">Ver detalle</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>