<div class="seccion__cabecera">
  <div>
    <h1>Inventario</h1>
  </div>
  <a class="boton boton--pequeno" href="<?= url('inventario/crear') ?>">Registrar artículo</a>
</div>

<section class="filtros">
  <form method="get" action="<?= url('inventario') ?>" class="filtros__form">
    <div>
      <label for="q">Buscar por código, nombre o liga</label>
      <input id="q" type="search" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Ej. SV-001, América...">
    </div>
    <button class="boton boton--pequeno" type="submit">Buscar</button>
    <?php if (($busqueda ?? '') !== ''): ?>
      <a class="enlace" href="<?= url('inventario') ?>">Limpiar</a>
    <?php endif; ?>
  </form>
</section>

<div class="tabla-contenedor">
  <table class="tabla">
    <thead>
      <tr><th>Código</th><th>Producto</th><th>Liga</th><th>Precio</th><th>Costo</th><th>Existencias</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php foreach ($productos as $producto): ?>
        <tr>
          <td><?= e($producto['codigo_barras']) ?></td>
          <td><strong><?= e($producto['nombre']) ?></strong></td>
          <td><?= e($producto['liga'] ?? '—') ?></td>
          <td><?= dinero((float) $producto['precio']) ?></td>
          <td><?= dinero((float) $producto['costo']) ?></td>
          <td><?= (int) $producto['stock'] ?><?= (int) $producto['stock'] === 0 ? ' — Agotado' : '' ?></td>
          <td><?= (int) $producto['activo'] === 1 ? '<span class="badge badge--pagado">Activo</span>' : '<span class="badge badge--cancelado">Inactivo</span>' ?></td>
          <td>
            <div class="formulario-inline">
              <a class="enlace" href="<?= url('inventario/stock/' . (int) $producto['id']) ?>">Stock</a>
              <a class="enlace" href="<?= url('inventario/editar/' . (int) $producto['id']) ?>">Editar</a>
              <form method="post" action="<?= url('inventario/' . (int) $producto['id'] . '/estado') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <button class="enlace-boton" type="submit"><?= (int) $producto['activo'] === 1 ? 'Desactivar' : 'Activar' ?></button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
