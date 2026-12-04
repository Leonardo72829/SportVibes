# claude.md — Memoria persistente del proyecto SportVibes

> Archivo de memoria para asistentes de IA (Claude u otros agentes) que trabajen en este proyecto.
> Se lee al iniciar una sesión y se actualiza cuando cambian las decisiones técnicas o el equipo.
> **Última actualización:** 2026-12-03

---

## 0. Reglas de uso de esta memoria

1. Trabajar y responder siempre en **español**; toda la documentación del proyecto está en español.
2. **No inventar** nombres, versiones ni decisiones. Lo que no esté confirmado se escribe como `Pendiente de confirmar`.
3. La fuente de verdad funcional es `docs/SRS_actualizado.pdf`. El historial de avances vive en `bitacora.md`.
4. Toda decisión nueva (tecnología, autor, cambio de alcance) debe registrarse aquí **y** en `bitacora.md`.
5. Toda actividad realizada por un agente debe quedar asentada en `bitacora.md`.

---

## 1. Contexto del producto

**SportVibes** es una plataforma **web** de comercio electrónico para la venta de **ropa deportiva y personalizada de fútbol y Esports**. El cliente puede conocer los productos, elegir talla, personalizar nombre y dorsal, y comprar sin acudir a una tienda física.

**Categorías del catálogo:** Liga MX, Premier League, Bundesliga, Ligue 1, Serie A, Brasil A, La Liga y Esports. Kings League fue eliminada el 2026-11-27 por falta de playeras de sus equipos. Hay **tres equipos por liga** (24 productos en total).

**Actores del sistema**

| Actor | Responsabilidad principal |
|---|---|
| Cliente | Compra, personaliza, consulta pedidos e historial, envía consultas |
| Encargado de inventario | Registra artículos y controla existencias por talla |
| Logística | Prepara y envía pedidos pagados; registra número de guía y cambia el estado |
| Soporte | Consulta pedidos y consultas de clientes (solo lectura) y las responde |
| Administrador | Reporte mensual, ligas, categorías y cuentas del personal |
| Pasarela de pago (secundario) | Procesa el pago en línea |
| Servicio de correo (secundario) | Confirmaciones, cambios de estado y respuestas de soporte |

**Alcance excluido:** envíos fuera de México, otras pasarelas de pago, tallas infantiles, calzado y accesorios, tienda física y devoluciones.

**Magnitud (SRS actualizado):** 24 requerimientos funcionales (RF-01 a RF-24), 10 requerimientos no funcionales (RNF-01 a RNF-10) y 12 decisiones pendientes (SP01 a SP12).

---

## 2. Perfil de programadores

> **Estado: plantilla pendiente de completar.** La documentación disponible no incluye nombres ni experiencia del equipo. Completar con los datos reales antes de la primera sesión de código.

| Integrante | Rol en el proyecto | Experiencia | Lenguajes / herramientas que domina | Preferencias de trabajo |
|---|---|---|---|---|
| Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar |
| Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar |
| Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar | Pendiente de completar |

**Convenciones de trabajo ya derivadas de la documentación y del stack elegido**

- Documentación, comentarios y mensajes de interfaz en **español**.
- Frontend **sin frameworks**: HTML semántico, CSS con variables personalizadas y JavaScript puro (ES6+).
- Backend en PHP con PDO y sentencias preparadas; configuración sensible en `.env`, nunca versionada.
- Código **documentado y dividido por módulos**; agregar una liga nueva no debe obligar a cambiar la lógica de pedidos (RNF-10).
- Seguridad desde el diseño: contraseñas cifradas con `password_hash`, comunicación por HTTPS, sin números completos de tarjeta en la base de datos (RNF-02 a RNF-04).
- Cada rol solo accede a lo que le corresponde; ningún cliente ve o modifica datos de otro (RNF-03).

---

## 3. Stack de tecnologías (definido por el equipo el 2026-11-26)

| Capa | Tecnología | Estado |
|---|---|---|
| Frontend | **HTML, CSS y JavaScript puro** (sin frameworks ni librerías) | Definido |
| Backend | **PHP** | Definido |
| Base de datos | **MySQL** (InnoDB, `utf8mb4`) | Definido |
| Servidor | **VPS Linux**, document root en `public/` | Definido |
| Control de versiones | **Git + GitHub**, rama `main` | Definido |
| Servidor web | Nginx (plantilla en `deploy/nginx.conf.example`) | Propuesto |
| Pasarela de pago | Simulada (`app/core/PagoSimulado.php`), sin datos de tarjeta | Definido 2026-11-26 |
| Servicio de correo | PHPMailer v7.2 por SMTP real; sin credenciales se usa `CorreoLocal` (archivos `.eml` en `storage/correos/` y cascada en `notificaciones`) | Definido 2026-11-26 |
| Base de datos local | SQLite (PDO) para desarrollo, con migración exportable a MySQL | Definido 2026-11-26 |
| Gestor de dependencias | Composer (solo PHPMailer; `vendor/` no se versiona) | Definido 2026-11-26 |

**Resolución de la contradicción detectada:** el SRS menciona "aplicación móvil" en el propósito (1.1) y "sistema web" en RNF-06. El equipo eligió **plataforma web**; la app móvil nativa queda descartada por ahora. La interfaz debe funcionar en navegadores de escritorio y adaptarse a móvil.

**Restricciones técnicas que el stack debe cumplir**

- HTTPS obligatorio en toda la comunicación (RNF-02), certificado TLS en el VPS.
- Contraseñas cifradas en reposo con `password_hash` / `password_verify` (RNF-02).
- Nunca almacenar números completos de tarjeta; el pago se resuelve solo con la pasarela (RNF-04).
- Catálogo en ≤ 3 s en el 95 % de los casos con 100 usuarios concurrentes (RNF-01).
- Disponibilidad ≥ 99 % mensual (RNF-08) y ningún pedido confirmado se pierde ante reinicio (RNF-09).
- Compatibilidad con Chrome, Edge, Firefox y Safari en escritorio (RNF-06) y sin desplazamiento horizontal desde 1366 × 768 px (RNF-07).
- Primera compra de un usuario nuevo en ≤ 10 minutos sin ayuda (RNF-05).

