<div class="checkout-v2">
  <div class="checkout-v2__header">
    <a href="<?= url() ?>" class="checkout-v2__logo">
      <span class="checkout-v2__logo-icono" aria-hidden="true"></span>
      <span class="checkout-v2__logo-texto">SportVibes</span>
    </a>
    <a href="<?= url('carrito') ?>" class="checkout-v2__volver">
      <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
      <span>Volver al carrito</span>
    </a>
  </div>

  <?= pasos_checkout_v2(1) ?>

  <div class="checkout-v2__contenido">
    <section class="checkout-v2__formulario">
      <h1 class="checkout-v2__titulo">Dirección de entrega</h1>

      <?php if ($direcciones !== []): ?>
        <form method="get" action="<?= url('checkout/pago') ?>" class="checkout-v2__form">
          <div class="checkout-v2__direcciones">
            <h2 class="checkout-v2__subtitulo">Tus direcciones guardadas</h2>
            <?php foreach ($direcciones as $indice => $direccion): ?>
              <label class="checkout-v2__direccion-opcion">
                <input type="radio" name="direccion" value="<?= (int) $direccion['id'] ?>" <?= $indice === 0 ? 'checked' : '' ?> required>
                <div class="checkout-v2__direccion-contenido">
                  <strong class="checkout-v2__direccion-calle"><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></strong>
                  <span class="checkout-v2__direccion-detalles">
                    <?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?><br>
                    <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?>
                  </span>
                  <?php if (($direccion['referencia'] ?? '') !== ''): ?>
                    <span class="checkout-v2__direccion-referencia">Referencia: <?= e($direccion['referencia']) ?></span>
                  <?php endif; ?>
                </div>
              </label>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="checkout-v2__boton-principal">
            <span>GUARDAR Y CONTINUAR AL PAGO</span>
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
          </button>
        </form>

        <details class="checkout-v2__nueva-direccion">
          <summary class="checkout-v2__nueva-titulo">
            <span class="material-symbols-outlined" aria-hidden="true">add</span>
            <span>Usar una dirección nueva</span>
          </summary>
          <form method="post" action="<?= url('direcciones') ?>" class="checkout-v2__form-nueva">
            <?= csrf_field() ?>
            <div class="checkout-v2__campos">
              <div class="checkout-v2__campo checkout-v2__campo--8">
                <label for="calle">Calle</label>
                <input type="text" id="calle" name="calle" required maxlength="150">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--4">
                <label for="numero_ext">Número exterior</label>
                <input type="text" id="numero_ext" name="numero_ext" maxlength="20">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--8">
                <label for="colonia">Colonia</label>
                <input type="text" id="colonia" name="colonia" required maxlength="100">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--4">
                <label for="codigo_postal">Código postal</label>
                <input type="text" id="codigo_postal" name="codigo_postal" required inputmode="numeric" maxlength="5" pattern="\d{5}">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--6">
                <label for="ciudad">Ciudad</label>
                <input type="text" id="ciudad" name="ciudad" required maxlength="100">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--6">
                <label for="estado">Estado</label>
                <input type="text" id="estado" name="estado" required maxlength="100">
              </div>
              <div class="checkout-v2__campo checkout-v2__campo--12">
                <label for="referencia">Referencia (opcional)</label>
                <input type="text" id="referencia" name="referencia" maxlength="200" placeholder="Ej: Entre calles, color de casa, etc.">
              </div>
            </div>
            <button type="submit" class="checkout-v2__boton-secundario">Guardar y usar esta dirección</button>
          </form>
        </details>
      <?php else: ?>
        <div class="checkout-v2__sin-direcciones">
          <p class="checkout-v2__aviso">Aún no tienes direcciones guardadas. Captura una dirección para continuar con tu pedido.</p>
        </div>
        <form method="post" action="<?= url('direcciones') ?>" class="checkout-v2__form-nueva">
          <?= csrf_field() ?>
          <div class="checkout-v2__campos">
            <div class="checkout-v2__campo checkout-v2__campo--8">
              <label for="calle">Calle</label>
              <input type="text" id="calle" name="calle" required maxlength="150">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--4">
              <label for="numero_ext">Número exterior</label>
              <input type="text" id="numero_ext" name="numero_ext" maxlength="20">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--8">
              <label for="colonia">Colonia</label>
              <input type="text" id="colonia" name="colonia" required maxlength="100">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--4">
              <label for="codigo_postal">Código postal</label>
              <input type="text" id="codigo_postal" name="codigo_postal" required inputmode="numeric" maxlength="5" pattern="\d{5}">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--6">
              <label for="ciudad">Ciudad</label>
              <input type="text" id="ciudad" name="ciudad" required maxlength="100">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--6">
              <label for="estado">Estado</label>
              <input type="text" id="estado" name="estado" required maxlength="100">
            </div>
            <div class="checkout-v2__campo checkout-v2__campo--12">
              <label for="referencia">Referencia (opcional)</label>
              <input type="text" id="referencia" name="referencia" maxlength="200" placeholder="Ej: Entre calles, color de casa, etc.">
            </div>
          </div>
          <button type="submit" class="checkout-v2__boton-principal">
            <span>GUARDAR Y CONTINUAR AL PAGO</span>
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
          </button>
        </form>
      <?php endif; ?>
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
