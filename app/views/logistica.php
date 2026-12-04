<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Despacho y envíos</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Logística</h1>
    <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Pedidos pagados listos para preparar, empacar y enviar.</p>
  </div>
</section>

<!-- Compact Search + Filter Toolbar -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mt-gutter-xl mb-gutter-xl">
  <div class="relative flex-1 max-w-md">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="log-search" type="search" placeholder="Buscar pedido, cliente o guía..." aria-label="Buscar pedido, cliente o guía" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>

  <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filtrar pedidos">
    <button type="button" data-filter="pagado" aria-pressed="true" class="log-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Pagado (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'pagado')) ?>)</span>
    </button>

    <button type="button" data-filter="en_preparacion" aria-pressed="false" class="log-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">En preparación (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'en_preparacion')) ?>)</span>
    </button>

    <button type="button" data-filter="enviado" aria-pressed="false" class="log-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Enviados (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'enviado')) ?>)</span>
    </button>

    <button type="button" data-filter="entregado" aria-pressed="false" class="log-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Entregados (<?= count(array_filter($pedidos, fn($p) => $p['estado'] === 'entregado')) ?>)</span>
    </button>

    <button type="button" data-filter="todos" aria-pressed="false" class="log-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Todos (<?= count($pedidos) ?>)</span>
    </button>
  </div>
</section>

