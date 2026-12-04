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

// Ficha de producto v2: estudio 3D, compra y personalización en vivo.
document.addEventListener('DOMContentLoaded', () => {
  const estudio = document.querySelector('[data-estudio]');
  if (!estudio) {
    return;
  }

  const escenario = estudio.querySelector('[data-escenario]');
  const jersey = estudio.querySelector('[data-jersey]');
  const foco = estudio.querySelector('[data-foco]');
  const lado = estudio.querySelector('[data-lado]');
  const grados = estudio.querySelector('[data-grados]');
  const btnFrente = estudio.querySelector('[data-3d-frente]');
  const btnEspalda = estudio.querySelector('[data-3d-espalda]');
  const btnAuto = estudio.querySelector('[data-3d-auto]');
  const btnZoom = estudio.querySelector('[data-3d-zoom]');
  const btnReset = estudio.querySelector('[data-3d-reset]');

  let rotY = 0;
  let rotX = 0;
  let ampliada = false;
  let giroAuto = false;
  let arrastrando = false;
  let inicioX = 0;
  let inicioY = 0;
  let inicioRotY = 0;
  let movido = false;
  let iniciado = false;
  let cuadro = null;

  const normalizar = (valor) => {
    let numero = valor % 360;
    if (numero > 180) numero -= 360;
    if (numero < -180) numero += 360;
    return numero;
  };
  const mirandoEspalda = () => {
    const numero = ((rotY % 360) + 360) % 360;
    return numero > 90 && numero < 270;
  };

  const aplicar = (suave) => {
    jersey.classList.toggle('sin-transicion', !suave);
    jersey.style.transform = 'scale(' + (ampliada ? 1.35 : 1) + ') rotateX('
      + rotX.toFixed(1) + 'deg) rotateY(' + rotY.toFixed(1) + 'deg)';
    const atras = mirandoEspalda();
    if (lado) lado.textContent = atras ? 'ESPALDA' : 'FRENTE';
    if (grados) grados.textContent = Math.round(normalizar(rotY)) + '°';
    btnFrente?.setAttribute('aria-pressed', String(!atras));
    btnEspalda?.setAttribute('aria-pressed', String(atras));
    btnZoom?.setAttribute('aria-pressed', String(ampliada));
  };

  const detenerGiro = () => {
    giroAuto = false;
    btnAuto?.setAttribute('aria-pressed', 'false');
    if (cuadro) {
      cancelAnimationFrame(cuadro);
    }
    cuadro = null;
  };

  const girar = () => {
    if (!giroAuto) {
      return;
    }
    rotY = normalizar(rotY + 0.6);
    aplicar(false);
    cuadro = requestAnimationFrame(girar);
  };

  escenario?.addEventListener('pointerdown', (evento) => {
    if (evento.target.closest('button')) {
      return;
    }
    detenerGiro();
    arrastrando = true;
    iniciado = true;
    movido = false;
    inicioX = evento.clientX;
    inicioY = evento.clientY;
    inicioRotY = rotY;
    try {
      escenario.setPointerCapture(evento.pointerId);
    } catch (error) {
      // Algunos navegadores no permiten capturar punteros sintéticos.
    }
    escenario.classList.add('arrastrando');
  });

  escenario?.addEventListener('pointermove', (evento) => {
    const caja = escenario.getBoundingClientRect();
    const px = ((evento.clientX - caja.left) / caja.width) * 100;
    const py = ((evento.clientY - caja.top) / caja.height) * 100;
    foco?.style.setProperty('--foco-x', px.toFixed(1) + '%');
    foco?.style.setProperty('--foco-y', py.toFixed(1) + '%');

    if (!arrastrando) {
      return;
    }
    if (Math.abs(evento.clientX - inicioX) > 4 || Math.abs(evento.clientY - inicioY) > 4) {
      movido = true;
    }
    rotY = normalizar(inicioRotY + (evento.clientX - inicioX) * 0.55);
    rotX = 0;
    aplicar(false);
  });

  const soltar = () => {
    if (!arrastrando) {
      return;
    }
    arrastrando = false;
    escenario?.classList.remove('arrastrando');
    // Un toque sin arrastre alterna frente y espalda: la prenda siempre puede
    // regresar a su cara principal aunque no haya botones de lado.
    if (iniciado && !movido) {
      detenerGiro();
      rotX = 0;
      rotY = mirandoEspalda() ? 0 : 180;
      aplicar(true);
    }
    iniciado = false;
    movido = false;
  };
  escenario?.addEventListener('pointerup', soltar);
  escenario?.addEventListener('pointercancel', soltar);
  escenario?.addEventListener('pointerleave', () => {
    if (arrastrando) {
      return;
    }
    rotX = 0;
    aplicar(true);
  });

  escenario?.addEventListener('keydown', (evento) => {
    if (evento.target.closest('button')) {
      return;
    }
    if (evento.key === 'ArrowLeft' || evento.key === 'ArrowRight') {
      evento.preventDefault();
      detenerGiro();
      rotY = normalizar(rotY + (evento.key === 'ArrowLeft' ? -15 : 15));
      aplicar(true);
    } else if (evento.key === 'Home' || evento.key === 'End') {
      evento.preventDefault();
      detenerGiro();
      rotY = evento.key === 'Home' ? 0 : 180;
      rotX = 0;
      aplicar(true);
    }
  });

  btnFrente?.addEventListener('click', () => {
    detenerGiro();
    rotY = 0;
    rotX = 0;
    aplicar(true);
  });
  btnEspalda?.addEventListener('click', () => {
    detenerGiro();
    rotY = 180;
    rotX = 0;
    aplicar(true);
  });
  btnZoom?.addEventListener('click', () => {
    ampliada = !ampliada;
    aplicar(true);
  });
  btnReset?.addEventListener('click', () => {
    detenerGiro();
    ampliada = false;
    rotY = 0;
    rotX = 0;
    aplicar(true);
  });
  btnAuto?.addEventListener('click', () => {
    if (giroAuto) {
      detenerGiro();
      return;
    }
    giroAuto = true;
    btnAuto.setAttribute('aria-pressed', 'true');
    girar();
  });

  // Pestañas: Talla y compra / Personalizar. Sin JavaScript se ven ambas.
  const pestanas = Array.from(estudio.querySelectorAll('[data-pestana]'));
  const paneles = Array.from(estudio.querySelectorAll('[data-panel]'));
  const activarPestana = (nombre) => {
    pestanas.forEach((pestana) => {
      const activa = pestana.dataset.pestana === nombre;
      pestana.classList.toggle('activa', activa);
      pestana.setAttribute('aria-selected', String(activa));
      pestana.tabIndex = activa ? 0 : -1;
    });
    paneles.forEach((panel) => {
      panel.hidden = panel.dataset.panel !== nombre;
    });
    if (nombre === 'personalizar') {
      detenerGiro();
      rotY = 180;
      rotX = 0;
      aplicar(true);
    }
  };
  pestanas.forEach((pestana, indice) => {
    pestana.addEventListener('click', () => activarPestana(pestana.dataset.pestana));
    pestana.addEventListener('keydown', (evento) => {
      if (evento.key !== 'ArrowRight' && evento.key !== 'ArrowLeft') {
        return;
      }
      evento.preventDefault();
      const destino = pestanas[(indice + (evento.key === 'ArrowRight' ? 1 : pestanas.length - 1)) % pestanas.length];
      destino.focus();
      activarPestana(destino.dataset.pestana);
    });
  });
  paneles.forEach((panel) => {
    panel.hidden = panel.dataset.panel !== 'compra';
  });

  // Tallas, existencias y total del botón.
  const formulario = estudio.querySelector('[data-estudio-formulario]');
  const cantidad = estudio.querySelector('[data-cantidad]');
  const etiquetaStock = estudio.querySelector('[data-talla-stock]');
  const radios = Array.from(estudio.querySelectorAll('input[name="talla_id"]'));
  const textoAgregar = estudio.querySelector('[data-agregar-texto]');
  const precio = Number.parseFloat(formulario?.dataset.precio || '0');
  const formato = (valor) => '$' + valor.toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }) + ' MXN';
  const seleccionada = () => estudio.querySelector('input[name="talla_id"]:checked');
  const stockSeleccionado = () => Math.max(1, Number.parseInt(seleccionada()?.dataset.stock || '1', 10));

  const actualizarTotal = () => {
    const unidades = Math.max(1, Number.parseInt(cantidad?.value || '1', 10) || 1);
    if (textoAgregar) {
      textoAgregar.textContent = 'Agregar al carrito — ' + formato(precio * unidades);
    }
  };

  const ajustarCantidad = (delta) => {
    if (!cantidad) {
      return;
    }
    const maximo = stockSeleccionado();
    const valor = Math.min(maximo, Math.max(1, (Number.parseInt(cantidad.value, 10) || 1) + delta));
    cantidad.value = String(valor);
    actualizarTotal();
  };

  const actualizarTalla = () => {
    const radio = seleccionada();
    const stock = Number.parseInt(radio?.dataset.stock || '0', 10);
    if (etiquetaStock) {
      etiquetaStock.textContent = radio
        ? stock + ' disponibles en ' + (radio.dataset.etiqueta || '')
        : 'Sin tallas disponibles';
    }
    if (cantidad) {
      cantidad.max = String(Math.max(1, stock));
      if ((Number.parseInt(cantidad.value, 10) || 1) > stock) {
        cantidad.value = String(Math.max(1, stock));
      }
    }
    actualizarTotal();
  };

  estudio.querySelector('[data-qty-menos]')?.addEventListener('click', () => ajustarCantidad(-1));
  estudio.querySelector('[data-qty-mas]')?.addEventListener('click', () => ajustarCantidad(1));
  cantidad?.addEventListener('change', actualizarTotal);
  radios.forEach((radio) => radio.addEventListener('change', actualizarTalla));
  actualizarTalla();

  // Personalización en vivo sobre la espalda de la prenda.
  const nombre = estudio.querySelector('[data-personalizar-nombre]');
  const dorsal = estudio.querySelector('[data-personalizar-dorsal]');
  const capa = estudio.querySelector('[data-capa-personalizacion]');
  const capaNombre = estudio.querySelector('[data-capa-nombre]');
  const capaDorsal = estudio.querySelector('[data-capa-dorsal]');
  const fuenteValor = estudio.querySelector('[data-fuente-valor]');
  const fuentes = Array.from(estudio.querySelectorAll('[data-fuente]'));
  const resumen = estudio.querySelector('[data-estudio-resumen]');
  const resumenTexto = estudio.querySelector('[data-estudio-resumen-texto]');
  const resumenFuente = estudio.querySelector('[data-estudio-resumen-fuente]');
  let fuenteEtiqueta = 'Clásico';

  if (nombre || dorsal) {
    const sincronizar = () => {
      const textoNombre = (nombre?.value || '').trim().toUpperCase();
      const textoDorsal = (dorsal?.value || '').replace(/\D/g, '').slice(0, 2);
      const hayPersonalizacion = textoNombre !== '' || textoDorsal !== '';
      if (capa) {
        capa.hidden = !hayPersonalizacion;
      }
      if (capaNombre) {
        capaNombre.textContent = textoNombre;
      }
      if (capaDorsal) {
        capaDorsal.textContent = textoDorsal;
      }
      if (resumen) {
        resumen.hidden = !hayPersonalizacion;
      }
      if (resumenTexto) {
        resumenTexto.textContent = 'Personalizado: ' + (textoNombre || 'SIN NOMBRE')
          + (textoDorsal ? ' #' + textoDorsal : '');
      }
      if (resumenFuente) {
        resumenFuente.textContent = 'Tipografía ' + fuenteEtiqueta;
      }
    };

    const mostrarEspalda = () => {
      detenerGiro();
      rotY = 180;
      rotX = 0;
      aplicar(true);
    };

    nombre?.addEventListener('input', () => {
      // Eliminar cualquier dígito mientras el usuario escribe
      const limpio = nombre.value.replace(/[0-9]/g, '');
      if (nombre.value !== limpio) {
        nombre.value = limpio;
      }
      sincronizar();
      if ((nombre.value || '').trim() !== '') {
        mostrarEspalda();
      }
    });
    dorsal?.addEventListener('input', () => {
      const limpio = dorsal.value.replace(/\D/g, '').slice(0, 2);
      if (dorsal.value !== limpio) {
        dorsal.value = limpio;
      }
      sincronizar();
      if (limpio !== '') {
        mostrarEspalda();
      }
    });
    fuentes.forEach((boton) => {
      boton.addEventListener('click', () => {
        fuenteEtiqueta = boton.dataset.fuenteEtiqueta || 'Clásico';
        if (fuenteValor) {
          fuenteValor.value = boton.dataset.fuente || 'Barlow Condensed';
        }
        fuentes.forEach((otro) => {
          const activo = otro === boton;
          otro.classList.toggle('activa', activo);
          otro.setAttribute('aria-pressed', String(activo));
        });
        jersey.style.setProperty('--fuente-personalizacion', '"' + (boton.dataset.fuente || 'Bebas Neue') + '"');
        sincronizar();
      });
    });
    estudio.querySelector('[data-limpiar-personalizacion]')?.addEventListener('click', () => {
      if (nombre) nombre.value = '';
      if (dorsal) dorsal.value = '';
      sincronizar();
      nombre?.focus();
    });
    sincronizar();
  }
});

