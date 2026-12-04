<?php
/**
 * Vista v2 de la bandeja de notificaciones (RF-14, RF-22).
 * Conserva el POST con CSRF de «Marcar como leída» y añade el marcado masivo.
 */
$totalSinLeer = 0;
foreach ($notificaciones as $notificacion) {
    if ((int) $notificacion['leida'] === 0) {
        $totalSinLeer++;
    }
}

$etiquetas = [
    'confirmacion' => 'Confirmación',
    'cambio_estado' => 'Cambio de estado',
    'respuesta_soporte' => 'Soporte',
];
$iconos = [
    'confirmacion' => 'receipt_long',
    'cambio_estado' => 'local_shipping',
    'respuesta_soporte' => 'support_agent',
];
$categoria = static function (string $tipo): string {
    return $tipo === 'respuesta_soporte' ? 'soporte' : 'pedido';
};
?>
<div class="notif" data-notif>
  <section class="notif__cabecera">
    <div class="notif__titulo">
      <p class="notif__etiqueta">Bandeja</p>
      <div class="notif__fila">
        <h1>Notificaciones</h1>
        <span class="notif__contador" data-contador><?= $totalSinLeer === 0 ? 'Al día' : $totalSinLeer . ' sin leer' ?></span>
      </div>
    </div>

    <form method="post" action="<?= url('notificaciones/leidas') ?>" data-marcar-todas>
      <?= csrf_field() ?>
      <button class="notif__todas" type="submit" <?= $totalSinLeer === 0 ? 'disabled' : '' ?>>
        <span class="material-symbols-outlined" aria-hidden="true">done_all</span>
        <span>Marcar todas como leídas</span>
      </button>
    </form>
  </section>

  <section class="notif__filtros" role="group" aria-label="Filtrar notificaciones">
    <button type="button" class="notif__chip" data-filtro="all" aria-pressed="true">Todas</button>
    <button type="button" class="notif__chip" data-filtro="sin-leer" aria-pressed="false">Sin leer</button>
    <button type="button" class="notif__chip" data-filtro="pedido" aria-pressed="false">Pedidos</button>
    <button type="button" class="notif__chip" data-filtro="soporte" aria-pressed="false">Soporte</button>
  </section>

  <section class="notif__lista" aria-label="Lista de notificaciones" data-lista>
    <?php if ($notificaciones === []): ?>
      <div class="aviso aviso--info">No tienes notificaciones todavía.</div>
    <?php endif; ?>

    <?php foreach ($notificaciones as $notificacion): ?>
      <?php
      $tipo = (string) $notificacion['tipo'];
      $leida = (int) $notificacion['leida'] === 1;
      $pedidoId = $notificacion['pedido_id'] !== null ? (int) $notificacion['pedido_id'] : 0;
      $consultaId = $notificacion['consulta_id'] !== null ? (int) $notificacion['consulta_id'] : 0;
      // El mensaje se guarda como HTML básico para el correo; en la bandeja se
      // muestra como texto plano para no enseñar las etiquetas <p> ni <strong>.
      $mensaje = (string) $notificacion['mensaje'];
      $mensaje = preg_replace('/<\s*\/?\s*(p|br)\b[^>]*>/i', ' ', $mensaje) ?? $mensaje;
      $mensaje = html_entity_decode(strip_tags($mensaje), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $mensaje = trim(preg_replace('/\s+/u', ' ', $mensaje) ?? $mensaje);
      ?>
      <article class="notif-card<?= $leida ? ' notif-card--leida' : '' ?>"
               data-leida="<?= $leida ? '1' : '0' ?>"
               data-categoria="<?= e($categoria($tipo)) ?>"
               data-id="<?= (int) $notificacion['id'] ?>">
        <div class="notif-card__icono">
          <span class="material-symbols-outlined" aria-hidden="true"><?= e($iconos[$tipo] ?? 'notifications') ?></span>
        </div>

        <div class="notif-card__cuerpo">
          <div class="notif-card__meta">
            <span class="notif-card__punto" aria-hidden="true"></span>
            <span class="notif-card__tipo"><?= e($etiquetas[$tipo] ?? str_replace('_', ' ', $tipo)) ?></span>
            <span class="notif-card__fecha"><?= e(fecha((string) $notificacion['fecha'])) ?></span>
            <?php if ($leida): ?><span class="notif-card__leida">Leída</span><?php endif; ?>
          </div>

          <h2><?= e($notificacion['asunto']) ?></h2>
          <p><?= e($mensaje) ?></p>

          <?php if (!$leida || $pedidoId > 0 || $consultaId > 0): ?>
            <div class="notif-card__acciones">
              <?php if ($tipo === 'respuesta_soporte' && $consultaId > 0): ?>
                <a class="notif-card__ver" href="<?= url('consultas/' . $consultaId) ?>">
                  Ver consulta
                  <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                </a>
              <?php elseif ($pedidoId > 0): ?>
                <a class="notif-card__ver" href="<?= url('pedidos/' . $pedidoId) ?>">
                  Ver pedido
                  <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                </a>
              <?php endif; ?>

              <?php if (!$leida): ?>
                <form method="post" action="<?= url('notificaciones/' . (int) $notificacion['id'] . '/leida') ?>" data-marcar>
                  <?= csrf_field() ?>
                  <button class="notif-card__marcar" type="submit">Marcar como leída</button>
                </form>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>

    <p class="notif__vacio" data-vacio hidden>No hay notificaciones con este filtro.</p>
  </section>
</div>
