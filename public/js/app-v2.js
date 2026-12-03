/* SportVibes — complementos del tema v2. Sin frameworks y sin dependencias. */

// Marca la presencia de JS para que el CSS pueda ocultar los controles de
// respaldo (formularios y botones que deben seguir visibles sin JavaScript).
document.documentElement.classList.add('v2-js');

document.addEventListener('DOMContentLoaded', () => {
  // Avisos de la banda superior: el usuario puede cerrarlos sin recargar.
  document.querySelectorAll('[data-aviso]').forEach((aviso) => {
    aviso.querySelector('[data-aviso-cerrar]')?.addEventListener('click', () => aviso.remove());
  });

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

  // Carrito solo con icono y contador; el texto queda disponible para lectores.
  if (document.body.hasAttribute('data-carrito')) {
    const enlaceCarrito = Array.from(document.querySelectorAll('[data-navegacion] a')).find((enlace) =>
      (enlace.getAttribute('href') || '').endsWith('/carrito')
    );

    if (enlaceCarrito && !enlaceCarrito.classList.contains('carrito-enlace')) {
      enlaceCarrito.classList.add('carrito-enlace');

      const texto = Array.from(enlaceCarrito.childNodes).find((nodo) =>
        nodo.nodeType === Node.TEXT_NODE && nodo.textContent.trim() !== ''
      );
      if (texto && texto.textContent.trim() === 'Carrito') {
        const soloLector = document.createElement('span');
        soloLector.className = 'solo-lector';
        soloLector.textContent = texto.textContent.trim();
        texto.replaceWith(soloLector);
      }
      enlaceCarrito.setAttribute('aria-label', 'Carrito');
      enlaceCarrito.setAttribute('title', 'Carrito');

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

  // Cantidad del carrito: los botones −/+ envían el mismo formulario que
  // "Actualizar". Ese botón se oculta con CSS cuando hay JavaScript.
  document.querySelectorAll('[data-cantidad-form]').forEach((formulario) => {
    const entrada = formulario.querySelector('input[name="cantidad"]');
    if (!entrada) {
      return;
    }

    const ajustar = (delta) => {
      const valor = Number.parseInt(entrada.value, 10);
      const base = Number.isFinite(valor) ? valor : 0;
      const minimo = Number.parseInt(entrada.min, 10) || 0;
      const maximo = Number.parseInt(entrada.max, 10) || 20;
      entrada.value = String(Math.min(maximo, Math.max(minimo, base + delta)));
      formulario.requestSubmit();
    };

    formulario.querySelector('[data-cantidad-menos]')?.addEventListener('click', () => ajustar(-1));
    formulario.querySelector('[data-cantidad-mas]')?.addEventListener('click', () => ajustar(1));
  });

  // Portada: carrusel de campañas con fundido, pausa, teclado y deslizamiento táctil.
  const carrusel = document.querySelector('[data-carrusel]');
  if (carrusel) {
    const diapositivas = Array.from(carrusel.querySelectorAll('[data-diapositiva]'));
    const puntos = Array.from(carrusel.querySelectorAll('[data-punto]'));

    if (diapositivas.length > 0) {
      let indice = Math.max(0, diapositivas.findIndex((diapositiva) => diapositiva.classList.contains('activa')));
      let enPausa = false;

      const mostrar = (siguiente) => {
        indice = (siguiente + diapositivas.length) % diapositivas.length;
        diapositivas.forEach((diapositiva, i) => {
          const activa = i === indice;
          diapositiva.classList.toggle('activa', activa);
          if (activa) {
            diapositiva.removeAttribute('aria-hidden');
            diapositiva.removeAttribute('inert');
          } else {
            diapositiva.setAttribute('aria-hidden', 'true');
            diapositiva.setAttribute('inert', '');
          }
        });
        puntos.forEach((punto, i) => {
          if (i === indice) {
            punto.setAttribute('aria-current', 'true');
          } else {
            punto.removeAttribute('aria-current');
          }
        });
      };

      const avanzar = (paso) => mostrar(indice + paso);

      carrusel.querySelectorAll('[data-flecha]').forEach((boton) => {
        boton.addEventListener('click', () => avanzar(boton.dataset.flecha === 'anterior' ? -1 : 1));
      });
      puntos.forEach((punto, i) => punto.addEventListener('click', () => mostrar(i)));

      carrusel.addEventListener('keydown', (evento) => {
        if (evento.key === 'ArrowRight') {
          evento.preventDefault();
          avanzar(1);
        } else if (evento.key === 'ArrowLeft') {
          evento.preventDefault();
          avanzar(-1);
        }
      });

      carrusel.addEventListener('mouseenter', () => { enPausa = true; });
      carrusel.addEventListener('mouseleave', () => { enPausa = false; });
      carrusel.addEventListener('focusin', () => { enPausa = true; });
      carrusel.addEventListener('focusout', (evento) => {
        if (!carrusel.contains(evento.relatedTarget)) {
          enPausa = false;
        }
      });

      let toqueX = null;
      let toqueY = null;
      carrusel.addEventListener('touchstart', (evento) => {
        if (evento.touches.length === 1) {
          toqueX = evento.touches[0].clientX;
          toqueY = evento.touches[0].clientY;
        }
      }, { passive: true });
      carrusel.addEventListener('touchend', (evento) => {
        if (toqueX === null || evento.changedTouches.length === 0) {
          return;
        }
        const deltaX = evento.changedTouches[0].clientX - toqueX;
        const deltaY = evento.changedTouches[0].clientY - toqueY;
        toqueX = null;
        toqueY = null;
        if (Math.abs(deltaX) > 40 && Math.abs(deltaX) > Math.abs(deltaY)) {
          avanzar(deltaX < 0 ? 1 : -1);
        }
      }, { passive: true });

      const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)');
      let temporizador = null;
      const configurarRotacion = () => {
        if (temporizador !== null) {
          window.clearInterval(temporizador);
          temporizador = null;
        }
        if (!movimientoReducido.matches) {
          temporizador = window.setInterval(() => {
            if (!enPausa && !document.hidden) {
              avanzar(1);
            }
          }, 5000);
        }
      };
      movimientoReducido.addEventListener?.('change', configurarRotacion);
      configurarRotacion();
      mostrar(indice);
    }
  }

  // Personalización: el diálogo solo envía nombre/dorsal cuando se aplica.
  const botonPersonalizar = document.querySelector('[data-abrir-personalizacion]');
  const dialogo = document.querySelector('[data-dialogo-personalizacion]');
  if (botonPersonalizar && dialogo) {
    const formulario = botonPersonalizar.closest('form');
    const nombre = dialogo.querySelector('[data-personaliza-nombre]');
    const dorsal = dialogo.querySelector('[data-personaliza-dorsal]');
    const vistaNombre = dialogo.querySelector('[data-vista-nombre]');
    const vistaDorsal = dialogo.querySelector('[data-vista-dorsal]');
    const resumen = document.querySelector('[data-resumen-personalizacion]');
    const textoResumen = resumen?.querySelector('[data-resumen-texto]');
    const botonCambiar = resumen?.querySelector('[data-cambiar-personalizacion]');
    const ocultoNombre = formulario?.querySelector('[data-personalizacion-nombre]');
    const ocultoDorsal = formulario?.querySelector('[data-personalizacion-dorsal]');
    const ocultoFuente = formulario?.querySelector('[data-personalizacion-fuente]');
    const fuente = dialogo.querySelector('[data-personaliza-fuente]');
    const espalda = dialogo.querySelector('.espalda-v2');

    // Sin JS estos campos son los que se envían; con JS se desactivan.
    formulario?.querySelectorAll('[data-fallback-personalizacion]').forEach((campo) => {
      campo.disabled = true;
    });

    const actualizarVista = () => {
      if (fuente && espalda) {
        espalda.style.setProperty('--fuente-personalizacion', '"' + (fuente.value || 'Barlow Condensed') + '"');
      }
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

    const asignarOculto = (campo, valor) => {
      if (!campo) {
        return;
      }
      campo.value = valor;
      campo.disabled = valor === '';
    };

    const sincronizarResumen = () => {
      if (!resumen) {
        return;
      }
      const aplicadoNombre = ocultoNombre && !ocultoNombre.disabled ? ocultoNombre.value : '';
      const aplicadoDorsal = ocultoDorsal && !ocultoDorsal.disabled ? ocultoDorsal.value : '';
      resumen.hidden = aplicadoNombre === '' && aplicadoDorsal === '';
      if (textoResumen) {
        textoResumen.textContent = (aplicadoNombre || '—') + ' · #' + (aplicadoDorsal || '—');
      }
    };

    const abrirDialogo = () => {
      actualizarVista();
      dialogo.showModal();
      nombre?.focus();
    };

    botonPersonalizar.addEventListener('click', abrirDialogo);
    botonCambiar?.addEventListener('click', abrirDialogo);

    dialogo.querySelector('[data-cerrar-personalizacion]')?.addEventListener('click', () => dialogo.close());
    dialogo.querySelector('[data-aplicar-personalizacion]')?.addEventListener('click', () => {
      actualizarVista();
      asignarOculto(ocultoNombre, nombre?.value.trim() || '');
      asignarOculto(ocultoDorsal, dorsal?.value.replace(/\D/g, '').slice(0, 2) || '');
      asignarOculto(ocultoFuente, fuente?.value || '');
      sincronizarResumen();
      dialogo.close();
    });

    nombre?.addEventListener('input', actualizarVista);
    dorsal?.addEventListener('input', actualizarVista);
    fuente?.addEventListener('change', actualizarVista);
    actualizarVista();
    sincronizarResumen();
  }
});

// Catálogo: búsqueda en vivo, sin botón "Filtrar".
document.addEventListener('DOMContentLoaded', () => {
  const formulario = document.querySelector('[data-catalogo-busqueda]');
  const entrada = formulario?.querySelector('[data-busqueda-input]');
  const limpiar = formulario?.querySelector('[data-limpiar-busqueda]');
  if (!formulario || !entrada) {
    return;
  }

  const tarjetas = Array.from(document.querySelectorAll('.cuadricula .tarjeta'));
  const actualizarBoton = () => {
    if (limpiar) {
      limpiar.hidden = entrada.value.trim() === '';
    }
  };

  const filtrar = () => {
    const consulta = entrada.value.trim().toLowerCase();
    tarjetas.forEach((tarjeta) => {
      const texto = (tarjeta.textContent || '').toLowerCase();
      tarjeta.style.display = consulta === '' || texto.includes(consulta) ? '' : 'none';
    });
    actualizarBoton();
  };

  entrada.addEventListener('input', filtrar);
  entrada.addEventListener('keydown', (evento) => {
    if (evento.key === 'Enter') {
      evento.preventDefault();
      if (typeof formulario.requestSubmit === 'function') {
        formulario.requestSubmit();
      } else {
        formulario.submit();
      }
    }
  });

  limpiar?.addEventListener('click', () => {
    entrada.value = '';
    filtrar();
    entrada.focus();
  });

  filtrar();
});

// Mostrar/ocultar contraseña y validación en línea.
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[type="password"]').forEach((campo) => {
    // El inicio de sesión ya incluye su propio botón dentro del campo.
    if (campo.closest('[data-clave-campo]')) {
      return;
    }
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'clave-toggle';
    boton.textContent = 'Ver';
    boton.setAttribute('aria-label', 'Mostrar contraseña');
    boton.addEventListener('click', () => {
      const visible = campo.type === 'text';
      campo.type = visible ? 'password' : 'text';
      boton.textContent = visible ? 'Ver' : 'Ocultar';
    });
    campo.insertAdjacentElement('afterend', boton);
  });

  const clave = document.querySelector('input[name="clave"]');
  const confirmacion = document.querySelector('input[name="confirmacion"]');
  if (clave && confirmacion) {
    const mensaje = document.createElement('p');
    mensaje.className = 'texto-suave';
    (confirmacion.closest('[data-clave-campo]') || confirmacion).insertAdjacentElement('afterend', mensaje);
    const validar = () => {
      if (confirmacion.value === '') {
        mensaje.textContent = '';
        return;
      }
      mensaje.textContent = clave.value === confirmacion.value ? 'Las contraseñas coinciden.' : 'Las contraseñas no coinciden.';
      mensaje.style.color = clave.value === confirmacion.value ? '#c8ff3d' : '#ff8a8a';
    };
    clave.addEventListener('input', validar);
    confirmacion.addEventListener('input', validar);
  }
});

