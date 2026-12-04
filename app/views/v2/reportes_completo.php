<?php
/**
 * Gráficas del reporte mensual (tema v2).
 *
 * Reproduce el diseño aprobado: ingresos por día en SVG, top 5 de productos y
 * pedidos por estado. Los datos llegan de `DatosReporte::obtener($mes)`, que
 * consulta la base configurada en `.env`; la vista no calcula ventas.
 */
$reporte = $reporte ?? [];
$mes = (string) ($mes ?? date('Y-m'));
$meses = $meses ?? [$mes];
$info = $reporte['datos'] ?? null;

$nombresMes = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
];
$etiquetaMes = static function (string $valor) use ($nombresMes): string {
    if (!preg_match('/^(\d{4})-(\d{2})$/', $valor, $partes)) {
        return $valor;
    }
    $numero = (int) $partes[2];
    $nombre = $nombresMes[$numero] ?? $partes[2];
    return ucfirst($nombre) . ' de ' . $partes[1];
};

$diasInfo = $info['dias'] ?? [];
$valores = $diasInfo['valores'] ?? [];
$diasEnMes = (int) ($diasInfo['dias_en_mes'] ?? (int) date('t', strtotime($mes . '-01')));
$totalMes = (float) ($diasInfo['total'] ?? 0);
$pico = $diasInfo['pico'] ?? null;
$productos = $info['productos'] ?? [];
$estados = $info['estados'] ?? [];
$pedidosMes = array_sum(array_map(static fn (array $estado): int => (int) ($estado['count'] ?? 0), $estados));

// Tope del eje Y: múltiplo redondo (1, 2, 4, 5, 8 o 10) de la potencia de diez
// inmediata al día con mayor venta, para que las barras no se salgan del marco.
$maxDia = $valores === [] ? 0.0 : (float) max($valores);
$bruto = $maxDia > 0 ? $maxDia : 1000.0;
$magnitud = 10 ** floor(log10($bruto));
$factor = $bruto / $magnitud;
$multiplo = $factor <= 1 ? 1 : ($factor <= 2 ? 2 : ($factor <= 4 ? 4 : ($factor <= 5 ? 5 : ($factor <= 8 ? 8 : 10))));
$tope = $multiplo * $magnitud;

$anchoSvg = 960;
$altoSvg = 280;
$padIzq = 64;
$padDer = 16;
$padSup = 20;
$padInf = 38;
$anchoGrafica = $anchoSvg - $padIzq - $padDer;
$altoGrafica = $altoSvg - $padSup - $padInf;
$anchoRanura = $anchoGrafica / max(1, $diasEnMes);
$anchoBarra = min(18, $anchoRanura * 0.62);

$picoTexto = $pico !== null
    ? 'Pico: Día ' . (int) $pico['dia'] . ' · ' . dinero((float) $pico['monto'])
    : 'Sin ventas registradas';

$maxUnidades = 1;
foreach ($productos as $producto) {
    $maxUnidades = max($maxUnidades, (int) ($producto['unidades'] ?? 0));
}