---

## 4. Organización del repositorio

```
SportVibes/                    # raíz Git (rama main)
├── app/                       # PHP del servidor, FUERA del document root
│   ├── config/config.php      # carga de .env y constantes
│   ├── core/Database.php      # conexión PDO a MySQL
│   ├── controllers/           # 11 controladores (RF-01 a RF-24)
│   └── views/                 # layout + 25 plantillas HTML
├── database/                  # schema.sql, seed.sql, versión SQLite y migrador
├── deploy/                    # deploy.sh y nginx.conf.example
├── docs/                      # SRS, diagramas, investigación y avance
├── public/                    # DOCUMENT ROOT del VPS
│   ├── index.php              # controlador frontal (rutas / y /health)
│   ├── css/estilos.css
│   ├── js/app.js
│   ├── assets/img/
│   └── uploads/               # ignorado por Git salvo .gitkeep
├── python/                    # reportes en modo lectura (gráficas y HTML)
├── storage/correos/           # correos locales capturados en modo demo
├── composer.json / composer.lock
├── .env.example               # plantilla sin secretos
├── .gitignore
├── README.md                  # instalación, GitHub y despliegue
├── claude.md                  # esta memoria
└── bitacora.md                # registro de actividades
```

**Flujo GitHub → VPS**

1. **GitHub configurado el 2026-11-26:** remote `origin = https://github.com/Leonardo72829/SportVibes.git`, rama `main` publicada y con tracking (`git status -sb` → `## main...origin/main`). El repositorio se localizó con la API pública de GitHub a partir del usuario de Git configurado; no fue necesario instalar la CLI de GitHub. Actualizaciones: `git push`.
2. En el VPS: `git clone ... /var/www/sportvibes`, copiar `.env.example` a `.env`, importar `database/schema.sql` y `database/seed.sql`.
3. **Migración elegida por el usuario (2026-11-26):** importar también los datos de prueba (`database/migracion_datos.sql`), además de estructura y semillas.
4. Configurar Nginx con `deploy/nginx.conf.example`, activar HTTPS con certbot.
5. Correo listo sin credenciales: modo local con `.eml` en `storage/correos/` y bandeja `/correos` para el administrador. Si el usuario entrega credenciales SMTP, completar `.env` y el envío real se activa sin cambiar código.
6. Para actualizar: `sudo bash deploy/deploy.sh` (hace `git pull --ff-only`, permisos y recarga).

**Colaboradores (2026-12-03):** el repositorio es público y pertenece a `Leonardo72829`; solo el propietario tiene permiso de escritura y **no se aceptan colaboradores externos**. Cualquier cambio entra por `main` y se sube con `git push`. Si en GitHub apareciera un colaborador ajeno, se retira en *Settings → Collaborators*; el agente no puede administrar accesos porque `gh` no está instalado ni hay un token con permisos de administración.

---

## 5. Módulos funcionales esperados

Derivados de los RF del SRS; usar como mapa inicial de la arquitectura:

1. **Cuentas y accesos** — registro, inicio de sesión, roles y cuentas del personal (RF-01, RF-02, RF-24).
2. **Catálogo y búsqueda** — ligas, categorías, esports, detalle de prenda (RF-05, RF-06, RF-23).
3. **Personalización** — nombre y dorsal, con validación de palabras ofensivas, ≤ 12 caracteres y dorsal ≤ 2 dígitos (RF-07).
4. **Inventario** — artículos, códigos de barras y existencias por talla (RF-03, RF-04).
5. **Carrito y pedidos** — alta, modificación, validación de existencias, dirección y confirmación (RF-08 a RF-10, RF-16, RF-17).
6. **Pagos** — integración con pasarela, sin guardar datos de tarjeta (RF-11).
7. **Logística y seguimiento** — pedidos pagados pendientes, estados y número de guía (RF-12, RF-18, RF-19).
8. **Notificaciones** — correos de confirmación, cambio de estado y respuestas (RF-14, RF-22).
9. **Soporte** — consultas sobre pedidos propios y respuestas (RF-20 a RF-22).
10. **Reportes** — reporte mensual de ventas y utilidad (RF-15).

Los 10 módulos ya están implementados en `app/controllers/` con sus vistas en `app/views/`. El enrutador (`public/index.php`) expone todas las rutas; la tabla de rutas es la fuente de verdad de las URL. El flujo transaccional valida existencias antes de confirmar, descuenta stock al aprobar el pago (SP08), registra el historial de estados y notifica por correo y en la bandeja interna.

---

## 6. Decisiones pendientes (resumen de SP01–SP12)

| ID | Tema | Estado |
|---|---|---|
| SP01 | Facultades adicionales del administrador | Implementado: reporte, ligas, categorías y cuentas |
| SP02 | Quién registra artículos además de inventario | Implementado: inventario y administrador |
| SP03 | Tallas disponibles por prenda | Resuelto: CH, M, G, XG, XXG |
| SP04 | Límites de personalización | Resuelto: ≤ 12 caracteres, dorsal ≤ 2 dígitos, filtro de palabras ofensivas |
| SP05 | Pasarela de pago y métodos aceptados | Resuelto: pasarela simulada, sin credenciales reales |
| SP06 | Tiempos de entrega | Pendiente (solo se informa el estado y la guía) |
| SP07 | Aviso al cliente al enviar | Aceptado: correo con número de guía |
| SP08 | Descuento automático de existencias | Aceptado: al aprobar el pago |
| SP09 | Quién cambia el estado del pedido | Aceptado: solo logística |
| SP10 | Costo de envío y forma de cobro | Resuelto: monto fijo de $99 MXN, sumado al total |
| SP11 | Canales y tiempo de respuesta de soporte | Pendiente (respuesta por correo; sin SLA definido) |
| SP12 | Paquetería, contratación y pago | Pendiente (solo se registra número de guía) |

**Resuelta el 2026-11-26:** modalidad web vs. móvil → plataforma web (HTML/CSS/JS + PHP en VPS Linux).

**Resuelta el 2026-11-26:** facturación CFDI del diagrama de actividades antiguo → no incluida; el SRS actualizado no la contempla.

