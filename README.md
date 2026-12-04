# SportVibes

Plataforma **web** de comercio electrónico para la venta de ropa deportiva y personalizada de fútbol y Esports (Liga MX, Premier League, Bundesliga, Ligue 1, Serie A, Brasil A, La Liga y Esports).

El cliente consulta el catálogo, elige talla, personaliza nombre y dorsal, agrega artículos al carrito, captura su dirección, paga y consulta el seguimiento de su pedido.

## Stack tecnológico

| Capa | Tecnología |
|---|---|
| Frontend | HTML semántico, CSS y JavaScript puro (sin frameworks ni librerías) |
| Backend | PHP 8.4 con PDO y sentencias preparadas |
| Base de datos | SQLite en desarrollo local · **MySQL (InnoDB, `utf8mb4`) en producción** |
| Correo | PHPMailer vía SMTP real cuando hay credenciales; modo local con `.eml` para desarrollo (los avisos también se guardan en la base de datos) |
| Pago | Pasarela simulada (no guarda datos de tarjeta) |
| Servidor | VPS Linux, document root en `public/` |
| Control de versiones | Git / GitHub, rama `main` |

## Estructura del repositorio

```
SportVibes/
├── app/
│   ├── config/config.php       # Carga de .env, constantes y autoload
│   ├── core/                   # Database, Auth, View, Validator, Mailer, PagoSimulado, helpers
│   ├── controllers/            # 11 controladores (cuentas, catálogo, carrito, pedidos, etc.)
│   └── views/                  # Plantillas HTML con layout compartido
├── database/
│   ├── schema.sql              # Estructura MySQL (producción)
│   ├── seed.sql                # Datos base MySQL
│   ├── schema.sqlite.sql       # Estructura SQLite (desarrollo)
│   ├── seed.sqlite.sql         # Datos base SQLite con cuentas de prueba
│   ├── inicializar.php         # Crea y siembra la base SQLite local
│   └── migrar_sqlite_a_mysql.php # Exporta los datos a MySQL
├── deploy/
│   ├── deploy.sh               # git pull --ff-only + permisos + recarga de Nginx
│   └── nginx.conf.example      # Virtual host de ejemplo
├── docs/                       # SRS, diagramas, investigación y avance
├── public/                     # DOCUMENT ROOT
│   ├── index.php               # Controlador frontal / enrutador
│   ├── css/estilos.css
│   ├── js/app.js
│   ├── assets/img/
│   └── uploads/                # Excluido de Git salvo .gitkeep
├── python/                     # Gráficas del reporte (solo lectura)
│   ├── graficas_datos.py       # JSON con los datos de las gráficas v2
│   ├── graficas_admin.py       # PNG del reporte clásico
│   ├── reporte_ventas.py       # Reporte HTML autocontenido
│   └── requirements.txt
├── storage/correos/            # Correos capturados en modo local (excluidos de Git)
├── composer.json / composer.lock
├── .env.example                # Plantilla sin secretos
├── .gitignore / .gitattributes
├── claude.md                   # Memoria persistente para agentes de IA
└── bitacora.md                 # Registro de actividades
```

## Puesta en marcha local (SQLite)

Requiere PHP 8.4 con extensiones `pdo_sqlite`, `sqlite3`, `curl`, `mbstring`, `openssl` y `fileinfo`.

```bash
cp .env.example .env
# En .env: DB_DRIVER=sqlite y DB_PATH=database/sportvibes.sqlite
php database/inicializar.php
composer install
php -S 127.0.0.1:8000 -t public public/index.php
```

En una base local ya poblada, aplicar la actualización puntual del catálogo sin perder pedidos ni existencias:

```bash
php database/herramientas/actualizar_catalogo_2026_11_30.php
php database/migrar_sqlite_a_mysql.php   # regenera database/migracion_datos.sql
```

Abrir `http://127.0.0.1:8000`. `GET /health` devuelve un JSON con el estado de la aplicación y de la base de datos.

