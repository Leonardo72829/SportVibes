<div class="seccion__cabecera">
  <div>
    <h1>Logística</h1>
    <p class="texto-suave">Pedidos pagados listos para preparar, empacar y enviar.</p>
  </div>
</div>

<section class="filtros">
  <form method="get" action="<?= url('logistica') ?>" class="filtros__form">
    <div>
      <label for="filtro">Mostrar</label>
      <select id="filtro" name="filtro">
        <option value="activos" <?= ($filtro ?? 'activos') === 'activos' ? 'selected' : '' ?>>Pendientes / en tránsito</option>
        <option value="entregados" <?= ($filtro ?? '') === 'entregados' ? 'selected' : '' ?>>Entregados</option>
        <option value="todos" <?= ($filtro ?? '') === 'todos' ? 'selected' : '' ?>>Todos</option>
      </select>
    </div>
    <div>
      <label for="q">Buscar pedido, cliente o guía</label>
      <input id="q" type="search" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Ej. SV-2026 o nombre...">
    </div>
    <button class="boton boton--pequeno" type="submit">Filtrar</button>
    <?php if (($busqueda ?? '') !== '' || ($filtro ?? 'activos') !== 'activos'): ?>
      <a class="enlace" href="<?= url('logistica') ?>">Limpiar</a>
    <?php endif; ?>
  </form>
</section>

<?php if ($pedidos === []): ?>
  <div class="aviso aviso--info">No hay pedidos que coincidan con el filtro seleccionado.</div>
<?php else: ?>
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead>
        <tr><th>Pedido</th><th>Cliente y destino</th><th>Prendas</th><th>Estado</th><th>Guía</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($pedidos as $pedido): ?>
          <tr>
            <td>
              <strong><a class="enlace" href="<?= url('logistica/' . (int) $pedido['id']) ?>"><?= e($pedido['numero_pedido']) ?></a></strong><br>
              <span class="texto-suave"><?= dinero((float) $pedido['total']) ?></span>
            </td>
            <td>
              <?= e($pedido['cliente']) ?><br>
              <span class="texto-suave"><?= e($pedido['ciudad'] ?? '') ?>, <?= e($pedido['estado_envio'] ?? '') ?></span>
            </td>
            <td><?= (int) $pedido['articulos'] ?></td>
            <td><?= estadoBadge($pedido['estado']) ?></td>
            <td><?= $pedido['numero_guia'] !== null ? e($pedido['numero_guia']) : '—' ?></td>
            <td>
              <a class="enlace" href="<?= url('logistica/' . (int) $pedido['id']) ?>">Ver empaque y dirección</a>
              <form method="post" action="<?= url('logistica/' . (int) $pedido['id'] . '/guia') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <input type="text" name="numero_guia" placeholder="Número de guía" maxlength="60" value="<?= e($pedido['numero_guia'] ?? '') ?>">
                <button class="boton boton--pequeno boton--claro" type="submit">Guardar guía</button>
              </form>
              <form method="post" action="<?= url('logistica/' . (int) $pedido['id'] . '/estado') ?>" class="formulario-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="numero_guia" value="<?= e($pedido['numero_guia'] ?? '') ?>">
                <select name="estado" aria-label="Nuevo estado">
                  <?php foreach ($estados as $estado): ?>
                    <option value="<?= e($estado) ?>" <?= $estado === $pedido['estado'] ? 'selected' : '' ?>>
                      <?= e(str_replace('_', ' ', $estado)) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button class="boton boton--pequeno" type="submit">Cambiar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