**Resuelta el 2026-11-26:** `SportVibes AVANCE.pdf` → excluido de Git y del historial; conservado solo en local.

**Resuelta el 2026-11-26 (sustituida en parte el 2026-11-27):** imágenes de producto → equipaciones de temporada 2026/27 (Flamengo 2026) con **fondo transparente y solo la prenda**, guardadas en `public/assets/img/` y documentadas en `docs/FUENTES_IMAGENES.md`. El usuario tomó como referencia visual la camiseta de Liverpool y pidió el mismo estilo para todas; confirmó que Liverpool, PSG e Inter ya sirven y autorizó buscar las cuatro restantes en fuentes conocidas. América, Cruz Azul, Bayern y Flamengo se reemplazaron por PNG transparentes 512×512 de DLS Logo; las tres primeras siguen en WebP con alfa de FootyLogos. El generador de imágenes falló por credencial inválida, por eso se optó por descarga web con autorización del usuario.

**Resuelta el 2026-11-27:** el usuario entregó la carpeta `Imagenes Sportvibes/` con 18 playeras y pidió **eliminar Kings League** por falta de playeras de sus equipos, dar de alta los equipos faltantes y dejar **tres equipos por liga**. Se conservaron Liverpool, PSG e Inter y se normalizaron las 18 imágenes nuevas en `public/assets/img/`: 21 productos en total, siete ligas y ningún producto de Kings League. Los equipos de fútbol mantienen la etiqueta `LOCAL`/`VISITANTE`; los tres de Esports (Gen.G/LCK, Leviatán/CBLOL-LTA South y Faze Clan/CDL) usan `productos.variante = 'unica'` y muestran la insignia **ESPORTS** en la esquina inferior derecha en lugar de LOCAL/VISITANTE. El 2026-11-27 se sustituyó la jersey de T1 por la de Faze Clan porque no seguía los lineamientos de diseño de las imágenes. La carpeta original se ignora en Git; las copias normalizadas sí se versionan. Todas las imágenes se validaron por MIME, canal alfa y esquinas transparentes antes de guardarse.

**Rediseño visual iniciado el 2026-11-28 (unificado el 2026-12-03):** el usuario pidió probar un nuevo diseño **sin tocar `main`**. El trabajo vivió en la rama `rediseno-v2`, creada desde `main` (`3b05a33`), hasta que el 2026-12-03 se aprobó su unificación. El interruptor es `TEMA_V2` en `.env` (`1` por defecto desde la unificación, documentado en `.env.example`; `0` deja el diseño anterior como respaldo). Con `0`, `app/views/layout.php`, `app/core/helpers.php` y `app/config/config.php` reproducen el HTML original en las cinco rutas base (la única diferencia es el sello `?v=` de CSS y JS); con `1` se antepone `app/v2/View.php` (selecciona plantillas de `app/views/v2/` si existen), se carga `public/css/estilos-v2.css`, `public/js/app-v2.js`, `public/fonts/` (Barlow Condensed, OFL) e imágenes normalizadas de `public/assets/img/v2/` generadas por `database/herramientas/normalizar_imagenes.php`. Para revertir: `TEMA_V2=0`; para eliminar: borrar los directorios/archivos v2 y quitar los condicionales. No se modificaron `estilos.css`, `app.js`, las vistas originales ni las imágenes originales. La vista v2 del carrito corrige el resumen (la original muestra el subtotal del último artículo) sin cambiar la original.

**Ampliación del 2026-11-28 (misma rama, sin merge ni push):** el usuario pidió corregir detalles y enriquecer la portada. El botón «Crear cuenta» fuerza texto oscuro sobre el verde (`body.v2 .navegacion a.boton { color:#0d1408 }`); el verde neón queda solo en acciones primarias y precio, y «Ver detalle» usa contorno; la fila de siete ligas usa `repeat(7, 1fr)` en escritorio, miniaturas de 104 px y scroll-snap en móvil; se aplica `text-wrap: balance` a títulos y el texto de pago dice «Pago en línea (modo demo)». El catálogo v2 eliminó el `<select>` de liga (ahora chips), conserva la búsqueda y admite `?orden=precio_asc|precio_desc` con lista blanca en `CatalogoController.php`; los valores inválidos se ignoran y el conteo usa `count($productos)`. El stock se rotula «Últimas N piezas» (N ≤ 5), «N disponibles» (N > 5) o «Agotado». `database/herramientas/normalizar_imagenes.php` ahora escala con Lanczos3 separable, hasta 2×, a las tres imágenes de baja resolución (Inter, Liverpool y PSG), sin tocar los originales ni el contenido de Leverkusen/Bayern; las 21 copias miden 1000×1000 con alfa y prenda al 84 %. La portada v2 tiene un hero protagonista con foco de color de equipo y texto en contorno, tres playeras secundarias sin solape, rotación automática cada 4 s con fundido (pausa en hover y `prefers-reduced-motion`; sin JS queda la primera), demostración de personalización en vivo, marquee CSS de ligas, sección «Colección 2026/27» y `--color-equipo` por tarjeta. La vista previa de personalización se movió sobre `.detalle-producto__visual` con espalda SVG teñida por el color dominante y texto escalado con `clamp()`/`cqi`, sin cambiar los límites de 12 caracteres y 2 dígitos. `README.md` documenta las nuevas opciones. Comprobaciones: 56 PHP sin errores, `TEMA_V2=0` byte a byte idéntico en las cinco rutas, `TEMA_V2=1` con 21 tarjetas, orden ascendente/descendente correcto, pago aprobado y rechazado, CSRF 419, roles 403 y sin desplazamiento horizontal a 1366×768 ni 390×844.

