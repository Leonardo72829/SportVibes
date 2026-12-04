<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md pb-gutter-xl border-b border-outline-variant">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Historial</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Mis pedidos</h1>
  </div>
  <a href="<?= url('consultas') ?>" class="inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
    <span class="material-symbols-outlined text-body-md text-primary" aria-hidden="true">support_agent</span>
    <span data-design-text-token="body-sm">¿Necesitas ayuda? Envía una consulta</span>
    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
  </a>
</section>

<!-- Filter Chips & Search Bar -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mt-gutter-xl mb-gutter-xl">
  <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filtrar pedidos por estado">
    <button type="button" data-filter="todos" aria-pressed="true" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Todos (<?= count($pedidos) ?>)</span>
    </button>
    <button type="button" data-filter="pagado" aria-pressed="false" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Pagado (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'pagado')) ?>)</span>
    </button>
    <button type="button" data-filter="preparacion" aria-pressed="false" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">En preparación (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'en_preparacion')) ?>)</span>
    </button>
    <button type="button" data-filter="entregado" aria-pressed="false" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Entregado (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'entregado')) ?>)</span>
    </button>
    <button type="button" data-filter="enviado" aria-pressed="false" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Enviado (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'enviado')) ?>)</span>
    </button>
    <button type="button" data-filter="cancelado" aria-pressed="false" class="filter-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Cancelado (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'cancelado')) ?>)</span>
    </button>
  </div>
  <div class="relative w-full md:w-72">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="order-search" type="search" placeholder="Buscar por folio o guía..." aria-label="Buscar por folio o guía" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>
</section>

<!-- Orders List -->
<section aria-label="Listado de pedidos" class="flex flex-col gap-gutter-sm mt-gutter-xl">
  <!-- Desktop Column Header -->
  <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
    <span class="col-span-3" data-design-text-token="label-sm">Pedido</span>
    <span class="col-span-2" data-design-text-token="label-sm">Fecha</span>
    <span class="col-span-2" data-design-text-token="label-sm">Estado</span>
    <span class="col-span-2" data-design-text-token="label-sm">Guía</span>
    <span class="col-span-2 text-right" data-design-text-token="label-sm">Total</span>
    <span class="col-span-1 text-right" data-design-text-token="label-sm">Acción</span>
  </div>

  <div id="orders-list" class="flex flex-col gap-gutter-sm">
    <?php if ($pedidos === []): ?>
      <div id="orders-empty" class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">receipt_long</span>
        <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Aún no tienes pedidos</p>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm"><a href="<?= url('catalogo') ?>" class="text-primary hover:underline">Explora el catálogo</a> para realizar tu primer compra.</p>
      </div>
    <?php else: ?>
      <?php 
        $estadoMap = [
          'pagado' => ['status' => 'pagado', 'display' => 'Pagado', 'color' => 'primary'],
          'pendiente' => ['status' => 'pagado', 'display' => 'Pagado', 'color' => 'primary'],
          'en_preparacion' => ['status' => 'preparacion', 'display' => 'En preparación', 'color' => 'warning'],
          'enviado' => ['status' => 'enviado', 'display' => 'Enviado', 'color' => 'warning'],
          'entregado' => ['status' => 'entregado', 'display' => 'Entregado', 'color' => 'success'],
          'cancelado' => ['status' => 'cancelado', 'display' => 'Cancelado', 'color' => 'error'],
        ];
      ?>
      <?php foreach ($pedidos as $pedido): 
        $estado = $estadoMap[$pedido['estado']] ?? ['status' => 'pagado', 'display' => ucfirst(str_replace('_', ' ', $pedido['estado'])), 'color' => 'primary'];
        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $pedido['fecha_pedido'], new DateTimeZone('UTC'));
        if ($dt) {
          $dt->setTimezone(new DateTimeZone('America/Mexico_City'));
          $fechaFormato = $dt->format('d/m/Y') . ' · ' . $dt->format('H:i');
        } else {
          $fechaFormato = $pedido['fecha_pedido'];
        }
      ?>
        <article class="order-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm md:gap-gutter-md items-start md:items-center transition-colors duration-state-change" 
                 data-status="<?= $estado['status'] ?>" 
                 data-folio="<?= e($pedido['numero_pedido']) ?>" 
                 data-guia="<?= $pedido['numero_guia'] ?? '' ?>" 
                 data-date="<?= $fechaFormato ?>" 
                 data-total="<?= dinero((float) $pedido['total']) ?>"
                 data-estado="<?= $estado['display'] ?>"
                 data-color="<?= $estado['color'] ?>">

          <div class="md:col-span-3 flex items-center justify-between w-full">
            <span class="font-body text-body-md font-semibold text-on-surface tabular-nums" data-design-text-token="body-md"><?= e($pedido['numero_pedido']) ?></span>
            <span class="md:hidden inline-flex items-center gap-1 px-gutter-sm py-0.5 rounded-full status-badge" data-status="<?= $estado['color'] ?>" data-design-text-token="label-sm"><?= $estado['display'] ?></span>
          </div>

          <span class="md:col-span-2 font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm"><?= $fechaFormato ?></span>

          <div class="hidden md:flex md:col-span-2">
            <span class="inline-flex items-center gap-1.5 px-gutter-sm py-0.5 rounded-full status-badge" data-status="<?= $estado['color'] ?>" data-design-text-token="label-sm"><?= $estado['display'] ?></span>
          </div>

          <span class="md:col-span-2 font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
            <?php if ($pedido['numero_guia']): ?>
              <span class="inline-flex items-center gap-1 text-on-surface status-icon" data-status="<?= $estado['color'] ?>">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true"><?= $estado['status'] === 'entregado' ? 'check_circle' : 'local_shipping' ?></span>
                <span><?= e($pedido['numero_guia']) ?></span>
              </span>
            <?php else: ?>
              Guía pendiente
            <?php endif; ?>
          </span>

          <span class="md:col-span-2 md:text-right font-body text-body-md font-semibold text-on-surface tabular-nums" data-design-text-token="body-md"><?= dinero((float) $pedido['total']) ?></span>

          <div class="md:col-span-1 flex md:justify-end w-full">
            <button type="button" class="view-order inline-flex items-center gap-1 font-body text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
              <span>Ver detalle</span>
              <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Empty Search / Filter State -->
  <div id="orders-empty" class="hidden bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex-col items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">receipt_long</span>
    <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">No encontramos pedidos con ese filtro</p>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Prueba con otro estado o limpia tu búsqueda.</p>
  </div>
