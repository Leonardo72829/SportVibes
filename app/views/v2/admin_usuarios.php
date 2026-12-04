<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-xl">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Administración</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Cuentas del personal</h1>
</section>

<style>
  /* Ocultar botón nativo de password visibility del navegador */
  #new-usr-pass::-webkit-outer-spin-button,
  #new-usr-pass::-webkit-inner-spin-button,
  #new-usr-pass::-webkit-reveal {
    display: none !important;
  }
  
  #new-usr-pass {
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
  }

  /* Ocultar el texto "Ver" que el navegador muestra */
  #new-usr-pass::after,
  .relative::after {
    display: none !important;
  }

  /* Asegurar que el toggle button solo muestre el ícono */
  #toggle-pass {
    font-size: 0 !important;
    line-height: 0 !important;
  }

  #toggle-pass-icon {
    font-size: 1.3rem !important;
    display: inline-block !important;
  }
</style>

<!-- Search + Role Filter Toolbar -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mb-gutter-lg">

  <div class="relative flex-1 max-w-md">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="usr-search" type="search" placeholder="Buscar por nombre, correo o rol..." aria-label="Buscar por nombre, correo o rol" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>

  <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filtrar por rol">
    <button type="button" data-filter="todos" aria-pressed="true" class="usr-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change">Todos (<?= count($usuarios) ?>)</button>
    <?php foreach ($roles as $rol): ?>
      <button type="button" data-filter="<?= e($rol['nombre']) ?>" aria-pressed="false" class="usr-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change"><?= e(ucfirst($rol['nombre'])) ?></button>
    <?php endforeach; ?>
  </div>

</section>