**Ronda del 2026-11-28 (misma rama, sin merge ni push) — portada de campañas, carrito, personalización en diálogo y checkout en tres pasos:** se quitaron el marquee, la demostración de nombre/dorsal y las tres playeras secundarias; la portada v2 es ahora un banner de cuatro campañas exactas («Personaliza tu jersey» con espalda de Liverpool y «TU NOMBRE 10», «Esports», «Liga MX» y «Clásicos de Europa»), sin fotos de jugadores, referencias externas ni «Vintage». Mide ~420 px en escritorio y 700 px en móvil (las diapositivas son absolutas: sin esa altura mínima se colapsaba), gira cada 5 s con fundido, flechas y puntos con `aria-label`/`aria-current`, pausa en hover/foco y sin movimiento con `prefers-reduced-motion`; sin JS se ve la primera. «Compra por liga» usa `logo_liga_v2()` en `app/core/helpers.php`, que busca `public/assets/img/ligas/<slug>.(svg|png|webp)` (también en `v2/ligas/`) y muestra el nombre en texto si no hay archivo; cápsula clara de 72 px, siete tarjetas en fila y scroll-snap en móvil. Las campañas excluyen por id sus playeras de Destacados y «Colección 2026/27» desde `CatalogoController.php`. En `app/views/v2/producto.php` se eliminó la vista previa antigua: «Personalizar mi jersey» abre un `<dialog>` nativo (Esc, `aria-labelledby`, foco atrapado) con la espalda real de `public/assets/img/espaldas/` → `public/assets/img/v2/espaldas/`, campos de 12 caracteres y 2 dígitos y «Aplicar», que cierra y deja «Nombre · #10» con «Cambiar»; los campos solo se envían al aplicar y sin JS caen a un `<details>` dentro del formulario. `app/v2/espaldas.php` guarda color del texto, posiciones, tamaño y curvatura por slug con valores por defecto; sin foto se usa un SVG genérico teñido con `colorEquipoV2()`. `database/herramientas/normalizar_imagenes.php` también normaliza espaldas con el mismo recorte al 84 %. El carrito v2 corrigió la ruta de imágenes (`dirname(__DIR__, 3)`), usa `display:grid` con `1fr 320px` (una columna ≤900 px), input de cantidad oscuro con −/+ y `requestSubmit()`, «Quitar» del mismo tamaño que los enlaces secundarios y primera dirección `checked` con `accent-color`. El encabezado del carrito es solo icono + contador con `aria-label`/`title` y texto en `.solo-lector`; se conserva «Mi carrito». El checkout pasó a tres pasos con `pasos_checkout_v2()`: `/checkout` solo elige dirección y hace GET a `/checkout/pago?direccion=ID`; la ruta nueva del `public/index.php` solo existe con `TEMA_V2=1` (con `0` redirige a `/checkout`), valida dirección y carrito, muestra resumen y el selector aprobar/rechazar dentro de la caja «Modo demostración», y hace POST a `/pedidos` con CSRF sin cambiar estados en GET. El pago aprobado muestra la vista v2 de `/pedidos/ID` con paso 3, mensaje y número de pedido; el rechazado conserva el carrito y vuelve al paso 2 con el aviso. Verificación: 59 PHP sin errores, `TEMA_V2=0` byte a byte idéntico a un worktree de `main` en las cinco rutas (token CSRF normalizado), flujo aprobado/rechazado completo, dirección inválida redirige al paso 1, diálogo y carrusel probados con teclado en navegador, sin errores de consola, sin desplazamiento horizontal a 1366×768 ni 390×844 y 21 imágenes v2 de 1000×1000 con esquinas transparentes. Faltan los archivos de logos de ligas y las fotos de espalda; mientras tanto se usan los respaldos previstos. **No se hicieron cambios en `public/css/estilos.css` ni en `app/views/catalogo.php`** (`git diff --stat main` vacío para ambos).

**Ronda del 2026-11-29 (misma rama `rediseno-v2`, sin merge ni push) — portada de banners aprobada:** se sustituyó por completo el hero anterior por el carrusel de cuatro diapositivas de la referencia (`Banners sportvibes/referencia/banners-referencia/index.html`), sin reinterpretar tamaños, degradados ni tipografías. El orden es Liga MX, Europa, Esports y «Personaliza tu jersey»; los textos, variables CSS, `ancho`/`alto` reales y variantes (`completa` para personalización) viven en el nuevo `app/v2/banners.php`, que resuelve el enlace buscando la liga por nombre con consulta preparada y cae a `/catalogo` si no existe. Las imágenes se copiaron sin modificar desde la carpeta de referencia a `public/assets/img/banners/`; `Banners sportvibes/` sigue siendo solo de lectura y el sitio nunca apunta a `referencia/`. `app/views/v2/inicio.php` apila las diapositivas en `grid-area: 1 / 1`, usa un único `<h1>` oculto y `<h2>` por diapositiva, marca las inactivas con `aria-hidden`/`inert`, reserva `fetchpriority="high"` a la primera y mueve las tres ventajas a una franja debajo del banner. `public/css/estilos-v2.css` copia el CSS de `.slide` y sus variantes con alcance `body.v2`; `public/js/app-v2.js` añade fundido de 600 ms, rotación cada 5 s, pausa en hover/foco, teclado, swipe, puntos píldora de 30 px y respeto a `prefers-reduced-motion`. Si falta una imagen se omite la diapositiva y se anota en un comentario HTML; con una sola no se renderizan flechas ni puntos. Verificación: PHP sin errores; con `TEMA_V2=0` las cinco rutas base son idénticas a `main` en worktree temporal; con `TEMA_V2=1` hay cuatro diapositivas de igual altura, enlaces a `/catalogo?liga=1` y `?liga=8`, NBSP en «Ligue 1», una imagen `fetchpriority="high"` y tres `loading="lazy"`, teclado/puntos/swipe correctos, pausa comprobada, sin consola de errores ni desplazamiento horizontal a 1346 px o 390 px. **Sin corregir, por decisión del usuario:** `04-personaliza.png` es de baja resolución (1173 × 293) y parece generada con IA; los banners 1 y 2 muestran clubes fuera del catálogo; las fotos de jugadores requieren licencia para publicación.

---