> El servidor integrado necesita el archivo `public/index.php` como router para que las rutas limpias (`/catalogo`, `/pedidos/1`, etc.) funcionen. El propio router sirve los archivos estáticos de `public/` cuando existen, para que CSS y JS carguen con el MIME correcto.

### Imágenes de producto

Las 24 prendas del catálogo (tres equipos por cada una de las ocho ligas) muestran su playera sobre fondo transparente, guardada en `public/assets/img/` como WebP o PNG con el mismo marco proporcional. Cada producto guarda también su espalda real en `productos.imagen_espalda`, con el archivo en `public/assets/img/espaldas/`; cuando falta ese campo se deduce del frente por slug. Las prendas de fútbol llevan una insignia visible **LOCAL** o **VISITANTE** según `productos.variante`; los tres equipos de Esports (Gen.G, Leviatán y Faze Clan) usan una sola playera con variante `unica` y muestran la insignia **ESPORTS** en la misma esquina inferior derecha. El alta desde inventario permite capturar ambos archivos y la variante. Las fotos, sus fuentes y la validación de transparencia están documentadas en `docs/FUENTES_IMAGENES.md`; para uso comercial deben sustituirse por imágenes propias o licenciadas.

### Tema visual v2 (definitivo, con respaldo)

El rediseño visual es el diseño **definitivo** del proyecto y vive en `main` desde el 2026-12-03; ya no existen las ramas `rediseno-v2` ni `feature/python-reportes`. Se activa con una sola clave de `.env`:

```ini
TEMA_V2=1
```

`TEMA_V2=1` es el valor por defecto de `.env.example`. Con ese valor se cargan `public/css/estilos-v2.css`, `public/js/app-v2.js`, la tipografía local de `public/fonts/`, las plantillas de `app/views/v2/` y las copias normalizadas de `public/assets/img/v2/`. Con `TEMA_V2=0` se conserva el diseño anterior como respaldo: la salida HTML de `/`, `/catalogo`, `/producto/1`, `/carrito` y `/checkout` coincide con la del diseño original, salvo el sello de caché `?v=` que ahora llevan el CSS y el JS. No hace falta reiniciar el servidor: basta con editar `.env` y recargar la página. Si el VPS ya tenía un `.env` con `TEMA_V2=0`, cámbialo a `1` para publicar el diseño nuevo.

La portada v2 reproduce la referencia aprobada: cuatro diapositivas apiladas en `grid-area: 1 / 1` —Liga MX, Europa, Esports y «Personaliza tu jersey»— con textos, degradados y variables CSS copiados de `Banners sportvibes/referencia/banners-referencia/index.html`. Las fotos se sirven desde `public/assets/img/banners/`; la carpeta `Banners sportvibes/` es solo de lectura y el sitio nunca enlaza desde `referencia/`. Las diapositivas rotan cada 5 s con fundido de 600 ms, flechas, puntos «píldora» de 30 px, deslizamiento táctil, pausa en hover/foco y `prefers-reduced-motion`; sin JavaScript queda visible la primera. Los datos y los enlaces están en `app/v2/banners.php`: «Clic y compra» busca la liga por nombre con consulta preparada y, si no existe o es `null`, apunta a `/catalogo`. Las tres ventajas («Envío fijo en México», «Pago en línea (modo demo)» y «Seguimiento con guía») van en una franja delgada debajo del banner. «Compra por liga» muestra ocho tarjetas en fila (scroll-snap en móvil) con el logo de `public/assets/img/ligas/<slug>.(svg|png|webp)`; si no hay archivo, `logo_liga_v2()` muestra el nombre de la liga como texto y Esports usa una marca de texto sencilla. Destacados y «Colección 2026/27» siguen excluyendo por id las playeras que usaba el banner anterior.

