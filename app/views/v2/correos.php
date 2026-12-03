<!-- Page Header -->
<section class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">

  <div class="flex flex-col gap-gutter-xs">
    <p class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant" data-design-text-token="label-sm">Correo</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg uppercase text-on-surface text-balance" data-design-text-token="headline-lg">Correos enviados</h1>
    <p class="font-body text-body-sm text-on-surface-variant text-pretty" data-design-text-token="body-sm">
      Modo actual: <span class="text-on-surface font-semibold"><?= $modo === 'local' ? 'captura local (sin SMTP configurado)' : 'SMTP real' ?></span>. 
      <?php if ($modo === 'local'): ?>
        Los mensajes se guardan en <span class="text-primary">storage/correos/</span> y también aparecen en «Avisos» para el destinatario.
      <?php else: ?>
        Los correos se envían por SMTP y se guarda un registro local.
      <?php endif; ?>
    </p>
  </div>

  <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-outline-variant bg-surface-container-low font-body text-label-sm text-on-surface-variant">
    <span class="material-symbols-outlined text-body-md text-primary" aria-hidden="true">mail</span>
    <span><?= count($archivos) ?> mensajes</span>
  </span>

</section>

<!-- Search Toolbar -->
<section class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-md mb-gutter-lg">

  <div class="relative max-w-md">
    <span class="material-symbols-outlined text-body-md text-on-surface-variant absolute left-gutter-md top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
    <input id="mail-search" type="search" placeholder="Buscar por fecha o archivo..." aria-label="Buscar por fecha o archivo" class="w-full bg-surface-container border border-outline-variant rounded-md pl-10 pr-gutter-md py-gutter-xs font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-0">
  </div>

</section>

<!-- Sent Emails List -->
<section aria-label="Listado de correos enviados" class="flex flex-col gap-0">

  <?php if ($archivos === []): ?>
    <div class="bg-surface-container border border-outline-variant rounded-xl p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-display-lg text-on-surface-variant" aria-hidden="true">mail_outline</span>
      <p class="font-title text-title-md text-on-surface" data-design-text-token="title-md">No hay correos enviados</p>
      <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">Los correos se crearán al confirmar pedidos, cambiar estados o responder consultas.</p>
    </div>
  <?php else: ?>
    <!-- Desktop Column Header -->
    <div class="hidden md:grid md:grid-cols-12 gap-gutter-md px-gutter-lg py-gutter-md bg-surface-container-low font-body text-label-sm uppercase tracking-wider text-on-surface-variant border-b border-outline-variant">
      <span class="col-span-3" data-design-text-token="label-sm">Fecha</span>
      <span class="col-span-5" data-design-text-token="label-sm">Archivo</span>
      <span class="col-span-2 text-right" data-design-text-token="label-sm">Tamaño</span>
      <span class="col-span-2 text-right" data-design-text-token="label-sm">Acción</span>
    </div>

    <!-- Mail Rows -->
    <div id="mail-list" class="flex flex-col gap-0 border border-outline-variant rounded-xl overflow-hidden divide-y divide-outline-variant">
      <?php foreach ($archivos as $correo): ?>
        <article class="mail-row bg-surface-container hover:bg-surface-container-high px-gutter-lg py-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-center transition-colors duration-state-change" data-fecha="<?= e($correo['fecha']) ?>" data-archivo="<?= e($correo['archivo']) ?>" data-url="<?= url('correos/ver') ?>?archivo=<?= e($correo['archivo']) ?>">

          <span class="font-body text-body-sm text-on-surface-variant tabular-nums md:col-span-3"><?= e($correo['fecha']) ?></span>

          <span class="font-body text-body-sm text-on-surface tabular-nums truncate md:col-span-5"><?= e($correo['archivo']) ?></span>

          <span class="font-body text-body-sm text-on-surface-variant tabular-nums md:col-span-2 md:text-right"><?= (int) $correo['tamano'] ?> B</span>

          <div class="md:col-span-2 flex md:justify-end">
            <button type="button" class="btn-view font-body text-label-sm text-primary hover:text-secondary transition-colors duration-state-change">Ver mensaje</button>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

    <p id="mail-empty" class="hidden font-body text-body-md text-on-surface-variant text-center py-gutter-xl">No se encontraron correos con ese filtro.</p>

  <?php endif; ?>

</section>

<!-- Modal: Ver Correo -->
<div id="mail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/80 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="mail-modal-title">
  <div class="bg-surface-container border border-outline-variant rounded-xl max-w-2xl w-full max-h-[90vh] overflow-hidden flex flex-col">
    
    <!-- Header -->
    <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
      <div class="min-w-0 flex-1">
        <p class="font-body text-label-sm uppercase tracking-wider text-on-surface-variant">Mensaje capturado</p>
        <h2 id="mail-modal-title" class="font-body text-title-md text-on-surface truncate tabular-nums">archivo.eml</h2>
      </div>
      <button type="button" id="mail-close" aria-label="Cerrar mensaje" class="w-9 h-9 rounded-md border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface flex-shrink-0 transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <!-- Content -->
    <div class="flex-1 overflow-y-auto flex flex-col gap-gutter-md p-gutter-lg">
      
      <!-- Headers -->
      <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs font-body text-body-sm">
        <div class="flex justify-between gap-gutter-sm">
          <span class="text-on-surface-variant">De:</span>
          <span id="mail-from" class="text-on-surface text-right">SportVibes &lt;sportvibes.noreply@gmail.com&gt;</span>
        </div>
        <div class="flex justify-between gap-gutter-sm">
          <span class="text-on-surface-variant">Para:</span>
          <span id="mail-to" class="text-on-surface text-right">cliente@sportvibes.test</span>
        </div>
        <div class="flex justify-between gap-gutter-sm">
          <span class="text-on-surface-variant">Asunto:</span>
          <span id="mail-subject" class="text-on-surface text-right">Confirmación de pedido</span>
        </div>
        <div class="flex justify-between gap-gutter-sm border-t border-outline-variant pt-gutter-xs mt-gutter-xs">
          <span class="text-on-surface-variant">Fecha:</span>
          <span id="mail-date" class="text-on-surface-variant tabular-nums">2026-12-03 02:11:14</span>
        </div>
      </div>

      <!-- Body -->
      <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md">
        <div id="mail-body" class="font-body text-body-sm text-on-surface text-pretty space-y-gutter-md prose prose-invert max-w-none"></div>
      </div>

    </div>

    <!-- Footer -->
    <div class="border-t border-outline-variant px-gutter-lg py-gutter-md flex justify-end gap-gutter-sm">
      <button type="button" id="mail-done" class="px-gutter-lg py-gutter-xs rounded-md bg-primary text-on-primary font-label text-label-lg uppercase tracking-wider hover:bg-secondary transition-colors duration-state-change">Cerrar</button>
    </div>

  </div>
