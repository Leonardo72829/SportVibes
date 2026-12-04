<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Atención al cliente</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Soporte</h1>
    <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">Consultas de clientes pendientes y atendidas.</p>
  </div>
</section>

<!-- Compact Search + Filter Toolbar -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mt-gutter-xl mb-gutter-xl">
  <div class="relative flex-1 max-w-md">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="sup-search" type="search" placeholder="Buscar folio, cliente o mensaje..." aria-label="Buscar folio, cliente o mensaje" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>

  <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filtrar consultas">
    <button type="button" data-filter="todas" aria-pressed="true" class="sup-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Todas (<?= count($consultas) ?>)</span>
    </button>

    <button type="button" data-filter="pendiente" aria-pressed="false" class="sup-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Pendiente (<?= count(array_filter($consultas, fn($c) => (int)$c['atendida'] === 0)) ?>)</span>
    </button>

    <button type="button" data-filter="respondida" aria-pressed="false" class="sup-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Respondida (<?= count(array_filter($consultas, fn($c) => (int)$c['atendida'] === 1)) ?>)</span>
    </button>

    <button type="button" data-filter="cerrada" aria-pressed="false" class="sup-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
      <span data-design-text-token="label-sm">Cerrada (0)</span>
    </button>
  </div>
</section>

<!-- Tickets List -->
<section aria-label="Listado de consultas de soporte" class="flex flex-col gap-gutter-sm mt-gutter-xl">

  <!-- Desktop Column Header -->
  <div class="hidden lg:grid lg:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
    <span class="col-span-3" data-design-text-token="label-sm">Folio</span>
    <span class="col-span-2" data-design-text-token="label-sm">Cliente</span>
    <span class="col-span-2" data-design-text-token="label-sm">Fecha</span>
    <span class="col-span-3" data-design-text-token="label-sm">Mensaje</span>
    <span class="col-span-1 text-center" data-design-text-token="label-sm">Estado</span>
    <span class="col-span-1 text-right" data-design-text-token="label-sm">Acción</span>
  </div>

  <div id="sup-list" class="flex flex-col gap-gutter-sm">
    <?php if (empty($consultas)): ?>
      <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">support_agent</span>
        <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Sin consultas</p>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Los clientes no han enviado consultas aún.</p>
      </div>
    <?php else: ?>
      <?php foreach ($consultas as $consulta): 
        $atendida = (int) $consulta['atendida'] === 1;
        $estado = $atendida ? 'Respondida' : 'Pendiente';
        $colorEstado = $atendida ? 'success' : 'warning';
        $fechaFormato = DateTime::createFromFormat('Y-m-d H:i:s', $consulta['fecha'])->format('d/m/Y H:i');
      ?>
        <article class="sup-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 lg:grid-cols-12 gap-gutter-sm lg:gap-gutter-md items-start lg:items-center transition-colors duration-state-change" 
                 data-folio="<?= e($consulta['folio']) ?>" 
                 data-client="<?= e($consulta['cliente']) ?>" 
                 data-date="<?= $fechaFormato ?>" 
                 data-message="<?= e($consulta['mensaje']) ?>" 
                 data-status="<?= $atendida ? '1' : '0' ?>"
                 data-id="<?= (int) $consulta['id'] ?>">

          <div class="lg:col-span-3 min-w-0">
            <span class="font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= e($consulta['folio']) ?></span>
          </div>

          <div class="lg:col-span-2 min-w-0">
            <span class="font-body text-body-sm text-on-surface truncate block" data-design-text-token="body-sm"><?= e($consulta['cliente']) ?></span>
          </div>

          <div class="lg:col-span-2 min-w-0">
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm"><?= $fechaFormato ?></span>
          </div>

          <div class="lg:col-span-3 min-w-0">
            <p class="font-body text-body-sm text-on-surface truncate" data-design-text-token="body-sm"><?= e(mb_substr($consulta['mensaje'], 0, 60)) ?></p>
          </div>

          <div class="lg:col-span-1 flex lg:justify-center">
            <span class="status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-<?= $colorEstado ?>/40 bg-<?= $colorEstado ?>/10 font-body text-label-sm text-<?= $colorEstado ?>" data-design-text-token="label-sm">
              <?= $estado ?>
            </span>
          </div>

          <div class="lg:col-span-1 flex lg:justify-end w-full">
            <button type="button" class="btn-attend px-gutter-sm py-1 rounded-md bg-primary text-on-primary font-body text-label-sm hover:bg-secondary transition-colors duration-state-change">Atender</button>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Empty Search State -->
  <div id="sup-empty" class="hidden bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex-col items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">support_agent</span>
    <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">No hay consultas que coincidan</p>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Prueba con otra búsqueda o filtro.</p>
  </div>