$maxEstado = 1;
foreach ($estados as $estado) {
    $maxEstado = max($maxEstado, (int) ($estado['count'] ?? 0));
}
?>
<div class="reporte-mes flex flex-col gap-gutter-lg">

  <!-- Migas + encabezado y selector de periodo -->
  <section class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <nav aria-label="Ruta de navegación" class="flex items-center gap-gutter-xs font-body text-label-sm uppercase tracking-widest text-on-surface-variant">
        <a href="<?= url('admin') ?>" class="hover:text-on-surface transition-colors duration-state-change">Reportes</a>
        <span aria-hidden="true">/</span>
        <span class="text-primary">Gráficas del mes</span>
      </nav>
      <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance">Gráficas del mes</h1>
    </div>

    <form id="chart-month-form" method="get" action="<?= url('admin/reportes') ?>" class="flex flex-wrap items-center gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-xl px-gutter-md py-gutter-sm">
      <label for="chart-month" class="font-body text-label-sm text-on-surface-variant">Periodo</label>
      <select id="chart-month" name="mes" data-mes-select class="bg-surface-container border border-outline-variant rounded-md px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
        <?php foreach ($meses as $opcion): ?>
          <option value="<?= e($opcion) ?>"<?= $opcion === $mes ? ' selected' : '' ?>><?= e($etiquetaMes($opcion)) ?></option>
        <?php endforeach; ?>
      </select>
      <noscript>
        <button type="submit" class="inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant hover:border-outline text-on-surface px-gutter-md py-gutter-xs rounded-md font-body text-body-sm transition-colors duration-state-change">Ver</button>
      </noscript>
      <a href="<?= url('admin') ?>" class="inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant hover:border-outline text-on-surface px-gutter-md py-gutter-xs rounded-md font-body text-body-sm transition-colors duration-state-change">
        <span class="material-symbols-outlined text-body-md text-on-surface-variant" aria-hidden="true">arrow_back</span>
        <span>Resumen</span>
      </a>
    </form>
  </section>

  <?php if ($info === null): ?>

    <div class="bg-surface-container border border-outline-variant rounded-xl px-gutter-lg py-gutter-xl text-center">
      <p class="font-body text-body-md text-on-surface">No se pudieron generar las gráficas de <?= e($etiquetaMes($mes)) ?>.</p>
      <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">Revisa que Python y las dependencias de <code class="font-mono">python/</code> estén disponibles en el servidor.</p>
    </div>

  <?php else: ?>

    <!-- Gráfica 1: ingresos por día -->
    <section aria-labelledby="title-daily-revenue" class="bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <h2 id="title-daily-revenue" class="font-headline text-headline-md uppercase text-on-surface">Ingresos por día — <span><?= e($etiquetaMes($mes)) ?></span></h2>
          <p class="font-body text-body-sm text-on-surface-variant">Comparativa diaria de ventas registradas en MXN durante el mes seleccionado.</p>
        </div>
        <div class="flex items-center gap-gutter-md">
          <div class="hidden sm:flex items-center gap-gutter-xs bg-surface-container-low border border-outline-variant rounded-full px-gutter-md py-gutter-xs font-body text-label-sm text-on-surface tabular-nums" aria-live="polite" aria-atomic="true">
            <span class="w-2 h-2 rounded-full bg-primary inline-block" aria-hidden="true"></span>
            <span id="daily-tooltip-text"><?= e($picoTexto) ?></span>
          </div>
          <div class="text-right">
            <span class="block font-body text-label-sm text-on-surface-variant">Total del mes</span>
            <span id="daily-total" class="font-body text-title-md text-primary tabular-nums"><?= e(dinero($totalMes)) ?></span>
          </div>
        </div>
      </div>

      <div class="w-full overflow-x-auto pb-gutter-xs">
        <div class="min-w-[700px]">
          <svg id="daily-revenue-svg" viewBox="0 0 <?= $anchoSvg ?> <?= $altoSvg ?>" class="w-full h-auto block select-none" role="group" aria-label="Gráfica de ingresos por día en MXN del mes <?= e($etiquetaMes($mes)) ?>" data-pico="<?= e($picoTexto) ?>">
            <?php for ($indice = 0; $indice <= 4; $indice++): ?>
              <?php
                $valorTick = $tope / 4 * $indice;
                $yTick = $padSup + $altoGrafica - ($valorTick / $tope) * $altoGrafica;
              ?>
              <line x1="<?= $padIzq ?>" y1="<?= round($yTick, 1) ?>" x2="<?= $anchoSvg - $padDer ?>" y2="<?= round($yTick, 1) ?>" stroke="currentColor" class="text-outline-variant" stroke-width="1"<?= $indice === 0 ? '' : ' stroke-dasharray="4 4"' ?>></line>
              <text x="<?= $padIzq - 10 ?>" y="<?= round($yTick + 4, 1) ?>" text-anchor="end" fill="currentColor" class="text-on-surface-variant font-mono text-[12px]" style="font-variant-numeric: tabular-nums;">$<?= number_format($valorTick, 0, '.', ',') ?></text>
            <?php endfor; ?>

            <?php for ($dia = 1; $dia <= $diasEnMes; $dia++): ?>
              <?php
                $monto = (float) ($valores[$dia] ?? 0);
                $xCentro = $padIzq + ($dia - 0.5) * $anchoRanura;
                $x = $xCentro - $anchoBarra / 2;
                $altoBarra = $monto > 0 ? max(4, ($monto / $tope) * $altoGrafica) : 3;
                $yBarra = $padSup + $altoGrafica - $altoBarra;
                $claseBarra = $monto > 0 ? 'text-primary hover:text-secondary cursor-pointer' : 'text-surface-container-high cursor-pointer';
              ?>
              <g class="daily-bar-group" data-day="<?= $dia ?>" data-val="<?= round($monto, 2) ?>" tabindex="0" role="img" aria-label="Día <?= $dia ?>: <?= e(dinero($monto)) ?>">
                <rect x="<?= round($x, 1) ?>" y="<?= round($yBarra, 1) ?>" width="<?= round($anchoBarra, 1) ?>" height="<?= round($altoBarra, 1) ?>" rx="3" fill="currentColor" class="<?= $claseBarra ?> transition-colors duration-state-change"><title>Día <?= $dia ?>: <?= e(dinero($monto)) ?></title></rect>
                <text x="<?= round($xCentro, 1) ?>" y="<?= $altoSvg - 14 ?>" text-anchor="middle" fill="currentColor" class="<?= $monto > 0 ? 'text-on-surface font-semibold' : 'text-on-surface-variant' ?> font-mono text-[11px]" style="font-variant-numeric: tabular-nums;"><?= $dia ?></text>
              </g>
            <?php endfor; ?>
          </svg>
        </div>
      </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">

      <!-- Gráfica 2: productos más vendidos -->
      <section aria-labelledby="title-top-products" class="lg:col-span-6 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 id="title-top-products" class="font-headline text-headline-md uppercase text-on-surface">Productos más vendidos</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Unidades vendidas por modelo en el periodo.</p>
          </div>
          <span class="inline-flex items-center bg-surface-container-low border border-outline-variant rounded-full px-gutter-md py-gutter-xs font-body text-label-sm text-on-surface-variant tabular-nums">Top 5</span>
        </div>

        <?php if ($productos === []): ?>
          <p class="font-body text-body-sm text-on-surface-variant">Sin unidades vendidas en el periodo.</p>
        <?php else: ?>
          <ul id="top-products-list" class="flex flex-col gap-gutter-md pt-gutter-xs">
            <?php foreach ($productos as $indice => $producto): ?>
              <?php
                $unidades = (int) ($producto['unidades'] ?? 0);
                $porcentaje = (int) round($unidades / $maxUnidades * 100);
                $colorBarra = $indice === 0 ? 'bg-primary' : 'bg-secondary';
              ?>
              <li class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-md">
                  <span class="font-body text-body-sm text-on-surface truncate"><?= e((string) ($producto['nombre'] ?? '')) ?></span>
                  <span class="font-mono text-mono-md text-primary tabular-nums shrink-0"><?= $unidades === 1 ? '1 ud' : $unidades . ' uds' ?></span>
                </div>
                <div class="w-full h-2.5 bg-surface-container-high rounded-full overflow-hidden">
                  <div class="h-full <?= $colorBarra ?> rounded-full" style="width: <?= $porcentaje ?>%"></div>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

      <!-- Gráfica 3: pedidos por estado -->
      <section aria-labelledby="title-orders-status" class="lg:col-span-6 bg-surface-container border border-outline-variant rounded-xl p-gutter-lg flex flex-col justify-between gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 id="title-orders-status" class="font-headline text-headline-md uppercase text-on-surface">Pedidos por estado</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Distribución operativa de órdenes del mes.</p>
          </div>
          <span id="status-total-badge" class="inline-flex items-center bg-surface-container-low border border-outline-variant rounded-full px-gutter-md py-gutter-xs font-body text-label-sm text-primary tabular-nums"><?= $pedidosMes ?> <?= $pedidosMes === 1 ? 'pedido' : 'pedidos' ?></span>
        </div>

        <?php if ($estados === []): ?>
          <div id="status-bars-container" class="flex-1 flex flex-col justify-end pt-gutter-md">
            <p class="font-body text-body-sm text-on-surface-variant">Sin pedidos registrados en el periodo.</p>
          </div>
        <?php else: ?>
          <div id="status-bars-container" class="flex-1 flex flex-col justify-end pt-gutter-md">
            <div class="grid gap-gutter-md items-end pt-gutter-sm" style="grid-template-columns: repeat(<?= count($estados) ?>, minmax(0, 1fr));">
              <?php foreach ($estados as $estado): ?>
                <?php
                  $color = (string) ($estado['color'] ?? 'outline');
                  $cantidad = (int) ($estado['count'] ?? 0);
                  $altura = max(14, (int) round($cantidad / $maxEstado * 100));
                  $etiqueta = (string) ($estado['etiqueta'] ?? ucfirst(str_replace('_', ' ', (string) ($estado['estado'] ?? ''))));
                ?>
                <div class="flex flex-col items-center justify-end gap-gutter-sm h-full">
                  <span class="font-mono text-title-md text-<?= e($color) ?> tabular-nums"><?= $cantidad ?></span>
                  <div class="w-full max-w-[88px] h-40 bg-surface-container-low border border-outline-variant rounded-lg p-1.5 flex items-end">
                    <div class="w-full bg-<?= e($color) ?> rounded-md" style="height: <?= $altura ?>%"></div>
                  </div>
                  <span class="inline-flex items-center gap-1.5 font-body text-label-sm text-on-surface">
                    <span class="w-2 h-2 rounded-full bg-<?= e($color) ?> inline-block" aria-hidden="true"></span>
                    <span><?= e($etiqueta) ?></span>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </section>

    </div>

  <?php endif; ?>

</div>
