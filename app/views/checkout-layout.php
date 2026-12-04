<?php
/** Layout minimalista solo para checkout - sin nav principal. */
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SportVibes: Checkout seguro.">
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
      colors: { 'primary':'#C8FF3D','on-primary':'#151F00','surface':'#0B0E16','surface-container-low':'#111726','surface-container':'#141B2A','surface-container-high':'#293040','on-surface':'#F6F8FC','on-surface-variant':'#A4ABBF','outline':'#575E70','outline-variant':'#293040','secondary':'#99B658' },
      borderRadius: { 'sm':'6px','DEFAULT':'12px','md':'12px','lg':'16px','xl':'20px','full':'9999px' },
      spacing: { 'gutter-xs':'4px','gutter-sm':'8px','gutter-md':'16px','gutter-lg':'24px','gutter-xl':'32px','section':'48px' },
      fontFamily: { 'display':['"Barlow Condensed"','sans-serif'],'headline':['"Barlow Condensed"','sans-serif'],'title':['"Commissioner"','sans-serif'],'body':['"Commissioner"','sans-serif'],'label':['"Barlow Condensed"','sans-serif'],'mono':['"Fragment Mono"','monospace'] },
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
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col<?= TEMA_V2 ? ' v2' : '' ?>">
  <?= $contenido ?>
</body>
</html>
