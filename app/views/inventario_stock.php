<!-- Breadcrumb -->
<nav class="flex items-center gap-gutter-xs font-body text-body-sm mb-gutter-lg" aria-label="Ruta de navegación">
  <a href="<?= url('inventario') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Inventario</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant">Existencias</span>
</nav>

<!-- Page Header -->
<section class="flex flex-col gap-gutter-xs mb-gutter-lg">
  <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Control de stock</p>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance">Existencias por talla</h1>
</section>

<!-- 2-Column Layout -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

  <!-- Left: Product Summary Card -->
  <aside class="lg:col-span-4 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    
    <div class="w-full aspect-square rounded-lg bg-surface-container-low border border-outline-variant p-gutter-md flex items-center justify-center overflow-hidden">
      <img src="<?= url('assets/img/' . e((string) ($producto['imagen'] ?? 'placeholder.webp'))) ?>" alt="<?= e($producto['nombre']) ?>" class="w-full h-full object-contain">
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <h2 class="font-headline text-headline-md uppercase text-on-surface"><?= e($producto['nombre']) ?></h2>
      <p class="font-body text-body-sm text-on-surface-variant tabular-nums"><?= e($producto['codigo_barras']) ?> · <?= $liga ? e($liga['nombre']) : '—' ?></p>
    </div>

    <div class="border-t border-outline-variant pt-gutter-md flex items-baseline justify-between gap-gutter-sm">
      <span class="font-body text-body-sm text-on-surface-variant">Total disponible</span>
      <span id="total-stock" class="font-body text-headline-md text-primary tabular-nums"><?= $total ?> piezas</span>
    </div>

  </aside>

  <!-- Right: Size Stock Editor -->
  <form id="stock-form" method="post" action="<?= url('inventario/stock/' . (int) $producto['id']) ?>" class="lg:col-span-8 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <?= csrf_field() ?>

    <div class="flex items-center justify-between gap-gutter-sm">
      <h2 class="font-headline text-headline-md uppercase text-on-surface">Ajustar cantidades</h2>
      <span class="font-body text-label-sm text-on-surface-variant"><?= count($tallas) ?> tallas</span>
    </div>

    <div class="flex flex-col gap-gutter-sm">
      <?php foreach ($tallas as $talla): 
        $cantidad = (int) $talla['existencias'];
        $sinStock = $cantidad === 0;
      ?>
        <div class="bg-surface-container-low border border-outline-variant rounded-lg px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-md">
          
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-md bg-surface-container border border-outline-variant flex items-center justify-center font-headline text-title-md text-on-surface"><?= e($talla['etiqueta']) ?></span>
            <div class="flex flex-col">
              <span class="font-body text-body-md text-on-surface">Talla <?= e($talla['etiqueta']) ?></span>
              <?php if ($sinStock): ?>
                <span class="font-body text-label-sm text-warning">Sin stock</span>
              <?php endif; ?>
            </div>
          </div>

          <div class="flex items-center gap-gutter-xs">
            <button type="button" class="btn-dec w-9 h-9 rounded-md border border-outline-variant bg-surface-container text-on-surface hover:border-outline flex items-center justify-center transition-colors duration-state-change" aria-label="Disminuir Talla <?= e($talla['etiqueta']) ?>">−</button>
            
            <input id="stock_<?= (int) $talla['id'] ?>" type="number" name="stock_<?= (int) $talla['id'] ?>" min="0" max="9999" value="<?= $cantidad ?>" aria-label="Cantidad Talla <?= e($talla['etiqueta']) ?>" class="size-input w-20 bg-surface-container border border-outline-variant rounded-md px-gutter-sm py-gutter-xs font-body text-body-md text-on-surface text-center tabular-nums focus:border-primary focus:ring-0">
            
            <button type="button" class="btn-inc w-9 h-9 rounded-md border border-outline-variant bg-surface-container text-on-surface hover:border-outline flex items-center justify-center transition-colors duration-state-change" aria-label="Aumentar Talla <?= e($talla['etiqueta']) ?>">+</button>
          </div>

        </div>
      <?php endforeach; ?>
    </div>

    <p id="stock-toast" class="hidden bg-success/10 border border-success/40 rounded-lg px-gutter-md py-gutter-sm font-body text-body-sm text-success">Existencias actualizadas correctamente.</p>

    <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-xs">
      <a href="<?= url('inventario') ?>" class="px-gutter-md py-gutter-sm rounded-md border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Volver al inventario</a>
      <button type="submit" class="bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Actualizar existencias</button>
    </div>

  </form>

</section>

<script>
  (function () {
    const form = document.getElementById('stock-form');
    const totalEl = document.getElementById('total-stock');
    const toast = document.getElementById('stock-toast');

    function updateTotal() {
      const sum = Array.from(document.querySelectorAll('.size-input')).reduce(function (acc, inp) {
        return acc + Math.max(0, Number(inp.value) || 0);
      }, 0);
      totalEl.textContent = sum + ' piezas';
    }

    form.addEventListener('click', function (e) {
      const dec = e.target.closest('.btn-dec');
      const inc = e.target.closest('.btn-inc');
      if (!dec && !inc) return;

      e.preventDefault();
      const row = e.target.closest('div').parentElement;
      const input = row.querySelector('.size-input');
      const current = Math.max(0, Number(input.value) || 0);
      input.value = String(inc ? current + 1 : Math.max(0, current - 1));
      updateTotal();
    });

    form.addEventListener('input', updateTotal);

    form.addEventListener('submit', function (e) {
      // Allow form submission, toast will show after page refresh if needed
      toast.classList.remove('hidden');
    });
  })();
</script>
