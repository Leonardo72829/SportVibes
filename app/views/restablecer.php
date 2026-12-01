<div class="formulario-centrado">
  <p class="etiqueta">Seguridad</p>
  <h1>Restablecer contraseña</h1>

  <form method="post" action="<?= url('restablecer') ?>" class="formulario tarjeta-form" data-validar-claves>
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <label for="clave">Nueva contraseña (mínimo 8 caracteres)</label>
    <div class="campo-clave">
      <input id="clave" type="password" name="clave" required minlength="8" autocomplete="new-password" data-clave-principal>
      <button type="button" class="boton-ver-clave" data-toggle-clave aria-label="Mostrar u ocultar contraseña">Ver</button>
    </div>

    <label for="confirmacion">Confirmar contraseña</label>
    <div class="campo-clave">
      <input id="confirmacion" type="password" name="confirmacion" required minlength="8" autocomplete="new-password" data-clave-confirmacion>
      <button type="button" class="boton-ver-clave" data-toggle-clave aria-label="Mostrar u ocultar contraseña">Ver</button>
    </div>
    <p class="texto-suave campo-error" data-error-claves hidden>Las contraseñas no coinciden.</p>

    <button class="boton" type="submit">Guardar nueva contraseña</button>
  </form>
</div>