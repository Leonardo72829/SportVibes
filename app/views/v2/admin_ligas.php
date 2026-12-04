<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-xl">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Estructura del catálogo</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Ligas</h1>
</section>

<!-- 2-Column Layout: List (8 cols) + Create Form (4 cols) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

  <!-- Leagues List -->
  <div class="lg:col-span-8 flex flex-col gap-gutter-sm">

    <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
      <span class="col-span-1" data-design-text-token="label-sm">ID</span>
      <span class="col-span-5" data-design-text-token="label-sm">Nombre</span>
      <span class="col-span-2 text-center" data-design-text-token="label-sm">Estado</span>
      <span class="col-span-4 text-right" data-design-text-token="label-sm">Acciones</span>
    </div>

    <div id="leagues-list" class="flex flex-col gap-gutter-sm">
      <?php foreach ($ligas as $liga): ?>
        <article class="league-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center transition-colors duration-state-change" data-id="<?= (int) $liga['id'] ?>" data-name="<?= e($liga['nombre']) ?>" data-active="<?= (int) $liga['activa'] === 1 ? 'true' : 'false' ?>" data-portada="<?= ((int) ($liga['mostrar_en_portada'] ?? 0)) === 1 ? 'true' : 'false' ?>">

          <span class="md:col-span-1 font-body text-body-sm text-on-surface-variant tabular-nums"><?= (int) $liga['id'] ?></span>

          <span class="league-name md:col-span-5 font-body text-body-md text-on-surface"><?= e($liga['nombre']) ?></span>

          <div class="md:col-span-2 flex md:justify-center">
            <span class="status-pill inline-flex items-center px-gutter-sm py-0.5 rounded-full border <?= (int) $liga['activa'] === 1 ? 'border-success/40 bg-success/10 text-success' : 'border-outline-variant bg-surface-container-low text-on-surface-variant' ?> font-body text-label-sm">
              <?= (int) $liga['activa'] === 1 ? 'Catálogo' : 'Inactiva' ?>
            </span>
          </div>

          <div class="md:col-span-4 flex items-center md:justify-end gap-gutter-xs">
            <button type="button" class="btn-edit px-gutter-sm py-1 rounded-md border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface hover:border-outline">Editar</button>
            <form method="post" action="<?= url('admin/ligas/' . (int) $liga['id'] . '/estado') ?>" style="display: inline;">
              <?= csrf_field() ?>
              <button type="submit" class="btn-toggle px-gutter-sm py-1 rounded-md border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface-variant hover:text-error hover:border-error/60">
                <?= (int) $liga['activa'] === 1 ? 'Desactivar' : 'Activar' ?>
              </button>
            </form>
            <form method="post" action="<?= url('admin/ligas/' . (int) $liga['id'] . '/eliminar') ?>" style="display: inline;" data-liga-id="<?= (int) $liga['id'] ?>" data-liga-nombre="<?= e($liga['nombre']) ?>" class="delete-liga-form" onsubmit="return handleDeleteLiga(event, this);">
              <?= csrf_field() ?>
              <button type="submit" class="btn-delete px-gutter-sm py-1 rounded-md border border-error/60 bg-error/10 font-body text-label-sm text-error hover:border-error hover:bg-error/20">Eliminar</button>
            </form>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

  </div>

  <!-- Nueva Liga Card -->
  <aside class="lg:col-span-4 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Nueva liga</h2>

    <form id="add-league-form" method="post" action="<?= url('admin/ligas') ?>" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-league-name" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
        <input id="new-league-name" name="nombre" type="text" required placeholder="Ej. Eredivisie" maxlength="80" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
      </div>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input id="new-league-active" name="activa" type="checkbox" value="1" class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Disponible en catálogo</span>
      </label>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input id="new-league-portada" name="mostrar_en_portada" type="checkbox" value="1" class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Mostrar en portada</span>
      </label>

      <button type="submit" class="w-full bg-primary text-on-primary py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Agregar liga</button>
    </form>
  </aside>

</section>

<!-- Edit League Modal -->
<div id="edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/80 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="edit-title">
  <div class="bg-surface-container border border-outline-variant rounded-xl max-w-sm w-full p-gutter-lg flex flex-col gap-gutter-md">

    <div class="flex items-center justify-between">
      <h2 id="edit-title" class="font-headline text-headline-md uppercase text-on-surface">Editar liga</h2>
      <button type="button" id="edit-close" aria-label="Cerrar edición" class="w-8 h-8 rounded-md border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <form id="edit-form" method="post" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="edit-input" class="font-body text-label-sm text-on-surface-variant">Nombre de la liga</label>
        <input id="edit-input" name="nombre" type="text" required maxlength="80" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
      </div>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input id="edit-active" name="activa" type="checkbox" value="1" class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Disponible en catálogo</span>
      </label>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input id="edit-portada" name="mostrar_en_portada" type="checkbox" value="1" class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Mostrar en portada</span>
      </label>

      <div class="flex justify-end gap-gutter-sm">
        <button type="button" id="edit-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary">Guardar</button>
      </div>

    </form>
  </div>
</div>

<script>
  (function () {
    const list = document.getElementById('leagues-list');
    const modal = document.getElementById('edit-modal');
    const editInput = document.getElementById('edit-input');
    const editActive = document.getElementById('edit-active');
    const editPortada = document.getElementById('edit-portada');
    const editForm = document.getElementById('edit-form');
    let editingRow = null;
    let editingLeagueId = null;

    list.addEventListener('click', function (e) {
      const row = e.target.closest('.league-row');
      if (!row) return;

      if (e.target.closest('.btn-edit')) {
        editingRow = row;
        editingLeagueId = row.dataset.id;
        editInput.value = row.dataset.name;
        
        // Cargar estado actual de los checkboxes desde data attributes
        editActive.checked = row.dataset.active === 'true';
        editPortada.checked = row.dataset.portada === 'true';
        
        // Update form action
        editForm.action = '<?= url('admin/ligas/') ?>' + editingLeagueId + '/editar';
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        editInput.focus();
      }
    });

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      editingRow = null;
      editingLeagueId = null;
    }

    document.getElementById('edit-close').addEventListener('click', closeModal);
    document.getElementById('edit-cancel').addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });

    editForm.addEventListener('submit', function (e) {
      // Permitir envío normal via POST
    });

  })();

  // Handle delete liga with product warning
  async function handleDeleteLiga(event, form) {
    event.preventDefault();
    
    const ligaId = form.dataset.ligaId;
    const ligaNombre = form.dataset.ligaNombre;
    
    try {
      const response = await fetch('<?= url('admin/ligas') ?>/' + ligaId + '/productos-count', {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' }
      });
      
      const data = await response.json();
      const productCount = data.count || 0;
      
      let mensaje = '¿Eliminar la liga "' + ligaNombre + '"?';
      if (productCount > 0) {
        mensaje += '\n\n⚠️ ADVERTENCIA: Se eliminarán ' + productCount + ' producto(s) asociado(s) a esta liga.\nEsta acción no se puede deshacer.';
      } else {
        mensaje += '\n\nEsta acción no se puede deshacer.';
      }
      
      if (confirm(mensaje)) {
        form.submit();
      }
    } catch (error) {
      console.error('Error:', error);
      // Si falla la solicitud, permitir que continúe
      if (confirm('¿Eliminar la liga "' + ligaNombre + '"? Esta acción no se puede deshacer.')) {
        form.submit();
      }
    }
    
    return false;
  }
</script>
