<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout — SportVibes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Commissioner:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="icon" type="image/jpeg" href="<?= url('assets/img/favicon.jpg') ?>">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: {
      colors: { 'primary':'#C8FF3D','on-primary':'#151F00','surface':'#0B0E16','surface-container-low':'#111726','surface-container':'#141B2A','surface-container-high':'#293040','on-surface':'#F6F8FC','on-surface-variant':'#A4ABBF','outline':'#575E70','outline-variant':'#293040','secondary':'#99B658' },
      borderRadius: { 'sm':'6px','DEFAULT':'12px','md':'12px','lg':'16px','xl':'20px','full':'9999px' },
      spacing: { 'gutter-xs':'4px','gutter-sm':'8px','gutter-md':'16px','gutter-lg':'24px','gutter-xl':'32px','section':'48px' },
      fontFamily: { 'display':['"Barlow Condensed"','sans-serif'],'headline':['"Barlow Condensed"','sans-serif'],'title':['"Commissioner"','sans-serif'],'body':['"Commissioner"','sans-serif'],'label':['"Barlow Condensed"','sans-serif'],'mono':['"Fragment Mono"','monospace'] },
    } }
  };
  </script>
  <link rel="stylesheet" href="<?= asset_url('css/estilos.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/estilos-v2.css') ?>">
  <script src="<?= asset_url('js/app-v2.js') ?>" defer></script>
  <script src="<?= asset_url('js/app.js') ?>" defer></script>
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col v2">

<!-- Header sticky minimalista -->
<header class="sticky top-0 z-30 bg-surface-container-low border-b border-outline-variant">
  <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">
    <a href="<?= url() ?>" class="font-display text-headline-md uppercase tracking-wider text-on-surface flex items-center gap-gutter-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
      <span class="w-2.5 h-6 bg-primary rounded-sm inline-block" aria-hidden="true"></span>
      <span>SportVibes</span>
    </a>
    <a href="<?= url('carrito') ?>" class="inline-flex items-center gap-gutter-xs border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
      <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
      <span>Volver al carrito</span>
    </a>
  </div>
</header>

