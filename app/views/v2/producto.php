<?php
/** Ficha del tema v2: la vista previa vive sobre la imagen principal. */
$colorEquipo = colorEquipoV2($producto['nombre']);
?>
<nav class="migas"><a href="<?= url('catalogo') ?>">Catálogo</a> / <?= e($producto['nombre']) ?></nav>

<div class="detalle-producto">
  <div class="detalle-producto__visual" style="--color-equipo: <?= e($colorEquipo) ?>" data-color="<?= e($colorEquipo) ?>">
    <?= imagen_producto($producto) ?>

    <?php if ((int) $producto['personalizable'] === 1): ?>
      <div class="vista-previa" aria-label="Vista previa de la personalización en la espalda">
        <span class="vista-previa__etiqueta">Espalda</span>
        <svg class="vista-previa__espada" viewBox="0 0 300 400" aria-hidden="true">
          <path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 L210 80 L230 104 L268 78 L225 30 L195 18 Q180 40 150 40 Q120 40 105 18 Z" fill="currentColor" opacity=".94"/>
          <path d="M105 18 L75 30 L32 78 L70 104 L90 80 L90 300 Q150 316 210 300 L210 80 L230 104 L268 78 L225 30 L195 18" fill="none" stroke="#ffffff" stroke-opacity=".24" stroke-width="3"/>
          <rect x="62" y="298" width="176" height="24" rx="12" fill="#0d1408" opacity=".28"/>
        </svg>
        <span class="vista-previa__nombre" data-vista-nombre>TU NOMBRE</span>
        <span class="vista-previa__dorsal" data-vista-dorsal>00</span>
      </div>
    <?php endif; ?>
  </div>

  <div class="detalle-producto__info">
    <p class="etiqueta"><?= e($producto['liga']) ?> · <?= e($producto['categoria']) ?></p>
    <h1><?= e($producto['nombre']) ?></h1>
    <p class="texto-suave"><?= e($producto['descripcion']) ?></p>
    <p class="precio precio--grande"><?= dinero((float) $producto['precio']) ?></p>

    <form method="post" action="<?= url('carrito/agregar') ?>" class="formulario">
      <?= csrf_field() ?>
      <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">

      <label id="tallas-etiqueta">Talla</label>
      <div class="tallas" role="group" aria-labelledby="tallas-etiqueta">
        <?php $marcada = false; ?>
        <?php foreach ($tallas as $talla): ?>
          <?php $disponible = (int) $talla['existencias'] > 0; ?>
          <?php $checked = $disponible && !$marcada; ?>
          <?php if ($checked) { $marcada = true; } ?>
          <label class="talla">
            <input type="radio" name="talla_id" value="<?= (int) $talla['id'] ?>" <?= $checked ? 'checked' : '' ?> <?= !$disponible ? 'disabled' : '' ?> required>
            <span><?= e($talla['etiqueta']) ?><?= $disponible ? '' : ' — Agotada' ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <label for="cantidad">Cantidad</label>
      <input id="cantidad" type="number" name="cantidad" value="1" min="1" max="20" required>

      <?php if ((int) $producto['personalizable'] === 1): ?>
        <fieldset class="personalizacion">
          <legend>Personaliza tu jersey</legend>
          <label for="nombre_personalizado">Nombre (máx. 12 caracteres, sin palabras ofensivas)</label>
          <input id="nombre_personalizado" name="nombre_personalizado" maxlength="12" placeholder="Ej. LEO">
          <label for="dorsal">Dorsal (máx. 2 dígitos)</label>
          <input id="dorsal" type="number" name="dorsal" min="0" max="99" placeholder="Ej. 10">
          <p class="texto-suave">La validación definitiva la realiza el servidor al agregar al carrito.</p>
        </fieldset>
      <?php endif; ?>

      <button class="boton" type="submit">Agregar al carrito</button>
    </form>
  </div>
</div>
