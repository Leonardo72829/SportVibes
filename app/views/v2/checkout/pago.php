<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout Paso 2: Pago — SportVibes</title>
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
    <a href="<?= url('checkout') ?>" class="inline-flex items-center gap-gutter-xs border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
      <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
      <span>Cambiar dirección</span>
    </a>
  </div>
</header>

<main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
  <!-- Indicador de 3 pasos (Paso 2 activo) -->
  <section class="flex flex-col gap-gutter-md">
    <nav aria-label="Progreso del checkout" class="grid grid-cols-3 gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-lg p-gutter-sm">
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-success text-on-success flex items-center justify-center" aria-hidden="true">
          <span class="material-symbols-outlined text-body-sm">check</span>
        </span>
        <span class="font-body text-body-sm text-on-surface">Dirección</span>
      </div>
      <div class="flex items-center gap-gutter-sm bg-surface-container border border-primary rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-body text-label-sm tabular-nums">2</span>
        <span class="font-body text-body-sm text-on-surface">Pago</span>
      </div>
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-body text-label-sm tabular-nums">3</span>
        <span class="font-body text-body-sm text-on-surface-variant">Confirmación</span>
      </div>
    </nav>
  </section>

  <!-- Layout 2 columnas -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <!-- Izquierda: Resumen dirección + Pago simulado -->
    <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
      <!-- Resumen dirección -->
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg flex items-start justify-between gap-gutter-md">
        <div class="flex items-start gap-gutter-md">
          <span class="material-symbols-outlined text-primary text-headline-md" aria-hidden="true">location_on</span>
          <div class="flex flex-col gap-gutter-xs">
            <p class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Entregar en</p>
            <p class="font-title text-title-md text-on-surface"><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></p>
            <p class="font-body text-body-sm text-on-surface-variant"><?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?> · <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?></p>
            <?php if (($direccion['referencia'] ?? '') !== ''): ?>
              <p class="font-body text-body-sm text-on-surface-variant">Referencia: <?= e($direccion['referencia']) ?></p>
            <?php endif; ?>
          </div>
        </div>
        <a href="<?= url('checkout') ?>" class="font-body text-label-sm text-primary hover:underline flex-shrink-0">Cambiar</a>
      </div>

      <!-- Formulario pago simulado -->
      <form id="payment-form" method="post" action="<?= url('pedidos') ?>" class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-lg">
        <?= csrf_field() ?>
        <input type="hidden" name="direccion_id" value="<?= (int) $direccion['id'] ?>">

        <div class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-md uppercase text-on-surface">Pasarela simulada (modo demo)</h2>
          <p class="font-body text-body-sm text-on-surface-variant">No guardamos datos de tarjeta. Elige el resultado que quieres probar para este pedido.</p>
        </div>

        <div class="flex flex-col gap-gutter-sm" role="radiogroup" aria-label="Resultado del pago simulado">
          <label class="pay-option flex items-start gap-gutter-md bg-surface-container border border-primary rounded-lg p-gutter-md cursor-pointer transition-colors duration-state-change">
            <input type="radio" name="resultado" value="aprobado" checked class="mt-1 text-primary bg-surface-container-low border-outline focus:ring-primary">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-title text-title-md text-on-surface">Aprobar pago</span>
              <span class="font-body text-body-sm text-on-surface-variant">Confirma el pedido de inmediato y genera tu folio de seguimiento.</span>
            </div>
          </label>

          <label class="pay-option flex items-start gap-gutter-md bg-surface-container border border-outline-variant rounded-lg p-gutter-md cursor-pointer hover:border-outline transition-colors duration-state-change">
            <input type="radio" name="resultado" value="rechazado" class="mt-1 text-primary bg-surface-container-low border-outline focus:ring-primary">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-title text-title-md text-on-surface">Simular pago rechazado</span>
              <span class="font-body text-body-sm text-on-surface-variant">Conserva tu carrito intacto para volver a intentarlo.</span>
            </div>
          </label>
        </div>

        <!-- Banner feedback (oculto hasta submit) -->
        <div id="pay-feedback" class="hidden items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm border">
          <span id="pay-feedback-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
          <p id="pay-feedback-text" class="font-body text-body-sm"></p>
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
          <span>Pagar <?= dinero($total) ?></span>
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
                <img src="<?= url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-full h-full object-contain">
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
        <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">verified_user</span>
        <p class="font-body text-body-sm text-on-surface-variant">Al aprobar el pago te enviaremos el resumen y guía por correo.</p>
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
    const form = document.getElementById('payment-form');
    const options = Array.from(document.querySelectorAll('.pay-option'));
    const feedback = document.getElementById('pay-feedback');
    const feedbackIcon = document.getElementById('pay-feedback-icon');
    const feedbackText = document.getElementById('pay-feedback-text');

    // Toggle selección de opciones
    options.forEach((opt) => {
      const radio = opt.querySelector('input[type="radio"]');
      radio.addEventListener('change', () => {
        options.forEach((o) => {
          const active = o.querySelector('input[type="radio"]').checked;
          o.classList.toggle('border-primary', active);
          o.classList.toggle('border-outline-variant', !active);
        });
      });
    });

    // Simulación de respuesta antes de submit (opcional - aquí dejamos que el servidor maneje)
    // Podrías agregar validación cliente si lo necesitas
  })();
</script>

</body>
</html>
<?php exit; // NO incluir layout.php
