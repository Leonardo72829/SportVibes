<?php
// Confirmación de pedido - Paso 3 del checkout
// Renderiza como HTML autónomo (sin layout.php)
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout Paso 3: Confirmación — SportVibes</title>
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
      colors: { 'primary':'#C8FF3D','on-primary':'#151F00','surface':'#0B0E16','surface-container-low':'#111726','surface-container':'#141B2A','surface-container-high':'#293040','on-surface':'#F6F8FC','on-surface-variant':'#A4ABBF','outline':'#575E70','outline-variant':'#293040','error':'#FF5449','on-error':'#410002','warning':'#F59E0B','on-warning':'#151F00','success':'#A3D700','on-success':'#151F00' },
      borderRadius: { 'sm':'6px','DEFAULT':'12px','md':'12px','lg':'16px','xl':'20px','full':'9999px' },
      spacing: { 'gutter-xs':'4px','gutter-sm':'8px','gutter-md':'16px','gutter-lg':'24px','gutter-xl':'32px','section':'48px' },
      fontFamily: { 'display':['"Barlow Condensed"','sans-serif'],'headline':['"Barlow Condensed"','sans-serif'],'title':['"Commissioner"','sans-serif'],'body':['"Commissioner"','sans-serif'],'label':['"Barlow Condensed"','sans-serif'],'mono':['"Fragment Mono"','monospace'] },
      fontSize: { 'display-lg':['48px',{lineHeight:'52px',letterSpacing:'-0.5px',fontWeight:'800'}],'display-lg-mobile':['32px',{lineHeight:'36px',letterSpacing:'-0.25px',fontWeight:'800'}],'headline-lg':['36px',{lineHeight:'40px',letterSpacing:'-0.25px',fontWeight:'700'}],'headline-lg-mobile':['28px',{lineHeight:'32px',letterSpacing:'0px',fontWeight:'700'}],'headline-md':['24px',{lineHeight:'28px',letterSpacing:'0px',fontWeight:'700'}],'title-md':['18px',{lineHeight:'24px',letterSpacing:'0px',fontWeight:'600'}],'body-md':['15px',{lineHeight:'22px',letterSpacing:'0px',fontWeight:'400'}],'body-sm':['13px',{lineHeight:'18px',letterSpacing:'0px',fontWeight:'400'}],'label-lg':['16px',{lineHeight:'20px',letterSpacing:'0.5px',fontWeight:'700'}],'label-sm':['12px',{lineHeight:'16px',letterSpacing:'0.4px',fontWeight:'600'}] },
      transitionDuration: { 'state-change':'120ms','surface-enter':'220ms','surface-exit':'150ms' },
      transitionDelay: { 'state-change':'0ms','surface-enter':'0ms','surface-exit':'0ms' },
      transitionTimingFunction: { 'state-change':'ease-out','surface-enter':'cubic-bezier(0.2, 0, 0, 1)','surface-exit':'cubic-bezier(0.3, 0, 1, 1)' },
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
    <a href="<?= url('pedidos') ?>" class="inline-flex items-center gap-gutter-xs border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
      <span class="material-symbols-outlined text-body-md" aria-hidden="true">receipt_long</span>
      <span>Mis pedidos</span>
    </a>
  </div>
</header>

