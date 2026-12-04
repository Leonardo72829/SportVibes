<!-- Breadcrumb -->
<nav aria-label="Ruta de navegación" class="flex items-center gap-gutter-xs font-body text-body-sm mb-gutter-xl">
  <a href="<?= url('pedidos') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Mis pedidos</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant tabular-nums"><?= e($pedido['numero_pedido']) ?></span>
</nav>

<!-- Order Title Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Detalle del pedido</p>
    <div class="flex flex-wrap items-center gap-gutter-sm">
      <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface tabular-nums" data-design-text-token="headline-lg"><?= e($pedido['numero_pedido']) ?></h1>
      <?php 
        $estadoDisplay = [
          'pagado' => 'Pagado',
          'en_preparacion' => 'En preparación',
          'enviado' => 'En camino',
          'entregado' => 'Entregado'
        ][$pedido['estado']] ?? ucfirst(str_replace('_', ' ', $pedido['estado']));
        $colorEstado = match($pedido['estado']) {
          'entregado' => 'success',
          'enviado', 'en_preparacion' => 'warning',
          default => 'primary'
        };
      ?>
      <span class="inline-flex items-center px-gutter-md py-1 rounded-full border border-<?= $colorEstado ?>/40 bg-<?= $colorEstado ?>/10 font-body text-label-sm text-<?= $colorEstado ?>">
        <?= $estadoDisplay ?>
      </span>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm">Realizado el <?php 
      $dt = DateTime::createFromFormat('Y-m-d H:i:s', $pedido['fecha_pedido']);
      echo ($dt ? $dt->format('d/m/Y H:i') : e($pedido['fecha_pedido']));
    ?></p>
  </div>
</section>

