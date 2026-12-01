<nav class="migas"><a href="<?= url('logistica') ?>">Logística</a> / <?= e($pedido['numero_pedido']) ?></nav>

<div class="seccion__cabecera">
  <div>
    <p class="etiqueta">Orden de empaque y envío</p>
    <h1><?= e($pedido['numero_pedido']) ?> <?= estadoBadge($pedido['estado']) ?></h1>
    <p class="texto-suave">Cliente: <?= e($pedido['cliente']) ?> (<?= e($pedido['correo']) ?>) · Pedido el <?= e(fecha($pedido['fecha_pedido'])) ?></p>
  </div>
  <button type="button" class="boton boton--claro boton--pequeno no-imprimir" data-imprimir>Imprimir guía de empaque</button>
</div>

<div class="detalle-pedido">
  <section>
    <h2>Prendas a empacar</h2>
    <div class="tabla-contenedor">
      <table class="tabla">
        <thead><tr><th>Producto</th><th>Talla</th><th>Personalización</th><th>Tipografía</th><th>Cant.</th></tr></thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td><strong><?= e($item['nombre']) ?></strong></td>
              <td><?= e($item['talla']) ?></td>
              <td>
                <?php if ($item['nombre_personalizado'] || $item['dorsal'] !== null): ?>
                  <?= e($item['nombre_personalizado'] ?? '—') ?> · #<?= e($item['dorsal'] ?? '—') ?>
                <?php else: ?>
                  <span class="texto-suave">Sin personalizar</span>
                <?php endif; ?>
              </td>
              <td><?= e($item['fuente_personalizada'] ?: 'Estándar') ?></td>
              <td><strong><?= (int) $item['cantidad'] ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <h2>Historial de estados</h2>
    <ol class="linea-tiempo">
      <?php foreach ($historial as $evento): ?>
        <li><strong><?= e(str_replace('_', ' ', $evento['estado'])) ?></strong> · <?= e(fecha($evento['fecha'])) ?> (<?= e($evento['usuario']) ?>)</li>
      <?php endforeach; ?>
    </ol>
  </section>

  <aside class="resumen">
    <h2>Dirección de envío</h2>
    <p class="texto-suave">
      <strong><?= e($pedido['cliente']) ?></strong><br>
      <?= e($pedido['calle']) ?> <?= e($pedido['numero_ext'] ?? '') ?><br>
      Col. <?= e($pedido['colonia']) ?>, C.P. <?= e($pedido['codigo_postal']) ?><br>
      <?= e($pedido['ciudad']) ?>, <?= e($pedido['estado_envio']) ?>
    </p>
    <?php if (!empty($pedido['referencia'])): ?>
      <p class="texto-suave"><strong>Referencia:</strong> <?= e($pedido['referencia']) ?></p>
    <?php endif; ?>

    <p><span>Guía actual</span><strong><?= $pedido['numero_guia'] !== null ? e($pedido['numero_guia']) : 'Sin asignar' ?></strong></p>
    <p class="resumen__total"><span>Total pagado</span><strong><?= dinero((float) $pedido['total']) ?></strong></p>

    <div class="no-imprimir">
      <form method="post" action="<?= url('logistica/' . (int) $pedido['id'] . '/guia') ?>" class="formulario">
        <?= csrf_field() ?>
        <label for="numero_guia">Número de guía</label>
        <input id="numero_guia" type="text" name="numero_guia" maxlength="60" value="<?= e($pedido['numero_guia'] ?? '') ?>" placeholder="Ej. DHL-99887766">
        <button class="boton boton--claro" type="submit">Guardar guía</button>
      </form>

      <form method="post" action="<?= url('logistica/' . (int) $pedido['id'] . '/estado') ?>" class="formulario" style="margin-top: .75rem;">
        <?= csrf_field() ?>
        <input type="hidden" name="numero_guia" value="<?= e($pedido['numero_guia'] ?? '') ?>">
        <label for="estado">Actualizar estado del envío</label>
        <select id="estado" name="estado">
          <?php foreach ($estados as $estado): ?>
            <option value="<?= e($estado) ?>" <?= $estado === $pedido['estado'] ? 'selected' : '' ?>>
              <?= e(str_replace('_', ' ', $estado)) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="boton" type="submit">Guardar estado y notificar</button>
      </form>
    </div>
  </aside>
</div>