</section>

<!-- Modal: Atender consulta -->
<dialog id="attend-modal" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-lg w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Atender consulta</span>
        <h2 id="attend-title" class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md"></h2>
      </div>
      <button id="attend-close" type="button" aria-label="Cerrar consulta" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
      <div class="flex items-center justify-between gap-gutter-sm">
        <span id="attend-client" class="font-body text-label-sm text-on-surface"></span>
        <span id="attend-date" class="font-body text-label-sm text-on-surface-variant tabular-nums"></span>
      </div>
      <p id="attend-message" class="font-body text-body-md text-on-surface text-pretty"></p>
    </div>

    <form id="attend-form" method="post" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="attend-reply" class="font-body text-label-sm text-on-surface-variant">Respuesta al cliente</label>
        <textarea id="attend-reply" name="mensaje" rows="3" placeholder="Escribe la respuesta para el cliente..." required minlength="5" maxlength="2000" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0"></textarea>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="attend-status" class="font-body text-label-sm text-on-surface-variant">Estado</label>
        <select id="attend-status" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
          <option value="pendiente">Pendiente</option>
          <option value="respondida">Respondida</option>
        </select>
      </div>

      <div class="flex justify-end gap-gutter-sm pt-gutter-xs">
        <button type="button" id="attend-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Guardar respuesta</button>
      </div>
    </form>
  </div>
</dialog>

<script>
  (function () {
    const searchInput = document.getElementById('sup-search');
    const chips = Array.from(document.querySelectorAll('.sup-chip'));
    const list = document.getElementById('sup-list');
    const emptyMsg = document.getElementById('sup-empty');
    const attendModal = document.getElementById('attend-modal');
    const attendForm = document.getElementById('attend-form');
    const attendReply = document.getElementById('attend-reply');
    let activeFilter = 'todas';
    let activeId = null;

    function getStatusClasses(status) {
      if (status === 'respondida' || status === 'Respondida' || status === '1') {
        return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-success/40 bg-success/10 font-body text-label-sm text-success';
      }
      if (status === 'pendiente' || status === 'Pendiente' || status === '0') {
        return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-warning/40 bg-warning/10 font-body text-label-sm text-warning';
      }
      return 'status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface-variant';
    }

    function applyFilters() {
      const q = (searchInput.value || '').trim().toLowerCase();
      const rows = Array.from(list.querySelectorAll('.sup-row'));
      let visible = 0;

      rows.forEach((row) => {
        const folio = (row.dataset.folio || '').toLowerCase();
        const client = (row.dataset.client || '').toLowerCase();
        const message = (row.dataset.message || '').toLowerCase();
        const status = row.dataset.status || '0';

        const matchesQuery = !q || folio.includes(q) || client.includes(q) || message.includes(q);

        let matchesFilter = true;
        if (activeFilter === 'pendiente') {
          matchesFilter = status === '0';
        } else if (activeFilter === 'respondida') {
          matchesFilter = status === '1';
        } else if (activeFilter === 'cerrada') {
          matchesFilter = false; // Sin entradas cerradas
        } else if (activeFilter === 'todas') {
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
      const row = e.target.closest('.sup-row');
      if (!row) return;

      if (e.target.closest('.btn-attend')) {
        activeId = row.dataset.id;
        const currentStatus = row.dataset.status === '1' ? 'respondida' : 'pendiente';
        document.getElementById('attend-title').textContent = row.dataset.folio;
        document.getElementById('attend-client').textContent = row.dataset.client;
        document.getElementById('attend-date').textContent = row.dataset.date;
        document.getElementById('attend-message').textContent = row.dataset.message;
        attendReply.value = '';
        document.getElementById('attend-status').value = currentStatus;
        attendForm.action = "<?= url('soporte') ?>/" + activeId + "/responder";
        attendModal.showModal();
      }
    });

    document.getElementById('attend-close').addEventListener('click', () => attendModal.close());
    document.getElementById('attend-cancel').addEventListener('click', () => attendModal.close());

    attendForm.addEventListener('submit', (e) => {
      // Dejar que el formulario se envíe normalmente via POST
      // El servidor redirige y recarga
    });
  })();
</script>