<main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
  <!-- Indicador de 3 pasos -->
  <section class="flex flex-col gap-gutter-md">
    <nav aria-label="Progreso del checkout" class="grid grid-cols-3 gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-lg p-gutter-sm">
      <div class="flex items-center gap-gutter-sm bg-surface-container border border-primary rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-body text-label-sm tabular-nums">1</span>
        <span class="font-body text-body-sm text-on-surface">Dirección</span>
      </div>
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-body text-label-sm tabular-nums">2</span>
        <span class="font-body text-body-sm text-on-surface-variant">Pago</span>
      </div>
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-body text-label-sm tabular-nums">3</span>
        <span class="font-body text-body-sm text-on-surface-variant">Confirmación</span>
      </div>
    </nav>
  </section>

  <!-- Layout 2 columnas: Formulario + Resumen -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <!-- Izquierda: Formulario -->
    <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
      <?php if ($direcciones !== []): ?>
        <!-- Panel de direcciones guardadas (oculto por defecto) -->
        <div id="saved-addresses-panel" class="hidden flex-col gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg">
          <div class="flex items-center justify-between gap-gutter-md">
            <h2 class="font-headline text-headline-md uppercase text-on-surface">Tus direcciones</h2>
            <button id="toggle-new-form" type="button" class="font-body text-label-sm text-primary hover:underline">+ Agregar nueva</button>
          </div>
          <form method="get" action="<?= url('checkout/pago') ?>" class="flex flex-col gap-gutter-md">
            <?php foreach ($direcciones as $indice => $direccion): ?>
              <label class="flex items-start gap-gutter-md bg-surface-container border border-primary rounded-lg p-gutter-md cursor-pointer">
                <input type="radio" name="direccion" value="<?= (int) $direccion['id'] ?>" <?= $indice === 0 ? 'checked' : '' ?> required class="mt-1 text-primary bg-surface-container-low border-outline focus:ring-primary">
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-title text-title-md text-on-surface"><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant"><?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?> · <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?></span>
                  <?php if (($direccion['referencia'] ?? '') !== ''): ?>
                    <span class="font-body text-body-sm text-on-surface-variant">Referencia: <?= e($direccion['referencia']) ?></span>
                  <?php endif; ?>
                </div>
              </label>
            <?php endforeach; ?>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">
              <span>Continuar al pago</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>
          </form>
        </div>
      <?php endif; ?>

      <!-- Formulario de dirección (abierto por defecto) -->
      <form id="address-form" method="post" action="<?= url('direcciones') ?>" class="flex flex-col gap-gutter-md bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg">
        <?= csrf_field() ?>
        <div class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md uppercase text-on-surface">Captura tu dirección de entrega</h2>
          <p class="font-body text-body-sm text-on-surface-variant">La guardaremos para tus próximos pedidos.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md">
          <div class="sm:col-span-8 flex flex-col gap-gutter-xs">
            <label for="calle" class="font-body text-label-sm text-on-surface-variant">Calle</label>
            <input id="calle" type="text" name="calle" required placeholder="Ej. Av. Reforma" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          </div>
          <div class="sm:col-span-4 flex flex-col gap-gutter-xs">
            <label for="numero_ext" class="font-body text-label-sm text-on-surface-variant">Número exterior</label>
            <input id="numero_ext" type="text" name="numero_ext" placeholder="Ej. 220" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md">
          <div class="sm:col-span-8 flex flex-col gap-gutter-xs">
            <label for="colonia" class="font-body text-label-sm text-on-surface-variant">Colonia</label>
            <input id="colonia" type="text" name="colonia" required placeholder="Ej. Juárez" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          </div>
          <div class="sm:col-span-4 flex flex-col gap-gutter-xs">
            <label for="codigo_postal" class="font-body text-label-sm text-on-surface-variant">Código postal</label>
            <input id="codigo_postal" type="text" name="codigo_postal" inputmode="numeric" maxlength="5" required placeholder="06600" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0" pattern="\d{5}">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="ciudad" class="font-body text-label-sm text-on-surface-variant">Ciudad o alcaldía</label>
            <input id="ciudad" type="text" name="ciudad" required placeholder="Ej. Cuauhtémoc" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="estado" class="font-body text-label-sm text-on-surface-variant">Estado</label>
            <input id="estado" type="text" name="estado" required placeholder="Ej. Ciudad de México" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="referencia" class="font-body text-label-sm text-on-surface-variant">Referencia (opcional)</label>
          <input id="referencia" type="text" name="referencia" placeholder="Ej. Portón negro junto a la farmacia" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          <span>Guardar y continuar al pago</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </button>
      </form>
    </div>

    <!-- Derecha: Resumen del pedido (sticky) -->
    <aside aria-label="Resumen de tu pedido" class="lg:col-span-5 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md sticky top-28">
      <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
        <h2 class="font-headline text-headline-md uppercase text-on-surface">Tu pedido</h2>
        <span class="font-body text-label-sm text-on-surface-variant tabular-nums"><?= count($items) ?> <?= count($items) === 1 ? 'artículo' : 'artículos' ?></span>
      </div>

      <ul class="flex flex-col gap-gutter-md border-b border-outline-variant pb-gutter-md">
        <?php foreach ($items as $item): ?>
          <li class="flex items-center gap-gutter-md">
            <div class="w-16 h-16 rounded-md bg-surface-container-low border border-outline-variant p-gutter-xs flex-shrink-0 flex items-center justify-center">
              <?php if (!empty($item['imagen'])): ?>
                <img src="<?= asset_url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-full h-full object-contain">
              <?php else: ?>
                <span class="material-symbols-outlined text-title-md text-on-surface-variant" aria-hidden="true">checkroom</span>
              <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
              <p class="font-title text-title-md text-on-surface truncate"><?= e($item['nombre']) ?></p>
              <p class="font-body text-body-sm text-on-surface-variant">Talla: <?= e($item['talla']) ?> · Cant. <?= (int) $item['cantidad'] ?></p>
            </div>
            <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero((float) $item['precio'] * (int) $item['cantidad']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between font-body text-body-md text-on-surface-variant">
          <span>Subtotal</span>
          <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero($subtotal) ?></span>
        </div>
        <div class="flex items-center justify-between font-body text-body-md text-on-surface-variant">
          <span>Envío fijo en México</span>
          <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero($envio) ?></span>
        </div>
        <div class="flex items-center justify-between pt-gutter-sm border-t border-outline-variant">
          <span class="font-title text-title-md text-on-surface">Total</span>
          <span class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary tabular-nums"><?= dinero($total) ?></span>
        </div>
      </div>

      <div class="flex items-center gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-sm">
        <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">lock</span>
        <p class="font-body text-body-sm text-on-surface-variant">Pasarela simulada segura · Recibirás tu número de guía al confirmar.</p>
      </div>
    </aside>
  </section>
</main>

<!-- Footer -->
<footer class="border-t border-outline-variant bg-surface-container-low py-gutter-lg mt-section">
  <div class="max-w-7xl mx-auto px-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
    <p class="font-body text-body-sm text-on-surface-variant">SportVibes · Jerseys oficiales de fútbol y Esports</p>
    <div class="flex items-center gap-gutter-lg">
      <a href="<?= url('soporte') ?>" class="font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
        <span>Soporte</span>
      </a>
      <span class="text-on-surface-variant">·</span>
      <a href="#envios" class="font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
        <span>Envíos en México</span>
      </a>
    </div>
  </div>
</footer>

<script>
  (function () {
    const savedPanel = document.getElementById('saved-addresses-panel');
    const addressForm = document.getElementById('address-form');
    const toggleNewForm = document.getElementById('toggle-new-form');

    // Si hay direcciones guardadas, mostrarlas por defecto
    <?php if ($direcciones !== []): ?>
      savedPanel.classList.remove('hidden');
      savedPanel.classList.add('flex');
      addressForm.classList.add('hidden');
      addressForm.classList.remove('flex');
    <?php endif; ?>

    // Toggle para mostrar formulario nuevo
    if (toggleNewForm) {
      toggleNewForm.addEventListener('click', () => {
        savedPanel.classList.toggle('hidden');
        savedPanel.classList.toggle('flex');
        addressForm.classList.toggle('hidden');
        addressForm.classList.toggle('flex');
      });
    }
  })();
</script>
</body>
</html>
<?php exit; // NO incluir layout.php
