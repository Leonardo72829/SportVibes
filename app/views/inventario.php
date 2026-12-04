<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md pb-gutter-xl border-b border-outline-variant">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Gestión de catálogo</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Inventario</h1>
  </div>

  <a href="<?= url('inventario/crear') ?>" class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
    <span data-design-text-token="label-lg">Registrar artículo</span>
  </a>
</section>

<!-- Search + Filter Toolbar -->
<section class="flex flex-col gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mt-gutter-xl mb-gutter-xl">
  <div class="relative flex-1 max-w-md">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="inv-search" type="search" placeholder="Buscar por código, nombre o liga..." aria-label="Buscar por código, nombre o liga" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>

  <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filtrar inventario">
    <button type="button" data-filter="todos" aria-pressed="true" class="inv-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Todos (<?= count($productos) ?>)</span>
    </button>

    <button type="button" data-filter="Liga MX" aria-pressed="false" class="inv-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Liga MX</span>
    </button>

    <button type="button" data-filter="Europa" aria-pressed="false" class="inv-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Europa</span>
    </button>

    <button type="button" data-filter="bajo" aria-pressed="false" class="inv-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Stock bajo</span>
    </button>
  </div>
</section>

<!-- Inventory List -->
<section aria-label="Listado de artículos" class="flex flex-col gap-gutter-md mt-gutter-xl">

  <!-- Desktop Column Header -->
  <div class="hidden lg:grid lg:grid-cols-11 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
    <span class="col-span-3" data-design-text-token="label-sm">Artículo</span>
    <span class="col-span-2" data-design-text-token="label-sm">Liga</span>
    <span class="col-span-2" data-design-text-token="label-sm">Precio / Costo</span>
    <span class="col-span-1 text-right" data-design-text-token="label-sm">Stock</span>
    <span class="col-span-1 text-center" data-design-text-token="label-sm">Estado</span>
    <span class="col-span-2 text-right" data-design-text-token="label-sm">Acciones</span>
  </div>

  <div id="inv-list" class="flex flex-col gap-gutter-md">
    <?php if (empty($productos)): ?>
      <div id="inv-empty" class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">inventory_2</span>
        <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Sin artículos en inventario</p>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Comienza registrando un nuevo artículo.</p>
      </div>
    <?php else: ?>
      <?php foreach ($productos as $producto): 
        $stock = (int) $producto['stock'];
        $activo = (int) $producto['activo'] === 1;
        $liga = $producto['liga'] ?? '—';
        $region = !empty($producto['liga']) && strpos($producto['liga'], 'Liga MX') !== false ? 'Liga MX' : 'Europa';
      ?>
        <article class="inv-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 lg:grid-cols-11 gap-gutter-sm lg:gap-gutter-md items-start lg:items-center transition-colors duration-state-change" 
                 data-code="<?= e($producto['codigo_barras']) ?>" 
                 data-name="<?= e($producto['nombre']) ?>" 
                 data-league="<?= e($producto['liga'] ?? '—') ?>" 
                 data-region="<?= $region ?>"
                 data-stock="<?= $stock ?>" 
                 data-active="<?= $activo ? 'true' : 'false' ?>"
                 data-id="<?= (int) $producto['id'] ?>">

          <div class="lg:col-span-3 flex items-center gap-gutter-sm w-full min-w-0">
            <div class="flex flex-col min-w-0 flex-1">
              <span class="font-body text-body-md text-on-surface truncate font-semibold" data-design-text-token="body-md"><?= e($producto['nombre']) ?></span>
              <span class="font-body text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm"><?= e($producto['codigo_barras']) ?></span>
            </div>
          </div>

          <span class="lg:col-span-2 font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm"><?= e($liga) ?></span>

          <div class="lg:col-span-2 flex flex-col gap-0">
            <span class="font-body text-body-sm text-on-surface tabular-nums font-semibold" data-design-text-token="body-sm"><?= dinero((float) $producto['precio']) ?></span>
            <span class="font-body text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">Costo <?= dinero((float) $producto['costo']) ?></span>
          </div>

          <div class="lg:col-span-1 lg:text-right">
            <span class="stock-val font-body text-body-sm font-semibold <?= $stock <= 18 ? 'text-warning' : 'text-on-surface' ?> tabular-nums" data-design-text-token="body-sm"><?= $stock ?></span>
          </div>

          <div class="lg:col-span-1 flex lg:justify-center">
            <span class="status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full text-label-sm font-semibold <?= $activo ? 'border-success/40 bg-success/10 text-success' : 'border-outline-variant bg-surface-container-high text-on-surface-variant' ?>" data-design-text-token="label-sm">
              <?= $activo ? 'Activo' : 'Inactivo' ?>
            </span>
          </div>

          <div class="lg:col-span-2 flex items-center lg:justify-end gap-1 w-full flex-wrap">
            <a href="<?= url('inventario/stock/' . (int) $producto['id']) ?>" class="text-xs px-2 py-1 rounded border border-outline-variant bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors">Stock</a>

            <a href="<?= url('inventario/editar/' . (int) $producto['id']) ?>" class="text-xs px-2 py-1 rounded border border-outline-variant bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors">Editar</a>

            <form method="post" action="<?= url('inventario/' . (int) $producto['id'] . '/estado') ?>" class="inline" style="margin:0; padding:0;">
              <?= csrf_field() ?>
              <button type="submit" class="text-xs px-2 py-1 rounded border border-outline-variant bg-surface-container-low text-on-surface-variant hover:text-error hover:border-error/60 transition-colors">
                <?= $activo ? 'Desactivar' : 'Activar' ?>
              </button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Empty Search State -->
  <div id="inv-empty" class="hidden bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex-col items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">inventory_2</span>
    <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Sin coincidencias en inventario</p>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Prueba con otro código, nombre o liga.</p>
  </div>

</section>

<script>
  (function () {
    const searchInput = document.getElementById('inv-search');
    const chips = Array.from(document.querySelectorAll('.inv-chip'));
    const invList = document.getElementById('inv-list');
    const emptyState = document.getElementById('inv-empty');
    let activeFilter = 'todos';

    function applyFilters() {
      const q = (searchInput.value || '').trim().toLowerCase();
      const rows = Array.from(invList.querySelectorAll('.inv-row'));
      let visible = 0;

      rows.forEach((row) => {
        const stock = Number(row.dataset.stock);
        const matchesFilter =
          activeFilter === 'todos' ||
          (activeFilter === 'bajo' ? stock <= 18 : row.dataset.region === activeFilter);

        const matchesQuery = !q ||
          row.dataset.code.toLowerCase().includes(q) ||
          row.dataset.name.toLowerCase().includes(q) ||
          row.dataset.league.toLowerCase().includes(q);

        const show = matchesFilter && matchesQuery;
        row.classList.toggle('hidden', !show);

        if (show) visible += 1;
      });

      emptyState.classList.toggle('hidden', visible > 0);
      emptyState.classList.toggle('flex', visible === 0);
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter;
        chips.forEach((c) => {
          const active = c === chip;
          c.setAttribute('aria-pressed', String(active));
          c.classList.toggle('bg-primary', active);
          c.classList.toggle('text-on-primary', active);
          c.classList.toggle('bg-surface-container', !active);
          c.classList.toggle('border', !active);
          c.classList.toggle('border-outline-variant', !active);
          c.classList.toggle('text-on-surface-variant', !active);
        });
        applyFilters();
      });
    });

    searchInput.addEventListener('input', applyFilters);
  })();
</script>