<!-- 2-Column Layout: Accounts List (8 cols) + Create Card (4 cols) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

  <!-- Accounts List -->
  <div class="lg:col-span-8 flex flex-col gap-gutter-sm">

    <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
      <span class="col-span-5" data-design-text-token="label-sm">Nombre y correo</span>
      <span class="col-span-3" data-design-text-token="label-sm">Rol</span>
      <span class="col-span-2 text-center" data-design-text-token="label-sm">Estado</span>
      <span class="col-span-2 text-right" data-design-text-token="label-sm">Acción</span>
    </div>

    <div id="usr-list" class="flex flex-col gap-gutter-sm">
      <?php foreach ($usuarios as $usuario): ?>
        <article class="usr-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center transition-colors duration-state-change" data-id="<?= (int) $usuario['id'] ?>" data-name="<?= e($usuario['nombre']) ?>" data-email="<?= e($usuario['correo']) ?>" data-role="<?= e($usuario['rol']) ?>" data-active="<?= ((int) $usuario['activo'] === 1 ? 'true' : 'false') ?>">

          <div class="md:col-span-5 flex flex-col min-w-0">
            <span class="font-body text-body-md text-on-surface truncate"><?= e($usuario['nombre']) ?></span>
            <span class="font-body text-label-sm text-on-surface-variant truncate"><?= e($usuario['correo']) ?></span>
          </div>

          <span class="md:col-span-3 font-body text-body-sm text-on-surface-variant capitalize"><?= e($usuario['rol']) ?></span>

          <div class="md:col-span-2 flex md:justify-center">
            <span class="status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border <?= ((int) $usuario['activo'] === 1 ? 'border-primary/40 bg-primary/10 text-primary' : 'border-outline-variant bg-surface-container-low text-on-surface-variant') ?> font-body text-label-sm">
              <?= ((int) $usuario['activo'] === 1 ? 'Activo' : 'Inactivo') ?>
            </span>
          </div>

          <div class="md:col-span-2 flex md:justify-end">
            <form method="post" action="<?= url('admin/usuarios/' . (int) $usuario['id'] . '/estado') ?>" class="inline" data-form-estado>
              <?= csrf_field() ?>
              <button type="submit" class="btn-toggle px-gutter-sm py-1 rounded-md border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface-variant hover:text-error hover:border-error/60 transition-colors duration-state-change">
                <?= ((int) $usuario['activo'] === 1 ? 'Desactivar' : 'Activar') ?>
              </button>
            </form>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

    <p id="usr-empty" class="hidden font-body text-body-md text-on-surface-variant text-center py-gutter-xl">No hay cuentas que coincidan con tu búsqueda.</p>

  </div>

  <!-- Nueva Cuenta Card -->
  <aside class="lg:col-span-4 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">

    <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Nueva cuenta</h2>

    <form id="add-usr-form" method="post" action="<?= url('admin/usuarios') ?>" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-usr-name" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
        <input id="new-usr-name" name="nombre" type="text" required placeholder="Ej. Ana López" maxlength="100" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-usr-email" class="font-body text-label-sm text-on-surface-variant">Correo</label>
        <input id="new-usr-email" name="correo" type="email" required placeholder="ana@sportvibes.test" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-usr-role" class="font-body text-label-sm text-on-surface-variant">Rol</label>
        <select id="new-usr-role" name="rol_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
          <option value="">Selecciona un rol</option>
          <?php foreach ($roles as $rol): ?>
            <option value="<?= (int) $rol['id'] ?>"><?= e($rol['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-usr-pass" class="font-body text-label-sm text-on-surface-variant">Contraseña (mínimo 8 caracteres)</label>
        <div class="relative">
          <input id="new-usr-pass" name="clave" type="text" inputmode="none" minlength="8" required placeholder="••••••••" class="w-full bg-surface-container-low border border-outline-variant rounded-md pl-gutter-md pr-10 py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          <button type="button" id="toggle-pass" aria-label="Mostrar u ocultar contraseña" class="absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
            <span id="toggle-pass-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility_off</span>
          </button>
        </div>
      </div>

      <button type="submit" class="w-full bg-primary text-on-primary py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Crear cuenta</button>
    </form>

  </aside>

</section>

<script>
  (function () {
    const searchInput = document.getElementById('usr-search');
    const chips = Array.from(document.querySelectorAll('.usr-chip'));
    const list = document.getElementById('usr-list');
    const emptyMsg = document.getElementById('usr-empty');
    let activeFilter = 'todos';

    function applyFilters() {
      const q = (searchInput.value || '').trim().toLowerCase();
      const rows = Array.from(list.querySelectorAll('.usr-row'));
      let visible = 0;

      rows.forEach((row) => {
        const name = (row.dataset.name || '').toLowerCase();
        const email = (row.dataset.email || '').toLowerCase();
        const role = (row.dataset.role || '').toLowerCase();

        const matchesQuery = !q || name.includes(q) || email.includes(q) || role.includes(q);
        const matchesFilter = activeFilter === 'todos' || role === activeFilter;

        const show = matchesQuery && matchesFilter;
        row.classList.toggle('hidden', !show);
        if (show) visible++;
      });

      emptyMsg.classList.toggle('hidden', visible > 0);
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter;
        chips.forEach((c) => {
          const isActive = c === chip;
          c.setAttribute('aria-pressed', String(isActive));
          c.className = isActive
            ? 'usr-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-primary text-on-primary transition-colors duration-state-change'
            : 'usr-chip px-gutter-md py-gutter-xs rounded-full font-body text-label-sm bg-surface-container border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors duration-state-change';
        });
        applyFilters();
      });
    });

    searchInput.addEventListener('input', applyFilters);

    const passInput = document.getElementById('new-usr-pass');
    const passIcon = document.getElementById('toggle-pass-icon');
    let isHidden = true;
    
    document.getElementById('toggle-pass').addEventListener('click', (e) => {
      e.preventDefault();
      isHidden = !isHidden;
      
      if (isHidden) {
        passInput.style.letterSpacing = '0.5em';
        passIcon.textContent = 'visibility_off';
      } else {
        passInput.style.letterSpacing = 'normal';
        passIcon.textContent = 'visibility';
      }
    });

  })();
</script>