**Ronda del 2026-11-30 (misma rama `rediseno-v2`, sin merge ni push) — sustituciones de playeras y La Liga:** el usuario pidió sustituir cuatro frentes y añadir La Liga, manteniendo tres equipos por liga. Flamengo conserva el id 7 con foto nueva; id 13 pasa de Borussia Dortmund Visitante a Borussia Dortmund Local; id 14 pasa de Bayer Leverkusen Local a Stuttgart Local; id 20 pasa de Palmeiras Visitante a Bahia Local; se añaden Barcelona Local, Betis Local y Real Madrid Visitante con ids 22–24 en la liga 7 (La Liga) y categoría 7 (Fútbol español). El catálogo queda en 24 productos y 8 ligas. Se añadió `productos.imagen_espalda`, con fallback a la deducción por slug desde `productos.imagen`; se copiaron 24 espaldas reales a `public/assets/img/espaldas/` y se normalizaron a 750×1000. `database/herramientas/normalizar_imagenes.php` ahora genera frentes de 1000×1000 y espaldas de 750×1000, con prenda al 84 % y Lanczos3 separable. Se creó `database/herramientas/actualizar_catalogo_2026_11_30.php` para actualizar la SQLite local sin perder pedidos ni existencias; se aplicó sobre la base viva (6 pedidos conservados) y se regeneró `database/migracion_datos.sql`. `app/core/helpers.php` añade colores de Barcelona, Betis, Real Madrid, Stuttgart y Bahia y `imagen_espalda_v2()` prefiere el archivo guardado en BD; `app/v2/espaldas.php` incluye las 24 espaldas con colores y posiciones calibradas; `app/views/v2/producto.php` usa la espalda guardada. `app/views/v2/inicio.php` y `app/views/v2/catalogo.php` incluyen La Liga; `public/css/estilos-v2.css` usa 8 columnas para las tarjetas de liga; `InventarioController::guardar()` y `inventario_crear.php` permiten capturar frente, espalda y variante. `README.md` y `docs/FUENTES_IMAGENES.md` documentan 24 productos, 8 ligas y 24 espaldas. Verificación: 61 PHP sin errores, semillas idempotentes con 8 ligas, 24 productos y 120 filas de inventario, 4 diapositivas, 3 productos de La Liga, orden ascendente/descendente correcto, personalización y diálogo funcionando, sin errores de consola ni desplazamiento horizontal a 1097 px.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — ajustes del catálogo y banner de personalización:** en la parte superior del catálogo se quitó la etiqueta «Tienda», se añadió el subtítulo «Encuentra el jersey de tu liga favorita y personalízalo con tu nombre y dorsal.», se eliminó el contador «24 prendas» y se retiró la palabra «Buscar» fuera del recuadro. También se corrigieron las variables `liga_activa`, `busqueda` y `orden_activo` y el `use` del closure que construye las URL de filtros, por lo que los chips de liga y el orden vuelven a navegar correctamente. El banner «Personaliza tu jersey» se alineó con la referencia de Stitch: la imagen ocupa todo el ancho (`inset:0`), el texto queda superpuesto a la izquierda con degradado horizontal, fondo `#111726`, borde `#293040`, tipografía de etiqueta/descripción en Commissioner y botón «Personalizar ahora» con icono `edit`. En móvil la imagen vuelve a flujo normal con proporción 4:3 y degradado vertical. La URL de imagen incluida en la referencia de Stitch exige inicio de sesión de Google y no pudo descargarse; se conserva la imagen local `public/assets/img/banners/04-personaliza.png` (1376×768). Verificación: PHP sin errores; carrusel activo en la diapositiva 4, sin errores de consola, banner de 440 px en escritorio y contenido dentro del ancho en una prueba de 390 px.

