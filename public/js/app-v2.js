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
