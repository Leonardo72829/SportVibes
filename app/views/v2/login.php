<?php
/**
 * Vista v2 del inicio de sesión (RF-01, RF-02).
 * Conserva el POST con CSRF y los nombres de campo que espera CuentasController.
 */
$cuentasDemo = [
    ['rol' => 'Cliente', 'correo' => 'cliente@sportvibes.test', 'clave' => 'Cliente123!'],
    ['rol' => 'Administrador', 'correo' => 'admin@sportvibes.test', 'clave' => 'Admin123!'],
    ['rol' => 'Inventario', 'correo' => 'inventario@sportvibes.test', 'clave' => 'Inventario123!'],
    ['rol' => 'Logística', 'correo' => 'logistica@sportvibes.test', 'clave' => 'Logistica123!'],
    ['rol' => 'Soporte', 'correo' => 'soporte@sportvibes.test', 'clave' => 'Soporte123!'],
];
?>
<div class="acceso" data-acceso>
  <section class="acceso__tarjeta" aria-labelledby="acceso-titulo">
    <header class="acceso__cabecera">
      <p class="acceso__etiqueta">Bienvenido de nuevo</p>
      <h1 class="acceso__titulo" id="acceso-titulo">Iniciar sesión</h1>
      <p class="acceso__intro">Consulta tus pedidos, guarda direcciones y personaliza tus jerseys.</p>
    </header>

    <form class="acceso__formulario" method="post" action="<?= url('login') ?>">
      <?= csrf_field() ?>

      <div class="acceso__campo">
        <label for="correo">Correo electrónico</label>
        <input id="correo" type="email" name="correo" value="<?= old('correo') ?>" required
               autocomplete="email" placeholder="tu@correo.com">
      </div>

      <div class="acceso__campo">
        <div class="acceso__campo-cabecera">
          <label for="clave">Contraseña</label>
          <a class="acceso__enlace-mini" href="<?= url('recuperar') ?>">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="acceso__clave" data-clave-campo>
          <input id="clave" type="password" name="clave" required
                 autocomplete="current-password" placeholder="••••••••">
          <button type="button" class="acceso__ver" data-ver-clave data-etiqueta="contraseña"
                  aria-label="Mostrar contraseña" aria-pressed="false">
            <span class="material-symbols-outlined" aria-hidden="true" data-ver-icono>visibility</span>
          </button>
        </div>
      </div>

      <button class="acceso__boton" type="submit">
        <span>Entrar</span>
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
      </button>
    </form>

    <footer class="acceso__pie">
      <span>¿No tienes cuenta?</span>
      <a href="<?= url('registro') ?>">Crea una aquí</a>
    </footer>
  </section>

  <details class="acceso__demo">
    <summary>
      <span class="acceso__demo-titulo">
        <span class="material-symbols-outlined" aria-hidden="true">key</span>
        <span>Cuentas de demostración</span>
      </span>
      <span class="material-symbols-outlined acceso__demo-flecha" aria-hidden="true">expand_more</span>
    </summary>
    <div class="acceso__demo-lista">
      <?php foreach ($cuentasDemo as $cuenta): ?>
        <button type="button" class="acceso__demo-cuenta"
                data-correo="<?= e($cuenta['correo']) ?>" data-clave="<?= e($cuenta['clave']) ?>">
          <span class="acceso__demo-nombre"><?= e($cuenta['rol']) ?></span>
          <span class="acceso__demo-accion">Autocompletar</span>
        </button>
      <?php endforeach; ?>
    </div>
  </details>
</div>