Pendientes observados en las imágenes entregadas, **sin corregir**: `04-personaliza.png` mide 1173 × 293 px (baja resolución y aspecto de imagen generada con IA); los banners de Liga MX y Europa muestran clubes fuera del catálogo (Chivas, Pachuca y Pumas; Barcelona, Real Madrid y Arsenal); y las fotos de jugadores necesitan licencia antes de publicar el sitio.

El catálogo v2 filtra por liga mediante chips, mantiene la búsqueda y permite `?orden=precio_asc` o `?orden=precio_desc` (lista blanca en `CatalogoController.php`; cualquier otro valor se ignora). El stock se muestra como «Últimas N piezas», «N disponibles» o «Agotado». En la ficha, «Personalizar mi jersey» abre un `<dialog>` nativo con la espalda real de la prenda, campos de nombre (≤ 12 caracteres) y dorsal (≤ 2 dígitos), vista previa en vivo y «Aplicar»; el nombre y el dorsal solo se envían cuando se aplica, y sin JavaScript los campos siguen disponibles en un `<details>`. La configuración de color, posiciones y tamaño de cada espalda está en `app/v2/espaldas.php`. Las 24 espaldas entregadas se sirven desde `public/assets/img/espaldas/` y se normalizan en `v2/espaldas/`; solo si falta el archivo se usa el SVG genérico teñido con el color del equipo.

El checkout v2 tiene tres pasos con indicador: «1. Dirección» en `/checkout` (elegir o agregar dirección y «Continuar al pago»), «2. Pago» en `/checkout/pago?direccion=ID` (dirección, resumen, selector aprobar/rechazar de la pasarela simulada y botón «Pagar $X») y «3. Confirmación» en el detalle del pedido tras el POST. La ruta `/checkout/pago` es nueva y con `TEMA_V2=0` redirige a `/checkout`; la GET no cambia estados. El pago rechazado conserva el carrito y vuelve al paso 2 para poder intentarlo otra vez.

- **Volver al diseño anterior (respaldo):** poner `TEMA_V2=0` o eliminar la línea de `.env`.
- **Eliminar el tema por completo:** borrar `app/v2/`, `app/views/v2/`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `public/fonts/`, `public/assets/img/v2/`, `public/assets/img/banners/` y los directorios vacíos `public/assets/img/ligas/` y `public/assets/img/espaldas/`; quitar los condicionales de `TEMA_V2` en `app/config/config.php`, `app/core/helpers.php`, `app/views/layout.php`, `app/controllers/CatalogoController.php`, `app/controllers/PedidosController.php` y `.env.example`, y retirar la ruta `/checkout/pago` de `public/index.php`.
- **Deshacer la unificación de ramas:** las instrucciones exactas y los SHAs anteriores están en la entrada del 2026-12-03 de `bitacora.md`.

**Caché de CSS y JS (2026-12-03):** Nginx sirve los estáticos con `expires 7d` e `immutable`, así que sin un sello el navegador podía seguir usando el diseño anterior hasta una semana después de cada despliegue. La función `asset_url()` de `app/core/helpers.php` añade `?v=<fecha de modificación>` al CSS y al JS (`estilos.css`, `estilos-v2.css`, `app.js` y `app-v2.js`) en `layout.php`, `checkout-layout.php` y las tres vistas del checkout v2. El sello solo cambia cuando cambia el archivo, así que cada despliegue invalida la caché de forma automática y sin renombrar nada. Si tras un despliegue sigues viendo la versión anterior, fuerza una recarga con Ctrl + F5.

