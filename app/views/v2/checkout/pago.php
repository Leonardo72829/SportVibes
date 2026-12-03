<div class="checkout-v2">
  <div class="checkout-v2__header">
    <a href="<?= url() ?>" class="checkout-v2__logo">
      <span class="checkout-v2__logo-icono" aria-hidden="true"></span>
      <span class="checkout-v2__logo-texto">SportVibes</span>
    </a>
    <a href="<?= url('checkout') ?>" class="checkout-v2__volver">
      <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
      <span>Cambiar dirección</span>
    </a>
  </div>

  <?= pasos_checkout_v2(2) ?>

  <div class="checkout-v2__contenido">
    <section class="checkout-v2__formulario">
      <h1 class="checkout-v2__titulo">Revisa y paga</h1>

      <div class="checkout-v2__seccion">
        <h2 class="checkout-v2__subtitulo">Dirección de entrega</h2>
        <div class="checkout-v2__direccion-seleccionada">
          <strong class="checkout-v2__direccion-calle"><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></strong>
          <span class="checkout-v2__direccion-detalles">
            <?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?><br>
            <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?>
          </span>
          <?php if (($direccion['referencia'] ?? '') !== ''): ?>
            <span class="checkout-v2__direccion-referencia">Referencia: <?= e($direccion['referencia']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="checkout-v2__seccion checkout-v2__pago">
        <h2 class="checkout-v2__subtitulo">Método de pago</h2>
        <div class="checkout-v2__modo-demo">
          <div class="checkout-v2__modo-demo-header">
            <span class="material-symbols-outlined" aria-hidden="true">info</span>
            <span class="checkout-v2__modo-demo-etiqueta">Modo demostración</span>
          </div>
          <p class="checkout-v2__modo-demo-texto">La pasarela es simulada: elige «Aprobar pago» o «Rechazar pago». No se solicitan ni guardan datos de tarjeta.</p>
          <form method="post" action="<?= url('pedidos') ?>" class="checkout-v2__form-pago" data-confirmar="¿Confirmar el pedido con esta dirección?">
            <?= csrf_field() ?>
            <input type="hidden" name="direccion_id" value="<?= (int) $direccion['id'] ?>">
            <div class="checkout-v2__campo checkout-v2__campo--12">
              <label for="resultado">Resultado del pago simulado</label>
              <select id="resultado" name="resultado">
                <option value="aprobado">Aprobar pago (demo)</option>
                <option value="rechazado">Rechazar pago (demo)</option>
              </select>
            </div>
            <button type="submit" class="checkout-v2__boton-principal">
              <span>PAGAR <?= dinero($total) ?></span>
              <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </button>
          </form>
        </div>
      </div>
    </section>

    <aside class="checkout-v2__resumen">
      <div class="checkout-v2__resumen-contenido">
        <div class="checkout-v2__resumen-header">
          <h2 class="checkout-v2__resumen-titulo">Tu pedido</h2>
          <span class="checkout-v2__resumen-contador"><?= count($items) ?> <?= count($items) === 1 ? 'artículo' : 'artículos' ?></span>
        </div>

        <ul class="checkout-v2__resumen-lista">
          <?php foreach ($items as $item): ?>
            <li class="checkout-v2__resumen-item">
              <div class="checkout-v2__resumen-item-imagen">
                <?php if (!empty($item['imagen'])): ?>
                  <img src="<?= url('assets/img/' . e($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" loading="lazy">
                <?php else: ?>
                  <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
                <?php endif; ?>
              </div>
              <div class="checkout-v2__resumen-item-info">
                <h3 class="checkout-v2__resumen-item-nombre"><?= e($item['nombre']) ?></h3>
                <p class="checkout-v2__resumen-item-detalles">
                  Talla: <?= e($item['talla']) ?> · Cantidad: <?= (int) $item['cantidad'] ?>
                </p>
                <p class="checkout-v2__resumen-item-precio"><?= dinero((float) $item['precio'] * (int) $item['cantidad']) ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="checkout-v2__resumen-totales">
          <div class="checkout-v2__resumen-fila">
            <span>Subtotal</span>
            <strong><?= dinero($subtotal) ?></strong>
          </div>
          <div class="checkout-v2__resumen-fila">
            <span>Envío</span>
            <strong><?= dinero($envio) ?></strong>
          </div>
          <div class="checkout-v2__resumen-total">
            <span>Total</span>
            <strong><?= dinero($total) ?></strong>
          </div>
        </div>

        <div class="checkout-v2__resumen-nota">
          <span class="material-symbols-outlined" aria-hidden="true">lock</span>
          <p>Pago procesado en entorno seguro. Esta tienda utiliza una pasarela simulada con fines demostrativos.</p>
        </div>
      </div>
    </aside>
  </div>
</div>