<!-- Main 2-Column Layout -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start mb-gutter-xl">

  <!-- Left Column: Artículos + Seguimiento -->
  <div class="lg:col-span-8 flex flex-col gap-gutter-lg">

    <!-- Artículos -->
    <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Artículos</h2>

      <?php foreach ($items as $item): ?>
        <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-md">
          <div class="flex gap-gutter-md items-start">
            <?php if (!empty($item['imagen'])): ?>
              <div class="w-16 h-16 rounded-lg bg-surface-container border border-outline-variant p-1 flex-shrink-0 flex items-center justify-center overflow-hidden">
                <img src="<?= asset_url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-full h-full object-cover" loading="lazy">
              </div>
            <?php endif; ?>
            <div class="flex flex-col gap-gutter-xs flex-1">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Producto</span>
              <span class="font-body text-body-md text-on-surface"><?= e($item['nombre']) ?></span>
            </div>
          </div>
          
          <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Talla</span>
              <span class="font-body text-body-sm text-on-surface"><?= e($item['talla']) ?></span>
            </div>
            
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Personalización</span>
              <span class="font-body text-body-sm text-on-surface">
                <?php if ($item['nombre_personalizado'] || $item['dorsal'] !== null): ?>
                  <?= e($item['nombre_personalizado'] ?? '—') ?> #<?= e($item['dorsal'] ?? '—') ?>
                <?php else: ?>
                  —
                <?php endif; ?>
              </span>
            </div>
            
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Cantidad</span>
              <span class="font-body text-body-sm text-on-surface tabular-nums"><?= (int) $item['cantidad'] ?></span>
            </div>
            
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Precio</span>
              <span class="font-body text-body-sm text-on-surface tabular-nums"><?= dinero((float) $item['precio_unitario'] * (int) $item['cantidad']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Seguimiento -->
    <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Seguimiento</h2>

      <ol class="flex flex-col gap-gutter-md border-l-2 border-primary/40 pl-gutter-lg ml-gutter-xs">
        <?php 
          $completedStates = array_map(fn($h) => $h['estado'], $historial);
        ?>
        <?php foreach ($historial as $evento): 
          $isCompleted = in_array($evento['estado'], $completedStates);
          $color = $evento['estado'] === 'entregado' ? 'success' : 'primary';
        ?>
          <li class="relative flex flex-wrap items-center justify-between gap-gutter-xs">
            <span class="w-2.5 h-2.5 rounded-full bg-<?= $color ?> absolute -left-[23px]" aria-hidden="true"></span>
            <span class="font-body text-body-md text-on-surface"><?= [
              'pagado' => 'Pagado',
              'en_preparacion' => 'En preparación',
              'enviado' => 'Enviado',
              'entregado' => 'Entregado'
            ][$evento['estado']] ?? ucfirst(str_replace('_', ' ', $evento['estado'])) ?></span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php 
              $dt = DateTime::createFromFormat('Y-m-d H:i:s', $evento['fecha']);
              echo ($dt ? $dt->format('d/m/Y H:i') : e($evento['fecha']));
            ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>

  </div>

  <!-- Right Column: Entrega y pago -->
  <aside class="lg:col-span-4 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Entrega y pago</h2>

    <div class="flex flex-col gap-gutter-xs bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md">
      <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Dirección de envío</span>
      <p class="font-body text-body-sm text-on-surface text-pretty">
        <?= e($pedido['calle']) ?> <?= e($pedido['numero_ext'] ?? '') ?>, 
        <?= e($pedido['colonia']) ?>, 
        <?= e($pedido['codigo_postal']) ?> 
        <?= e($pedido['ciudad']) ?>, 
        <?= e($pedido['estado']) ?>
        <?php if ($pedido['referencia'] !== null): ?>
          <br><span class="text-label-sm">Ref: <?= e($pedido['referencia']) ?></span>
        <?php endif; ?>
      </p>
    </div>

    <div class="flex flex-col gap-gutter-sm border-b border-outline-variant pb-gutter-md font-body text-body-sm">
      <?php if ($pedido['numero_guia'] !== null): ?>
        <div class="flex items-center justify-between gap-gutter-sm">
          <span class="text-on-surface-variant">Guía</span>
          <span class="text-on-surface tabular-nums"><?= e($pedido['numero_guia']) ?></span>
        </div>
      <?php endif; ?>
      <div class="flex items-center justify-between gap-gutter-sm">
        <span class="text-on-surface-variant">Subtotal</span>
        <span class="text-on-surface tabular-nums"><?= dinero((float) $pedido['total'] - 99) ?></span>
      </div>
      <div class="flex items-center justify-between gap-gutter-sm">
        <span class="text-on-surface-variant">Envío</span>
        <span class="text-on-surface tabular-nums">$99.00 MXN</span>
      </div>
    </div>

    <div class="flex items-baseline justify-between gap-gutter-sm">
      <span class="font-body text-title-md text-on-surface">Total</span>
      <span class="font-body text-headline-md text-primary tabular-nums"><?= dinero((float) $pedido['total']) ?></span>
    </div>

    <p class="font-body text-label-sm text-on-surface-variant tabular-nums">Pago aprobado</p>

    <button type="button" id="open-inquiry" class="w-full py-gutter-sm rounded-md border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change">Hacer una consulta</button>
  </aside>

</section>

<!-- Modal: Hacer una consulta -->
<dialog id="inquiry-modal" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-md w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Soporte de pedido</span>
        <h2 class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md"><?= e($pedido['numero_pedido']) ?></h2>
      </div>
      <button type="button" id="inquiry-close" aria-label="Cerrar" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <form id="inquiry-form" method="post" action="<?= url('consultas') ?>" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>
      <input type="hidden" name="pedido_id" value="<?= (int) $pedido['id'] ?>">

      <div class="flex flex-col gap-gutter-xs">
        <label for="inquiry-msg" class="font-body text-label-sm text-on-surface-variant">¿En qué podemos ayudarte con este pedido?</label>
        <textarea id="inquiry-msg" name="mensaje" rows="3" required minlength="10" maxlength="2000" placeholder="Describe tu duda o comentario..." class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0"></textarea>
      </div>

      <div class="flex justify-end gap-gutter-sm">
        <button type="button" id="inquiry-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Enviar consulta</button>
      </div>
    </form>
  </div>
</dialog>

<script>
  (function () {
    const modal = document.getElementById('inquiry-modal');
    
    document.getElementById('open-inquiry').addEventListener('click', function () {
      modal.showModal();
    });

    document.getElementById('inquiry-close').addEventListener('click', () => modal.close());
    document.getElementById('inquiry-cancel').addEventListener('click', () => modal.close());

    document.getElementById('inquiry-form').addEventListener('submit', function (e) {
      // Permitir envío normal via POST
      // El servidor redirige a la sección de consultas
    });
  })();
</script>