**Ampliación del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — nuevas imágenes de Europa y colecciones:** se sustituyó el banner de Europa por `"Banners sportvibes/banner prueba europa.jpg"` y la imagen de «Colección 2026/27» por `"Imagenes Sportvibes/equipaciones.jpg"`. Ambas se convirtieron a WebP con `database/herramientas/convertir_imagenes_2026_12_02.php` (GD, sin modificar los originales): `public/assets/img/banners/02-europa.webp` mide 1920×1072 (285 KB) y `public/assets/img/coleccion-grupal-2026.webp`, 1128×1400 (159 KB); los PNG anteriores pesaban 2.8 MB y 612 KB. El banner de Europa usa fondo `#021234`, glows azules, `--foto-ancho: 100%`, degradado `18%`/`62%` y `object-position: 65% 45%`, con la misma composición a sangre completa que «Personaliza tu jersey» y una sola columna de texto. El apartado de colecciones usa `aspect-ratio: 1 / 1` para mostrar el encuadre completo sin recortes verticales. Verificación: PHP sin errores; en navegador cargan ambos WebP, la diapositiva de Europa mide 906×440 px con texto de 600 px, la colección 404×404 px en escritorio y 280×280 px a 390 px, sin errores de consola ni desbordes en esas secciones.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — encuadre del banner de Europa y equilibrio de la colección:** el usuario pidió adaptar mejor la foto del banner de Europa y ampliar la de «Colección 2026/27» para que se vieran todos los jugadores, repartiendo mejor el texto. El banner de Europa abandonó la composición a sangre completa (que recortaba el 34 % de la altura de una imagen de 1920 × 1072 en un marco de 1200 × 440) y volvió al esquema lateral con `--foto-ancho: 66%`, `--fade-1: 8%`, `--fade-2: 42%`, `--opaco: 100%` y `--pos: 50% 50%` en `app/v2/banners.php` y en `body.v2 .s-europa`; a 1200 px de contenido la foto mide 791 × 438 (proporción 1,81 frente a 1,79 del original), así que se ve casi completa y el degradado solo funde el borde izquierdo. La sección de la colección pasó a `grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr)` con `aspect-ratio: 4 / 5` en lugar de `1 / 1`, lo que reduce el recorte de la foto 1128 × 1400 del 19 % al 0,3 % y evita cortar cabezas; el texto se reequilibró con titular `clamp(2.9rem, 4.7vw, 4.2rem)`, descripción a `1.3rem`, etiqueta a `1rem`, una lista de tres ventajas (nombre y dorsal personalizados, tallas CH a XXG, envío a todo México) y botón más grande. En una columna (≤ 900 px) la imagen se limita a 420 px. Verificación: PHP sin errores, 1440 px con colección 1200 × 713 (foto 519 × 648 y texto de 405 px), 1280 px con 507 × 634, 768 px con 420 × 525, banner 791 × 438 en escritorio y 344 × 193 en móvil, sin desbordes ni desplazamiento horizontal de 390 a 1900 px y sin errores de consola. No se tocaron los otros banners, `public/css/estilos.css`, `app/views/catalogo.php` ni el resultado con `TEMA_V2=0`.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — nuevo inicio de sesión v2:** el usuario entregó el HTML del nuevo inicio de sesión y pidió aplicarlo. Se creó `app/views/v2/login.php` con el diseño de tarjeta centrada: etiqueta «Bienvenido de nuevo», título «Iniciar sesión», introducción, correo, contraseña con botón de mostrar/ocultar, botón «Entrar» y pie con «Crea una aquí». La vista conserva el `POST` a `/login`, el campo CSRF, los nombres `correo` y `clave`, el valor previo con `old('correo')` y los enlaces a `/recuperar` y `/registro`; el formulario ya no se bloquea en el cliente. El bloque «Cuentas de demostración» lista las cinco cuentas sembradas (cliente, administrador, inventario, logística y soporte) como botones con `data-correo`/`data-clave` que rellenan los campos y dejan el foco en «Entrar»; `data-ver-clave` alterna el tipo del campo, el icono `visibility`/`visibility_off`, `aria-pressed` y `aria-label`. En `public/js/app-v2.js` se añadió el bloque del inicio de sesión y el generador genérico de «Ver» omite ahora los campos dentro de `[data-clave-campo]` para no duplicar el botón. En `public/css/estilos-v2.css` se añadieron las reglas `body.v2 .acceso*` con las medidas del diseño: tarjeta de 448 px, fondo `#141b2a`, borde `#293040`, radio de 20 px, titular de 36 px en escritorio y 28 px en móvil, campos de 15 px con foco verde, botón `#C8FF3D` con hover `#99B658` y bloque de cuentas demo en `#111726` con chevron que gira al abrirse. Verificación: `php -l` y `node --check` sin errores; 5 cuentas demo, un solo botón de contraseña, autocompletado correcto, credenciales erróneas muestran «Correo o contraseña incorrectos.» y conservan el correo, tarjeta de 448 × 440 a 1440 y 768 px y 345 × 408 a 390 px, sin desbordes ni errores de consola; `/registro` conserva sus dos botones «Ver». No se modificó `app/views/login.php`, así que con `TEMA_V2=0` el acceso sigue igual.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — nuevo registro de cuentas v2:** con el mismo lenguaje visual del inicio de sesión se creó `app/views/v2/registro.php`: etiqueta «Únete a SportVibes», título «Crear cuenta», introducción «Guarda tus direcciones y sigue cada pedido en tiempo real.», cuatro campos (nombre completo, correo, contraseña y confirmación con botón propio de mostrar/ocultar), botón «Crear mi cuenta» y pie con «Inicia sesión». Conserva el `POST` a `/registro`, el CSRF, los nombres `nombre`, `correo`, `clave` y `confirmacion`, `required`/`maxlength="100"`/`minlength="8"`, `old('nombre')`, `old('correo')` y los `autocomplete` name/email/new-password. En `public/js/app-v2.js` el bloque de acceso se generalizó para varios campos: cada `data-ver-clave` alterna únicamente su campo con `closest('.acceso__clave')` y usa `data-etiqueta` para el texto accesible («contraseña», «confirmación de contraseña»); el autocompletado del login restablece el estado del botón y la validación en vivo de coincidencia inserta el mensaje después de `[data-clave-campo]` para no romper el `display:flex`. Se reutilizan las reglas `body.v2 .acceso*`, sin CSS nuevo. Verificación: `php -l` y `node --check` sin errores; 4 campos, 2 botones de contraseña independientes y 0 `.clave-toggle` genéricos; contraseñas distintas muestran «Las contraseñas no coinciden.» fuera del contenedor flex; envío con contraseña corta devuelve el aviso del servidor y conserva nombre y correo; tarjeta de 448 × 577 en escritorio y 359 × 563 a 390 px, sin desbordes ni errores de consola; el login conserva su único botón y el autocompletado. No se modificó `app/views/registro.php` ni se crearon cuentas de prueba, así que la base de datos y el modo `TEMA_V2=0` quedan intactos.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — estudio 3D en la ficha de producto:** el usuario entregó el HTML de un visor 3D y pidió aplicarlo como prueba sobre la prenda real. `app/views/v2/producto.php` se reescribió con una rejilla de dos columnas: a la izquierda el escenario cuadradado con pastilla «Gira en 3D», lado y grados (`FRENTE · 0°`), foco que sigue al cursor, y barra inferior con Frente, Espalda, Auto-giro, Zoom y reiniciar; a la derecha la etiqueta liga · categoría, título, descripción, precio y el formulario real de `/carrito/agregar` con CSRF. La prenda es un contenedor `preserve-3d` de dos caras con `backface-visibility: hidden` que usa el frente v2 de 1000 × 1000 y la espalda de 750 × 1000 (con respaldo al frente si falta); la capa de nombre y dorsal vive en la cara trasera y toma color, posiciones, tamaño y curvatura de `configuracionEspaldaV2()`/`colorEquipoV2()`. El formulario conserva los campos `producto_id`, `talla_id`, `cantidad`, `nombre_personalizado`, `dorsal` y `fuente_personalizada`, con pestañas «Talla y compra» (tallas reales, existencias y contador −/+) y «Personalizar» (nombre ≤ 12, dorsal ≤ 2 dígitos, cuatro tipografías Barlow Condensed/Oswald/Anton/Bebas Neue, resumen con «Quitar» y nota de validación). El botón calcula `precio × cantidad` con `dinero()` y no añade el sobreprecio de $150 del pegado porque el backend no lo cobra. `public/css/estilos-v2.css` suma 331 líneas (`body.v2 .estudio*` y `body.v2 .jersey3d*`: rejilla 1.4fr/1fr, escenario 1:1, prenda de 430 px, tallas de 5 columnas con máximo de 520 px) y `public/js/app-v2.js` otras 341 (arrastre con puntero, 0,55° por píxel, foco, auto-giro con `requestAnimationFrame`, zoom 1.35, teclado con flechas y Home/End, pestañas con `aria-selected`/`hidden` que giran a la espalda, existencias y máximo de cantidad según la talla, capa en vivo, tipografías y resumen). Sin JavaScript se ven ambas pestañas y el formulario funciona igual. Verificación: `php -l` y `node --check` sin errores; América, Gen.G y Real Madrid cargan frente y espalda con sus colores de texto; Espalda/Frente/Zoom/Reiniciar y el auto-giro responden; «leo» y «1a0» producen `LEO` y `10` con capa y resumen, Oswald cambia la familia y el resumen, y «Quitar» limpia todo; la cantidad se limita a las existencias y el total acompaña; un envío real con talla M, 2 piezas y «leo · #10» llegó al carrito y después se restauró la fila original (id 3, producto 2, talla 2, 3 piezas). Medidas: 1440 px con escenario 681 × 681 y prenda 323 × 430, 1024 px con dos columnas 531 × 531 y 292 × 389, 768 px con una columna 693 × 519, 390 px con 345 × 480 y 225 × 300, y 320 px con 280 × 480 y 225 × 300, sin solapes con las barras ni desbordes en el estudio y sin errores de consola. El desbordamiento del menú de usuario a 375 px sigue siendo el problema previo del encabezado. No se modificó `app/views/producto.php`, así que `TEMA_V2=0` queda igual.

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — nueva bandeja de notificaciones v2:** el usuario entregó el HTML de la bandeja y pidió aplicarlo. Se creó `app/views/v2/notificaciones.php` con etiqueta «Bandeja», título «Notificaciones» y contador («N sin leer» / «Al día»), botón «Marcar todas como leídas», chips Todas/Sin leer/Pedidos/Soporte y tarjetas con icono de 44 px, tipo y fecha en tipografía mono, punto verde de no leída, asunto en mayúsculas, mensaje y acciones «Ver pedido» (solo si `pedido_id` existe) y «Marcar como leída». Las leídas usan fondo `#111726`, borde `#293040`, icono atenuado y la etiqueta «Leída». Se conserva el `POST` individual a `/notificaciones/{id}/leida` con CSRF y se añadió `NotificacionesController::marcarTodas()` con la ruta `POST /notificaciones/leidas` para el marcado masivo, que solo actualiza las notificaciones del usuario autenticado y deshabilita el botón cuando no hay pendientes. En `public/css/estilos-v2.css` se añadieron 201 líneas `body.v2 .notif*` (panel de 1024 px, tarjetas de 20 px de radio y 24 px de relleno, titular 36/28 px, asunto 24 px) y en `public/js/app-v2.js` el filtrado por `data-filtro`, `data-leida` y `data-categoria`, con `aria-pressed` y aviso de lista vacía. Verificación: `php -l` y `node --check` sin errores; 19 tarjetas (18 sin leer y 1 leída), filtros con 18, 17 y 2 resultados; «Marcar todas» deja «Al día», deshabilita el botón y marca las 19; el marcado individual baja el contador a 17; la base local se restauró después a sus 18 notificaciones sin leer. A 1440 px el panel mide 1024 px, el titular 36 px, el asunto 24 px, la tarjeta 1024 × 208 px con 24 px de relleno y radio de 20 px, y el icono 44 × 44 px; a 390 px el panel mide 345 px, el titular 28 px y las tarjetas se apilan, sin desbordes internos ni errores de consola. El menú de usuario del encabezado compartido, ya existente, aún desborda unos 76 px a 375 px con sesión iniciada; no se modificó por quedar fuera de la vista. No se tocó `app/views/notificaciones.php`, así que con `TEMA_V2=0` todo sigue igual.

