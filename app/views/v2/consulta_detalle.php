<?php
/**
 * Vista v2: Detalle de consulta — Material Design 3 / SportVibes dark theme
 * Variables disponibles: $consulta (array), $respuestas (array)
 */
?>

<!-- Breadcrumb -->
<nav aria-label="Ruta de navegación" class="max-w-3xl mx-auto px-4 md:px-6 pt-6 pb-2">
  <ol class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
    <li><a href="<?= url('consultas') ?>" class="hover:text-on-surface transition-colors duration-[120ms]">Mis consultas</a></li>
    <li aria-hidden="true"><span class="material-symbols-outlined text-[14px]">chevron_right</span></li>
    <li class="text-on-surface font-label" aria-current="page"><?= e($consulta['folio']) ?></li>
  </ol>
</nav>

<!-- Hero de la consulta -->
<section class="max-w-3xl mx-auto px-4 md:px-6 py-6">
  <div class="bg-surface-container rounded-xl border border-outline-variant p-6">
    <!-- Header de la consulta -->
    <div class="flex items-start justify-between gap-4 mb-5">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="font-mono text-mono-md text-primary"><?= e($consulta['folio']) ?></span>
          <?php if (!empty($consulta['atendida']) && $consulta['atendida'] == 1): ?>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
              <span class="material-symbols-outlined text-[14px]">check_circle</span>
              Respondida
            </span>
          <?php else: ?>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label text-label-sm">
              <span class="material-symbols-outlined text-[14px]">schedule</span>
              Pendiente
            </span>
          <?php endif; ?>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">
          <span class="material-symbols-outlined text-[13px] align-middle">calendar_today</span>
          <?= e(fecha($consulta['fecha'])) ?>
        </p>
      </div>
      <a href="<?= url('consultas') ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-surface-container-high border border-outline-variant font-body text-body-sm text-on-surface-variant hover:text-on-surface hover:border-outline transition-colors duration-[120ms]">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Volver
      </a>
    </div>

    <!-- Mensaje original -->
    <div class="bg-surface-container-high rounded-lg p-4">
      <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Tu consulta</p>
      <p class="font-body text-body-md text-on-surface leading-relaxed"><?= nl2br(e($consulta['mensaje'])) ?></p>
    </div>
  </div>
</section>

<!-- Hilo de respuestas -->
<section class="max-w-3xl mx-auto px-4 md:px-6 pb-6">
  <h2 class="font-headline text-headline-md text-on-surface mb-4">Respuestas</h2>

  <?php if (empty($respuestas)): ?>
    <!-- Estado vacío -->
    <div class="flex flex-col items-center justify-center gap-3 py-12 px-6 bg-surface-container rounded-xl border border-outline-variant text-center">
      <span class="material-symbols-outlined text-[48px] text-on-surface-variant">forum</span>
      <p class="font-title text-title-md text-on-surface">Tu consulta está en revisión</p>
      <p class="font-body text-body-md text-on-surface-variant max-w-xs">Te avisaremos por correo en cuanto el equipo SportVibes responda.</p>
    </div>

  <?php else: ?>
    <!-- Lista de respuestas -->
    <div class="flex flex-col gap-3">
      <?php foreach ($respuestas as $respuesta): ?>
        <article class="bg-surface-container rounded-xl border border-outline-variant p-5">
          <div class="flex items-center gap-2 mb-3">
            <span class="w-7 h-7 rounded-full bg-primary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[16px] text-on-primary-container">support_agent</span>
            </span>
            <div>
              <p class="font-title text-body-sm font-semibold text-on-surface"><?= e($respuesta['autor']) ?></p>
              <p class="font-body text-body-sm text-on-surface-variant"><?= e(fecha($respuesta['fecha'])) ?></p>
            </div>
          </div>
          <p class="font-body text-body-md text-on-surface leading-relaxed"><?= nl2br(e($respuesta['mensaje'])) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Formulario de seguimiento (client-side) -->
<section class="max-w-3xl mx-auto px-4 md:px-6 pb-10">
  <div class="bg-surface-container rounded-xl border border-outline-variant p-6">
    <h3 class="font-headline text-title-md text-on-surface mb-1">¿Necesitas agregar información?</h3>
    <p class="font-body text-body-sm text-on-surface-variant mb-4">Si tienes datos adicionales que aporten contexto, escríbelos aquí. El equipo los verá en el siguiente turno de atención.</p>

    <form id="form-seguimiento" class="flex flex-col gap-4" novalidate>
      <div>
        <label for="seguimiento-mensaje" class="block font-label text-label-sm text-on-surface-variant uppercase tracking-wider mb-1.5">Mensaje adicional</label>
        <textarea
          id="seguimiento-mensaje"
          rows="4"
          placeholder="Escribe aquí..."
          class="w-full bg-surface-container-high border border-outline-variant rounded-lg px-4 py-3 font-body text-body-md text-on-surface placeholder-on-surface-variant focus:outline-none focus:border-primary transition-colors duration-[120ms] resize-none"
        ></textarea>
        <p id="seguimiento-contador" class="mt-1 font-body text-body-sm text-on-surface-variant text-right">0 / 500</p>
      </div>

      <div class="flex justify-end">
        <button
          type="submit"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:opacity-90 active:opacity-80 transition-opacity duration-[120ms]"
        >
          <span class="material-symbols-outlined text-[18px]">send</span>
          Enviar seguimiento
        </button>
      </div>

      <!-- Estado de envío -->
      <div id="seguimiento-estado" class="hidden">
        <div class="flex items-center gap-2 p-3 rounded-lg bg-primary-container text-on-primary-container font-body text-body-sm">
          <span class="material-symbols-outlined text-[18px]">check_circle</span>
          <span>Seguimiento registrado. El equipo SportVibes lo revisará pronto.</span>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- Script del contador y simulación de envío -->
<script>
(function () {
  const textarea  = document.getElementById('seguimiento-mensaje');
  const contador  = document.getElementById('seguimiento-contador');
  const form      = document.getElementById('form-seguimiento');
  const estado    = document.getElementById('seguimiento-estado');
  const MAX       = 500;

  if (!textarea || !contador || !form || !estado) return;

  textarea.addEventListener('input', function () {
    const len = this.value.length;
    contador.textContent = len + ' / ' + MAX;
    if (len > MAX) {
      contador.classList.add('text-error');
      contador.classList.remove('text-on-surface-variant');
    } else {
      contador.classList.remove('text-error');
      contador.classList.add('text-on-surface-variant');
    }
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const msg = textarea.value.trim();
    if (msg.length < 10) {
      textarea.classList.add('border-error');
      return;
    }
    if (msg.length > MAX) return;
    textarea.classList.remove('border-error');

    // Simular envío
    const btn = form.querySelector('button[type=submit]');
    if (btn) {
      btn.disabled = true;
      btn.classList.add('opacity-50', 'cursor-not-allowed');
    }
    estado.classList.remove('hidden');
    textarea.value = '';
    contador.textContent = '0 / ' + MAX;
  });
}());
</script>
