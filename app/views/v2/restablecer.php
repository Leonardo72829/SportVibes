<!-- Centered Auth Card -->
<main class="flex-1 w-full max-w-md mx-auto px-gutter-lg py-gutter-xl flex flex-col justify-center gap-gutter-lg">

  <section class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

    <div class="flex flex-col gap-gutter-xs">
      <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Seguridad</p>
      <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance">Restablecer contraseña</h1>
      <p class="font-body text-body-sm text-on-surface-variant text-pretty">Crea una nueva contraseña segura para tu cuenta de SportVibes.</p>
    </div>

    <form id="reset-form" method="post" action="<?= url('restablecer') ?>" class="flex flex-col gap-gutter-md">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token) ?>">

      <!-- Nueva contraseña -->
      <div class="flex flex-col gap-gutter-xs">
        <label for="new-pass" class="font-body text-label-sm text-on-surface-variant">Nueva contraseña (mínimo 8 caracteres)</label>
        <div class="relative flex items-center bg-surface-container-low border border-outline-variant rounded-md focus-within:border-primary transition-colors duration-state-change">
          <input id="new-pass" type="password" name="clave" minlength="8" required autocomplete="new-password" placeholder="••••••••" class="w-full bg-transparent border-0 pl-gutter-md pr-gutter-xl py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0">
          <button type="button" data-target="new-pass" aria-label="Mostrar u ocultar nueva contraseña" class="toggle-vis absolute right-gutter-sm inline-flex items-center justify-center w-8 h-8 rounded-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
          </button>
        </div>
      </div>

      <!-- Confirmar contraseña -->
      <div class="flex flex-col gap-gutter-xs">
        <label for="confirm-pass" class="font-body text-label-sm text-on-surface-variant">Confirmar contraseña</label>
        <div class="relative flex items-center bg-surface-container-low border border-outline-variant rounded-md focus-within:border-primary transition-colors duration-state-change">
          <input id="confirm-pass" type="password" name="confirmacion" minlength="8" required autocomplete="new-password" placeholder="••••••••" class="w-full bg-transparent border-0 pl-gutter-md pr-gutter-xl py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0">
          <button type="button" data-target="confirm-pass" aria-label="Mostrar u ocultar confirmación de contraseña" class="toggle-vis absolute right-gutter-sm inline-flex items-center justify-center w-8 h-8 rounded-sm text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility_off</span>
          </button>
        </div>
      </div>

      <!-- Mensaje de error/éxito -->
      <p id="reset-msg" class="hidden font-body text-body-sm rounded-lg px-gutter-md py-gutter-xs"></p>

      <!-- Botón enviar -->
      <button type="submit" class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-sm rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <span>Guardar nueva contraseña</span>
      </button>
    </form>

    <!-- Link al login -->
    <div class="pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-body-sm text-on-surface-variant">¿Ya la recordaste?</span>
      <a href="<?= url('login') ?>" class="font-body text-body-sm text-primary hover:underline">Volver a ingresar</a>
    </div>

  </section>

</main>

<script>
  (function () {
    // Toggle password visibility
    document.querySelectorAll('.toggle-vis').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const input = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('.material-symbols-outlined');
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        icon.textContent = hidden ? 'visibility_off' : 'visibility';
      });
    });

    // Form validation
    const form = document.getElementById('reset-form');
    const msg = document.getElementById('reset-msg');

    form.addEventListener('submit', function (e) {
      const p1 = document.getElementById('new-pass').value;
      const p2 = document.getElementById('confirm-pass').value;

      msg.classList.remove('hidden', 'bg-error/10', 'border-error/40', 'text-error', 'bg-success/10', 'border-success/40', 'text-success', 'border');

      if (p1 !== p2) {
        e.preventDefault();
        msg.textContent = 'Las contraseñas no coinciden.';
        msg.classList.add('border', 'bg-error/10', 'border-error/40', 'text-error');
        return false;
      }

      // Allow form submission if passwords match
      msg.classList.add('hidden');
    });
  })();
</script>
