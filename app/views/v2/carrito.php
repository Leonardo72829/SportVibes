<?php
/** Carrito del tema v2. Corrige el resumen sin tocar la vista original. */
$urlImagenItem = static function (array $item): string {
    $archivo = basename((string) ($item['imagen'] ?? ''));
    if ($archivo === '' || $archivo === '.') {
        return '';
    }
    $base = dirname(__DIR__, 3) . '/public/assets/img/';
    $candidatos = [
        'v2/' . $archivo,
        'v2/' . pathinfo($archivo, PATHINFO_FILENAME) . '.webp',
        $archivo,
    ];
    foreach ($candidatos as $ruta) {
        if (is_file($base . $ruta)) {
            return e(url('assets/img/' . $ruta));
        }
    }
    return '';
};
?>
<div class="seccion__cabecera">
  <div>
    <p class="etiqueta">Tu selección</p>
    <h1>Mi carrito</h1>
  </div>
  <a class="enlace-secundario" href="<?= url('catalogo') ?>">Seguir comprando →</a>
</div>

<?php if ($items === []): ?>
  <div class="aviso aviso--info">Tu carrito está vacío. <a class="enlace" href="<?= url('catalogo') ?>">Explora el catálogo</a>.</div>
<?php else: ?>
  <div class="carrito">
    <div class="carrito__lista">
      <?php foreach ($items as $item): ?>
        <?php $subtotalFila = (float) $item['precio'] * (int) $item['cantidad']; ?>
        <article class="carrito-item">
          <div class="carrito-item__img">
            <?php $src = $urlImagenItem($item); ?>
            <?php if ($src !== ''): ?>
              <img src="<?= $src ?>" alt="<?= e($item['nombre']) ?>" loading="lazy">
            <?php endif; ?>
          </div>
          <div>
            <p class="etiqueta"><?= e($item['talla']) ?></p>
            <h3><?= e($item['nombre']) ?></h3>
            <p class="texto-suave"><?= dinero((float) $item['precio']) ?> c/u</p>
            <p>
              <?php if ($item['nombre_personalizado'] || $item['dorsal'] !== null): ?>
                <?= e($item['nombre_personalizado'] ?? '—') ?> · #<?= e($item['dorsal'] ?? '—') ?>
              <?php else: ?>
                <span class="texto-suave">Sin personalizar</span>
              <?php endif; ?>
            </p>
          </div>
          <div>
            <p class="precio"><?= dinero($subtotalFila) ?></p>
            <div class="carrito-item__acciones">
              <form method="post" action="<?= url('carrito/actualizar') ?>" class="formulario-inline" data-cantidad-form>
                <?= csrf_field() ?>
                <input type="hidden" name="producto_id" value="<?= (int) $item['producto_id'] ?>">
                <input type="hidden" name="talla_id" value="<?= (int) $item['talla_id'] ?>">
                <button class="cantidad-btn" type="button" data-cantidad-menos aria-label="Quitar una unidad de <?= e($item['nombre']) ?>">−</button>
                <input type="number" name="cantidad" value="<?= (int) $item['cantidad'] ?>" min="0" max="20" inputmode="numeric" aria-label="Cantidad de <?= e($item['nombre']) ?>">
                <button class="cantidad-btn" type="button" data-cantidad-mas aria-label="Agregar una unidad de <?= e($item['nombre']) ?>">+</button>
                <button class="boton boton--pequeno boton--claro" type="submit" data-actualizar>Actualizar</button>
              </form>
              <form method="post" action="<?= url('carrito/quitar') ?>" class="formulario-inline" data-confirmar="¿Quitar este artículo del carrito?">
                <?= csrf_field() ?>
                <input type="hidden" name="producto_id" value="<?= (int) $item['producto_id'] ?>">
                <input type="hidden" name="talla_id" value="<?= (int) $item['talla_id'] ?>">
                <button class="enlace-boton enlace-boton--peligro boton--pequeno" type="submit">Quitar</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <aside class="resumen">
      <h2>Resumen</h2>
      <p><span>Subtotal</span><strong><?= dinero($subtotal) ?></strong></p>
      <p><span>Envío (monto fijo dentro de México)</span><strong><?= dinero($envio) ?></strong></p>
      <p class="resumen__total"><span>Total</span><strong><?= dinero($total) ?></strong></p>
      <a class="boton" href="<?= url('checkout') ?>">Finalizar compra</a>
    </aside>
  </div>
<?php endif; ?>
