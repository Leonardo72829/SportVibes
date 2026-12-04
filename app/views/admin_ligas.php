<div class="seccion__cabecera">
  <div>

    <h1>Ligas</h1>
  </div>
</div>

<div class="checkout">
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead><tr><th>ID</th><th>Nombre</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($ligas as $liga): ?>
          <tr>
            <td><?= (int) $liga['id'] ?></td>
            <td>
              <form method="post" action="<?= url('admin/ligas/' . (int) $liga['id'] . '/editar') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <input name="nombre" value="<?= e($liga['nombre']) ?>" required maxlength="80" aria-label="Nombre de liga <?= e($liga['nombre']) ?>">
                <button class="boton boton--pequeno boton--claro" type="submit">Guardar</button>
              </form>
            </td>
            <td><?= (int) $liga['activa'] === 1 ? '<span class="badge badge--pagado">Activa</span>' : '<span class="badge badge--cancelado">Inactiva</span>' ?></td>
            <td>
              <form method="post" action="<?= url('admin/ligas/' . (int) $liga['id'] . '/estado') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <button class="boton boton--pequeno boton--claro" type="submit">
                  <?= (int) $liga['activa'] === 1 ? 'Desactivar' : 'Activar' ?>
                </button>
              </form>
              <form method="post" action="<?= url('admin/ligas/' . (int) $liga['id'] . '/eliminar') ?>" class="formulario-inline" onsubmit="return confirm('¿Eliminar la liga <?= e($liga['nombre']) ?>? Esta acción no se puede deshacer.');">
                <?= csrf_field() ?>
                <button class="enlace-boton enlace-boton--peligro" type="submit" style="padding: 0.5rem 0.9rem; display: inline-block; border-radius: 10px; border: 1px solid var(--peligro); background: transparent; cursor: pointer; font-size: 0.85rem; font-weight: 600;">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <section class="tarjeta-form">
    <h2>Nueva liga</h2>
    <form method="post" action="<?= url('admin/ligas') ?>" class="formulario">
      <?= csrf_field() ?>
      <label for="nombre">Nombre</label>
      <input id="nombre" name="nombre" required maxlength="80">
      <label class="opcion"><input type="checkbox" name="activa" value="1" checked> Activa en el catálogo</label>
      <button class="boton" type="submit">Agregar liga</button>
    </form>
  </section>
</div>