La capa v2 no modifica los archivos originales de `estilos.css`, `app.js`, las plantillas originales de `app/views/` ni las imágenes originales de `public/assets/img/`. CSRF, roles, PDO y validación del servidor se mantienen; sin JavaScript siguen funcionando todas las operaciones salvo la rotación automática del banner, el `<dialog>` de personalización (que cae al `<details>`) y los botones −/+ del carrito. Las copias v2 se generan con `php -d extension=gd database/herramientas/normalizar_imagenes.php`: los frentes se enmarcan al 84 % de un lienzo de 1000 × 1000 y las espaldas al 84 % de uno de 750 × 1000 (`3 / 4`, igual que `.espalda-v2`). Las tres fotos originales de baja resolución (Liverpool, PSG e Inter) se amplían con Lanczos3 hasta un máximo de 2×; el detalle se lista en `public/assets/img/v2/baja-resolucion.txt` y el proceso no inventa información nueva. Las 24 espaldas se leen de `public/assets/img/espaldas/espalda-<slug>.webp` y se normalizan en `public/assets/img/v2/espaldas/`; el SVG de respaldo solo se usa si falta el archivo.

### Gráficas del reporte mensual

Con `TEMA_V2=0`, el panel `/admin` conserva el reporte clásico con sus tres PNG (se generan al abrir la página y tardan unos 15 s). La vista v2 `/admin/reportes` dibuja las gráficas en el navegador (ingresos por día, top 5 de productos y pedidos por estado) con datos reales y no genera imágenes: `app/core/DatosReporte.php` ejecuta `python/graficas_datos.py`, que consulta la base configurada en `.env` (SQLite en desarrollo, MySQL en el VPS) y solo ejecuta `SELECT`. La respuesta se guarda 60 s en el directorio temporal para no lanzar Python en cada recarga; con `TEMA_V2=1` el panel `/admin` ya no lanza los PNG.

Requiere Python 3.10 o superior (en el VPS, `python3`) y las dependencias del módulo:

```bash
python -m venv python/venv
python -m pip install -r python/requirements.txt
```

La variable `PYTHON_BIN` de `.env` permite fijar el intérprete; si está vacía se usa `python/venv` o el del `PATH`. La ruta exige rol de administrador y un mes real en formato `AAAA-MM`; los valores inválidos vuelven al mes actual. Con `TEMA_V2=0` la ruta redirige a `/admin`.

### Cuentas de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Cliente | `cliente@sportvibes.test` | `Cliente123!` |
| Administrador | `admin@sportvibes.test` | `Admin123!` |
| Inventario | `inventario@sportvibes.test` | `Inventario123!` |
| Logística | `logistica@sportvibes.test` | `Logistica123!` |
| Soporte | `soporte@sportvibes.test` | `Soporte123!` |

El catálogo incluye 24 prendas con existencias por talla (hay tallas agotadas a propósito para probar la validación).

### Funcionalidades por rol

- **Cliente:** registro/login, catálogo con filtro y búsqueda, detalle de producto, personalización validada (≤ 12 caracteres, dorsal ≤ 2 dígitos, filtro de palabras ofensivas), carrito, dirección de entrega, pedido con pago simulado (aprobado/rechazado), historial, seguimiento, consultas y notificaciones.
- **Inventario:** registro de artículos con código de barras, precio, costo y existencias por talla.
- **Logística:** pedidos pagados, número de guía y cambios de estado (`en_preparacion` → `enviado` → `entregado`), con aviso por correo.
- **Soporte:** consultas de clientes y respuestas por correo.
- **Administrador:** reporte mensual (pedidos, ingresos, envíos, utilidad y ventas por liga), ligas, categorías y cuentas del personal.

**Reglas de negocio aplicadas:** envío fijo de `$99 MXN` (SP10), descuento automático de existencias al aprobar el pago (SP08), aviso de envío con número de guía (SP07) y solo logística cambia el estado del pedido (SP09).

## Correo

El sistema funciona sin credenciales de correo: mientras `SMTP_HOST` esté vacío se usa el **modo local**. Cada aviso (confirmación de pedido, rechazo de pago, cambio de estado y respuesta de soporte) se guarda como un archivo `.eml` en `storage/correos/` y, además, en la tabla `notificaciones` para que el destinatario lo vea en «Avisos». El administrador puede revisar y abrir los mensajes en `/correos`. Los archivos están excluidos de Git.

