<?php
/**
 * Vista v2 del registro de cuentas (RF-01).
 * Conserva el POST con CSRF y los nombres de campo que espera CuentasController.
 */
?>
<div class="acceso" data-acceso>
  <section class="acceso__tarjeta" aria-labelledby="registro-titulo">
    <header class="acceso__cabecera">
      <p class="acceso__etiqueta">Únete a SportVibes</p>
      <h1 class="acceso__titulo" id="registro-titulo">Crear cuenta</h1>
      <p class="acceso__intro">Guarda tus direcciones y sigue cada pedido en tiempo real.</p>
    </header>

    <form class="acceso__formulario" method="post" action="<?= url('registro') ?>">
      <?= csrf_field() ?>

      <div class="acceso__campo">
        <label for="nombre">Nombre completo</label>
        <input id="nombre" type="text" name="nombre" value="<?= old('nombre') ?>" required
               maxlength="100" autocomplete="name" placeholder="Ej. Leonardo Pérez">
      </div>

      <div class="acceso__campo">
        <label for="correo">Correo electrónico</label>
        <input id="correo" type="email" name="correo" value="<?= old('correo') ?>" required
               autocomplete="email" placeholder="tu@correo.com">
      </div>

      <div class="acceso__campo">
        <label for="clave">Contraseña (mínimo 8 caracteres)</label>
        <div class="acceso__clave" data-clave-campo>
          <input id="clave" type="password" name="clave" required minlength="8"
                 autocomplete="new-password" placeholder="Mínimo 8 caracteres">
          <button type="button" class="acceso__ver" data-ver-clave data-etiqueta="contraseña"
                  aria-label="Mostrar contraseña" aria-pressed="false">
            <span class="material-symbols-outlined" aria-hidden="true" data-ver-icono>visibility</span>
          </button>
        </div>
      </div>

      <div class="acceso__campo">
        <label for="confirmacion">Confirmar contraseña</label>
        <div class="acceso__clave" data-clave-campo>
          <input id="confirmacion" type="password" name="confirmacion" required minlength="8"
                 autocomplete="new-password" placeholder="Repite tu contraseña">
          <button type="button" class="acceso__ver" data-ver-clave data-etiqueta="confirmación de contraseña"
                  aria-label="Mostrar confirmación de contraseña" aria-pressed="false">
            <span class="material-symbols-outlined" aria-hidden="true" data-ver-icono>visibility</span>
          </button>
        </div>
      </div>

      <button class="acceso__boton" type="submit">
        <span>Crear mi cuenta</span>
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
      </button>
    </form>

    <footer class="acceso__pie">
      <span>¿Ya tienes cuenta?</span>
      <a href="<?= url('login') ?>">Inicia sesión</a>
    </footer>
  </section>
</div>
