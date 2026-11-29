<div class="seccion__cabecera">
  <div>
    <p class="etiqueta">Paso 2 de 3</p>
    <h1>Revisa y paga</h1>
  </div>
  <a class="enlace-secundario" href="<?= url('checkout') ?>">← Cambiar dirección</a>
</div>

<?= pasos_checkout_v2(2) ?>

<div class="checkout">
  <section class="tarjeta-form">
    <h2>Dirección de entrega</h2>
    <div class="direccion-resumen">
      <strong><?= e($direccion['calle']) ?> <?= e($direccion['numero_ext'] ?? '') ?></strong><br>
      <?= e($direccion['colonia']) ?>, <?= e($direccion['codigo_postal']) ?> <?= e($direccion['ciudad']) ?>, <?= e($direccion['estado']) ?>
      <?php if (($direccion['referencia'] ?? '') !== ''): ?>
        <br><span class="texto-suave">Referencia: <?= e($direccion['referencia']) ?></span>
      <?php endif; ?>
    </div>

    <div class="modo-demo">
      <p class="etiqueta">Modo demostración</p>
      <p class="texto-suave">La pasarela es simulada: elige «Aprobar pago» o «Rechazar pago». No se solicitan ni guardan datos de tarjeta (RNF-04).</p>
      <form method="post" action="<?= url('pedidos') ?>" class="formulario" data-confirmar="¿Confirmar el pedido con esta dirección?">
        <?= csrf_field() ?>
        <input type="hidden" name="direccion_id" value="<?= (int) $direccion['id'] ?>">
        <label for="resultado">Resultado del pago simulado</label>
        <select id="resultado" name="resultado">
          <option value="aprobado">Aprobar pago (demo)</option>
          <option value="rechazado">Rechazar pago (demo)</option>
        </select>
        <button class="boton" type="submit">Pagar <?= dinero($total) ?></button>
      </form>
    </div>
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
    <p class="texto-suave">Pago en línea (modo demo): no se guardan datos de tarjeta.</p>
  </aside>
</div>