</div>

<script>
  (function () {
    const searchInput = document.getElementById('mail-search');
    const list = document.getElementById('mail-list');
    const emptyMsg = document.getElementById('mail-empty');
    const modal = document.getElementById('mail-modal');
    const mailFrom = document.getElementById('mail-from');
    const mailTo = document.getElementById('mail-to');
    const mailSubject = document.getElementById('mail-subject');
    const mailDate = document.getElementById('mail-date');
    const mailBody = document.getElementById('mail-body');
    const mailTitle = document.getElementById('mail-modal-title');

    function applyFilter() {
      const q = (searchInput.value || '').trim().toLowerCase();
      const rows = Array.from(list.querySelectorAll('.mail-row'));
      let visible = 0;

      rows.forEach((row) => {
        const fecha = (row.dataset.fecha || '').toLowerCase();
        const archivo = (row.dataset.archivo || '').toLowerCase();

        const matches = !q || fecha.includes(q) || archivo.includes(q);
        row.classList.toggle('hidden', !matches);
        if (matches) visible++;
      });

      emptyMsg.classList.toggle('hidden', visible > 0);
    }

    function openModal(url, archivo) {
      mailTitle.textContent = archivo;
      mailFrom.textContent = 'Cargando...';
      mailTo.textContent = 'Cargando...';
      mailSubject.textContent = 'Cargando...';
      mailDate.textContent = 'Cargando...';
      mailBody.textContent = 'Cargando...';

      fetch(url)
        .then(res => res.text())
        .then(text => {
          const lines = text.split('\n');
          let from = '', to = '', subject = '', date = '';
          let bodyStart = 0;

          for (let i = 0; i < lines.length; i++) {
            const line = lines[i];
            if (line.startsWith('From:')) from = line.replace('From:', '').trim();
            else if (line.startsWith('To:')) to = line.replace('To:', '').trim();
            else if (line.startsWith('Subject:')) subject = line.replace('Subject:', '').trim();
            else if (line.startsWith('Date:')) date = line.replace('Date:', '').trim();
            else if (line.trim() === '') {
              bodyStart = i + 1;
              break;
            }
          }

          let body = lines.slice(bodyStart).join('\n').trim();

          // Convertir fecha de USA a México
          let formattedDate = date;
          try {
            const dateObj = new Date(date);
            if (!isNaN(dateObj)) {
              const day = String(dateObj.getDate()).padStart(2, '0');
              const month = String(dateObj.getMonth() + 1).padStart(2, '0');
              const year = dateObj.getFullYear();
              const hours = String(dateObj.getHours()).padStart(2, '0');
              const mins = String(dateObj.getMinutes()).padStart(2, '0');
              formattedDate = `${day}/${month}/${year} ${hours}:${mins}`;
            }
          } catch (e) {
            // Si falla, dejar como está
          }

          mailFrom.textContent = from || '—';
          mailTo.textContent = to || '—';
          mailSubject.textContent = subject || '—';
          mailDate.textContent = formattedDate || '—';
          
          // Detect HTML email
          const isHtml = body.trimStart().startsWith('<');

          if (isHtml) {
            // Render HTML in sandboxed iframe to preserve styling
            mailBody.innerHTML = '';
            const iframe = document.createElement('iframe');
            iframe.setAttribute('sandbox', 'allow-same-origin');
            iframe.style.cssText = 'width:100%;height:500px;border:0;border-radius:8px;background:#fff';
            iframe.srcdoc = body;
            mailBody.appendChild(iframe);
          } else {
            // Plain text: wrap paragraphs
            const paragraphs = body.split('\n\n').filter(p => p.trim());
            const formattedHTML = paragraphs.map(p => {
              const cleanPara = p.trim().replace(/\n/g, '<br>');
              return `<p>${cleanPara}</p>`;
            }).join('');
            mailBody.innerHTML = formattedHTML || '<p>(sin contenido)</p>';
          }

          modal.classList.remove('hidden');
          modal.classList.add('flex');
        })
        .catch(() => {
          mailBody.textContent = 'Error al cargar el correo.';
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        });
    }

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    searchInput.addEventListener('input', applyFilter);

    list.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-view');
      if (!btn) return;
      const row = btn.closest('.mail-row');
      openModal(row.dataset.url, row.dataset.archivo);
    });

    document.getElementById('mail-close').addEventListener('click', closeModal);
    document.getElementById('mail-done').addEventListener('click', closeModal);

    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

  })();
</script>