<main class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
  <!-- Indicador de 3 pasos (Todos completos) -->
  <section class="flex flex-col gap-gutter-md">
    <nav aria-label="Progreso del checkout" class="grid grid-cols-3 gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-lg p-gutter-sm">
      <!-- Paso 1: Dirección (completado) -->
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-success text-on-success flex items-center justify-center" aria-hidden="true">
          <span class="material-symbols-outlined text-body-sm">check</span>
        </span>
        <span class="font-body text-body-sm text-on-surface">Dirección</span>
      </div>
      <!-- Paso 2: Pago (completado) -->
      <div class="flex items-center gap-gutter-sm rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-success text-on-success flex items-center justify-center" aria-hidden="true">
          <span class="material-symbols-outlined text-body-sm">check</span>
        </span>
        <span class="font-body text-body-sm text-on-surface">Pago</span>
      </div>
      <!-- Paso 3: Confirmación (activo) -->
      <div class="flex items-center gap-gutter-sm bg-surface-container border border-success rounded-md px-gutter-md py-gutter-sm">
        <span class="w-6 h-6 rounded-full bg-success text-on-success flex items-center justify-center" aria-hidden="true">
          <span class="material-symbols-outlined text-body-sm">check</span>
        </span>
        <span class="font-body text-body-sm text-on-surface">Confirmación</span>
      </div>
    </nav>
  </section>

  <!-- Confirmación Banner -->
  <section class="bg-surface-container border border-success rounded-xl p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex items-start gap-gutter-md">
      <span class="material-symbols-outlined text-5xl text-success" aria-hidden="true">check_circle</span>
      <div class="flex flex-col gap-gutter-xs">
        <p class="font-body text-label-sm uppercase tracking-wider text-success tabular-nums">Pedido #<?= e($pedido['numero_pedido']) ?></p>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface">¡Pedido confirmado!</h1>
        <p class="font-body text-body-md text-on-surface-variant">Enviamos el comprobante y el seguimiento a <?= e(Auth::usuario()['correo']) ?>.</p>
      </div>
    </div>
    <span class="bg-surface-container-high border border-outline-variant px-gutter-md py-gutter-xs rounded-full font-body text-label-sm text-on-surface">Pago aprobado</span>
  </section>

  <!-- 2-Column Details -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <!-- Left: Seguimiento & Dirección Entrega -->
    <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
      <!-- Tracking Timeline -->
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
          <div>
            <h2 class="font-headline text-headline-md uppercase text-on-surface">Seguimiento del envío</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Número de guía: <span class="font-body text-on-surface">Pendiente por asignar</span></p>
          </div>
          <span class="bg-primary text-on-primary px-gutter-md py-gutter-xs rounded-full font-body text-label-sm">En preparación</span>
        </div>
        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
          <!-- Estado: En preparación (activo) -->
          <li class="bg-surface-container border border-primary rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">inventory_2</span>
              <span class="font-title text-title-md text-on-surface">En preparación</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Alistando tus jerseys y estampado.</p>
          </li>
          <!-- Estado: Enviado (futuro) -->
          <li class="bg-surface-container border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-on-surface-variant text-title-md" aria-hidden="true">local_shipping</span>
              <span class="font-title text-title-md text-on-surface-variant">Enviado</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Recibirás tu guía por correo.</p>
          </li>
          <!-- Estado: Entregado (futuro) -->
          <li class="bg-surface-container border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
            <div class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-on-surface-variant text-title-md" aria-hidden="true">home</span>
              <span class="font-title text-title-md text-on-surface-variant">Entregado</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">En la puerta de tu domicilio.</p>
          </li>
        </ol>
      </div>

      <!-- Dirección Entrega -->
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg flex items-start gap-gutter-md">
        <span class="material-symbols-outlined text-primary text-headline-md" aria-hidden="true">location_on</span>
        <div class="flex flex-col gap-gutter-xs">
          <p class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Dirección de entrega</p>
          <p class="font-title text-title-md text-on-surface"><?= e($pedido['calle']) ?> <?= e($pedido['numero_ext']) ?></p>
          <p class="font-body text-body-sm text-on-surface-variant"><?= e($pedido['colonia']) ?>, CP <?= e($pedido['codigo_postal']) ?> · <?= e($pedido['ciudad']) ?>, <?= e($pedido['estado']) ?></p>
        </div>
      </div>
    </div>

    <!-- Right: Resumen Pedido + CTA -->
    <aside aria-label="Resumen del pedido confirmado" class="lg:col-span-5 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <?php
      // Fetch items early for counting
      $items = Database::todos(
        'SELECT pd.*, p.nombre, p.imagen, t.etiqueta AS talla
         FROM pedido_detalle pd
         JOIN productos p ON p.id = pd.producto_id
         JOIN tallas t ON t.id = pd.talla_id
         WHERE pd.pedido_id = ? ORDER BY pd.id',
        [$pedido['id']]
      );
      ?>
      <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
        <h2 class="font-headline text-headline-md uppercase text-on-surface">Detalle del pedido</h2>
        <span class="font-body text-label-sm text-on-surface-variant tabular-nums"><?= count($items) ?> artículo<?= count($items) !== 1 ? 's' : '' ?></span>
      </div>

      <!-- Items -->
      <ul class="flex flex-col gap-gutter-md border-b border-outline-variant pb-gutter-md">
        <!-- Artículos del pedido (loop) -->
        <?php foreach ($items as $item): ?>
        <li class="flex items-center gap-gutter-md">
          <div class="w-16 h-16 rounded-md bg-surface-container-low border border-outline-variant p-gutter-xs flex-shrink-0 flex items-center justify-center">
            <img src="<?= asset_url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-full h-full object-contain">
          </div>
          <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
            <p class="font-title text-title-md text-on-surface truncate"><?= e($item['nombre']) ?></p>
            <p class="font-body text-body-sm text-on-surface-variant">Talla <?= e($item['talla']) ?> · Cant. <?= (int) $item['cantidad'] ?><?= !empty($item['nombre_personalizado']) ? ' · ' . e($item['nombre_personalizado']) . ' #' . (int) $item['dorsal'] : '' ?></p>
          </div>
          <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero((float) $item['precio_unitario'] * (int) $item['cantidad']) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>

      <!-- Totales -->
      <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between font-body text-body-md text-on-surface-variant">
          <span>Subtotal</span>
          <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero((float) $pedido['subtotal']) ?></span>
        </div>
        <div class="flex items-center justify-between font-body text-body-md text-on-surface-variant">
          <span>Envío fijo en México</span>
          <span class="font-body text-body-md text-on-surface tabular-nums"><?= dinero((float) $pedido['envio']) ?></span>
        </div>
        <div class="flex items-center justify-between pt-gutter-sm border-t border-outline-variant">
          <span class="font-title text-title-md text-on-surface">Total pagado</span>
          <span class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary tabular-nums"><?= dinero((float) $pedido['total']) ?></span>
        </div>
      </div>

      <!-- CTAs -->
      <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
        <a href="<?= url('catalogo') ?>" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          <span>Seguir comprando</span>
        </a>
        <a href="<?= url('pedidos') ?>" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-transparent text-on-surface border border-outline-variant px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-surface-container-high hover:border-outline transition-colors duration-state-change">
          <span>Ver mis pedidos</span>
        </a>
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
        Soporte
      </a>
      <a href="#envios" class="font-body text-body-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
        Envíos en México
      </a>
    </div>
  </div>
</footer>

</body>
</html>
<?php exit;
