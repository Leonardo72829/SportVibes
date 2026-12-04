<?php
/** Plantilla base compartida por todas las vistas. */
$usuarioActual = Auth::usuario();
$rolActual = $usuarioActual['rol'] ?? null;
$mensajes = tomarFlashes();
$sinLeer = 0;
if ($usuarioActual !== null) {
    $fila = Database::uno('SELECT COUNT(*) AS n FROM notificaciones WHERE usuario_id = ? AND leida = 0', [(int) $usuarioActual['id']]);
    $sinLeer = (int) ($fila['n'] ?? 0);
}
$carritoV2 = 0;
if (TEMA_V2 && $usuarioActual !== null && $rolActual === 'cliente') {
    $filaCarrito = Database::uno('SELECT COALESCE(SUM(cantidad), 0) AS n FROM carrito WHERE usuario_id = ?', [(int) $usuarioActual['id']]);
    $carritoV2 = (int) ($filaCarrito['n'] ?? 0);
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SportVibes: ropa deportiva y personalizada de fútbol y Esports. Elige tu liga, tu talla y tu dorsal.">
  <title><?= e($titulo !== '' ? $titulo . ' | ' . APP_NAME : APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=Oswald:wght@700&family=Barlow+Condensed:wght@700;800&family=Commissioner:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="icon" type="image/jpeg" href="<?= url('assets/img/favicon.jpg') ?>">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: {
      colors: { 'primary':'#C8FF3D','on-primary':'#151F00','primary-container':'#394D00','on-primary-container':'#D8FF7E','surface':'#0B0E16','surface-container-low':'#111726','surface-container':'#141B2A','surface-container-high':'#293040','on-surface':'#F6F8FC','on-surface-variant':'#A4ABBF','outline':'#575E70','outline-variant':'#293040','secondary':'#99B658','success':'#A3D700','on-success':'#151F00','warning':'#F59E0B','on-warning':'#151F00','error':'#FF5449','on-error':'#410002' },
      borderRadius: { 'sm':'6px','DEFAULT':'12px','md':'12px','lg':'16px','xl':'20px','full':'9999px' },
      spacing: { 'gutter-xs':'4px','gutter-sm':'8px','gutter-md':'16px','gutter-lg':'24px','gutter-xl':'32px','section':'48px' },
      fontFamily: { 'display':['"Barlow Condensed"','sans-serif'],'headline':['"Barlow Condensed"','sans-serif'],'title':['"Commissioner"','sans-serif'],'body':['"Commissioner"','sans-serif'],'label':['"Barlow Condensed"','sans-serif'],'mono':['"Fragment Mono"','monospace'] },
      fontSize: { 'display-lg':['48px',{lineHeight:'52px',letterSpacing:'-0.5px',fontWeight:'800'}],'headline-lg':['36px',{lineHeight:'40px',letterSpacing:'-0.25px',fontWeight:'700'}],'headline-lg-mobile':['28px',{lineHeight:'32px',letterSpacing:'0px',fontWeight:'700'}],'headline-md':['24px',{lineHeight:'28px',letterSpacing:'0px',fontWeight:'700'}],'title-md':['18px',{lineHeight:'24px',letterSpacing:'0px',fontWeight:'600'}],'body-md':['15px',{lineHeight:'22px',letterSpacing:'0px',fontWeight:'400'}],'body-sm':['13px',{lineHeight:'18px',letterSpacing:'0px',fontWeight:'400'}],'label-lg':['16px',{lineHeight:'20px',letterSpacing:'0.5px',fontWeight:'700'}],'label-sm':['12px',{lineHeight:'16px',letterSpacing:'0.4px',fontWeight:'600'}],'mono-md':['14px',{lineHeight:'20px',letterSpacing:'0px',fontWeight:'400'}] },
      transitionDuration: { 'state-change':'120ms','surface-enter':'220ms','surface-exit':'150ms' },
      transitionTimingFunction: { 'state-change':'ease-out','surface-enter':'cubic-bezier(0.2, 0, 0, 1)','surface-exit':'cubic-bezier(0.3, 0, 1, 1)' },
    } }
  };
  </script>
  <link rel="stylesheet" href="<?= asset_url('css/estilos.css') ?>">
