<!-- Breadcrumb -->
<nav aria-label="Ruta de navegación" class="flex items-center gap-gutter-xs font-body text-body-sm mb-gutter-xl">
  <a href="<?= url('soporte') ?>" class="text-primary hover:text-secondary transition-colors duration-state-change">Soporte</a>
  <span class="text-on-surface-variant">/</span>
  <span class="text-on-surface-variant tabular-nums"><?= e($consulta['folio']) ?></span>
</nav>

<!-- Ticket Summary Card -->
<section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md mb-gutter-xl">
  <div class="flex flex-wrap items-start justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant"><?= e($consulta['cliente']) ?> · <?= e($consulta['correo']) ?></p>
      <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface tabular-nums" data-design-text-token="headline-lg"><?= e($consulta['folio']) ?></h1>
    </div>
    <span id="ticket-status-pill" class="inline-flex items-center px-gutter-md py-1 rounded-full border border-<?= (int)$consulta['atendida'] === 1 ? 'success' : 'warning' ?>/40 bg-<?= (int)$consulta['atendida'] === 1 ? 'success' : 'warning' ?>/10 font-body text-label-sm text-<?= (int)$consulta['atendida'] === 1 ? 'success' : 'warning' ?>">
      <?= (int)$consulta['atendida'] === 1 ? 'Respondida' : 'Pendiente' ?>
    </span>
  </div>

  <div class="flex flex-col gap-gutter-xs border-t border-outline-variant pt-gutter-md">
    <?php if ($consulta['pedido_id'] !== null): ?>
      <p class="font-body text-body-sm text-on-surface-variant">Pedido relacionado: <span class="text-on-surface tabular-nums"><?= e($consulta['numero_pedido']) ?></span></p>
    <?php endif; ?>
    <p class="font-body text-body-md text-on-surface text-pretty"><?= nl2br(e($consulta['mensaje'])) ?></p>
  </div>
</section>

<?php if (!empty($pedido)): ?>
<!-- Read-Only Order Card -->
<section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md mb-gutter-xl">
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Consulta de pedido (solo lectura)</p>
      <div class="flex flex-wrap items-center gap-gutter-sm">
        <h2 class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md"><?= e($pedido['numero_pedido']) ?></h2>
        <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full border border-<?= $pedido['estado'] === 'entregado' ? 'success' : 'warning' ?>/40 bg-<?= $pedido['estado'] === 'entregado' ? 'success' : 'warning' ?>/10 font-body text-label-sm text-<?= $pedido['estado'] === 'entregado' ? 'success' : 'warning' ?>">
          <?= [
            'pagado' => 'Pagado',
            'en_preparacion' => 'En preparación',
            'enviado' => 'En camino',
            'entregado' => 'Entregado'
          ][$pedido['estado']] ?? ucfirst(str_replace('_', ' ', $pedido['estado'])) ?>
        </span>
      </div>
    </div>
  </div>

  <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-variant">
    <p class="tabular-nums">Realizado: <?= DateTime::createFromFormat('Y-m-d H:i:s', $pedido['fecha_pedido'])->format('d/m/Y H:i') ?> · Total: <span class="text-on-surface"><?= dinero((float) $pedido['total']) ?></span> · Guía: <span class="text-on-surface"><?= $pedido['numero_guia'] !== null ? e($pedido['numero_guia']) : '—' ?></span></p>
    <p class="text-pretty">Envío: <?= e($pedido['calle']) ?> <?= e($pedido['numero_ext'] ?? '') ?>, Col. <?= e($pedido['colonia']) ?>, <?= e($pedido['codigo_postal']) ?> <?= e($pedido['ciudad']) ?>, <?= e($pedido['estado_envio']) ?></p>
  </div>

  <?php if (!empty($pedidoItems)): ?>
    <!-- Order Items -->
    <?php foreach ($pedidoItems as $item): ?>
      <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Prenda</span>
          <span class="font-body text-body-md text-on-surface"><?= e($item['nombre']) ?></span>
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
  <?php endif; ?>
</section>
<?php endif; ?>

<!-- Previous Replies + Reply Form -->
<section class="flex flex-col gap-gutter-md">
  <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Respuestas previas</h2>

  <div id="replies-list" class="flex flex-col gap-gutter-sm">
    <?php foreach ($respuestas as $respuesta): ?>
      <article class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-xs">
        <div class="flex items-center justify-between gap-gutter-sm">
          <span class="font-body text-label-sm uppercase tracking-wider text-primary"><?= e($respuesta['autor']) ?></span>
          <span class="font-body text-label-sm text-on-surface-variant tabular-nums"><?= DateTime::createFromFormat('Y-m-d H:i:s', $respuesta['fecha'])->format('d/m/Y H:i') ?></span>
        </div>
        <p class="font-body text-body-md text-on-surface text-pretty"><?= nl2br(e($respuesta['mensaje'])) ?></p>
      </article>
    <?php endforeach; ?>
  </div>

  <!-- New Reply Form -->
  <form id="reply-form" method="post" action="<?= url('soporte/' . (int)$consulta['id'] . '/responder') ?>" class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <?= csrf_field() ?>

    <h3 class="font-headline text-headline-md uppercase text-on-surface">Enviar nueva respuesta</h3>

    <div class="flex flex-col gap-gutter-xs">
      <label for="reply-text" class="font-body text-label-sm text-on-surface-variant">Mensaje para el cliente</label>
      <textarea id="reply-text" name="mensaje" rows="3" required minlength="5" maxlength="2000" placeholder="Escribe tu seguimiento o resolución..." class="w-full bg-surface-container-low border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0"></textarea>
    </div>

    <div class="flex flex-wrap items-end justify-end gap-gutter-md">
      <button type="submit" class="bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Enviar respuesta</button>
    </div>
  </form>
</section>

<script>
  (function () {
    const form = document.getElementById('reply-form');
    const list = document.getElementById('replies-list');
    const statusPill = document.getElementById('ticket-status-pill');

    form.addEventListener('submit', function (e) {
      // Permitir envío normal via POST
      // El servidor redirige y recarga la página
    });
  })();
</script>
