/* SportVibes — complementos del tema v2. Sin frameworks y sin dependencias. */

document.addEventListener('DOMContentLoaded', () => {
  // Agrupa los enlaces de gestión en un <details> nativo: funciona con teclado.
  const navegacion = document.querySelector('[data-navegacion]');
  if (navegacion) {
    const etiquetas = ['Inventario', 'Logística', 'Soporte', 'Reportes', 'Ligas', 'Categorías', 'Usuarios', 'Correos'];
    const enlacesGestion = Array.from(navegacion.querySelectorAll('a')).filter((enlace) =>
      etiquetas.includes(enlace.textContent.trim())
    );

    if (enlacesGestion.length > 0) {
      const panel = document.createElement('details');
      panel.className = 'panel-v2';
      const resumen = document.createElement('summary');
      resumen.textContent = 'Panel';
      const menu = document.createElement('div');
      menu.className = 'panel-v2__menu';
      enlacesGestion.forEach((enlace) => menu.appendChild(enlace));
      panel.append(resumen, menu);

      const usuario = navegacion.querySelector('.navegacion__usuario');
      navegacion.insertBefore(panel, usuario || null);
    }
  }

  // Carrito con icono y contador visible para el cliente.
  if (document.body.hasAttribute('data-carrito')) {
    const enlaceCarrito = Array.from(document.querySelectorAll('[data-navegacion] a')).find((enlace) =>
      (enlace.getAttribute('href') || '').endsWith('/carrito')
    );

    if (enlaceCarrito && !enlaceCarrito.classList.contains('carrito-enlace')) {
      enlaceCarrito.classList.add('carrito-enlace');

      const icono = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      icono.setAttribute('class', 'carrito-icono');
      icono.setAttribute('viewBox', '0 0 24 24');
      icono.setAttribute('aria-hidden', 'true');
      icono.setAttribute('fill', 'none');
      icono.setAttribute('stroke', 'currentColor');
      icono.setAttribute('stroke-width', '1.8');
      const bolsa = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      bolsa.setAttribute('d', 'M5 8h14l-1 12H6L5 8Zm3 0V6a4 4 0 0 1 8 0v2');
      icono.appendChild(bolsa);

      const cantidad = Number(document.body.dataset.carrito || 0);
      if (cantidad > 0) {
        const contador = document.createElement('span');
        contador.className = 'contador';
        contador.textContent = String(cantidad);
        enlaceCarrito.prepend(contador);
      }
      enlaceCarrito.prepend(icono);
    }
  }

  // Portada: la playera protagonista rota sola, con fundido y pausa al interactuar.
  const escenario = document.querySelector('[data-hero-escenario]');
  if (escenario) {
    const playeras = Array.from(escenario.querySelectorAll('[data-hero-jersey]'));
    if (playeras.length > 1) {
      let indice = 0;
      const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)');
      let enPausa = false;

      const mostrar = (siguiente) => {
        playeras.forEach((img, i) => img.classList.toggle('activo', i === siguiente));
        escenario.style.setProperty('--color-equipo', playeras[siguiente].dataset.color || '#5aa0ff');
      };

      escenario.addEventListener('mouseenter', () => { enPausa = true; });
      escenario.addEventListener('mouseleave', () => { enPausa = false; });
      escenario.addEventListener('focusin', () => { enPausa = true; });
      escenario.addEventListener('focusout', () => { enPausa = false; });

      if (!movimientoReducido.matches) {
        window.setInterval(() => {
          if (enPausa || document.hidden) {
            return;
          }
          indice = (indice + 1) % playeras.length;
          mostrar(indice);
        }, 4000);
      }
    }

    // Demostración de personalización sobre la espalda del jersey del hero.
    const nombreHero = escenario.querySelector('[data-hero-nombre]');
    const dorsalHero = escenario.querySelector('[data-hero-dorsal]');
    const vistaNombreHero = escenario.querySelector('[data-hero-vista-nombre]');
    const vistaDorsalHero = escenario.querySelector('[data-hero-vista-dorsal]');

    const actualizarHero = () => {
      if (nombreHero && vistaNombreHero) {
        if (nombreHero.value.length > 12) {
          nombreHero.value = nombreHero.value.slice(0, 12);
        }
        vistaNombreHero.textContent = nombreHero.value.trim() || 'TU NOMBRE';
      }
      if (dorsalHero && vistaDorsalHero) {
        const limpio = dorsalHero.value.replace(/\D/g, '').slice(0, 2);
        if (dorsalHero.value !== limpio) {
          dorsalHero.value = limpio;
        }
        vistaDorsalHero.textContent = limpio || '00';
      }
    };

    nombreHero?.addEventListener('input', actualizarHero);
    dorsalHero?.addEventListener('input', actualizarHero);
    actualizarHero();
  }

  // Vista previa en vivo de la personalización; el servidor sigue validando.
  const nombre = document.querySelector('#nombre_personalizado');
  const dorsal = document.querySelector('#dorsal');
  const vistaNombre = document.querySelector('[data-vista-nombre]');
  const vistaDorsal = document.querySelector('[data-vista-dorsal]');

  if (vistaNombre || vistaDorsal) {
    const actualizar = () => {
      if (nombre && vistaNombre) {
        if (nombre.value.length > 12) {
          nombre.value = nombre.value.slice(0, 12);
        }
        vistaNombre.textContent = nombre.value.trim() || 'TU NOMBRE';
      }
      if (dorsal && vistaDorsal) {
        const limpio = dorsal.value.replace(/\D/g, '').slice(0, 2);
        if (dorsal.value !== limpio) {
          dorsal.value = limpio;
        }
        vistaDorsal.textContent = limpio || '00';
      }
    };

    nombre?.addEventListener('input', actualizar);
    dorsal?.addEventListener('input', actualizar);
    actualizar();
  }
});