<?php if (TEMA_V2) { ?>
  <link rel="stylesheet" href="<?= asset_url('css/estilos-v2.css') ?>">
  <script src="<?= asset_url('js/app-v2.js') ?>" defer></script>
<?php } ?>
  <script src="<?= asset_url('js/app.js') ?>" defer></script>
</head>
<body<?= TEMA_V2 ? ' class="v2" data-carrito="' . $carritoV2 . '"' : '' ?>>
  <header class="sticky top-0 z-30 bg-surface-container-low border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">
      <a href="<?= url() ?>" class="font-display text-headline-md uppercase tracking-wider text-on-surface flex items-center gap-gutter-sm">
        <span class="w-2.5 h-6 bg-primary rounded-sm inline-block" aria-hidden="true"></span>
        <span>SportVibes</span>
      </a>

      <nav aria-label="Navegación principal" class="hidden md:flex items-center gap-gutter-lg">
        <?php
        $rutaActual = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $claseEnlace = static function (string $ruta) use ($rutaActual): string {
            $ruta = '/' . ltrim(parse_url($ruta, PHP_URL_PATH) ?: $ruta, '/');
            $activa = rtrim($rutaActual, '/') === rtrim($ruta, '/');
            return $activa ? 'font-body text-body-md text-primary' : 'font-body text-body-md text-on-surface-variant hover:text-on-surface transition-colors duration-state-change';
        };
        ?>
        <a href="<?= url() ?>" class="<?= $claseEnlace(url()) ?>">Inicio</a>
        <a href="<?= url('catalogo') ?>" class="<?= $claseEnlace(url('catalogo')) ?>">Catálogo</a>

        <?php if ($usuarioActual !== null && $rolActual === 'cliente'): ?>
          <a href="<?= url('pedidos') ?>" class="<?= $claseEnlace(url('pedidos')) ?>">Mis pedidos</a>
          <a href="<?= url('consultas') ?>" class="<?= $claseEnlace(url('consultas')) ?>">Consultas</a>
        <?php endif; ?>

        <?php if ($usuarioActual !== null && in_array($rolActual, ['inventario', 'administrador'], true)): ?>
          <a href="<?= url('inventario') ?>" class="<?= $claseEnlace(url('inventario')) ?>">Inventario</a>
        <?php endif; ?>
        <?php if ($usuarioActual !== null && $rolActual === 'logistica'): ?>
          <a href="<?= url('logistica') ?>" class="<?= $claseEnlace(url('logistica')) ?>">Logística</a>
        <?php endif; ?>
        <?php if ($usuarioActual !== null && $rolActual === 'soporte'): ?>
          <a href="<?= url('soporte') ?>" class="<?= $claseEnlace(url('soporte')) ?>">Soporte</a>
        <?php endif; ?>
        <?php if ($usuarioActual !== null && $rolActual === 'administrador'): ?>
          <a href="<?= url('admin') ?>" class="<?= $claseEnlace(url('admin')) ?>">Reportes</a>
          <a href="<?= url('admin/ligas') ?>" class="<?= $claseEnlace(url('admin/ligas')) ?>">Ligas</a>
          <a href="<?= url('admin/categorias') ?>" class="<?= $claseEnlace(url('admin/categorias')) ?>">Categorías</a>
          <a href="<?= url('admin/usuarios') ?>" class="<?= $claseEnlace(url('admin/usuarios')) ?>">Usuarios</a>
          <a href="<?= url('correos') ?>" class="<?= $claseEnlace(url('correos')) ?>">Correos</a>
        <?php endif; ?>
      </nav>

      <div class="flex items-center gap-gutter-sm">
        <?php if ($usuarioActual !== null): ?>
          <?php if ($rolActual === 'cliente'): ?>
            <a href="<?= url('notificaciones') ?>" aria-label="Notificaciones" class="relative inline-flex items-center justify-center w-9 h-9 bg-surface-container border border-outline-variant rounded-md text-on-surface hover:border-outline transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
              <?php if ($sinLeer > 0): ?><span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-primary"></span><?php endif; ?>
            </a>
            <a href="<?= url('carrito') ?>" class="inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant px-gutter-md py-gutter-xs rounded-md font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_bag</span>
              <span>Carrito</span>
              <?php if ($carritoV2 > 0): ?><span class="font-mono text-label-sm bg-primary text-on-primary px-gutter-xs rounded-full tabular-nums"><?= $carritoV2 ?></span><?php endif; ?>
            </a>
          <?php endif; ?>
          <details class="relative">
            <summary class="list-none cursor-pointer inline-flex items-center gap-gutter-xs bg-surface-container border border-outline-variant px-gutter-md py-gutter-xs rounded-md font-body text-body-sm text-on-surface hover:border-outline transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">account_circle</span>
              <span><?= e($usuarioActual['nombre']) ?></span>
              <span class="material-symbols-outlined text-body-md text-on-surface-variant" aria-hidden="true">expand_more</span>
            </summary>
            <div class="absolute right-0 mt-gutter-xs w-52 bg-surface-container border border-outline-variant rounded-lg p-gutter-xs flex flex-col gap-gutter-xs z-20">
              <form method="post" action="<?= url('logout') ?>" class="border-t border-outline-variant pt-gutter-xs mt-gutter-xs">
                <?= csrf_field() ?>
                <button type="submit" class="w-full text-left px-gutter-sm py-gutter-xs rounded-sm font-body text-body-sm text-error hover:bg-surface-container-high">Cerrar sesión</button>
              </form>
            </div>
          </details>
        <?php else: ?>
          <a href="<?= url('login') ?>" class="font-body text-body-md text-on-surface-variant hover:text-on-surface transition-colors duration-state-change">Ingresar</a>
          <a href="<?= url('registro') ?>" class="inline-flex items-center justify-center bg-primary text-on-primary px-gutter-md py-gutter-xs rounded-md font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Crear cuenta</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="contenedor principal">
    <?php
    $iconosAviso = ['exito' => 'check_circle', 'error' => 'error', 'info' => 'info'];
    foreach ($mensajes as $mensaje):
        $tipoAviso = (string) $mensaje['tipo'];
    ?>
      <?php if (TEMA_V2): ?>
        <div class="aviso aviso--<?= e($tipoAviso) ?>" role="status" data-aviso>
          <span class="material-symbols-outlined aviso__icono" aria-hidden="true"><?= e($iconosAviso[$tipoAviso] ?? 'info') ?></span>
          <span class="aviso__texto"><?= e($mensaje['mensaje']) ?></span>
          <button class="aviso__cerrar" type="button" data-aviso-cerrar aria-label="Cerrar aviso">
            <span class="material-symbols-outlined" aria-hidden="true">close</span>
          </button>
        </div>
      <?php else: ?>
        <div class="aviso aviso--<?= e($tipoAviso) ?>" role="status"><?= e($mensaje['mensaje']) ?></div>
      <?php endif; ?>
    <?php endforeach; ?>

    <?= $contenido ?>
  </main>

  <footer class="pie">
    <div class="contenedor pie__interno">
      <p>SportVibes — Ropa deportiva y Esports. Hecho en México.</p>
      <p><a href="<?= url('health') ?>">Estado del sistema</a><?php if (TEMA_V2): ?> · <a href="<?= url('catalogo') ?>">Catálogo</a><?php if ($rolActual === 'cliente'): ?> · <a href="<?= url('consultas') ?>">Consultas</a> · <a href="<?= url('pedidos') ?>">Mis pedidos</a><?php endif; ?><?php endif; ?> · &copy; <span data-anio><?= date('Y') ?></span></p>
    </div>
  </footer>
</body>
</html>
