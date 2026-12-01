<div class="seccion__cabecera">
  <div>
    <p class="etiqueta"><?= e($usuario['rol']) ?></p>
    <h1>Mi cuenta</h1>
  </div>
</div>

<div class="checkout">
  <section class="tarjeta-form">
    <h2>Datos personales</h2>
    <form method="post" action="<?= url('perfil') ?>" class="formulario">
      <?= csrf_field() ?>
      <label for="nombre">Nombre completo</label>
      <input id="nombre" name="nombre" required maxlength="100" value="<?= e($usuario['nombre']) ?>">
      <label for="correo">Correo electrónico</label>
      <input id="correo" type="email" value="<?= e($usuario['correo']) ?>" disabled>
      <button class="boton" type="submit">Guardar nombre</button>
    </form>

    <hr class="separador">

    <h2>Cambiar contraseña</h2>
    <form method="post" action="<?= url('perfil/clave') ?>" class="formulario" data-validar-claves>
      <?= csrf_field() ?>
      <label for="clave_actual">Contraseña actual</label>
      <div class="campo-clave">
        <input id="clave_actual" type="password" name="clave_actual" required autocomplete="current-password">
        <button type="button" class="boton-ver-clave" data-toggle-clave aria-label="Mostrar u ocultar contraseña">Ver</button>
      </div>
      <label for="clave_nueva">Nueva contraseña (mínimo 8 caracteres)</label>
      <div class="campo-clave">
        <input id="clave_nueva" type="password" name="clave_nueva" required minlength="8" autocomplete="new-password" data-clave-principal>
        <button type="button" class="boton-ver-clave" data-toggle-clave aria-label="Mostrar u ocultar contraseña">Ver</button>
      </div>
      <label for="confirmacion">Confirmar nueva contraseña</label>
      <div class="campo-clave">
        <input id="confirmacion" type="password" name="confirmacion" required minlength="8" autocomplete="new-password" data-clave-confirmacion>
        <button type="button" class="boton-ver-clave" data-toggle-clave aria-label="Mostrar u ocultar contraseña">Ver</button>
      </div>
      <p class="texto-suave campo-error" data-error-claves hidden>Las contraseñas no coinciden.</p>
      <button class="boton boton--claro" type="submit">Actualizar contraseña</button>
    </form>
  </section>

  <?php if ($usuario['rol'] === 'cliente'): ?>
    <section class="tarjeta-form">
      <h2>Mis direcciones</h2>
      <?php if ($direcciones === []): ?>
        <div class="aviso aviso--info">Aún no tienes direcciones guardadas.</div>
      <?php else: ?>
        <div class="lista-tarjetas">
          <?php foreach ($direcciones as $dir): ?>
            <article class="tarjeta-form" style="padding: .9rem;">
              <p style="margin: 0 0 .5rem;">
                <strong><?= e($dir['calle']) ?> <?= e($dir['numero_ext'] ?? '') ?></strong><br>
                <span class="texto-suave">
                  <?= e($dir['colonia']) ?>, C.P. <?= e($dir['codigo_postal']) ?><br>
                  <?= e($dir['ciudad']) ?>, <?= e($dir['estado']) ?>
                </span>
              </p>
              <form method="post" action="<?= url('direcciones/' . (int) $dir['id'] . '/eliminar') ?>" class="formulario-inline" data-confirmar="¿Eliminar esta dirección?">
                <?= csrf_field() ?>
                <button class="enlace-boton enlace-boton--peligro" type="submit">Eliminar</button>
              </form>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <details class="ayuda">
        <summary>Agregar dirección</summary>
        <form method="post" action="<?= url('direcciones') ?>" class="formulario" style="margin-top: .75rem;">
          <?= csrf_field() ?>
          <input type="hidden" name="origen" value="perfil">
          <label for="calle">Calle</label>
          <input id="calle" name="calle" required maxlength="150">
          <label for="numero_ext">Número exterior</label>
          <input id="numero_ext" name="numero_ext" maxlength="20">
          <label for="colonia">Colonia</label>
          <input id="colonia" name="colonia" required maxlength="100">
          <label for="codigo_postal">Código postal</label>
          <input id="codigo_postal" name="codigo_postal" required inputmode="numeric" maxlength="5" pattern="\d{5}">
          <label for="ciudad">Ciudad</label>
          <input id="ciudad" name="ciudad" required maxlength="100">
          <label for="estado">Estado</label>
          <input id="estado" name="estado" required maxlength="100">
          <label for="referencia">Referencia (opcional)</label>
          <input id="referencia" name="referencia" maxlength="200">
          <button class="boton boton--claro" type="submit">Guardar dirección</button>
        </form>
      </details>
    </section>
  <?php endif; ?>
</div>