// Marca la sección activa en el menú.
document.addEventListener('DOMContentLoaded', () => {
  const ruta = location.pathname.replace(/\/+$/, '') || '/';
  document.querySelectorAll('[data-navegacion] a').forEach((enlace) => {
    try {
      const href = new URL(enlace.getAttribute('href'), location.origin).pathname.replace(/\/+$/, '') || '/';
      if (href === ruta) {
        enlace.classList.add('activo');
        enlace.setAttribute('aria-current', 'page');
      }
    } catch (e) {
      // Ignora enlaces no absolutos.
    }
  });
});

// Ficha de producto: alternar frente/espalda y límite dinámico de stock.
document.addEventListener('DOMContentLoaded', () => {
  const visor = document.querySelector('[data-detalle-visor]');
  const visual = document.querySelector('[data-visor]');
  const frente = visual?.querySelector('.imagen-producto');
  const espalda = visual?.querySelector('.detalle-espalda');
  visor?.querySelectorAll('[data-vista]').forEach((boton) => {
    boton.addEventListener('click', () => {
      const vista = boton.dataset.vista;
      visor.querySelectorAll('[data-vista]').forEach((b) => b.classList.toggle('activo', b === boton));
      if (frente) frente.style.display = vista === 'frente' ? '' : 'none';
      if (espalda) espalda.classList.toggle('activo', vista === 'espalda');
    });
  });

  const cantidad = document.querySelector('input[name="cantidad"]');
  const radios = document.querySelectorAll('input[name="talla_id"][data-stock]');
  const botonAgregar = document.querySelector('button[type="submit"]');
  if (radios.length === 0) {
    return;
  }
  const actualizarStock = () => {
    const seleccionado = document.querySelector('input[name="talla_id"]:checked');
    const stock = Number.parseInt(seleccionado?.dataset.stock || '0', 10);
    if (cantidad) {
      cantidad.max = String(Math.max(1, stock || 1));
      if (stock <= 0) {
        cantidad.value = '0';
        cantidad.disabled = true;
      } else {
        cantidad.disabled = false;
        if (Number.parseInt(cantidad.value, 10) > stock) {
          cantidad.value = String(stock);
        }
        if (cantidad.value === '0') {
          cantidad.value = '1';
        }
      }
    }
    const hayStock = Array.from(radios).some((radio) => Number.parseInt(radio.dataset.stock || '0', 10) > 0);
    if (botonAgregar) {
      botonAgregar.disabled = !hayStock;
    }
  };
  radios.forEach((radio) => radio.addEventListener('change', actualizarStock));
  actualizarStock();
});

