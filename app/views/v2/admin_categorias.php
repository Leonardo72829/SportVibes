<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-xl">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Estructura del catálogo</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Categorías</h1>
</section>

<!-- 2-Column Layout: List (8 cols) + Create Form (4 cols) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

  <!-- Categories List -->
  <div class="lg:col-span-8 flex flex-col gap-gutter-sm">

    <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-xs font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
      <span class="col-span-1" data-design-text-token="label-sm">ID</span>
      <span class="col-span-5" data-design-text-token="label-sm">Nombre</span>
      <span class="col-span-4" data-design-text-token="label-sm">Liga asociada</span>
      <span class="col-span-2 text-right" data-design-text-token="label-sm">Acción</span>
    </div>

    <div id="cat-list" class="flex flex-col gap-gutter-sm">
      <?php foreach ($categorias as $categoria): ?>
        <article class="cat-row bg-surface-container border border-outline-variant hover:border-outline rounded-xl px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center transition-colors duration-state-change" data-id="<?= (int) $categoria['id'] ?>" data-name="<?= e($categoria['nombre']) ?>" data-league="<?= e($categoria['liga'] ?? 'Sin liga') ?>">

          <span class="md:col-span-1 font-body text-body-sm text-on-surface-variant tabular-nums"><?= (int) $categoria['id'] ?></span>

          <span class="cat-name md:col-span-5 font-body text-body-md text-on-surface"><?= e($categoria['nombre']) ?></span>

          <span class="cat-league md:col-span-4 font-body text-body-sm text-on-surface-variant"><?= e($categoria['liga'] ?? 'Sin liga') ?></span>

          <div class="md:col-span-2 flex md:justify-end gap-gutter-xs">
            <button type="button" class="btn-edit px-gutter-sm py-1 rounded-md border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface hover:border-outline">Editar</button>
            <form method="post" action="<?= url('admin/categorias/' . (int) $categoria['id'] . '/eliminar') ?>" style="display: inline;" data-categoria-id="<?= (int) $categoria['id'] ?>" data-categoria-nombre="<?= e($categoria['nombre']) ?>" class="delete-categoria-form" onsubmit="return handleDeleteCategoria(event, this);">
              <?= csrf_field() ?>
              <button type="submit" class="btn-delete px-gutter-sm py-1 rounded-md border border-error/60 bg-error/10 font-body text-label-sm text-error hover:border-error hover:bg-error/20">Eliminar</button>
            </form>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

  </div>

  <!-- Nueva Categoría Card -->
  <aside class="lg:col-span-4 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Nueva categoría</h2>

    <form id="add-cat-form" method="post" action="<?= url('admin/categorias') ?>" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-cat-name" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
        <input id="new-cat-name" name="nombre" type="text" required placeholder="Ej. Selecciones nacionales" maxlength="80" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="new-cat-league" class="font-body text-label-sm text-on-surface-variant">Liga</label>
        <select id="new-cat-league" name="liga_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
          <option value="">Selecciona una liga</option>
          <?php foreach ($ligas as $liga): ?>
            <option value="<?= (int) $liga['id'] ?>"><?= e($liga['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="w-full bg-primary text-on-primary py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Agregar categoría</button>
    </form>

  </aside>

</section>

<!-- Edit Category Modal -->
<div id="edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/80 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="edit-title">
  <div class="bg-surface-container border border-outline-variant rounded-xl max-w-sm w-full p-gutter-lg flex flex-col gap-gutter-md">

    <div class="flex items-center justify-between">
      <h2 id="edit-title" class="font-headline text-headline-md uppercase text-on-surface">Editar categoría</h2>
      <button type="button" id="edit-close" aria-label="Cerrar edición" class="w-8 h-8 rounded-md border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <form id="edit-form" method="post" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-gutter-xs">
        <label for="edit-name" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
        <input id="edit-name" name="nombre" type="text" required maxlength="80" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="edit-league" class="font-body text-label-sm text-on-surface-variant">Liga</label>
        <select id="edit-league" name="liga_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
          <?php foreach ($ligas as $liga): ?>
            <option value="<?= (int) $liga['id'] ?>"><?= e($liga['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="flex justify-end gap-gutter-sm">
        <button type="button" id="edit-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary">Guardar</button>
      </div>

    </form>
  </div>
</div>

<script>
  (function () {
    const list = document.getElementById('cat-list');
    const modal = document.getElementById('edit-modal');
    const editName = document.getElementById('edit-name');
    const editLeague = document.getElementById('edit-league');
    const editForm = document.getElementById('edit-form');
    let editingRow = null;
    let editingCatId = null;

    list.addEventListener('click', function (e) {
      const row = e.target.closest('.cat-row');
      if (!row) return;

      if (e.target.closest('.btn-edit')) {
        editingRow = row;
        editingCatId = row.dataset.id;
        editName.value = row.dataset.name;
        
        // Encontrar la opción correcta en el select (por nombre de liga)
        const leagueName = row.dataset.league;
        for (let option of editLeague.options) {
          const optionText = option.text.trim();
          if (optionText === leagueName) {
            editLeague.value = option.value;
            break;
          }
        }
        
        // Update form action
        editForm.action = '<?= url('admin/categorias/') ?>' + editingCatId + '/editar';
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        editName.focus();
      }
    });

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      editingRow = null;
      editingCatId = null;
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

  // Handle delete categoría with product warning
  async function handleDeleteCategoria(event, form) {
    event.preventDefault();
    
    const categoriaId = form.dataset.categoriaId;
    const categoriaNombre = form.dataset.categoriaNombre;
    
    try {
      const response = await fetch('<?= url('admin/categorias') ?>/' + categoriaId + '/productos-count', {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' }
      });
      
      const data = await response.json();
      const productCount = data.count || 0;
      
      let mensaje = '¿Eliminar la categoría "' + categoriaNombre + '"?';
      if (productCount > 0) {
        mensaje += '\n\n⚠️ ADVERTENCIA: Se eliminarán ' + productCount + ' producto(s) asociado(s) a esta categoría.\nEsta acción no se puede deshacer.';
      } else {
        mensaje += '\n\nEsta acción no se puede deshacer.';
      }
      
      if (confirm(mensaje)) {
        form.submit();
      }
    } catch (error) {
      console.error('Error:', error);
      // Si falla la solicitud, permitir que continúe
      if (confirm('¿Eliminar la categoría "' + categoriaNombre + '"? Esta acción no se puede deshacer.')) {
        form.submit();
      }
    }
    
    return false;
  }
</script>