<!-- Orders List -->
<section aria-label="Listado de pedidos para despacho" class="flex flex-col gap-gutter-sm mt-gutter-xl">

  <!-- Desktop Column Header -->
  <div class="hidden lg:grid lg:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
    <span class="col-span-3" data-design-text-token="label-sm">Pedido</span>
    <span class="col-span-3" data-design-text-token="label-sm">Cliente y destino</span>
    <span class="col-span-1 text-center" data-design-text-token="label-sm">Prendas</span>
    <span class="col-span-2 text-center" data-design-text-token="label-sm">Estado</span>
    <span class="col-span-1" data-design-text-token="label-sm">Guía</span>
    <span class="col-span-2 text-right" data-design-text-token="label-sm">Acciones</span>
  </div>

  <div id="log-list" class="flex flex-col gap-gutter-sm">
    <?php if (empty($pedidos)): ?>
      <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">local_shipping</span>
        <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Sin pedidos para despachar</p>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Los pedidos pagados aparecerán aquí.</p>
      </div>
    <?php else: ?>
      <?php foreach ($pedidos as $pedido): 
        $estado = $pedido['estado'];
        $estadoDisplay = [
          'pagado' => 'Pagado',
          'en_preparacion' => 'En preparación',
          'enviado' => 'En camino',
          'entregado' => 'Entregado'
        ][$estado] ?? ucfirst(str_replace('_', ' ', $estado));
        $colorEstado = match($estado) {
          'entregado' => 'success',
          'enviado', 'en_preparacion' => 'warning',
          default => 'primary'
        };
      ?>
        <article class="log-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 lg:grid-cols-12 gap-gutter-sm lg:gap-gutter-md items-start lg:items-center transition-colors duration-state-change" 
                 data-folio="<?= e($pedido['numero_pedido']) ?>" 
                 data-total="<?= dinero((float) $pedido['total']) ?>" 
                 data-client="<?= e($pedido['cliente']) ?>" 
                 data-city="<?= e($pedido['ciudad'] ?? 'N/A') ?>" 
                 data-state="<?= e($pedido['estado_envio'] ?? 'N/A') ?>" 
                 data-items="<?= (int) $pedido['articulos'] ?>" 
                 data-status="<?= $estado ?>" 
                 data-guide="<?= e($pedido['numero_guia'] ?? '') ?>"
                 data-id="<?= (int) $pedido['id'] ?>"
                 data-address-json="<?= htmlspecialchars(json_encode([
                   'calle' => $pedido['calle'] ?? '',
                   'numero_ext' => $pedido['numero_ext'] ?? '',
                   'colonia' => $pedido['colonia'] ?? '',
                   'codigo_postal' => $pedido['codigo_postal'] ?? '',
                   'ciudad' => $pedido['ciudad'] ?? '',
                   'estado' => $pedido['estado_envio'] ?? '',
                   'referencia' => $pedido['referencia'] ?? ''
                 ]), ENT_QUOTES, 'UTF-8') ?>"
                 data-items-json="<?= htmlspecialchars(json_encode(Database::todos(
                   'SELECT pd.*, p.nombre, t.etiqueta AS talla FROM pedido_detalle pd
                    JOIN productos p ON p.id = pd.producto_id
                    JOIN tallas t ON t.id = pd.talla_id
                    WHERE pd.pedido_id = ? ORDER BY pd.id',
                   [$pedido['id']]
                 )), ENT_QUOTES, 'UTF-8') ?>">

          <div class="lg:col-span-3 flex flex-col min-w-0">
            <span class="font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= e($pedido['numero_pedido']) ?></span>
            <span class="font-body text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm"><?= dinero((float) $pedido['total']) ?></span>
          </div>

          <div class="lg:col-span-3 flex flex-col min-w-0">
            <span class="font-body text-body-md text-on-surface truncate" data-design-text-token="body-md"><?= e($pedido['cliente']) ?></span>
            <span class="font-body text-label-sm text-on-surface-variant truncate" data-design-text-token="label-sm"><?= e($pedido['ciudad'] ?? 'N/A') ?>, <?= e($pedido['estado_envio'] ?? 'N/A') ?></span>
          </div>

          <div class="lg:col-span-1 flex lg:justify-center">
            <span class="font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= (int) $pedido['articulos'] ?></span>
          </div>

          <div class="lg:col-span-2 flex lg:justify-center">
            <span class="status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-<?= $colorEstado ?>/40 bg-<?= $colorEstado ?>/10 font-body text-label-sm text-<?= $colorEstado ?>" data-design-text-token="label-sm">
              <?= $estadoDisplay ?>
            </span>
          </div>

          <div class="lg:col-span-1 min-w-0">
            <span class="guide-val font-body text-body-sm text-on-surface-variant tabular-nums truncate block" data-design-text-token="body-sm"><?= $pedido['numero_guia'] !== null ? e($pedido['numero_guia']) : '—' ?></span>
          </div>

          <div class="lg:col-span-2 flex items-center lg:justify-end gap-gutter-xs w-full">
            <button type="button" class="btn-pack px-gutter-sm py-1 rounded-md border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface hover:border-outline transition-colors duration-state-change">Empaque</button>

            <button type="button" class="btn-dispatch px-gutter-sm py-1 rounded-md bg-primary text-on-primary font-body text-label-sm hover:bg-secondary transition-colors duration-state-change">Gestionar</button>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Empty Search State -->
  <div id="log-empty" class="hidden bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex-col items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">local_shipping</span>
    <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">No hay pedidos que coincidan</p>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Prueba con otra búsqueda o filtro.</p>
  </div>

</section>

<!-- Modal: Empaque y dirección -->
<dialog id="pack-modal" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-lg w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Hoja de empaque</span>
        <h2 id="pack-title" class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md"></h2>
      </div>
      <button id="pack-close" type="button" aria-label="Cerrar detalle de empaque" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
      <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Destinatario y dirección</span>
      <p id="pack-client" class="font-body text-body-md text-on-surface"></p>
      <p id="pack-address" class="font-body text-body-sm text-on-surface-variant text-pretty"></p>
      <p id="pack-reference" class="font-body text-body-sm text-on-surface-variant text-pretty hidden"></p>
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
      <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Contenido a empacar</span>
      <div id="pack-items" class="font-body text-body-md text-on-surface text-pretty space-y-gutter-sm"></div>
      <p id="pack-total" class="font-body text-label-sm text-primary tabular-nums pt-gutter-xs border-t border-outline-variant"></p>
    </div>

    <div class="flex justify-end">
      <button type="button" id="pack-done" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Cerrar</button>
    </div>
  </div>