**Corrección del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — etiquetas HTML visibles en la bandeja:** el usuario reportó que las tarjetas mostraban `<p>` y `<strong>` como texto, porque `notificaciones.mensaje` guarda HTML básico para el correo y la vista lo escapaba completo. En `app/views/v2/notificaciones.php` el mensaje ahora se convierte a texto plano antes de escaparlo: `<p>` y `<br>` pasan a un espacio, el resto de etiquetas se elimina con `strip_tags()`, se decodifican las entidades y se colapsan los espacios. Verificación: `php -l` sin errores; las 19 tarjetas quedan sin etiquetas visibles ni entidades y los avisos de cambio de estado conservan el número de guía. La vista original no se modificó, así que `TEMA_V2=0` sigue igual (incluido el defecto).

**Ronda del 2026-12-02 (misma rama `rediseno-v2`, sin merge ni push) — nuevo carrito v2:** el usuario entregó el HTML del carrito y pidió aplicarlo. Se reescribió `app/views/v2/carrito.php` con la composición de dos columnas (2/3 de lista y 1/3 de resumen), encabezado «Tu selección» + «Mi carrito», enlace «Seguir comprando», tarjetas de artículo con miniatura de 96 px, chip de talla, liga, nombre, precio unitario, personalización, subtotal en verde, control de cantidad (− / valor / +) y «Quitar» con icono; el resumen muestra «N artículos», subtotal, envío, total de 36 px, «Finalizar compra» y la nota de envío. Se conservan los `POST` con CSRF de actualizar/quitar y el envío automático de `data-cantidad-form`; el estado vacío es una tarjeta centrada con acceso al catálogo. Se sustituyó el bloque `body.v2 .carrito*` de `public/css/estilos-v2.css` por reglas que replican las medidas del diseño y se añadieron los avisos v2. En `app/views/layout.php` los avisos de `TEMA_V2=1` ahora llevan icono, texto y botón de cierre (el HTML de `TEMA_V2=0` queda intacto) y `public/js/app-v2.js` los cierra sin recargar. `CarritoController::obtenerItems()` incorpora `l.nombre AS liga` con `LEFT JOIN ligas`. Al probar la suma se corrigió un defecto previo: `agregar()` creaba una fila nueva por adición en SQLite porque comparaba `COALESCE(dorsal, -1)` con un parámetro de texto; ahora usa `COALESCE(CAST(dorsal AS CHAR), '')`, válido en SQLite y MySQL. Verificación: `php -l` y `node --check` sin errores; 1 artículo (Cruz Azul Visitante, talla M, 3 piezas, Liga MX) con subtotal $2,697.00 MXN y total $2,796.00 MXN; agregar la misma prenda fusiona (3 → 4) y muestra el aviso «Agregaste Camiseta Cruz Azul Visitante al carrito.» con botón de cierre; −/+ actualizan cantidad y resumen; el estado vacío se comprobó retirando y restaurando la fila. A 1440 px el artículo mide 779 × 146 px, la miniatura 96 px, el resumen 389 × 323 px y el titular 36 px; a 375 px el artículo mide 345 × 307 px, el aviso 345 × 78 px y no hay desbordes dentro del carrito ni del aviso. El menú de usuario del encabezado compartido sigue desbordando a 375 px (previo, ajeno a la vista). La base local quedó con la fila original de 3 piezas y `app/views/carrito.php` no se tocó.

