<?php
/** Ficha del tema v2: personalización en un diálogo con espalda real. */
$colorEquipo = colorEquipoV2($producto['nombre']);
$archivoFrente = basename((string) ($producto['imagen'] ?? ''));
$archivoEspalda = basename((string) ($producto['imagen_espalda'] ?? ''));
$slugEspalda = preg_replace('/^camiseta-/i', '', pathinfo($archivoFrente, PATHINFO_FILENAME)) ?? '';
if ($archivoEspalda !== '') {
    $slugEspalda = preg_replace('/^espalda-/i', '', pathinfo($archivoEspalda, PATHINFO_FILENAME)) ?? $slugEspalda;
}
$configEspalda = configuracionEspaldaV2(slug_v2($slugEspalda));
$estiloEspalda = '--color-equipo:' . $colorEquipo
    . ';--texto-espalda:' . $configEspalda['color_texto']
    . ';--nombre-y:' . $configEspalda['nombre_y']
    . ';--dorsal-y:' . $configEspalda['dorsal_y']
    . ';--tamano-nombre:' . $configEspalda['tamano_nombre']
    . ';--tamano-dorsal:' . $configEspalda['tamano_dorsal']
    . ';--curvatura:' . $configEspalda['curvatura'];
?>
<nav class="migas"><a href="<?= url('catalogo') ?>">Catálogo</a> / <?= e($producto['nombre']) ?></nav>

<div class="detalle-producto">
  <div class="detalle-producto__visual" style="--color-equipo: <?= e($colorEquipo) ?>" data-visor>
    <?= imagen_producto($producto) ?>
    <?php if ($archivoEspalda !== ''): ?>
      <img class="detalle-espalda" src="<?= e(url('assets/img/espaldas/' . $archivoEspalda)) ?>" alt="Espalda de <?= e($producto['nombre']) ?>" hidden>
    <?php endif; ?>
  </div>

  <div class="detalle-producto__info">
    <p class="etiqueta"><?= e($producto['liga']) ?> · <?= e($producto['categoria']) ?></p>
    <h1><?= e($producto['nombre']) ?></h1>
    <p class="texto-suave"><?= e($producto['descripcion']) ?></p>
    <p class="precio precio--grande"><?= dinero((float) $producto['precio']) ?></p>

    <?php if (Auth::id() === null || Auth::rol() === 'cliente'): ?>
    <?php if ($archivoEspalda !== '' && (Auth::id() === null || Auth::rol() === 'cliente')): ?>
      <div class="detalle-visor" data-detalle-visor>
        <button type="button" data-vista="frente" class="activo">Frente</button>
        <button type="button" data-vista="espalda">Espalda</button>
      </div>
    <?php endif; ?>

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
            <input type="radio" name="talla_id" value="<?= (int) $talla['id'] ?>" data-stock="<?= (int) $talla['existencias'] ?>" <?= $checked ? 'checked' : '' ?> <?= !$disponible ? 'disabled' : '' ?> required>
            <span><?= e($talla['etiqueta']) ?><?= $disponible ? '' : ' — Agotada' ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <label for="cantidad">Cantidad</label>
      <input id="cantidad" type="number" name="cantidad" value="1" min="1" max="20" required>

      <?php if ((int) $producto['personalizable'] === 1): ?>
        <input type="hidden" name="nombre_personalizado" value="" data-personalizacion-nombre disabled>
        <input type="hidden" name="dorsal" value="" data-personalizacion-dorsal disabled>
        <input type="hidden" name="fuente_personalizada" value="" data-personalizacion-fuente disabled>

        <button class="boton boton--claro personalizar-boton" type="button" data-abrir-personalizacion>
          Personalizar mi jersey
        </button>


        <details class="personalizacion-fallback">
          <summary>Personalización (sin JavaScript)</summary>
          <label for="nombre_personalizado">Nombre (máx. 12 caracteres, sin palabras ofensivas)</label>
          <input id="nombre_personalizado" name="nombre_personalizado" maxlength="12" placeholder="Ej. LEO" data-fallback-personalizacion>
          <label for="dorsal">Dorsal (máx. 2 dígitos)</label>
          <input id="dorsal" type="number" name="dorsal" min="0" max="99" placeholder="Ej. 10" data-fallback-personalizacion>
          <p class="texto-suave">La validación definitiva la realiza el servidor al agregar al carrito.</p>
        </details>
      <?php endif; ?>

      <button class="boton" type="submit">Agregar al carrito</button>
    </form>
    <?php else: ?>
      <p class="aviso aviso--info">Vista de personal interno: este rol no puede realizar compras.</p>
    <?php endif; ?>
  </div>
</div>

<?php if ((int) $producto['personalizable'] === 1 && (Auth::id() === null || Auth::rol() === 'cliente')): ?>
  <dialog data-dialogo-personalizacion aria-labelledby="titulo-personalizacion">
    <div class="dialogo__contenido">
      <div class="dialogo__cabecera">
        <h2 id="titulo-personalizacion">Personaliza tu jersey</h2>
        <button class="enlace-boton" type="button" data-cerrar-personalizacion>Cerrar</button>
      </div>

      <div class="dialogo__cuerpo">
        <div class="espalda-v2" style="<?= e($estiloEspalda) ?>">
          <?= imagen_espalda_v2($archivoFrente, $colorEquipo, $archivoEspalda) ?>
          <span class="espalda-v2__nombre" data-vista-nombre>TU NOMBRE</span>
          <span class="espalda-v2__dorsal" data-vista-dorsal>00</span>
        </div>

        <div class="formulario">
          <p class="texto-suave">Vista previa sobre la espalda de <?= e($producto['nombre']) ?>.</p>
          <label for="dialogo-nombre">Nombre (máx. 12 caracteres)</label>
          <input id="dialogo-nombre" type="text" maxlength="12" placeholder="Ej. LEO" data-personaliza-nombre>
          <label for="dialogo-dorsal">Dorsal (máx. 2 dígitos)</label>
          <input id="dialogo-dorsal" type="text" inputmode="numeric" maxlength="2" placeholder="10" data-personaliza-dorsal>

          <label for="dialogo-fuente">Estilo de tipografía</label>
          <select id="dialogo-fuente" data-personaliza-fuente>
            <option value="Barlow Condensed">Clásico</option>
            <option value="Oswald">Moderno</option>
            <option value="Bebas Neue">Retro / varsity</option>
            <option value="Anton">Bold</option>
          </select>
          <p class="texto-suave">El servidor vuelve a validar nombre y dorsal. Pulsa «Aplicar» para enviarlos con el pedido.</p>
        </div>
      </div>

      <div class="dialogo__acciones">
        <button class="boton" type="button" data-aplicar-personalizacion>Aplicar</button>
      </div>
    </div>
  </dialog>
<?php endif; ?>