</dialog>

<!-- Modal: Gestionar envío (Guía + Estado) -->
<dialog id="dispatch-modal" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-md w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Actualizar envío</span>
        <h2 id="dispatch-title" class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md"></h2>
      </div>
      <button type="button" id="dispatch-close" aria-label="Cerrar gestión de envío" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <form id="dispatch-form" method="post" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="dispatch-guide" class="font-body text-label-sm text-on-surface-variant">Número de guía <span class="text-warning">*</span></label>
        <input id="dispatch-guide" type="text" name="numero_guia" placeholder="1234567890" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
        <span id="guide-error" class="text-error text-label-sm hidden">Debe ser exactamente 10 dígitos</span>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="dispatch-status" class="font-body text-label-sm text-on-surface-variant">Estado del pedido</label>
        <select id="dispatch-status" name="estado" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
          <option value="en_preparacion">En preparación</option>
          <option value="enviado">En camino</option>
          <option value="entregado">Entregado</option>
        </select>
      </div>

      <div class="flex justify-end gap-gutter-sm pt-gutter-xs">
        <button type="button" id="dispatch-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Guardar cambios</button>
      </div>
    </form>
  </div>
</dialog>

<script>
  (function () {
    const searchInput = document.getElementById('log-search');
    const chips = Array.from(document.querySelectorAll('.log-chip'));
    const list = document.getElementById('log-list');
    const emptyMsg = document.getElementById('log-empty');
    const packModal = document.getElementById('pack-modal');
    const dispatchModal = document.getElementById('dispatch-modal');
    const dispatchForm = document.getElementById('dispatch-form');
    const dispatchGuide = document.getElementById('dispatch-guide');
    const dispatchStatus = document.getElementById('dispatch-status');
    const guideError = document.getElementById('guide-error');
    let activeFilter = 'pagado';
    let activeId = null;

    function getStatusClasses(status) {
      if (status === 'entregado') {
        return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-success/40 bg-success/10 font-body text-label-sm text-success';
      }
      if (status === 'en_preparacion' || status === 'enviado') {
        return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-warning/40 bg-warning/10 font-body text-label-sm text-warning';
      }
      return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-primary/40 bg-primary/10 font-body text-label-sm text-primary';
    }

    function getStatusDisplay(status) {
      return {
        'pagado': 'Pagado',
        'en_preparacion': 'En preparación',
        'enviado': 'En camino',
        'entregado': 'Entregado'
      }[status] || status;
    }

    function applyFilters() {
      const q = (searchInput.value || '').trim().toLowerCase();
      const rows = Array.from(list.querySelectorAll('.log-row'));
      let visible = 0;

      rows.forEach((row) => {
        const folio = (row.dataset.folio || '').toLowerCase();
        const client = (row.dataset.client || '').toLowerCase();
        const city = (row.dataset.city || '').toLowerCase();
        const guide = (row.dataset.guide || '').toLowerCase();
        const status = row.dataset.status || 'pagado';

        const matchesQuery = !q || folio.includes(q) || client.includes(q) || city.includes(q) || guide.includes(q);

        let matchesFilter = true;
        if (activeFilter === 'pagado') {
          matchesFilter = status === 'pagado';
        } else if (activeFilter === 'en_preparacion') {
          matchesFilter = status === 'en_preparacion';
        } else if (activeFilter === 'enviado') {
          matchesFilter = status === 'enviado';
        } else if (activeFilter === 'entregado') {
          matchesFilter = status === 'entregado';
        } else if (activeFilter === 'todos') {
          matchesFilter = true;
        }

        const show = matchesQuery && matchesFilter;
        row.classList.toggle('hidden', !show);
        if (show) visible++;
      });

      emptyMsg.classList.toggle('hidden', visible > 0);
      emptyMsg.classList.toggle('flex', visible === 0);
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter;
        chips.forEach((c) => {
          const isActive = c === chip;
          c.setAttribute('aria-pressed', String(isActive));
          c.classList.toggle('bg-primary', isActive);
          c.classList.toggle('text-on-primary', isActive);
          c.classList.toggle('bg-surface-container', !isActive);
          c.classList.toggle('border', !isActive);
          c.classList.toggle('border-outline-variant', !isActive);
          c.classList.toggle('text-on-surface-variant', !isActive);
        });
        applyFilters();
      });
    });

    searchInput.addEventListener('input', applyFilters);

    list.addEventListener('click', (e) => {
      const row = e.target.closest('.log-row');
      if (!row) return;

      if (e.target.closest('.btn-pack')) {
        const addressJson = row.dataset.addressJson ? JSON.parse(row.dataset.addressJson) : {};
        const itemsJson = row.dataset.itemsJson ? JSON.parse(row.dataset.itemsJson) : [];
        
        document.getElementById('pack-title').textContent = row.dataset.folio;
        document.getElementById('pack-client').textContent = row.dataset.client;
        
        // Construir dirección completa
        const addressParts = [];
        if (addressJson.calle) addressParts.push(addressJson.calle);
        if (addressJson.numero_ext) addressParts.push('Nº ' + addressJson.numero_ext);
        if (addressJson.colonia) addressParts.push(addressJson.colonia);
        if (addressJson.codigo_postal) addressParts.push('CP ' + addressJson.codigo_postal);
        if (addressJson.ciudad) addressParts.push(addressJson.ciudad);
        if (addressJson.estado) addressParts.push(addressJson.estado);
        
        document.getElementById('pack-address').textContent = addressParts.join(', ');
        
        // Mostrar referencia si existe
        const refElement = document.getElementById('pack-reference');
        if (addressJson.referencia && addressJson.referencia.trim()) {
          refElement.textContent = 'Referencia: ' + addressJson.referencia;
          refElement.classList.remove('hidden');
        } else {
          refElement.classList.add('hidden');
        }
        
        // Renderizar artículos
        const itemsContainer = document.getElementById('pack-items');
        itemsContainer.innerHTML = itemsJson.map(item => `
          <div class="border-b border-outline-variant pb-gutter-xs">
            <p class="font-body text-body-sm text-on-surface">${item.nombre} · Talla ${item.talla}</p>
            <p class="font-body text-label-sm text-on-surface-variant">Cantidad: ${item.cantidad}</p>
          </div>
        `).join('');
        
        document.getElementById('pack-total').textContent = 'Total: ' + row.dataset.total;
        packModal.showModal();
      }

      if (e.target.closest('.btn-dispatch')) {
        activeId = row.dataset.id;
        document.getElementById('dispatch-title').textContent = row.dataset.folio;
        dispatchGuide.value = row.dataset.guide || '';
        dispatchStatus.value = row.dataset.status || 'en_preparacion';
        guideError.classList.add('hidden');
        dispatchForm.action = "<?= url('logistica') ?>/" + activeId + "/estado";
        dispatchModal.showModal();
      }
    });

    document.getElementById('pack-close').addEventListener('click', () => packModal.close());
    document.getElementById('pack-done').addEventListener('click', () => packModal.close());

    document.getElementById('dispatch-close').addEventListener('click', () => dispatchModal.close());
    document.getElementById('dispatch-cancel').addEventListener('click', () => dispatchModal.close());

    dispatchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const newGuide = dispatchGuide.value.trim();
      const newStatus = dispatchStatus.value;

      // Validar que haya guía y sea exactamente 10 dígitos para "enviado"
      if (newStatus === 'enviado') {
        if (!newGuide) {
          guideError.textContent = 'La guía es requerida antes de enviar';
          guideError.classList.remove('hidden');
          return;
        }
        if (!/^\d{10}$/.test(newGuide)) {
          guideError.textContent = 'Debe ser exactamente 10 dígitos';
          guideError.classList.remove('hidden');
          return;
        }
      }

      // Enviar formulario al backend
      dispatchForm.submit();
    });
  })();
</script>