**Ronda del 2026-12-03 (misma rama `rediseno-v2`, sin merge ni push) — gráficas del reporte mensual conectadas a datos reales:** el usuario entregó el HTML de un reporte con tres gráficas (barras de ingresos por día en SVG, top 5 de productos y barras por estado) y pidió aplicarlo; la imagen de referencia adjunta no se pudo abrir porque el modelo no admite imágenes, así que el diseño se trasladó desde el HTML. `app/views/v2/reportes_completo.php` reproduce esa composición (migas, selector de periodo, tarjeta de ingresos con total y pastilla del pico, top 5 con barras y pedidos por estado con leyenda) y consume `app/core/DatosReporte.php`, que ejecuta `python/graficas_datos.py` y normaliza el JSON. `graficas_datos.py` se reescribió para leer la base de `.env` con `cargar_configuracion()/validar_mes()/conectar()` de `reporte_ventas.py`, consultar solo `SELECT`, emitir UTF-8 y validar el mes; `dias_en_mes` sale de `calendar.monthrange` y el eje Y se calcula con el máximo real (1, 2, 4, 5, 8 o 10 × potencia de diez), no con un tope fijo. `AdminController::reportes()` deja de generar los PNG, exige `TEMA_V2` (con `0` redirige a `/admin`), valida el mes con `checkdate` y ofrece los meses con pedidos; `DatosReporte` guarda 60 s la respuesta en el temporal. El `tailwind.config` de `layout.php` añade `success`, `warning`, `error`, `primary-container`, `on-*`, `fontSize` y transiciones para que las barras tomen color; el bloque nuevo de `public/js/app-v2.js` cambia de mes con `requestSubmit()` y actualiza la pastilla del pico o del día al pasar el cursor o enfocar una barra. Verificación: `php -l`, `node --check` y `py_compile` sin errores; 2026-12 suma $6,088.00 con 2 días de venta y pico del día 3 ($3,094.00), 2026-11 suma $8,787.00 con pico de $4,693.00 (eje hasta $5,000), 2026-13 vuelve a 2026-12 y 2026-10 muestra ceros con «Sin pedidos»; 3 estados en diciembre (Pagado 3, Enviado 1, Entregado 2) y 2 en noviembre; sin desplazamiento horizontal a 390, 1200 y 1440 px (tarjeta de 345 px en móvil y 1200 px en escritorio) y sin errores de consola; con `TEMA_V2=0` `/admin/reportes` responde 302 a `/admin`. Se añadieron `python/requirements.txt`, `python/README.md` y los apartados de instalación en `README.md`; `.gitignore` excluye `python/venv/`, `python/__pycache__/` y `python/reportes/`. `PYTHON_BIN` queda documentado en `.env.example` y su valor por omisión es `python3` fuera de Windows. No se tocaron `public/css/estilos.css` ni las vistas originales, y el panel `/admin` sigue usando `ReporteGraficas`. **Pendiente:** no se agregó el HTML de referencia al repositorio y no se pudo comparar pixel a pixel con la imagen adjunta.

**Unificación del repositorio el 2026-12-03 — `main` como única rama:** a petición del usuario se consolidó todo el proyecto en `main`, que queda como única rama local y remota para simplificar la subida al VPS. `main` avanzó por fast-forward desde `rediseno-v2` (sin conflictos, porque `main` era su ancestro), se subió a GitHub y se eliminaron `rediseno-v2` y `feature/python-reportes`. `TEMA_V2=1` pasa a ser el valor por defecto de `.env.example` (el VPS debe ajustar su `.env` si tenía `0`); el modo `0` se conserva como respaldo reversible. Política: sin colaboradores externos, solo el propietario `Leonardo72829` hace push, y `.agents/` y `css/` de la raíz quedan fuera de Git. Las instrucciones exactas para deshacer cada paso (SHAs `3b05a33`, `4b8e2d1`, `f528d0c` y `3730ab9`) están en la entrada del 2026-12-03 de `bitacora.md`.

**Caché de estáticos el 2026-12-03:** `app/core/helpers.php` incorpora `asset_url()`, que añade `?v=<filemtime>` a `estilos.css`, `estilos-v2.css`, `app.js` y `app-v2.js` en `layout.php`, `checkout-layout.php` y las tres vistas del checkout v2. Nginx usa `expires 7d` + `immutable`, así que sin ese sello los navegadores conservaban el diseño anterior hasta siete días después de cada despliegue; ahora cada cambio de archivo invalida su caché sin renombrar nada y sin tocar la configuración del servidor. Consecuencia: con `TEMA_V2=0` el HTML ya no es byte a byte el original, solo difiere en el `?v=` de CSS y JS. Si un archivo no existe, `asset_url()` devuelve la URL sin sello.

---

## 7. Fuentes y convención de actualización

- **Fuente funcional:** `docs/SRS_actualizado.pdf`.
- **Contexto social:** `docs/INVESTIGACION machismo y homofobia.pdf`.
- **Modelado:** PDFs de casos de uso, actividades y clases; PNGs de secuencia, estados y despliegue en `docs/`.
- **Historial:** `bitacora.md`.

Cada vez que se confirme una decisión pendiente o se incorpore una tecnología:
1. Actualizar la sección correspondiente de este archivo.
2. Agregar una entrada nueva en `bitacora.md` con fecha y motivo del cambio.