// Acceso (login y registro): mostrar contraseñas y autocompletar cuentas demo.
document.addEventListener('DOMContentLoaded', () => {
  const acceso = document.querySelector('[data-acceso]');
  if (!acceso) {
    return;
  }

  const correo = acceso.querySelector('#correo');
  const clave = acceso.querySelector('#clave');

  const reflejarClave = (boton, visible) => {
    boton.setAttribute('aria-pressed', visible ? 'true' : 'false');
    const nombre = boton.dataset.etiqueta || 'contraseña';
    boton.setAttribute('aria-label', (visible ? 'Ocultar ' : 'Mostrar ') + nombre);
    const icono = boton.querySelector('[data-ver-icono]');
    if (icono) {
      icono.textContent = visible ? 'visibility_off' : 'visibility';
    }
  };

  acceso.querySelectorAll('[data-ver-clave]').forEach((boton) => {
    const campo = boton.closest('.acceso__clave')?.querySelector('input');
    if (!campo) {
      return;
    }
    boton.addEventListener('click', () => {
      const visible = campo.type === 'password';
      campo.type = visible ? 'text' : 'password';
      reflejarClave(boton, visible);
      campo.focus();
    });
  });

  acceso.querySelectorAll('[data-correo]').forEach((boton) => {
    boton.addEventListener('click', () => {
      if (correo) {
        correo.value = boton.dataset.correo || '';
      }
      if (clave) {
        clave.value = boton.dataset.clave || '';
        clave.type = 'password';
        const botonClave = clave.closest('.acceso__clave')?.querySelector('[data-ver-clave]');
        if (botonClave) {
          reflejarClave(botonClave, false);
        }
      }
      const enviar = acceso.querySelector('.acceso__boton');
      (enviar || correo)?.focus();
    });
  });
});

// Bandeja de notificaciones: filtros por estado y categoría.
document.addEventListener('DOMContentLoaded', () => {
  const panel = document.querySelector('[data-notif]');
  if (!panel) {
    return;
  }

  const chips = Array.from(panel.querySelectorAll('[data-filtro]'));
  const tarjetas = Array.from(panel.querySelectorAll('.notif-card'));
  const vacio = panel.querySelector('[data-vacio]');
  let filtro = 'all';

  const aplicar = () => {
    let visibles = 0;
    tarjetas.forEach((tarjeta) => {
      const sinLeer = tarjeta.dataset.leida === '0';
      const categoria = tarjeta.dataset.categoria || '';
      const mostrar = filtro === 'all'
        || (filtro === 'sin-leer' && sinLeer)
        || categoria === filtro;
      tarjeta.hidden = !mostrar;
      if (mostrar) {
        visibles += 1;
      }
    });
    if (vacio) {
      vacio.hidden = visibles > 0 || tarjetas.length === 0;
    }
  };

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      filtro = chip.dataset.filtro || 'all';
      chips.forEach((otro) => {
        otro.setAttribute('aria-pressed', otro === chip ? 'true' : 'false');
      });
      aplicar();
    });
  });

  aplicar();
});
