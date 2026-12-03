<?php
/**
 * Ficha del tema v2: estudio 3D interactivo con la prenda real.
 *
 * La vista es una prueba de la composición de la referencia (escenario 3D,
 * pestañas de compra/personalización y espalda en vivo). Conserva el formulario
 * real hacia /carrito/agregar, el CSRF, las tallas y existencias de la base de
 * datos y la validación del servidor; solo cambia la presentación.
 */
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

// Resuelve la versión normalizada del tema v2 y cae al archivo original.
$baseImagenes = dirname(__DIR__, 3) . '/public/assets/img/';
$resolverImagen = static function (array $candidatos) use ($baseImagenes): string {
    foreach ($candidatos as $ruta) {
        if ($ruta !== '' && is_file($baseImagenes . $ruta)) {
            return url('assets/img/' . $ruta);
        }
    }
    return '';
};
$sinExtensionFrente = pathinfo($archivoFrente, PATHINFO_FILENAME);
$sinExtensionEspalda = pathinfo($archivoEspalda, PATHINFO_FILENAME);
$urlFrente = $resolverImagen([
    'v2/' . $archivoFrente,
    'v2/' . $sinExtensionFrente . '.webp',
    $archivoFrente,
]);
$urlEspalda = $resolverImagen([
    'v2/espaldas/' . $archivoEspalda,
    'v2/espaldas/' . $sinExtensionEspalda . '.webp',
    'espaldas/' . $archivoEspalda,
    'espaldas/' . $sinExtensionEspalda . '.webp',
]);
if ($urlEspalda === '') {
    $urlEspalda = $urlFrente;
}

$precio = (float) $producto['precio'];
$tallaInicial = null;
$hayStock = false;
foreach ($tallas as $talla) {
    if ((int) $talla['existencias'] > 0) {
        $hayStock = true;
        if ($tallaInicial === null) {
            $tallaInicial = $talla;
        }
    }
}
$stockInicial = $tallaInicial !== null ? (int) $tallaInicial['existencias'] : 0;
$nombreInicial = $tallaInicial !== null ? (string) $tallaInicial['etiqueta'] : '—';
$precioTexto = dinero($precio);
?>
<nav class="migas" aria-label="Ruta de navegación">
  <a href="<?= url('catalogo') ?>">Catálogo</a> / <?= e($producto['nombre']) ?>
</nav>