// Gráficas del reporte mensual: el selector de periodo navega con GET y la
// pastilla superior muestra la venta del día señalado sin recargar la página.
document.addEventListener('DOMContentLoaded', () => {
  const selectorMes = document.querySelector('[data-mes-select]');
  if (selectorMes) {
    selectorMes.addEventListener('change', () => {
      if (selectorMes.form?.requestSubmit) {
        selectorMes.form.requestSubmit();
      } else {
        selectorMes.form?.submit();
      }
    });
  }

  const svg = document.getElementById('daily-revenue-svg');
  const pastilla = document.getElementById('daily-tooltip-text');
  if (!svg || !pastilla) return;

  const pico = svg.getAttribute('data-pico') || '';
  const formato = new Intl.NumberFormat('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
  const mostrarDia = (grupo) => {
    if (!grupo) return;
    pastilla.textContent = 'Día ' + grupo.dataset.day + ' · $' + formato.format(Number(grupo.dataset.val)) + ' MXN';
  };
  const restaurar = () => {
    pastilla.textContent = pico;
  };

  svg.querySelectorAll('.daily-bar-group').forEach((grupo) => {
    grupo.addEventListener('mouseenter', () => mostrarDia(grupo));
    grupo.addEventListener('mouseleave', restaurar);
    grupo.addEventListener('focus', () => mostrarDia(grupo));
    grupo.addEventListener('blur', restaurar);
  });
});
