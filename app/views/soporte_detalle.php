<nav class="migas"><a href="<?= url('soporte') ?>">Soporte</a> / <?= e($consulta['folio']) ?></nav>

<section class="tarjeta-form">
  <p class="etiqueta"><?= e($consulta['cliente']) ?> · <?= e($consulta['correo']) ?></p>
  <h1><?= e($consulta['folio']) ?></h1>
  <?php if ($consulta['numero_pedido'] !== null): ?>
    <p><strong>Pedido relacionado:</strong> <?= e($consulta['numero_pedido']) ?></p>
  <?php endif; ?>
  <p><?= nl2br(e($consulta['mensaje'])) ?></p>
</section>

<?php if (!empty($pedido)): ?>
  <section class="tarjeta-form" style="margin-top: 1rem;">
    <p class="etiqueta">Consulta de pedido (solo lectura)</p>
    <h2><?= e($pedido['numero_pedido']) ?> <?= estadoBadge($pedido['estado']) ?></h2>
    <p class="texto-suave">
      Realizado: <?= e(fecha($pedido['fecha_pedido'])) ?>
      · Total: <strong><?= dinero((float) $pedido['total']) ?></strong>
      · Guía: <strong><?= $pedido['numero_guia'] !== null ? e($pedido['numero_guia']) : 'Sin asignar' ?></strong>
    </p>
    <p class="texto-suave">
      Envío: <?= e($pedido['calle']) ?> <?= e($pedido['numero_ext'] ?? '') ?>,
      Col. <?= e($pedido['colonia']) ?>, <?= e($pedido['codigo_postal']) ?>
      <?= e($pedido['ciudad']) ?>, <?= e($pedido['estado_envio']) ?>
    </p>
    <?php if (!empty($pedidoItems)): ?>
      <div class="tabla-contenedor">
        <table class="tabla">
          <thead><tr><th>Prenda</th><th>Talla</th><th>Personalización</th><th>Cant.</th><th>Precio</th></tr></thead>
          <tbody>
            <?php foreach ($pedidoItems as $item): ?>
              <tr>
                <td><?= e($item['nombre']) ?></td>
                <td><?= e($item['talla']) ?></td>
                <td>
                  <?php if ($item['nombre_personalizado'] || $item['dorsal'] !== null): ?>
                    <?= e($item['nombre_personalizado'] ?? '—') ?> · #<?= e($item['dorsal'] ?? '—') ?>
                  <?php else: ?>—<?php endif; ?>
                </td>
                <td><?= (int) $item['cantidad'] ?></td>
                <td><?= dinero((float) $item['precio_unitario'] * (int) $item['cantidad']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
<?php endif; ?>

<h2>Respuestas previas</h2>
<?php if ($respuestas === []): ?>
  <div class="aviso aviso--info">Todavía no hay respuestas.</div>
<?php else: ?>
  <?php foreach ($respuestas as $respuesta): ?>
    <article class="tarjeta-form">
      <p class="etiqueta"><?= e($respuesta['autor']) ?> · <?= e(fecha($respuesta['fecha'])) ?></p>
      <p><?= nl2br(e($respuesta['mensaje'])) ?></p>
    </article>
  <?php endforeach; ?>
<?php endif; ?>

<h2>Nueva respuesta</h2>
<form method="post" action="<?= url('soporte/' . (int) $consulta['id'] . '/responder') ?>" class="formulario tarjeta-form">
  <?= csrf_field() ?>
  <label for="mensaje">Mensaje para el cliente</label>
  <textarea id="mensaje" name="mensaje" rows="5" minlength="5" maxlength="2000" required></textarea>
  <button class="boton" type="submit">Enviar respuesta por correo</button>
</form>