<div class="estudio" data-estudio>
  <section class="estudio__rejilla" aria-label="Estudio de la prenda">

    <div class="estudio__columna">
      <div
        class="estudio__escenario"
        data-escenario
        tabindex="0"
        role="group"
        aria-label="Vista 3D de <?= e($producto['nombre']) ?>. Arrastra o usa las flechas para girar la prenda."
      >
        <span class="estudio__foco" data-foco aria-hidden="true"></span>

        <div class="estudio__barra-superior">
          <span class="estudio__pildora">
            <span class="material-symbols-outlined" aria-hidden="true">360</span>
            Gira en 3D
          </span>
          <span class="estudio__pildora estudio__pildora--angulo">
            <span class="estudio__lado" data-lado>FRENTE</span>
            <span class="estudio__punto" aria-hidden="true">·</span>
            <span class="estudio__grados" data-grados aria-hidden="true">0°</span>
          </span>
        </div>

        <div class="estudio__lienzo" aria-hidden="true">
          <div class="jersey3d" data-jersey style="<?= e($estiloEspalda) ?>">
            <span class="jersey3d__sombra"></span>

            <div class="jersey3d__cara jersey3d__cara--frente">
              <img src="<?= e($urlFrente) ?>" alt="Frente de <?= e($producto['nombre']) ?>" fetchpriority="high" draggable="false">
            </div>

            <div class="jersey3d__cara jersey3d__cara--espalda">
              <img src="<?= e($urlEspalda) ?>" alt="Espalda de <?= e($producto['nombre']) ?>" loading="lazy" draggable="false">
              <div class="jersey3d__personalizacion" data-capa-personalizacion hidden>
                <span class="jersey3d__nombre" data-capa-nombre>TU NOMBRE</span>
                <span class="jersey3d__dorsal" data-capa-dorsal>00</span>
              </div>
            </div>
          </div>
        </div>

        <div class="estudio__barra-inferior">
          <div class="estudio__grupo">
            <button type="button" class="estudio__control" data-3d-frente aria-pressed="true">
              <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
              Frente
            </button>
            <button type="button" class="estudio__control" data-3d-espalda aria-pressed="false">
              <span class="material-symbols-outlined" aria-hidden="true">flip</span>
              Espalda
            </button>
          </div>
          <div class="estudio__grupo">
            <button type="button" class="estudio__control" data-3d-auto aria-pressed="false">
              <span class="material-symbols-outlined" aria-hidden="true">autorenew</span>
              Auto-giro
            </button>
            <button type="button" class="estudio__control" data-3d-zoom aria-pressed="false">
              <span class="material-symbols-outlined" aria-hidden="true">zoom_in</span>
              Zoom
            </button>
            <button type="button" class="estudio__control estudio__control--icono" data-3d-reset aria-label="Reiniciar la vista">
              <span class="material-symbols-outlined" aria-hidden="true">restart_alt</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="estudio__columna estudio__columna--info">
      <header class="estudio__cabecera">
        <p class="estudio__etiqueta"><?= e($producto['liga']) ?> · <?= e($producto['categoria']) ?></p>
        <h1><?= e($producto['nombre']) ?></h1>
        <p class="estudio__descripcion"><?= e($producto['descripcion']) ?></p>
      </header>

      <p class="estudio__precio">
        <?= e($precioTexto) ?>
      </p>

      <?php if (Auth::id() === null || Auth::rol() === 'cliente'): ?>
        <form method="post" action="<?= url('carrito/agregar') ?>" class="estudio__formulario" data-estudio-formulario data-precio="<?= e((string) $precio) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">

          <div class="estudio__pestanas" role="tablist" aria-label="Opciones de compra">
            <button type="button" id="pestana-compra" class="estudio__pestana activa" role="tab" aria-selected="true" aria-controls="panel-compra" data-pestana="compra">
              <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
              Talla y compra
            </button>
            <?php if ((int) $producto['personalizable'] === 1): ?>
              <button type="button" id="pestana-personalizar" class="estudio__pestana" role="tab" aria-selected="false" aria-controls="panel-personalizar" data-pestana="personalizar" tabindex="-1">
                <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                Personalizar
              </button>
            <?php endif; ?>
          </div>

          <div class="estudio__cuerpo">
            <div id="panel-compra" class="estudio__panel" role="tabpanel" aria-labelledby="pestana-compra" data-panel="compra">
              <div class="estudio__campo">
                <div class="estudio__fila-etiqueta">
                  <span id="tallas-etiqueta" class="estudio__rotulo">Talla</span>
                  <span class="estudio__stock" data-talla-stock><?= $stockInicial ?> disponibles en <?= e($nombreInicial) ?></span>
                </div>
                <div class="estudio__tallas" role="group" aria-labelledby="tallas-etiqueta">
                  <?php $marcada = false; ?>
                  <?php foreach ($tallas as $talla): ?>
                    <?php $disponible = (int) $talla['existencias'] > 0; ?>
                    <?php $checked = $disponible && !$marcada; ?>
                    <?php if ($checked) { $marcada = true; } ?>
                    <label class="estudio__talla">
                      <input
                        type="radio"
                        name="talla_id"
                        value="<?= (int) $talla['id'] ?>"
                        data-stock="<?= (int) $talla['existencias'] ?>"
                        data-etiqueta="<?= e($talla['etiqueta']) ?>"
                        <?= $checked ? 'checked' : '' ?>
                        <?= $disponible ? '' : 'disabled' ?>
                        required
                      >
                      <span><?= e($talla['etiqueta']) ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="estudio__cantidad-fila">
                <span class="estudio__rotulo">Cantidad</span>
                <div class="estudio__cantidad">
                  <button type="button" data-qty-menos aria-label="Disminuir cantidad">
                    <span class="material-symbols-outlined" aria-hidden="true">remove</span>
                  </button>
                  <input
                    id="cantidad"
                    type="number"
                    name="cantidad"
                    value="1"
                    min="1"
                    max="<?= max(1, $stockInicial) ?>"
                    required
                    data-cantidad
                    aria-label="Cantidad"
                  >
                  <button type="button" data-qty-mas aria-label="Aumentar cantidad">
                    <span class="material-symbols-outlined" aria-hidden="true">add</span>
                  </button>
                </div>
              </div>
            </div>

            <?php if ((int) $producto['personalizable'] === 1): ?>
              <div id="panel-personalizar" class="estudio__panel" role="tabpanel" aria-labelledby="pestana-personalizar" data-panel="personalizar">
                <div class="estudio__personalizacion-campos">
                  <div class="estudio__campo estudio__campo--nombre">
                    <label for="estudio-nombre" class="estudio__rotulo">Nombre (máx. 12)</label>
                    <input
                      id="estudio-nombre"
                      type="text"
                      name="nombre_personalizado"
                      maxlength="12"
                      placeholder="Ej. LEO"
                      autocomplete="off"
                      data-personalizar-nombre
                    >
                  </div>
                  <div class="estudio__campo estudio__campo--dorsal">
                    <label for="estudio-dorsal" class="estudio__rotulo">Dorsal</label>
                    <input
                      id="estudio-dorsal"
                      type="text"
                      name="dorsal"
                      inputmode="numeric"
                      maxlength="2"
                      placeholder="10"
                      autocomplete="off"
                      data-personalizar-dorsal
                    >
                  </div>
                </div>

                <div class="estudio__campo">
                  <span class="estudio__rotulo">Estilo de tipografía</span>
                  <div class="estudio__fuentes" role="group" aria-label="Elegir tipografía">
                    <?php
                    $fuentes = [
                        'Barlow Condensed' => 'Clásico',
                        'Oswald' => 'Moderno',
                        'Bebas Neue' => 'Retro',
                        'Anton' => 'Bold',
                    ];
                    $primeraFuente = true;
                    foreach ($fuentes as $valorFuente => $etiquetaFuente):
                    ?>
                      <button
                        type="button"
                        class="estudio__fuente<?= $primeraFuente ? ' activa' : '' ?>"
                        data-fuente="<?= e($valorFuente) ?>"
                        data-fuente-etiqueta="<?= e($etiquetaFuente) ?>"
                        aria-pressed="<?= $primeraFuente ? 'true' : 'false' ?>"
                      >
                        <span><?= e($etiquetaFuente) ?></span>
                        <span class="estudio__fuente-muestra" style="font-family: '<?= e($valorFuente) ?>', sans-serif;">10</span>
                      </button>
                    <?php $primeraFuente = false; endforeach; ?>
                  </div>
                  <input type="hidden" name="fuente_personalizada" value="Barlow Condensed" data-fuente-valor>
                </div>

                <p class="estudio__nota">
                  <span class="material-symbols-outlined" aria-hidden="true">info</span>
                  El servidor vuelve a validar el nombre y el dorsal al agregar la prenda.
                </p>
              </div>
            <?php endif; ?>

            <?php if ((int) $producto['personalizable'] === 1): ?>
              <div class="estudio__resumen" data-estudio-resumen hidden>
                <span class="material-symbols-outlined estudio__resumen-icono" aria-hidden="true">check_circle</span>
                <div class="estudio__resumen-textos">
                  <p data-estudio-resumen-texto></p>
                  <span data-estudio-resumen-fuente>Tipografía Clásico</span>
                </div>
                <button type="button" class="estudio__resumen-quitar" data-limpiar-personalizacion aria-label="Quitar la personalización">
                  <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
              </div>
            <?php endif; ?>

            <button type="submit" class="estudio__agregar" data-agregar <?= $hayStock ? '' : 'disabled' ?>>
              <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
              <span data-agregar-texto>Agregar al carrito — <?= e($precioTexto) ?></span>
            </button>
          </div>
        </form>
      <?php else: ?>
        <p class="aviso aviso--info">Vista de personal interno: este rol no puede realizar compras.</p>
      <?php endif; ?>
    </div>
  </section>
</div>
