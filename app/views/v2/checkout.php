<div class="seccion__cabecera">
  <div>
    <p class="etiqueta">Paso 1 de 3</p>
    <h1>¿Dónde entregamos tu pedido?</h1>
  </div>
  <a class="enlace-secundario" href="<?= url('carrito') ?>">← Volver al carrito</a>
</div>

<?= pasos_checkout_v2(1) ?>

<div class="checkout">
  <section class="tarjeta-form">
    <?php if ($direcciones !== []): ?>
      <h2>Tus direcciones</h2>
      <form method="get" action="<?= url('checkout/pago') ?>" class="formulario">
        <?php foreach ($direcciones as $indice => $direccion): ?>
          <label class="opcion">
            <input type="radio" name="direccion" value="<?= (int) $direccion['id'] ?>" <?= $indice === 0 ? 'checked' : '' ?> required>
            <span>
              <strong><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></strong><br>
              <?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?> <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?>
            </span>
          </label>
        <?php endforeach; ?>
        <button class="boton" type="submit">Continuar al pago</button>
      </form>
    <?php endif; ?>

    <details class="ayuda">
      <summary><?= $direcciones !== [] ? 'Usar una dirección nueva' : 'Captura tu dirección' ?></summary>
      <form method="post" action="<?= url('direcciones') ?>" class="formulario">
        <?= csrf_field() ?>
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

    <?php if ($direcciones === []): ?>
      <div class="aviso aviso--info">Guarda una dirección para continuar con el pago.</div>
    <?php endif; ?>
  </section>

  <aside class="resumen">
    <h2>Tu pedido</h2>
    <ul class="resumen__lista">
      <?php foreach ($items as $item): ?>
        <li><?= e($item['cantidad']) ?> × <?= e($item['nombre']) ?> (<?= e($item['talla']) ?>)</li>
      <?php endforeach; ?>
    </ul>
    <p><span>Subtotal</span><strong><?= dinero($subtotal) ?></strong></p>
    <p><span>Envío</span><strong><?= dinero($envio) ?></strong></p>
    <p class="resumen__total"><span>Total</span><strong><?= dinero($total) ?></strong></p>
  </aside>
</div>