Para activar el **envío real** basta con completar `.env` con `SMTP_HOST`, `SMTP_PORT`, `SMTP_SEGURIDAD` (`tls`, `ssl` o `none`), `SMTP_USUARIO`, `SMTP_CLAVE`, `SMTP_FROM` y `SMTP_FROM_NOMBRE`. No hace falta cambiar código: `Mailer` usa PHPMailer automáticamente cuando `SMTP_HOST` no está vacío.

> En el VPS conviene borrar los `.eml` de prueba antes de activar SMTP real para no conservar correos con datos de clientes.

## Migración de SQLite a MySQL

1. En local, exportar los datos:

   ```bash
   php database/migrar_sqlite_a_mysql.php
   ```

   Genera `database/migracion_datos.sql` (excluido de Git; puede contener datos reales).

2. En el VPS, después de importar `schema.sql` y `seed.sql`:

   ```bash
   mysql -u sportvibes_user -p sportvibes < database/migracion_datos.sql
   ```

3. En `.env` del VPS cambiar `DB_DRIVER=mysql` y completar `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`.

El export incluye `INSERT IGNORE` y desactiva temporalmente `FOREIGN_KEY_CHECKS` para respetar el orden de llaves foráneas.

## Subir a GitHub

El remote ya está configurado y la rama `main` está publicada en **https://github.com/Leonardo72829/SportVibes**.

Para subir cambios posteriores:

```bash
git add -A
git commit -m "descripción del cambio"
git push
```

Si vas a clonar el proyecto en otro equipo, configura el remote con:

```bash
git remote add origin https://github.com/Leonardo72829/SportVibes.git
git branch -M main
git push -u origin main
```

Comprobar el remote con `git remote -v`. El PDF `docs/SportVibes AVANCE.pdf`, `.env`, la base SQLite, la exportación SQL y los correos capturados están excluidos de Git.

## Despliegue en el VPS (Linux)

Instalación inicial (Ubuntu/Debian con Nginx):

```bash
sudo apt update
sudo apt install -y git nginx php-fpm php-mysql php-mbstring php-curl php-xml mysql-server composer
sudo mkdir -p /var/www/sportvibes
sudo git clone https://github.com/Leonardo72829/SportVibes.git /var/www/sportvibes
cd /var/www/sportvibes
composer install --no-dev --optimize-autoloader
```

Configuración:

```bash
cp .env.example .env          # editar: nano .env (DB_DRIVER=mysql y SMTP)
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
# Opcional: importar database/migracion_datos.sql si vienes del desarrollo SQLite
sudo cp deploy/nginx.conf.example /etc/nginx/sites-available/sportvibes
sudo ln -s /etc/nginx/sites-available/sportvibes /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo chown -R www-data:www-data /var/www/sportvibes
sudo certbot --nginx -d tudominio.com -d www.tudominio.com
```

Ajustar en `deploy/nginx.conf.example` el dominio y la versión del socket de PHP-FPM.

**Actualizaciones posteriores:**

```bash
cd /var/www/sportvibes
sudo bash deploy/deploy.sh
```

El script hace `git pull --ff-only`, verifica que exista `.env`, corrige permisos de `uploads/` y recarga Nginx.

## Seguridad

- `.env`, la base SQLite y las exportaciones están excluidos de Git.
- PDO con sentencias preparadas en todas las consultas.
- Contraseñas cifradas con `password_hash` / `password_verify`.
- Protección CSRF en todos los formularios (`POST`), control de acceso por rol y cookies de sesión `HttpOnly` + `SameSite=Lax`.
- Ningún número de tarjeta se almacena; la pasarela es simulada.
- HTTPS obligatorio en producción (certbot) y cabeceras `X-Content-Type-Options`, `X-Frame-Options` y `Referrer-Policy`.

## Documentación

`docs/` contiene el SRS actualizado, los diagramas UML, la investigación y el reporte de avance. La fuente funcional es `docs/SRS_actualizado.pdf`; el historial está en `bitacora.md` y la memoria para agentes de IA en `claude.md`.