</section>

<!-- Order Detail Modal -->
<dialog id="order-dialog" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-lg w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span id="dlg-estado" class="font-body text-label-sm text-primary uppercase" data-design-text-token="label-sm">Pagado</span>
        <h2 id="dlg-folio" class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md">SV-20261203-419E2F</h2>
      </div>
      <button id="close-order-dialog" type="button" aria-label="Cerrar detalle" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="flex flex-col gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md">
      <div class="flex items-center justify-between font-body text-body-sm">
        <span class="text-on-surface-variant" data-design-text-token="body-sm">Fecha</span>
        <span id="dlg-date" class="text-on-surface tabular-nums" data-design-text-token="body-sm">03/12/2026 08:11</span>
      </div>
      <div class="flex items-center justify-between font-body text-body-sm">
        <span class="text-on-surface-variant" data-design-text-token="body-sm">Número de guía</span>
        <span id="dlg-guia" class="text-on-surface tabular-nums" data-design-text-token="body-sm">Pendiente por asignar</span>
      </div>
      <div class="flex items-center justify-between font-body text-body-md pt-gutter-xs border-t border-outline-variant">
        <span class="text-on-surface" data-design-text-token="body-md">Total pagado</span>
        <span id="dlg-total" class="text-primary font-semibold tabular-nums" data-design-text-token="body-md">$1,098.00 MXN</span>
      </div>
    </div>

    <div class="flex justify-end gap-gutter-sm">
      <a href="<?= url('consultas') ?>" class="inline-flex items-center justify-center gap-gutter-xs border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
        <span data-design-text-token="body-sm">Reportar problema</span>
      </a>
    </div>
  </div>
</dialog>

<script>
  (function () {
    const chips = Array.from(document.querySelectorAll('.filter-chip'));
    const rows = Array.from(document.querySelectorAll('.order-row'));
    const searchInput = document.getElementById('order-search');
    const emptyState = document.getElementById('orders-empty');
    const dialog = document.getElementById('order-dialog');
    let activeFilter = 'todos';

    function applyFilters() {
      const q = (searchInput.value || '').trim().toLowerCase();
      let visibleCount = 0;
      rows.forEach((row) => {
        const matchesStatus = activeFilter === 'todos' || row.dataset.status === activeFilter;
        const matchesQuery = !q ||
          row.dataset.folio.toLowerCase().includes(q) ||
          (row.dataset.guia || '').toLowerCase().includes(q);
        const show = matchesStatus && matchesQuery;
        row.classList.toggle('hidden', !show);
        if (show) visibleCount += 1;
      });
      emptyState.classList.toggle('hidden', visibleCount > 0);
      emptyState.classList.toggle('flex', visibleCount === 0);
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

    document.querySelectorAll('.view-order').forEach((btn) => {
      btn.addEventListener('click', () => {
        const row = btn.closest('.order-row');
        document.getElementById('dlg-folio').textContent = row.dataset.folio;
        document.getElementById('dlg-estado').textContent = row.dataset.estado;
        document.getElementById('dlg-date').textContent = row.dataset.date;
        document.getElementById('dlg-guia').textContent = row.dataset.guia || 'Pendiente por asignar';
        document.getElementById('dlg-total').textContent = row.dataset.total;
        dialog.showModal();
      });
    });

    document.getElementById('close-order-dialog').addEventListener('click', () => dialog.close());
  })();
</script>
