<nav class="migas"><a href="<?= url('inventario') ?>">Inventario</a> / Editar artículo</nav>

<div class="formulario-centrado">
  <h1>Editar <?= e($producto['nombre']) ?></h1>

  <form method="post" action="<?= url('inventario/editar/' . (int) $producto['id']) ?>" enctype="multipart/form-data" class="formulario tarjeta-form">
    <?= csrf_field() ?>
    <label for="codigo_barras">Código de barras</label>
    <input id="codigo_barras" name="codigo_barras" required maxlength="64" value="<?= e($producto['codigo_barras']) ?>">

    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" required maxlength="150" value="<?= e($producto['nombre']) ?>">

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3" maxlength="1000"><?= e($producto['descripcion'] ?? '') ?></textarea>

    <div class="formulario__fila">
      <div>
        <label for="imagen_archivo">Reemplazar imagen frontal</label>
        <input id="imagen_archivo" type="file" name="imagen_archivo" accept="image/webp,image/png,image/jpeg">
      </div>
      <div>
        <label for="imagen">Archivo frontal actual</label>
        <input id="imagen" name="imagen" maxlength="255" value="<?= e($producto['imagen'] ?? '') ?>">
      </div>
    </div>

    <div class="formulario__fila">
      <div>
        <label for="espalda_archivo">Reemplazar imagen de espalda</label>
        <input id="espalda_archivo" type="file" name="espalda_archivo" accept="image/webp,image/png,image/jpeg">
      </div>
      <div>
        <label for="imagen_espalda">Archivo de espalda actual</label>
        <input id="imagen_espalda" name="imagen_espalda" maxlength="255" value="<?= e($producto['imagen_espalda'] ?? '') ?>">
      </div>
    </div>

    <div class="formulario__fila">
      <div>
        <label for="precio">Precio</label>
        <input id="precio" type="number" step="0.01" min="1" name="precio" required value="<?= e((string) $producto['precio']) ?>">
      </div>
      <div>
        <label for="costo">Costo</label>
        <input id="costo" type="number" step="0.01" min="0" name="costo" value="<?= e((string) $producto['costo']) ?>">
      </div>
    </div>

    <label for="liga_id">Liga</label>
    <select id="liga_id" name="liga_id" required>
      <?php foreach ($ligas as $liga): ?>
        <option value="<?= (int) $liga['id'] ?>" <?= (int) $liga['id'] === (int) $producto['liga_id'] ? 'selected' : '' ?>><?= e($liga['nombre']) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="categoria_id">Categoría</label>
    <select id="categoria_id" name="categoria_id" required>
      <?php foreach ($categorias as $categoria): ?>
        <option value="<?= (int) $categoria['id'] ?>" <?= (int) $categoria['id'] === (int) $producto['categoria_id'] ? 'selected' : '' ?>><?= e($categoria['nombre']) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="variante">Variante</label>
    <select id="variante" name="variante">
      <?php $var = (string) ($producto['variante'] ?? 'local'); ?>
      <option value="local" <?= $var === 'local' ? 'selected' : '' ?>>Local</option>
      <option value="visitante" <?= $var === 'visitante' ? 'selected' : '' ?>>Visitante</option>
      <option value="unica" <?= $var === 'unica' ? 'selected' : '' ?>>Única (Esports)</option>
    </select>

    <label class="opcion">
      <input type="checkbox" name="personalizable" value="1" <?= (int) $producto['personalizable'] === 1 ? 'checked' : '' ?>>
      Permite nombre y dorsal
    </label>

    <div class="formulario-inline">
      <button class="boton" type="submit">Guardar cambios</button>
      <a class="enlace" href="<?= url('inventario/stock/' . (int) $producto['id']) ?>">Editar stock por talla</a>
    </div>
  </form>
</div>