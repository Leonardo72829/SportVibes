<!-- Breadcrumb -->
<nav class="flex items-center gap-gutter-xs font-body text-body-sm mb-gutter-lg" aria-label="Ruta de navegación">
  <a href="<?= url('inventario') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Inventario</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant">Editar artículo</span>
</nav>

<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-lg">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Edición de catálogo</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance">Editar <?= e($producto['nombre']) ?></h1>
</section>

<!-- 2-Column Form Layout -->
<form method="post" action="<?= url('inventario/editar/' . (int) $producto['id']) ?>" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  <?= csrf_field() ?>

  <!-- Left Column: Product Info + Images -->
  <div class="lg:col-span-7 flex flex-col gap-gutter-lg">

    <!-- Card 1: Información general -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Información del producto</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="codigo_barras" class="font-body text-label-sm text-on-surface-variant">Código de barras</label>
          <input id="codigo_barras" name="codigo_barras" type="text" required maxlength="64" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0" value="<?= e($producto['codigo_barras']) ?>">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="nombre" class="font-body text-label-sm text-on-surface-variant">Nombre</label>
          <input id="nombre" name="nombre" type="text" required maxlength="150" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0" value="<?= e($producto['nombre']) ?>">
        </div>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <label for="descripcion" class="font-body text-label-sm text-on-surface-variant">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="1000" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface focus:border-primary focus:ring-0"><?= e($producto['descripcion'] ?? '') ?></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="liga_id" class="font-body text-label-sm text-on-surface-variant">Liga</label>
          <select id="liga_id" name="liga_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php foreach ($ligas as $liga): ?>
              <option value="<?= (int) $liga['id'] ?>" <?= (int) $liga['id'] === (int) $producto['liga_id'] ? 'selected' : '' ?>><?= e($liga['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="categoria_id" class="font-body text-label-sm text-on-surface-variant">Categoría</label>
          <select id="categoria_id" name="categoria_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php foreach ($categorias as $categoria): ?>
              <option value="<?= (int) $categoria['id'] ?>" <?= (int) $categoria['id'] === (int) $producto['categoria_id'] ? 'selected' : '' ?>><?= e($categoria['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="variante" class="font-body text-label-sm text-on-surface-variant">Variante</label>
          <select id="variante" name="variante" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
            <?php $var = (string) ($producto['variante'] ?? 'local'); ?>
            <option value="local" <?= $var === 'local' ? 'selected' : '' ?>>Local</option>
            <option value="visitante" <?= $var === 'visitante' ? 'selected' : '' ?>>Visitante</option>
            <option value="unica" <?= $var === 'unica' ? 'selected' : '' ?>>Única (Esports)</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Card 2: Imágenes del jersey -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Imágenes del jersey</h2>

      <!-- Front Image -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-body text-label-sm text-on-surface-variant">Reemplazar imagen frontal</span>
          <label for="imagen_archivo" class="cursor-pointer flex items-center justify-between gap-gutter-sm bg-surface-container-low border border-outline-variant hover:border-outline rounded-md px-gutter-md py-gutter-xs transition-colors duration-state-change">
            <span class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface min-w-0">
              <span class="material-symbols-outlined text-title-md text-primary flex-shrink-0" aria-hidden="true">upload_file</span>
              <span id="front-file-label" class="truncate">Seleccionar archivo</span>
            </span>
            <span class="font-body text-label-sm text-on-surface-variant flex-shrink-0">Explorar</span>
            <input id="imagen_archivo" name="imagen_archivo" type="file" accept=".webp,.png,.jpg,.jpeg" class="sr-only">
          </label>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="imagen" class="font-body text-label-sm text-on-surface-variant">Archivo frontal actual</label>
          <input id="imagen" name="imagen" type="text" maxlength="255" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0" value="<?= e($producto['imagen'] ?? '') ?>">
        </div>
      </div>

      <!-- Back Image -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-body text-label-sm text-on-surface-variant">Reemplazar imagen de espalda</span>
          <label for="espalda_archivo" class="cursor-pointer flex items-center justify-between gap-gutter-sm bg-surface-container-low border border-outline-variant hover:border-outline rounded-md px-gutter-md py-gutter-xs transition-colors duration-state-change">
            <span class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-on-surface min-w-0">
              <span class="material-symbols-outlined text-title-md text-primary flex-shrink-0" aria-hidden="true">upload_file</span>
              <span id="back-file-label" class="truncate">Seleccionar archivo</span>
            </span>
            <span class="font-body text-label-sm text-on-surface-variant flex-shrink-0">Explorar</span>
            <input id="espalda_archivo" name="espalda_archivo" type="file" accept=".webp,.png,.jpg,.jpeg" class="sr-only">
          </label>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="imagen_espalda" class="font-body text-label-sm text-on-surface-variant">Archivo de espalda actual</label>
          <input id="imagen_espalda" name="imagen_espalda" type="text" maxlength="255" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0" value="<?= e($producto['imagen_espalda'] ?? '') ?>">
        </div>
      </div>
    </section>

  </div>

  <!-- Right Column: Preview + Pricing + Actions -->
  <div class="lg:col-span-5 flex flex-col gap-gutter-lg">

    <!-- Preview -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Vista previa actual</h2>

      <?php
        // Extraer nombre base de la imagen frontal (sin extensión ni prefijo "camiseta-")
        $frontImg = (string) ($producto['imagen'] ?? 'placeholder.webp');
        
        // Usar imagen_espalda directamente si existe en la BD
        $backImg = (string) ($producto['imagen_espalda'] ?? '');
        
        // Si no hay imagen_espalda, intentar construirla automáticamente desde la frontal
        if (empty($backImg)) {
          $imagenBase = basename($frontImg, '.png');
          $imagenBase = basename($imagenBase, '.webp');
          $imagenBase = basename($imagenBase, '.jpg');
          $imagenBase = basename($imagenBase, '.jpeg');
          
          // Si comienza con "camiseta-", extraer el nombre para construir la espalda
          if (strpos($imagenBase, 'camiseta-') === 0) {
            $imagenBase = substr($imagenBase, 9); // quitar "camiseta-"
            $backImg = 'espaldas/espalda-' . $imagenBase . '.webp';
          } else {
            $backImg = '';
          }
        }
        
        // Verificar que el archivo exista
        $backImgExists = !empty($backImg) && file_exists(__DIR__ . '/../../../public/assets/img/' . $backImg);
      ?>

      <div class="grid grid-cols-2 gap-gutter-sm">
        <div class="aspect-square rounded-lg bg-surface-container-low border border-outline-variant p-gutter-sm flex flex-col items-center justify-center gap-gutter-xs">
          <img src="<?= url('assets/img/' . e($frontImg)) ?>" alt="Frente <?= e($producto['nombre']) ?>" class="w-full h-full object-contain">
        </div>
        <div class="aspect-square rounded-lg bg-surface-container-low border border-outline-variant p-gutter-sm flex flex-col items-center justify-center gap-gutter-xs">
          <?php if ($backImgExists): ?>
            <img src="<?= url('assets/img/' . e($backImg)) ?>" alt="Espalda <?= e($producto['nombre']) ?>" class="w-full h-full object-contain">
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center text-on-surface-variant">
              <span class="font-body text-label-sm text-center">Sin imagen de espalda</span>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Precio, costo y personalización -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Precio y opciones</h2>

      <div class="grid grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="precio" class="font-body text-label-sm text-on-surface-variant">Precio (MXN)</label>
          <input id="precio" name="precio" type="number" min="0" step="0.01" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0" value="<?= e((string) $producto['precio']) ?>">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="costo" class="font-body text-label-sm text-on-surface-variant">Costo (MXN)</label>
          <input id="costo" name="costo" type="number" min="0" step="0.01" class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0" value="<?= e((string) $producto['costo']) ?>">
        </div>
      </div>

      <label class="inline-flex items-center gap-gutter-sm cursor-pointer pt-gutter-xs">
        <input name="personalizable" type="checkbox" value="1" <?= (int) $producto['personalizable'] === 1 ? 'checked' : '' ?> class="w-4 h-4 rounded bg-surface-container-low border-outline-variant text-primary focus:ring-0">
        <span class="font-body text-body-sm text-on-surface">Permite nombre y dorsal</span>
      </label>
    </section>

    <!-- Actions -->
    <div class="flex flex-col gap-gutter-sm">
      <p id="edit-toast" class="hidden bg-success/10 border border-success/40 rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm text-success">Cambios guardados correctamente.</p>

      <button type="submit" class="w-full bg-primary text-on-primary py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Guardar cambios</button>

      <a href="<?= url('inventario/stock/' . (int) $producto['id']) ?>" class="w-full text-center py-gutter-xs rounded-md border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">Editar stock por talla</a>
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
