<div class="formulario-centrado">
  <p class="etiqueta">Acceso</p>
  <h1>Recuperar contraseña</h1>

  <form method="post" action="<?= url('recuperar') ?>" class="formulario tarjeta-form">
    <?= csrf_field() ?>
    <p class="texto-suave">Ingresa el correo con el que te registraste y te enviaremos un enlace válido por 1 hora.</p>
    <label for="correo">Correo electrónico</label>
    <input id="correo" type="email" name="correo" required autocomplete="email">
    <button class="boton" type="submit">Enviar enlace de recuperación</button>
  </form>

  <p class="texto-suave"><a class="enlace" href="<?= url('login') ?>">Volver a iniciar sesión</a></p>
</div>