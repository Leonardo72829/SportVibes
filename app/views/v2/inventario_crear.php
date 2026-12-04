<!-- Breadcrumb -->
<nav class="flex items-center gap-gutter-xs font-body text-body-sm mb-gutter-lg" aria-label="Ruta de navegación">
  <a href="<?= url('inventario') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Inventario</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant">Registrar artículo</span>
</nav>

<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-lg">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Nuevo producto</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance">Registrar artículo</h1>
</section>

<!-- 2-Column Form Layout -->
<form method="post" action="<?= url('inventario') ?>" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  <?= csrf_field() ?>

  <!-- Left Column: Product Info + Images -->
  <div class="lg:col-span-7 flex flex-col gap-gutter-lg">

    <!-- Card 1: Información general -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Información del producto</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="codigo_barras" class="font-body text-label-sm text-on-surface-variant">Código de barras</label>
          <input id="codigo_barras" name="codigo_barras" type="text" required maxlength="64" placeholder="Ej. SV-LMX-003" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums placeholder:text-on-surface-variant focus:border-primary focus:ring-0" value="<?= old('codigo_barras') ?>">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="nombre" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
          <input id="nombre" name="nombre" type="text" required maxlength="150" placeholder="Ej. Camiseta Chivas Local" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0" value="<?= old('nombre') ?>">
        </div>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="descripcion" class="font-body text-label-sm text-on-surface-variant">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="1000" placeholder="Detalles de tela, edición, escudo y corte del jersey..." class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0"><?= old('descripcion') ?></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="liga_id" class="font-body text-label-sm text-on-surface-variant">Liga</label>
          <select id="liga_id" name="liga_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php foreach ($ligas as $liga): ?>
              <option value="<?= (int) $liga['id'] ?>"><?= e($liga['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="categoria_id" class="font-body text-label-sm text-on-surface-variant">Categoría</label>
          <select id="categoria_id" name="categoria_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php foreach ($categorias as $categoria): ?>
              <option value="<?= (int) $categoria['id'] ?>"><?= e($categoria['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="variante" class="font-body text-label-sm text-on-surface-variant">Variante</label>
          <select id="variante" name="variante" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php $varianteActual = old('variante', 'local'); ?>
            <option value="local" <?= $varianteActual === 'local' ? 'selected' : '' ?>>Local</option>
            <option value="visitante" <?= $varianteActual === 'visitante' ? 'selected' : '' ?>>Visitante</option>
            <option value="unica" <?= $varianteActual === 'unica' ? 'selected' : '' ?>>Única (Esports)</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Card 2: Imágenes -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Imágenes del jersey</h2>

      <!-- Front Image -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-body text-label-sm text-on-surface-variant">Imagen frontal (WebP, PNG o JPG, máx. 4 MB)</span>
          <label for="imagen_archivo" class="cursor-pointer flex items-center justify-between gap-gutter-sm bg-surface-container-low border border-outline-variant hover:border-outline rounded-md px-gutter-md py-gutter-xs transition-colors duration-state-change">
            <span class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">upload_file</span>
              <span id="front-file-label">Seleccionar archivo</span>
            </span>
            <span class="font-body text-label-sm text-on-surface-variant">Explorar</span>
            <input id="imagen_archivo" name="imagen_archivo" type="file" accept=".webp,.png,.jpg,.jpeg" class="sr-only">
          </label>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="imagen" class="font-body text-label-sm text-on-surface-variant">O archivo en public/assets/img/</label>
          <input id="imagen" name="imagen" type="text" maxlength="255" placeholder="camiseta-ejemplo-local.webp" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0" value="<?= old('imagen') ?>">
        </div>
      </div>

      <!-- Back Image -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-body text-label-sm text-on-surface-variant">Imagen de espalda (opcional)</span>
          <label for="espalda_archivo" class="cursor-pointer flex items-center justify-between gap-gutter-sm bg-surface-container-low border border-outline-variant hover:border-outline rounded-md px-gutter-md py-gutter-xs transition-colors duration-state-change">
            <span class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">upload_file</span>
              <span id="back-file-label">Seleccionar archivo</span>
            </span>
            <span class="font-body text-label-sm text-on-surface-variant">Explorar</span>
            <input id="espalda_archivo" name="espalda_archivo" type="file" accept=".webp,.png,.jpg,.jpeg" class="sr-only">
          </label>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="imagen_espalda" class="font-body text-label-sm text-on-surface-variant">O archivo en public/assets/img/espaldas/</label>
          <input id="imagen_espalda" name="imagen_espalda" type="text" maxlength="255" placeholder="espalda-ejemplo-local.webp" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0" value="<?= old('imagen_espalda') ?>">
        </div>
      </div>
    </section>

  </div>

  <!-- Right Column: Pricing + Stock + Submit -->
  <div class="lg:col-span-5 flex flex-col gap-gutter-lg">

    <!-- Card 3: Precio y costo -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Precio y costo</h2>

      <div class="grid grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="precio" class="font-body text-label-sm text-on-surface-variant">Precio (MXN)</label>
          <input id="precio" name="precio" type="number" min="0" step="0.01" required placeholder="899.00" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums placeholder:text-on-surface-variant focus:border-primary focus:ring-0" value="<?= old('precio') ?>">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="costo" class="font-body text-label-sm text-on-surface-variant">Costo (MXN)</label>
          <input id="costo" name="costo" type="number" min="0" step="0.01" placeholder="0" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0" value="<?= old('costo', '0') ?>">
        </div>
      </div>
    </section>

    <!-- Card 4: Existencias iniciales -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Existencias iniciales</h2>

      <div class="grid grid-cols-3 sm:grid-cols-5 gap-gutter-sm">
        <?php foreach ($tallas as $talla): ?>
          <div class="flex flex-col gap-gutter-xs">
            <label for="stock_<?= (int) $talla['id'] ?>" class="font-body text-label-sm text-on-surface-variant"><?= e($talla['etiqueta']) ?></label>
            <input id="stock_<?= (int) $talla['id'] ?>" name="stock_<?= (int) $talla['id'] ?>" type="number" min="0" value="0" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-sm py-gutter-xs font-body text-body-md text-on-surface text-center tabular-nums focus:border-primary focus:ring-0">
          </div>
        <?php endforeach; ?>
      </div>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer pt-gutter-xs">
        <input name="personalizable" type="checkbox" value="1" class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Permite nombre y dorsal</span>
      </label>
    </section>

    <!-- Actions -->
    <div class="flex flex-col gap-gutter-sm">
      <button type="submit" class="w-full bg-primary text-on-primary py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Guardar artículo</button>
      <a href="<?= url('inventario') ?>" class="w-full text-center py-gutter-xs rounded-md border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Volver al inventario</a>
    </div>

  </div>

</form>

<script>
  (function () {
    const frontFileInput = document.getElementById('imagen_archivo');
    const backFileInput = document.getElementById('espalda_archivo');
    const frontFileLabel = document.getElementById('front-file-label');
    const backFileLabel = document.getElementById('back-file-label');

    if (frontFileInput) {
      frontFileInput.addEventListener('change', function () {
        frontFileLabel.textContent = this.files[0] ? this.files[0].name : 'Seleccionar archivo';
      });
    }

    if (backFileInput) {
      backFileInput.addEventListener('change', function () {
        backFileLabel.textContent = this.files[0] ? this.files[0].name : 'Seleccionar archivo';
      });
    }
  })();
</script>
