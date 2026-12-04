<div class="seccion__cabecera">
  <div>

    <h1>Categorías</h1>
  </div>
</div>

<div class="checkout">
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead><tr><th>ID</th><th>Nombre y liga</th><th>&nbsp;</th></tr></thead>
      <tbody>
        <?php foreach ($categorias as $categoria): ?>
          <tr>
            <td><?= (int) $categoria['id'] ?></td>
            <td>
              <form method="post" action="<?= url('admin/categorias/' . (int) $categoria['id'] . '/editar') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <input name="nombre" value="<?= e($categoria['nombre']) ?>" required maxlength="80" aria-label="Nombre de categoría">
                <select name="liga_id" required aria-label="Liga">
                  <?php foreach ($ligas as $liga): ?>
                    <option value="<?= (int) $liga['id'] ?>" <?= (int) $liga['id'] === (int) $categoria['liga_id'] ? 'selected' : '' ?>>
                      <?= e($liga['nombre']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button class="boton boton--pequeno boton--claro" type="submit">Guardar</button>
              </form>
            </td>
            <td>
              <form method="post" action="<?= url('admin/categorias/' . (int) $categoria['id'] . '/eliminar') ?>" class="formulario-inline" onsubmit="return confirm('¿Eliminar la categoría <?= e($categoria['nombre']) ?>? Esta acción no se puede deshacer.');">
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
    <h2>Nueva categoría</h2>
    <form method="post" action="<?= url('admin/categorias') ?>" class="formulario">
      <?= csrf_field() ?>
      <label for="nombre">Nombre</label>
      <input id="nombre" name="nombre" required maxlength="80">
      <label for="liga_id">Liga</label>
      <select id="liga_id" name="liga_id" required>
        <?php foreach ($ligas as $liga): ?>
          <option value="<?= (int) $liga['id'] ?>"><?= e($liga['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="boton" type="submit">Agregar categoría</button>
    </form>
  </section>
</div>
