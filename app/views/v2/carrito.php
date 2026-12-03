<?php
/**
 * Carrito del tema v2. Conserva los formularios con CSRF y las rutas reales de
 * actualización y borrado; el diseño replica el panel aprobado.
 */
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

$unidades = 0;
foreach ($items as $item) {
    $unidades += (int) $item['cantidad'];
}
?>
<div class="carrito-pagina">
  <div class="seccion__cabecera carrito-cabecera">
    <div>
      <p class="etiqueta">Tu selección</p>
      <h1>Mi carrito</h1>
    </div>
    <a class="enlace-secundario" href="<?= url('catalogo') ?>">
      <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
      <span>Seguir comprando</span>
    </a>
  </div>

  <?php if ($items === []): ?>
    <section class="carrito-vacio">
      <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
      <h2 class="carrito-vacio__titulo">Tu carrito está vacío</h2>
      <p>Explora el catálogo para elegir tu jersey y personalizarlo.</p>
      <a class="boton" href="<?= url('catalogo') ?>">Ir al catálogo</a>
    </section>
  <?php else: ?>
    <div class="carrito">
      <div class="carrito__lista">
        <?php foreach ($items as $item): ?>
          <?php
          $subtotalFila = (float) $item['precio'] * (int) $item['cantidad'];
          $src = $urlImagenItem($item);
          $liga = trim((string) ($item['liga'] ?? ''));
          $maximo = max(1, min(20, (int) ($item['existencias'] ?? 20)));
          $personalizado = (string) ($item['nombre_personalizado'] ?? '') !== '' || ($item['dorsal'] ?? null) !== null;
          ?>
          <article class="carrito-item" data-carrito-item>
            <div class="carrito-item__miniatura">
              <?php if ($src !== ''): ?>
                <img src="<?= $src ?>" alt="<?= e($item['nombre']) ?>" loading="lazy">
              <?php else: ?>
                <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
              <?php endif; ?>
            </div>

            <div class="carrito-item__cuerpo">
              <div class="carrito-item__meta">
                <span class="carrito-item__talla">Talla <?= e($item['talla']) ?></span>
                <?php if ($liga !== ''): ?>
                  <span class="carrito-item__liga"><?= e($liga) ?></span>
                <?php endif; ?>
              </div>
              <h2 class="carrito-item__nombre"><?= e($item['nombre']) ?></h2>
              <div class="carrito-item__detalle">
                <span class="carrito-item__cada"><?= dinero((float) $item['precio']) ?> c/u</span>
                <span class="carrito-item__separador" aria-hidden="true">·</span>
                <span class="carrito-item__personalizacion">
                  <?php if ($personalizado): ?>
                    <?= e($item['nombre_personalizado'] ?? '—') ?> · #<?= e($item['dorsal'] ?? '—') ?>
                  <?php else: ?>
                    Sin personalizar
                  <?php endif; ?>
                </span>
              </div>
            </div>

            <div class="carrito-item__lado">
              <p class="carrito-item__total"><?= dinero($subtotalFila) ?></p>

              <div class="carrito-item__acciones">
                <form method="post" action="<?= url('carrito/actualizar') ?>" class="carrito-cantidad" data-cantidad-form>
                  <?= csrf_field() ?>
                  <input type="hidden" name="carrito_id" value="<?= (int) $item['id'] ?>">
                  <input type="hidden" name="producto_id" value="<?= (int) $item['producto_id'] ?>">
                  <input type="hidden" name="talla_id" value="<?= (int) $item['talla_id'] ?>">
                  <button class="carrito-cantidad__btn" type="button" data-cantidad-menos aria-label="Quitar una unidad de <?= e($item['nombre']) ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">remove</span>
                  </button>
                  <input type="number" name="cantidad" value="<?= (int) $item['cantidad'] ?>" min="0" max="<?= $maximo ?>" inputmode="numeric" aria-label="Cantidad de <?= e($item['nombre']) ?>">
                  <button class="carrito-cantidad__btn" type="button" data-cantidad-mas aria-label="Agregar una unidad de <?= e($item['nombre']) ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">add</span>
                  </button>
                  <button class="carrito-cantidad__actualizar" type="submit" data-actualizar>Actualizar</button>
                </form>

                <form method="post" action="<?= url('carrito/quitar') ?>" class="carrito-quitar" data-confirmar="¿Quitar este artículo del carrito?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="carrito_id" value="<?= (int) $item['id'] ?>">
                  <input type="hidden" name="producto_id" value="<?= (int) $item['producto_id'] ?>">
                  <input type="hidden" name="talla_id" value="<?= (int) $item['talla_id'] ?>">
                  <button class="carrito-item__quitar" type="submit" aria-label="Quitar <?= e($item['nombre']) ?> del carrito">
                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                    <span>Quitar</span>
                  </button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <aside class="carrito-resumen" aria-label="Resumen de compra">
        <div class="carrito-resumen__cabecera">
          <h2 class="carrito-resumen__titulo">Resumen</h2>
          <span class="carrito-resumen__conteo"><?= $unidades === 1 ? '1 artículo' : $unidades . ' artículos' ?></span>
        </div>

        <div class="carrito-resumen__filas">
          <p>
            <span>Subtotal</span>
            <strong><?= dinero($subtotal) ?></strong>
          </p>
          <p>
            <span>Envío fijo en México</span>
            <strong><?= dinero($envio) ?></strong>
          </p>
          <p class="carrito-resumen__total">
            <span>Total</span>
            <strong><?= dinero($total) ?></strong>
          </p>
        </div>

        <a class="carrito-resumen__cta" href="<?= url('checkout') ?>">
          <span>Finalizar compra</span>
          <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
        </a>

        <div class="carrito-resumen__nota">
          <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
          <p>Envío con guía rastreable a todo México.</p>
        </div>
      </aside>
    </div>
  <?php endif; ?>
</div>
