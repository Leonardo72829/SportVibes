<div class="seccion__cabecera">
  <div>
    <h1>Soporte</h1>
  </div>
</div>

<section class="filtros">
  <form method="get" action="<?= url('soporte') ?>" class="filtros__form">
    <div>
      <label for="filtro">Estado</label>
      <select id="filtro" name="filtro">
        <option value="todas" <?= ($filtro ?? 'todas') === 'todas' ? 'selected' : '' ?>>Todas</option>
        <option value="pendientes" <?= ($filtro ?? '') === 'pendientes' ? 'selected' : '' ?>>En espera</option>
        <option value="respondidas" <?= ($filtro ?? '') === 'respondidas' ? 'selected' : '' ?>>Respondidas</option>
      </select>
    </div>
    <div>
      <label for="q">Buscar folio, cliente o mensaje</label>
      <input id="q" type="search" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Ej. C-2026 o nombre...">
    </div>
    <button class="boton boton--pequeno" type="submit">Filtrar</button>
    <?php if (($busqueda ?? '') !== '' || ($filtro ?? 'todas') !== 'todas'): ?>
      <a class="enlace" href="<?= url('soporte') ?>">Limpiar</a>
    <?php endif; ?>
  </form>
</section>

<?php if ($consultas === []): ?>
  <div class="aviso aviso--info">No hay consultas que coincidan con el filtro.</div>
<?php else: ?>
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead><tr><th>Folio</th><th>Cliente</th><th>Fecha</th><th>Mensaje</th><th>Estado</th><th>&nbsp;</th></tr></thead>
      <tbody>
        <?php foreach ($consultas as $consulta): ?>
          <tr>
            <td><strong><?= e($consulta['folio']) ?></strong></td>
            <td><?= e($consulta['cliente']) ?></td>
            <td><?= e(fecha($consulta['fecha'])) ?></td>
            <td><?= e(mb_substr($consulta['mensaje'], 0, 80)) ?></td>
            <td><?= (int) $consulta['atendida'] === 1 ? 'Respondida' : 'En espera' ?></td>
            <td><a class="enlace" href="<?= url('soporte/' . (int) $consulta['id']) ?>">Atender</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
