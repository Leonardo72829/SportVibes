<!-- Page Header + Month Selector + Graphics Button -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Finanzas y ventas</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Reporte mensual</h1>
  </div>

  <form id="report-filter" method="get" action="<?= url('admin') ?>" class="flex flex-wrap items-center gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-xl px-gutter-md py-gutter-sm">
    <label for="report-month" class="font-body text-label-sm text-on-surface-variant">Mes</label>
    
    <select id="report-month" name="mes" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
      <?php foreach ($meses as $mesOpcion): ?>
        <option value="<?= e($mesOpcion) ?>" <?= $mesOpcion === $mes ? 'selected' : '' ?>>
          <?php 
            $date = DateTime::createFromFormat('Y-m', $mesOpcion);
            echo $date ? $date->format('F \d\e Y') : e($mesOpcion);
          ?>
        </option>
      <?php endforeach; ?>
    </select>

    <button type="submit" class="bg-primary text-on-primary px-gutter-md py-gutter-xs rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Consultar</button>

    <a href="<?= url('admin/reportes?mes=' . e($mes)) ?>" class="inline-flex items-center gap-gutter-xs bg-primary text-on-primary px-gutter-md py-gutter-xs rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">show_chart</span>
      <span>Ver detalle</span>
    </a>
  </form>
</section>

<!-- KPI Cards -->
<section aria-label="Resumen mensual" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md mb-gutter-xl">
  <article class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pedidos</span>
    <span class="font-body text-headline-md text-primary tabular-nums" data-design-text-token="headline-md"><?= (int) $ventas['pedidos'] ?></span>
  </article>

  <article class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Ingresos</span>
    <span class="font-body text-headline-md text-primary tabular-nums" data-design-text-token="headline-md"><?= dinero((float) $ventas['ingresos']) ?></span>
  </article>

  <article class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Envíos cobrados</span>
    <span class="font-body text-headline-md text-primary tabular-nums" data-design-text-token="headline-md"><?= dinero((float) $ventas['envios']) ?></span>
  </article>

  <article class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Utilidad estimada</span>
    <span class="font-body text-headline-md text-primary tabular-nums" data-design-text-token="headline-md"><?= dinero((float) $utilidad['utilidad']) ?></span>
  </article>
</section>

<!-- Ventas por Liga -->
<section class="flex flex-col gap-gutter-lg">
  <div class="flex items-center justify-between">
    <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Ventas por liga</h2>
  </div>

  <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
    <span class="col-span-6" data-design-text-token="label-sm">Liga</span>
    <span class="col-span-3 text-right" data-design-text-token="label-sm">Unidades</span>
    <span class="col-span-3 text-right" data-design-text-token="label-sm">Ingresos</span>
  </div>

  <div id="league-sales" class="flex flex-col gap-gutter-sm">
    <?php if ($porLiga === []): ?>
      <div class="bg-surface-container border border-outline-variant rounded-xl px-gutter-lg py-gutter-md">
        <p class="font-body text-body-sm text-on-surface-variant">No hay ventas registradas en <?= e($mes) ?>.</p>
      </div>
    <?php else: ?>
      <?php foreach ($porLiga as $fila): ?>
        <article class="bg-surface-container border border-outline-variant rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center">
          <span class="md:col-span-6 font-body text-body-md text-on-surface" data-design-text-token="body-md"><?= e($fila['liga'] ?? 'Sin liga') ?></span>
          <span class="md:col-span-3 md:text-right font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= (int) $fila['unidades'] ?></span>
          <span class="md:col-span-3 md:text-right font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= dinero((float) $fila['ingresos']) ?></span>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <p class="font-body text-label-sm text-on-surface-variant pt-gutter-xs" data-design-text-token="label-sm">La utilidad se calcula con el precio de venta menos el costo de cada prenda, sin incluir gastos operativos.</p>
</section>
