<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md pb-gutter-xl border-b border-outline-variant">
  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Ayuda</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Mis consultas</h1>
  </div>
  <a href="<?= url('pedidos') ?>" class="inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
    <span class="material-symbols-outlined text-body-md text-primary" aria-hidden="true">receipt_long</span>
    <span data-design-text-token="body-sm">Ver mis pedidos</span>
  </a>
</section>

<!-- Submission Feedback Banner (hidden until user sends a query) -->
<div id="consulta-toast" role="status" class="hidden items-center justify-between gap-gutter-md bg-surface-container border border-success/60 rounded-xl px-gutter-lg py-gutter-md mt-gutter-xl mb-gutter-xl">
  <div class="flex items-center gap-gutter-sm">
    <span class="material-symbols-outlined text-success text-title-md" aria-hidden="true">check_circle</span>
    <p class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Tu consulta fue enviada. Te responderemos a la brevedad.</p>
  </div>
  <button id="dismiss-consulta-toast" type="button" aria-label="Cerrar aviso" class="w-8 h-8 inline-flex items-center justify-center rounded-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-state-change">
    <span class="material-symbols-outlined text-body-md" aria-hidden="true">close</span>
  </button>
</div>

<!-- 2-Column Layout -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start mt-gutter-xl">

  <!-- Left (5 cols): Send Query Form -->
  <form id="consulta-form" method="post" action="<?= url('consultas') ?>" class="lg:col-span-5 bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    <?= csrf_field() ?>

    <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Enviar una consulta</h2>
      <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Resolvemos dudas de envíos, tallas o personalización.</p>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="pedido-select" class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Pedido relacionado (opcional)</label>
      <select id="pedido-select" name="pedido_id" class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
        <option value="">Ninguno</option>
        <?php 
          $pedidos = Database::todos(
            'SELECT id, numero_pedido FROM pedidos WHERE usuario_id = ? ORDER BY id DESC',
            [(int) Auth::id()]
          );
          foreach ($pedidos as $pedido):
        ?>
          <option value="<?= (int) $pedido['id'] ?>"><?= e($pedido['numero_pedido']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="consulta-mensaje" class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">¿En qué podemos ayudarte?</label>
      <textarea id="consulta-mensaje" name="mensaje" rows="5" required minlength="10" maxlength="2000" placeholder="Ej. Quisiera confirmar cuándo sale mi pedido con guía asignada..." class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0"></textarea>
    </div>

    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
      <span data-design-text-token="label-lg">Enviar consulta</span>
    </button>
  </form>

  <!-- Right (7 cols): Ticket History -->
  <div class="lg:col-span-7 flex flex-col gap-gutter-md">

    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md uppercase text-on-surface" data-design-text-token="headline-md">Historial de consultas</h2>
      <span id="tickets-count" class="font-body text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm"><?= count($consultas) === 1 ? '1 consulta' : count($consultas) . ' consultas' ?></span>
    </div>

    <div id="tickets-list" class="flex flex-col gap-gutter-sm">
      <?php if ($consultas === []): ?>
        <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">mail_outline</span>
          <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">Aún no has enviado consultas</p>
          <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Usa el formulario para contactar a nuestro equipo.</p>
        </div>
      <?php else: ?>
        <?php foreach ($consultas as $consulta): 
          $estado = (int) $consulta['atendida'] === 1 ? 'Respondida' : 'En espera';
          $colorEstado = $estado === 'Respondida' ? 'success' : 'warning';
          $fechaFormato = DateTime::createFromFormat('Y-m-d H:i:s', $consulta['fecha'])->format('d/m/Y') . ' · ' . DateTime::createFromFormat('Y-m-d H:i:s', $consulta['fecha'])->format('H:i');
          $respuestas = (int) $consulta['respuestas'];
          $respuestaTexto = $respuestas > 0 ? Database::uno('SELECT mensaje FROM consulta_respuestas WHERE consulta_id = ? ORDER BY id DESC LIMIT 1', [$consulta['id']])['mensaje'] ?? 'Tu consulta fue recibida.' : 'Tu consulta fue recibida.';
        ?>
          <article class="ticket-card bg-surface-container border border-outline-variant hover:border-outline rounded-xl p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change" 
                   data-folio="<?= e($consulta['folio']) ?>" 
                   data-date="<?= $fechaFormato ?>" 
                   data-status="<?= $estado ?>" 
                   data-order="<?= $consulta['pedido_id'] !== null ? Database::uno('SELECT numero_pedido FROM pedidos WHERE id = ?', [$consulta['pedido_id']])['numero_pedido'] : 'Ninguno' ?>"
                   data-question="<?= e($consulta['mensaje']) ?>" 
                   data-answer="<?= e($respuestaTexto) ?>">

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="font-body text-body-md text-on-surface tabular-nums" data-design-text-token="body-md"><?= e($consulta['folio']) ?></span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums" data-design-text-token="body-sm"><?= $fechaFormato ?></span>
              </div>
              <span class="inline-flex items-center gap-1 px-gutter-sm py-0.5 rounded-full status-badge" data-status="<?= $colorEstado ?>" data-design-text-token="label-sm"><?= $estado ?></span>
            </div>

            <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm"><?= e($consulta['mensaje']) ?></p>

            <div class="flex items-center justify-between pt-gutter-xs border-t border-outline-variant">
              <span class="font-body text-label-sm text-on-surface-variant tabular-nums" data-design-text-token="label-sm">
                <?php if ($consulta['pedido_id'] !== null): ?>
                  Pedido <?= e(Database::uno('SELECT numero_pedido FROM pedidos WHERE id = ?', [$consulta['pedido_id']])['numero_pedido']) ?>
                <?php else: ?>
                  Consulta general
                <?php endif; ?>
              </span>
              <button type="button" class="view-ticket inline-flex items-center gap-1 font-body text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
                <span>Ver detalle</span>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>

</section>

<!-- Ticket Detail Modal -->
<dialog id="ticket-dialog" class="bg-surface-container border border-outline-variant rounded-xl text-on-surface p-0 max-w-lg w-full backdrop:bg-surface/80">
  <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span id="dlg-status" class="font-body text-label-sm text-success uppercase" data-design-text-token="label-sm">Respondida</span>
        <h2 id="dlg-folio" class="font-headline text-headline-md uppercase text-on-surface tabular-nums" data-design-text-token="headline-md">C-20261126-098766</h2>
      </div>
      <button id="close-ticket-dialog" type="button" aria-label="Cerrar consulta" class="w-9 h-9 inline-flex items-center justify-center rounded-md bg-surface-container-high text-on-surface hover:bg-outline transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="flex flex-col gap-gutter-sm">
      <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">Tu mensaje</span>
        <p id="dlg-question" class="font-body text-body-md text-on-surface text-pretty" data-design-text-token="body-md"></p>
      </div>

      <div class="bg-surface-container-low border border-primary/40 rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
        <span class="font-body text-label-sm text-primary" data-design-text-token="label-sm">Respuesta de SportVibes</span>
        <p id="dlg-answer" class="font-body text-body-md text-on-surface text-pretty" data-design-text-token="body-md"></p>
      </div>
    </div>

    <div class="flex items-center justify-between font-body text-label-sm text-on-surface-variant pt-gutter-xs">
      <span id="dlg-order" class="tabular-nums" data-design-text-token="label-sm"></span>
      <span id="dlg-date" class="tabular-nums" data-design-text-token="label-sm"></span>
    </div>
  </div>
</dialog>

<script>
  (function () {
    const form = document.getElementById('consulta-form');
    const selectPedido = document.getElementById('pedido-select');
    const inputMensaje = document.getElementById('consulta-mensaje');
    const ticketsList = document.getElementById('tickets-list');
    const ticketsCount = document.getElementById('tickets-count');
    const toast = document.getElementById('consulta-toast');
    const dialog = document.getElementById('ticket-dialog');

    function openTicket(card) {
      document.getElementById('dlg-folio').textContent = card.dataset.folio;
      document.getElementById('dlg-status').textContent = card.dataset.status;
      document.getElementById('dlg-question').textContent = card.dataset.question;
      document.getElementById('dlg-answer').textContent = card.dataset.answer;
      document.getElementById('dlg-order').textContent = card.dataset.order === 'Ninguno' ? 'Sin pedido asociado' : ('Pedido ' + card.dataset.order);
      document.getElementById('dlg-date').textContent = card.dataset.date;
      dialog.showModal();
    }

    ticketsList.addEventListener('click', (e) => {
      const btn = e.target.closest('.view-ticket');
      if (!btn) return;
      openTicket(btn.closest('.ticket-card'));
    });

    document.getElementById('close-ticket-dialog').addEventListener('click', () => dialog.close());

    document.getElementById('dismiss-consulta-toast').addEventListener('click', () => {
      toast.classList.add('hidden');
      toast.classList.remove('flex');
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      // El formulario se envía normalmente via POST
      // El servidor redirige y muestra el nuevo ticket
      form.submit();
    });

  })();
</script>
