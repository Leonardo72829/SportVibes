<!-- Breadcrumb -->
<nav aria-label="Ruta de navegación" class="flex items-center gap-gutter-xs font-body text-body-sm">
  <a href="<?= url('pedidos') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Mis pedidos</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant tabular-nums"><?= e($pedido['numero_pedido']) ?></span>
</nav>

<!-- Order Title Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md mt-gutter-xl mb-gutter-xl">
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
      $dt = DateTime::createFromFormat('Y-m-d H:i:s', $pedido['fecha_pedido'], new DateTimeZone('UTC'));
      if ($dt) {
        $dt->setTimezone(new DateTimeZone('America/Mexico_City'));
        echo $dt->format('d/m/Y H:i');
      } else {
        echo e($pedido['fecha_pedido']);
      }
    ?></p>
  </div>
</section>

<!-- Main 2-Column Layout -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

  <!-- Left Column: Artículos + Seguimiento -->
  <div class="lg:col-span-8 flex flex-col gap-gutter-lg">

    <!-- Artículos -->
    <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Artículos</h2>

      <div class="bg-surface-container-low border border-outline-variant rounded-lg overflow-hidden">
        <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-md py-gutter-xs border-b border-outline-variant font-body text-label-sm uppercase tracking-wider text-on-surface-variant">
          <span class="col-span-5">Producto</span>
          <span class="col-span-1 text-center">Talla</span>
          <span class="col-span-3">Personalización</span>
          <span class="col-span-1 text-center">Cant.</span>
          <span class="col-span-2 text-right">Precio</span>
        </div>

        <?php foreach ($items as $item): ?>
          <div class="px-gutter-md py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center border-b border-outline-variant last:border-b-0">
            <div class="md:col-span-5 flex items-center gap-gutter-sm min-w-0">
              <div class="w-12 h-12 rounded-lg bg-surface-container border border-outline-variant p-1 flex-shrink-0 flex items-center justify-center overflow-hidden">
                <?php if (!empty($item['imagen'])): ?>
                  <img src="<?= asset_url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-full h-full object-cover" loading="lazy">
                <?php else: ?>
                  <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">shopping_bag</span>
                <?php endif; ?>
              </div>
              <span class="font-body text-body-md text-on-surface truncate"><?= e($item['nombre']) ?></span>
            </div>

            <span class="md:col-span-1 md:text-center font-body text-body-sm text-on-surface-variant"><?= e($item['talla']) ?></span>

            <span class="md:col-span-3 font-body text-body-sm text-on-surface-variant tabular-nums">
              <?php if ($item['nombre_personalizado'] || $item['dorsal'] !== null): ?>
                <?= e($item['nombre_personalizado'] ?? '—') ?> · #<?= e($item['dorsal'] ?? '—') ?>
              <?php else: ?>
                —
              <?php endif; ?>
            </span>

            <span class="md:col-span-1 md:text-center font-body text-body-sm text-on-surface tabular-nums"><?= (int) $item['cantidad'] ?></span>

            <span class="md:col-span-2 md:text-right font-body text-body-md text-on-surface tabular-nums"><?= dinero((float) $item['precio_unitario'] * (int) $item['cantidad']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Seguimiento -->
    <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Seguimiento</h2>

      <!-- Stepper Horizontal -->
      <div class="flex items-center justify-between gap-gutter-sm w-full overflow-x-auto pb-gutter-sm">
        <?php 
          $estados = [
            ['key' => 'pagado', 'label' => 'Pagado'],
            ['key' => 'en_preparacion', 'label' => 'En preparación'],
            ['key' => 'enviado', 'label' => 'Enviado'],
            ['key' => 'entregado', 'label' => 'Entregado']
          ];
          $estadosCompletados = array_map(fn($h) => $h['estado'], $historial);
          $estadoActual = end($estadosCompletados) ?: null;
        ?>
        <?php foreach ($estados as $idx => $state): 
          $isCompleted = in_array($state['key'], $estadosCompletados);
          $isCurrent = $state['key'] === $estadoActual;
          $fechaEvento = null;
          
          foreach ($historial as $evento) {
            if ($evento['estado'] === $state['key']) {
              $fechaEvento = $evento['fecha'];
              break;
            }
          }
        ?>
          <div class="flex flex-col items-center gap-gutter-xs flex-1 min-w-max md:min-w-0">
            <!-- Paso -->
            <div class="flex items-center w-full gap-gutter-xs">
              <!-- Círculo -->
              <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-label text-label-sm <?= $isCompleted ? ($isCurrent ? 'bg-primary text-on-primary ring-2 ring-primary/40' : 'bg-success text-on-success') : 'bg-surface-container-low border-2 border-outline-variant text-on-surface-variant' ?>">
                <?php if ($isCompleted): ?>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                <?php else: ?>
                  <?= $idx + 1 ?>
                <?php endif; ?>
              </div>
              
              <!-- Línea conectora (excepto el último) -->
              <?php if ($idx < count($estados) - 1): ?>
                <div class="flex-1 h-1 <?= in_array($estados[$idx + 1]['key'], $estadosCompletados) ? 'bg-success' : 'bg-outline-variant' ?>"></div>
              <?php endif; ?>
            </div>
            
            <!-- Etiqueta y fecha -->
            <div class="text-center">
              <p class="font-body text-label-sm text-on-surface"><?= $state['label'] ?></p>
              <?php if ($fechaEvento): ?>
                <p class="font-body text-body-sm text-on-surface-variant tabular-nums"><?php 
                  $dt = DateTime::createFromFormat('Y-m-d H:i:s', $fechaEvento, new DateTimeZone('UTC'));
                  if ($dt) {
                    $dt->setTimezone(new DateTimeZone('America/Mexico_City'));
                    echo $dt->format('d/m H:i');
                  } else {
                    echo e($fechaEvento);
                  }
                ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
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
          <br><span class="font-body text-label-sm text-on-surface-variant">Ref: <?= e($pedido['referencia']) ?></span>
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
<div id="inquiry-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/80 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="inquiry-title">
  <div class="bg-surface-container border border-outline-variant rounded-xl max-w-md w-full p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md">
      <div>
        <p class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Soporte de pedido</p>
        <h2 id="inquiry-title" class="font-headline text-headline-md uppercase text-on-surface tabular-nums"><?= e($pedido['numero_pedido']) ?></h2>
      </div>
      <button type="button" id="inquiry-close" aria-label="Cerrar" class="w-9 h-9 rounded-md border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface">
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

      <p id="inquiry-toast" class="hidden font-body text-body-sm text-success">Consulta enviada. Te responderemos en la sección de Consultas.</p>

      <div class="flex justify-end gap-gutter-sm">
        <button type="button" id="inquiry-cancel" class="px-gutter-md py-gutter-xs rounded-md border border-outline-variant font-body text-body-sm text-on-surface-variant">Cancelar</button>
        <button type="submit" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary">Enviar consulta</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('inquiry-modal');
    const toast = document.getElementById('inquiry-toast');
    const msg = document.getElementById('inquiry-msg');

    document.getElementById('open-inquiry').addEventListener('click', function () {
      toast.classList.add('hidden');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    });

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    document.getElementById('inquiry-close').addEventListener('click', closeModal);
    document.getElementById('inquiry-cancel').addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });

    document.getElementById('inquiry-form').addEventListener('submit', function (e) {
      e.preventDefault();
      
      if (!msg.value.trim()) return;

      toast.classList.remove('hidden');
      msg.value = '';

      // El formulario se envía normalmente via POST
      // setTimeout para mostrar el toast antes de la redirección
      setTimeout(() => {
        this.submit();
      }, 500);
    });
  })();
</script>
