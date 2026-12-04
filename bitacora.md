# bitacora.md — Registro del proyecto SportVibes

> Registro cronológico de avances, artefactos, decisiones y actividades realizadas.
> **Fecha de creación del archivo:** 2026-11-26
> **Última actualización:** 2026-12-03
> Para memoria de equipo y preferencias técnicas, ver `claude.md`.

---

## 1. Descripción general

| Campo | Valor |
|---|---|
| Proyecto | SportVibes |
| Tipo | Plataforma web de comercio electrónico de ropa deportiva y personalizada de fútbol y Esports |
| Objetivo | Permitir al usuario conocer productos, elegir talla, personalizar prendas y comprar desde su dispositivo sin acudir a una tienda física |
| Idioma del proyecto | Español |
| Stack | HTML, CSS y JavaScript puro / PHP / MySQL / VPS Linux / Git y GitHub |
| PHP local para pruebas | PHP 8.4.28 NTS x64, instalación portátil en `C:\Users\sanch\AppData\Local\Programs\PHP\php-8.4.28` |
| Estado actual | Sistema web completo implementado (24 RF) con SQLite local y MySQL para producción; sintaxis y flujos HTTP verificados; fotos reales de 7 clubes y SVG en 3 artículos ficticios; rama `main` publicada en GitHub; PDF de avance excluido de Git; pendiente el despliegue en VPS y credenciales SMTP reales |
| Repositorio en GitHub | https://github.com/Leonardo72829/SportVibes (público, rama `main`, `origin` configurado) |

---

## 2. Cronología de avances

Las fechas de los documentos de diseño se tomaron de su fecha de modificación original.

| Fecha | Hito | Artefacto |
|---|---|---|
| 2026-10-11 | Primer modelo de comportamiento: actores y casos de uso | `docs/Diagrama Casos de uso SportVibes.pdf` |
| 2026-11-18 | Investigación de contexto social sobre machismo y homofobia | `docs/INVESTIGACION machismo y homofobia.pdf` |
| 2026-11-19 (00:06) | Primera versión del diagrama de actividades | `docs/Diagrama de actividades.pdf` |
| 2026-11-19 (11:00) | Versión revisada del diagrama de actividades | `docs/Diagrama de actividades Sportvibes.pdf` |
| 2026-11-19 (17:52) | Modelo estructural de clases ("Tienda de jerseys", ReportLab) | `docs/Diagrama de clases SportVibes.pdf` |
| 2026-11-19 (22:30) | Compilación de avance del proyecto | `docs/SportVibes AVANCE.pdf` (ahora excluido de Git) |
| 2026-11-25 (17:31) | Modelado de interacciones entre objetos | `docs/Diagrama de secuencia.png` |
| 2026-11-25 (17:35) | Modelado de estados del pedido | `docs/Diagrama de estados.png` |
| 2026-11-25 (17:52) | Arquitectura física / despliegue | `docs/Diagrama de despliegue.png` |
| 2026-11-25 (18:20) | Especificación de requerimientos actualizada (24 RF, 10 RNF, 12 decisiones) | `docs/SRS_actualizado.pdf` |
| 2026-11-26 (10:00) | Creación de la memoria persistente y de esta bitácora | `claude.md`, `bitacora.md` |
| 2026-11-26 (10:05) | Decisión del stack: HTML/CSS/JS puro, PHP, MySQL, VPS Linux, GitHub | `claude.md` |
| 2026-11-26 (10:06) | Organización del repositorio: 11 carpetas y 10 documentos movidos a `docs/` | Estructura de carpetas |
| 2026-11-26 (10:07) | Creación de 21 archivos de código, base de datos y despliegue | Ver sección 3 |
| 2026-11-26 (10:07) | Inicialización de Git en rama `main` y primer commit | Repositorio local |
| 2026-11-26 (10:08) | `.gitattributes` para forzar LF en Linux y bitácora actualizada | Segundo commit |
| 2026-11-26 (10:20) | Instalación portátil de PHP 8.4.28 y configuración de extensiones | `php.exe`, `php.ini` |
| 2026-11-26 (10:21) | Pruebas: 5 archivos `.php` sin errores de sintaxis; `/` y `/health` responden 200; ruta inexistente responde 404 | Servidor integrado de PHP |
| 2026-11-26 (10:21) | Exclusión de `docs/SportVibes AVANCE.pdf` de Git y limpieza del historial | `.gitignore`, historial de Git |
| 2026-11-26 (16:10) | Confirmación de decisiones pendientes (SQLite + migración, pago simulado, SMTP real, SP07-09, envío fijo, tallas y filtro, alcance total, sin CFDI) | Usuario / `claude.md` |
| 2026-11-26 (16:15) | Habilitación de extensiones SQLite/Zip e instalación de Composer y PHPMailer | `php.ini`, `composer.json`, `vendor/` |
| 2026-11-26 (16:20) | Implementación del núcleo: configuración dual, PDO, sesiones, roles, vistas, validación, correo y pago | `app/config/`, `app/core/` |
| 2026-11-26 (16:40) | Implementación de esquemas, semillas y exportador SQLite → MySQL | `database/` |
| 2026-11-26 (16:50) | Implementación de 11 controladores, 25 vistas, enrutador, CSS y JS | `app/controllers/`, `app/views/`, `public/` |
| 2026-11-26 (16:55) | Verificación: 47 archivos PHP sin errores de sintaxis y flujos HTTP principales correctos | Servidor integrado de PHP |
| 2026-11-26 (17:00) | Pruebas de casos límite y corrección del código de respuesta CSRF/roles | `app/core/helpers.php` |

---

## 3. Inventario de artefactos

### Documentación (`docs/`)

| Archivo | Tipo | Observaciones |
|---|---|---|
| `docs/Diagrama Casos de uso SportVibes.pdf` | Diagrama UML | Actores: cliente, inventario, logística, soporte, administrador, pasarela de pago y servicio de correo |
| `docs/Diagrama de actividades.pdf` | Diagrama UML | Versión inicial |
| `docs/Diagrama de actividades Sportvibes.pdf` | Diagrama UML | Versión revisada |
| `docs/Diagrama de clases SportVibes.pdf` | Diagrama UML | Título interno: "Diagrama de clases - Tienda de jerseys"; ReportLab |
| `docs/Diagrama de secuencia.png` | Diagrama UML | Interacciones entre objetos |
| `docs/Diagrama de estados.png` | Diagrama UML | Estados del pedido |
| `docs/Diagrama de despliegue.png` | Diagrama UML | Arquitectura de despliegue |
| `docs/INVESTIGACION machismo y homofobia.pdf` | Investigación | Contexto social del proyecto |
| `docs/SRS_actualizado.pdf` | Especificación | Fuente de verdad funcional |
| `docs/SportVibes AVANCE.pdf` | Reporte de avance | 68 MB; **excluido de Git**, conservado solo en local |

### Código y configuración

| Archivo | Propósito |
|---|---|
| `.gitignore` | Excluye `.env`, el PDF de avance, `public/uploads/*`, logs, dependencias y archivos de IDE |
| `.gitattributes` | Fuerza LF en `.sh`, `.php`, `.css`, `.js`, `.sql` y `.md`; marca PDF/PNG como binarios |
| `.env.example` / `.env` | Plantilla sin secretos y configuración local (excluida de Git) |
| `README.md` | Instalación local con SQLite, migración, SMTP, GitHub y despliegue en VPS |
| `composer.json` / `composer.lock` | Dependencia PHPMailer v7.2 (`vendor/` excluido de Git) |
| `app/config/config.php` | Carga de `.env`, constantes, zona horaria, sesión y autoload |
| `app/core/Database.php` | PDO dual: SQLite en local, MySQL en producción; sentencias preparadas |
| `app/core/helpers.php` | Escape, URL, redirección con códigos de estado, flashes, CSRF, formato |
| `app/core/Auth.php` | Sesión, usuario actual y control de acceso por rol |
| `app/core/View.php` | Renderizado de plantillas con layout compartido |
| `app/core/Validator.php` | Validación de textos, correos, números, CP y filtro de palabras ofensivas |
| `app/core/Mailer.php` | Avisos en tabla `notificaciones` y envío SMTP con PHPMailer |
| `app/core/PagoSimulado.php` | Pasarela simulada con aprobación/rechazo y referencia |
| `app/controllers/` | 11 controladores: cuentas, catálogo, carrito, pedidos, consultas, notificaciones, inventario, logística, soporte, administración y salud |
| `app/views/` | Layout + 25 vistas (inicio, catálogo, producto, auth, carrito, checkout, pedidos, consultas, avisos, inventario, logística, soporte, reportes y errores) |
| `public/index.php` | Controlador frontal con 38 rutas, manejo de errores y cabeceras de seguridad |
| `public/css/estilos.css` | CSS responsive con variables, sin frameworks |
| `public/js/app.js` | Menú móvil, confirmaciones y año del pie (JavaScript puro) |
| `public/assets/img/.gitkeep` / `public/uploads/.gitkeep` | Marcadores de carpetas |
| `database/schema.sql` / `seed.sql` | MySQL: 16 tablas InnoDB y datos base con cuentas de prueba |
| `database/schema.sqlite.sql` / `seed.sqlite.sql` | SQLite local: misma estructura y datos de demostración |
| `database/inicializar.php` | Crea y siembra la base SQLite local |
| `database/migrar_sqlite_a_mysql.php` | Genera `migracion_datos.sql` con `INSERT IGNORE` para MySQL |
| `deploy/deploy.sh` | `git pull --ff-only`, verificación de `.env`, permisos y recarga de Nginx |
| `deploy/nginx.conf.example` | Virtual host con document root `public/` y reglas para PHP-FPM |
| `claude.md` | Memoria persistente para agentes de IA |
| `bitacora.md` | Este archivo |

### Entorno local de pruebas

| Elemento | Detalle |
|---|---|
| PHP | 8.4.28 (cli, NTS, Visual C++ 2022 x64), descargado de `windows.php.net` |
| Ubicación | `C:\Users\sanch\AppData\Local\Programs\PHP\php-8.4.28` |
| Verificación | SHA-256 `c1f9280588b7b6ad7b518969022f0b0175f106fab9d0639ad0e4ce7cd47ac1ed` (coincide con el oficial) |
| Extensiones activas | curl, fileinfo, mbstring, mysqli, openssl, PDO, pdo_mysql, sqlite3, pdo_sqlite, zip |
| PATH | Se añadió la carpeta de PHP al PATH del usuario actual (requiere ventana nueva) |
| Composer | 2.11.3 como `composer.phar` en la carpeta temporal; PHPMailer v7.2 instalado en `vendor/` |

---

## 4. Estado del requerimiento

**Incluido en el alcance:** cuenta e inicio de sesión; catálogo por liga y Esports con foto, descripción, precio y tallas; personalización de nombre y dorsal; carrito; dirección de envío; pedido y pago en línea; consulta de estado e historial; correos de confirmación y cambio de estado; registro de artículos y existencias; reporte mensual; descuento automático de existencias; procesamiento y envío por logística con número de guía; soporte; administración de ligas, categorías y cuentas del personal.

**Excluido del alcance:** envíos fuera de México, otras pasarelas de pago, tallas infantiles, calzado y accesorios deportivos, tienda física y devoluciones.

**Requerimientos no funcionales destacados:** catálogo ≤ 3 s al 95 % con 100 usuarios concurrentes; HTTPS y contraseñas cifradas; control de acceso por rol; sin números de tarjeta almacenados; primera compra en ≤ 10 minutos; compatibilidad con Chrome, Edge, Firefox y Safari; diseño sin scroll horizontal desde 1366 × 768 px; disponibilidad ≥ 99 %; ningún pedido confirmado se pierde; código modular y documentado.

**Implementado y verificado:** los 24 requerimientos funcionales en 11 controladores y 25 vistas, enrutador con 38 rutas, estilos responsive, JavaScript puro, base SQLite local con datos demo, exportador a MySQL, PHPMailer, 47 archivos PHP sin errores de sintaxis y pruebas HTTP de todos los flujos y roles.

**Pendiente:** recibir las credenciales SMTP para activar el envío de correos reales (el modo local ya funciona); instalación y configuración de MySQL en el VPS, importando también los datos de prueba desde SQLite (decisión del 2026-11-26). **GitHub ya no está pendiente:** ver entrada de las 17:40.

---

## 5. Decisiones y estado de los puntos pendientes

| ID | Tema | Estado al 2026-11-26 |
|---|---|---|
| SP01 | Facultades adicionales del administrador | Implementado: reporte mensual, ligas, categorías y cuentas del personal |
| SP02 | Quién registra artículos | Implementado: inventario y administrador |
| SP03 | Tallas disponibles por prenda | Resuelto: CH, M, G, XG, XXG |
| SP04 | Límites de personalización | Resuelto: ≤ 12 caracteres, dorsal ≤ 2 dígitos, filtro de palabras ofensivas |
| SP05 | Pasarela de pago y métodos aceptados | Resuelto: pasarela simulada (aprobado/rechazado), sin datos de tarjeta |
| SP06 | Tiempos de entrega | Pendiente: solo se reporta el estado y la guía, sin fecha estimada |
| SP07 | Aviso al cliente al enviar | Aceptado e implementado: correo y aviso interno con número de guía |
| SP08 | Descuento automático de existencias | Aceptado e implementado: al aprobar el pago, dentro de una transacción |
| SP09 | Quién cambia el estado del pedido | Aceptado e implementado: solo el rol logística |
| SP10 | Costo de envío y forma de cobro | Resuelto: `$99 MXN` fijos, sumados al total del pedido |
| SP11 | Canales y tiempo de respuesta de soporte | Parcial: respuestas por correo; sin SLA definido |
| SP12 | Paquetería, contratación y pago | Pendiente: solo se registra el número de guía |

**Resuelta el 2026-11-26:** la contradicción entre "aplicación móvil" (SRS 1.1) y "sistema web" (RNF-06) se resolvió eligiendo **plataforma web** con HTML/CSS/JS puro, PHP y MySQL en VPS Linux. La app móvil nativa queda descartada por ahora.

**Resuelta el 2026-11-26:** `SportVibes AVANCE.pdf` no se versiona; se conserva únicamente en local para consulta.

**Resuelta el 2026-11-26:** el alcance confirmado incluye los 24 RF. La facturación CFDI que aparece en el diagrama de actividades antiguo queda **excluida** porque el SRS actualizado no la contempla.

**Resuelta el 2026-11-26:** para desarrollar sin MySQL local se usa SQLite con el mismo modelo de datos; `database/migrar_sqlite_a_mysql.php` genera el SQL de importación para MySQL en el VPS.

---

## 6. Registro de entradas

Formato para nuevas entradas:

```
### YYYY-MM-DD HH:MM — [Título breve]
- **Tipo:** avance | decisión | reunión | incidencia | entrega
- **Descripción:** qué ocurrió y por qué es relevante.
- **Artefacto(s):** archivos o documentos implicados.
- **Responsable:** quién lo reporta o decide.
- **Acción derivada:** cambio en claude.md / SRS / código / ninguna.
```

---

### 2026-11-26 10:00 — Creación de memoria persistente y bitácora
- **Tipo:** entrega
- **Descripción:** Se crearon `claude.md` (memoria para asistentes de IA con perfil de programadores y stack) y `bitacora.md` (registro cronológico). El contenido se basó en el SRS actualizado, la investigación y el inventario de diagramas. Los datos personales y tecnologías no documentados se dejaron marcados como pendientes.
- **Artefactos:** `claude.md`, `bitacora.md`
- **Responsable:** Equipo del proyecto
- **Acción derivada:** Completar el perfil del equipo y definir el stack.

### 2026-11-26 10:05 — Definición del stack tecnológico
- **Tipo:** decisión
- **Descripción:** El usuario comunicó que se trabajará en HTML, CSS y JavaScript puro; backend en PHP; base de datos MySQL; despliegue en un VPS Linux; y control de versiones en GitHub con posibilidad de jalar los cambios desde el VPS. Con esto se resolvió la duda móvil/web a favor de plataforma web.
- **Artefactos:** `claude.md` (sección 3 actualizada)
- **Responsable:** Usuario /dueño del proyecto
- **Acción derivada:** Definir la arquitectura de carpetas y el flujo GitHub → VPS.

### 2026-11-26 10:05 — Registro cronológico de actividades de la sesión (parte 1)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 1 | 10:05 | Consultar fecha/hora del sistema y versión de Git | `2026-11-26 10:05:01`; Git 2.55.0.windows.3 |
| 2 | 10:05 | Listar el contenido inicial de `C:\Proyecto  SportVibes` | 12 archivos (10 documentos + `claude.md` + `bitacora.md`) |
| 3 | 10:05 | Crear 11 directorios: `docs`, `public/css`, `public/js`, `public/assets/img`, `public/uploads`, `app/config`, `app/core`, `app/controllers`, `app/views`, `database`, `deploy` | Estructura creada |
| 4 | 10:05 | Trasladar los 10 documentos a `docs/` | Documentación organizada |
| 5 | 10:06 | Crear `.gitignore`, `.env.example`, `README.md`, `app/config/config.php` y `app/core/Database.php` | Configuración del repositorio |
| 6 | 10:06 | Crear `public/index.php`, `app/views/inicio.php`, `app/views/404.php`, `public/css/estilos.css` y `public/js/app.js` | Frontend y controlador frontal |
| 7 | 10:07 | Crear `database/schema.sql` (16 tablas), `database/seed.sql`, `deploy/deploy.sh`, `deploy/nginx.conf.example` y 3 `.gitkeep` | Base de datos y despliegue |
| 8 | 10:07 | Actualizar `claude.md` con stack definitivo, organización y decisión web vs. móvil; corregir un texto mal codificado | Memoria alineada |
| 9 | 10:07 | Intentar verificar sintaxis PHP con `php -l` | PHP no estaba instalado; pendiente (ver entrada 10:21) |
| 10 | 10:07 | Ejecutar `git init -b main` | Repositorio en rama `main` |
| 11 | 10:07 | Verificar identidad de Git | Se usó la identidad global existente para los commits |
| 12 | 10:07 | `git add -A` y commit inicial ("docs: organizar proyecto SportVibes para GitHub y despliegue en VPS") | 29 archivos versionados |
| 13 | 10:08 | Crear `.gitattributes` para forzar LF en Linux | Scripts compatibles con VPS |
| 14 | 10:08 | Actualizar `bitacora.md` con estado, inventario y registro de actividades | Bitácora al día |
| 15 | 10:08 | Segundo commit ("chore: añadir .gitattributes y registrar actividades en bitacora") | Repositorio listo para push |

- **Tipo:** entrega / trazabilidad
- **Responsable:** Agente de IA, bajo instrucción expresa del usuario.
- **Acción derivada:** Configurar el remote de GitHub y hacer push; instalar PHP para las pruebas pendientes.

### 2026-11-26 10:21 — Instalación de PHP y pruebas de sintaxis/runtime
- **Tipo:** entrega / verificación
- **Descripción:** Se descargó PHP 8.4.28 NTS x64 desde `windows.php.net`, se verificó su SHA-256 contra el valor publicado por PHP, se extrajo en una carpeta local del perfil (sin requerir administrador), se creó un `php.ini` con las extensiones curl, fileinfo, mbstring, mysqli, openssl, PDO y pdo_mysql, y se añadió la carpeta al PATH del usuario. Después se ejecutó `php -l` sobre los 5 archivos `.php` del proyecto (0 errores) y se levantó el servidor integrado para probar `/` (HTTP 200 con contenido de SportVibes), `/health` (HTTP 200 con JSON `{"estado":"ok",...}`) y una ruta inexistente (HTTP 404). El servidor de pruebas se detuvo al finalizar.
- **Artefactos:** `C:\Users\sanch\AppData\Local\Programs\PHP\php-8.4.28\php.exe`, `php.ini`, archivos `.php` del proyecto
- **Responsable:** Agente de IA
- **Acción derivada:** La incidencia de sintaxis queda resuelta; siguiente paso es probar la conexión MySQL en el VPS.

### 2026-11-26 10:21 — Exclusión del PDF de avance del repositorio
- **Tipo:** decisión / mantenimiento
- **Descripción:** El usuario pidió excluir `SportVibes AVANCE.pdf` (68 MB) de Git. Se añadió la regla `docs/SportVibes AVANCE.pdf` a `.gitignore`, se dejó de rastrear el archivo con `git rm --cached` (conservándolo en disco) y, como el repositorio aún no tiene remote, se depuró el historial para que el blob pesado no quede en ningún commit y se compactó el almacenamiento con `git gc`.
- **Artefactos:** `.gitignore`, historial de Git; archivo conservado en `docs/SportVibes AVANCE.pdf`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Verificar que `git ls-files` ya no incluye el PDF antes de hacer push.

### 2026-11-26 10:21 — Registro cronológico de actividades de la sesión (parte 2)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 16 | 10:19 | Descargar PHP 8.4.28 desde `windows.php.net` y validar SHA-256 | Hash oficial `c1f92805…` coincidente |
| 17 | 10:20 | Extraer PHP en carpeta local, crear `php.ini` con extensiones y añadir al PATH | `php -v` → 8.4.28; pdo_mysql activa |
| 18 | 10:21 | Ejecutar `php -l` en los 5 archivos `.php` | 5 OK, 0 errores |
| 19 | 10:21 | Probar `/`, `/health` y ruta inexistente con el servidor integrado | 200 / 200 JSON / 404; servidor detenido |
| 20 | 10:21 | Añadir el PDF de avance a `.gitignore` y ejecutar `git rm --cached` | Archivo conservado en local, fuera del índice |
| 21 | 10:21 | Depurar el historial de Git y compactar con `git gc` | PDF eliminado de todos los commits |
| 22 | 10:21 | Actualizar esta bitácora con la instalación, las pruebas y la exclusión | Registro completo |
| 23 | 10:22 | Primer intento de `git filter-branch` para purgar el PDF | Falló: `fatal: bad revision 'AVANCE.pdf'` por el espacio en la ruta |
| 24 | 10:22 | Crear script `remove_pdf.sh` con la ruta entre comillas y repetir `filter-branch` | Los 3 commits se reescribieron sin el PDF |
| 25 | 10:23 | Borrar `refs/original`, expirar reflogs, `git repack -a -d -f` y `git prune` | Paquete de 65.48 MiB a 517.64 KiB; `git rev-list --objects --all` ya no lista el PDF |
| 26 | 10:23 | Verificar que el archivo sigue en disco, que `.gitignore` lo excluye y que el árbol está limpio | Todo correcto |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Configurar el remote de GitHub y subir la rama `main`; validar PHP y MySQL en el VPS.

### 2026-11-26 10:23 — Resultado final de la limpieza del historial
- **Tipo:** verificación
- **Descripción:** La depuración del historial terminó correctamente. Los commits finales son `32494c6` (organización inicial), `6e52d11` (`.gitattributes` y bitácora) y `f5bfc34` (exclusión del PDF y pruebas de PHP). El tamaño del paquete Git bajó de 65.48 MiB a 517.64 KiB. `git ls-files` y `git rev-list --objects --all` ya no contienen `SportVibes AVANCE.pdf`, mientras que el archivo permanece en `docs/` para consulta local. El primer intento de purga falló por una ruta con espacios y se resolvió con un script de filtro.
- **Artefactos:** `.gitignore`, historial de Git, `docs/SportVibes AVANCE.pdf` (solo local)
- **Responsable:** Agente de IA
- **Acción derivada:** Hacer push de `main` a GitHub; el PDF no viajará con el repositorio.

### 2026-11-26 16:10 — Confirmación de decisiones funcionales
- **Tipo:** decisión
- **Descripción:** El usuario confirmó: usar SQLite en local y migrar después a MySQL en el VPS; pago simulado (sin guardar tarjetas); SMTP real con PHPMailer; aceptar SP07 (aviso al enviar con guía), SP08 (descuento de stock al aprobar pago) y SP09 (solo logística cambia estados); envío fijo de `$99 MXN`; tallas CH/M/G/XG/XXG con personalización limitada; implementar los 24 RF; y excluir la facturación CFDI del diagrama antiguo.
- **Artefactos:** `claude.md`, `bitacora.md`
- **Responsable:** Usuario
- **Acción derivada:** Implementar el sistema completo con esas reglas.

### 2026-11-26 16:15 — Dependencias y extensiones locales
- **Tipo:** avance
- **Descripción:** Se habilitaron `pdo_sqlite`, `sqlite3` y `zip` en el `php.ini` portátil, se descargó Composer 2.11.3 como `composer.phar` en la carpeta temporal y se instaló `phpmailer/phpmailer v7.2.0`. `vendor/` queda excluido de Git; el VPS instalará las dependencias con `composer install --no-dev`.
- **Artefactos:** `php.ini`, `composer.json`, `composer.lock`, `vendor/`
- **Responsable:** Agente de IA
- **Acción derivada:** Documentar Composer en README y bitácora.

### 2026-11-26 16:20 a 16:50 — Implementación del sistema web (24 RF)
- **Tipo:** entrega
- **Descripción:** Se creó el núcleo (`config.php`, `Database.php` dual PDO, `Auth.php`, `View.php`, `Validator.php`, `Mailer.php`, `PagoSimulado.php` y helpers), los esquemas SQLite/MySQL con sus semillas, el inicializador y el exportador a MySQL; los 11 controladores y las 25 vistas con layout compartido; el enrutador frontal con 38 rutas GET/POST y manejo de errores; y el CSS/JS puro responsive. Se aplicaron CSRF, control de acceso por rol y transacciones para stock, pagos y estados.
- **Artefactos:** `app/`, `database/`, `public/`, `composer.*`
- **Responsable:** Agente de IA
- **Acción derivada:** Verificar sintaxis y ejecutar pruebas HTTP.

### 2026-11-26 16:55 a 17:00 — Verificación y corrección de respuestas HTTP
- **Tipo:** verificación / incidencia resuelta
- **Descripción:** `php -l` pasó en los 47 archivos PHP. Con el servidor integrado se probaron inicio, health, catálogo, detalle, login, carrito con personalización, checkout, pedido aprobado y rechazado, consultas, notificaciones, y las áreas de administrador, inventario, logística y soporte (todos HTTP 200/302 según corresponda; 404 para ruta inexistente). Se detectó que `redirect()` sobrescribía los códigos 403 y 419 con 302; se corrigió la condición para conservar cualquier código 3xx-5xx. Tras el arreglo, CSRF inválido devuelve 419 y un cliente que intenta acceder a `/admin` recibe 403. También se comprobó que el nombre ofensivo se descarta, que el rechazo de pago cancela el pedido sin vaciar el carrito y que el stock se descuenta solo al aprobar.
- **Artefactos:** `app/core/helpers.php`, scripts temporales de prueba en `C:\Users\sanch\AppData\Local\Temp\opencode\`
- **Responsable:** Agente de IA
- **Acción derivada:** Actualizar documentación, hacer commit y solicitar remote de GitHub y credenciales SMTP.

### 2026-11-26 17:00 — Registro cronológico de actividades de la sesión (parte 3)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 27 | 16:10 | Confirmar decisiones SP05, SP07-SP10 y alcance total con el usuario | Reglas aplicadas al código |
| 28 | 16:15 | Activar `pdo_sqlite`, `sqlite3` y `zip`; instalar PHPMailer con Composer | Dependencias listas |
| 29 | 16:20 | Crear configuración dual, helpers, Auth, View, Validator, Mailer y PagoSimulado | 8 archivos en `app/config` y `app/core` |
| 30 | 16:35 | Crear base SQLite con 16 tablas y datos demo; verificar `inicializar.php` | Base local operativa |
| 31 | 16:40 | Ajustar `schema.sql`/`seed.sql` a MySQL y crear `migrar_sqlite_a_mysql.php` | Migración exportable |
| 32 | 16:45 | Crear 11 controladores y 25 vistas | RF-01 a RF-24 cubiertos |
| 33 | 16:50 | Reescribir `public/index.php`, `estilos.css` y `app.js` | Router, diseño y menú móvil |
| 34 | 16:55 | Ejecutar `php -l` en todo el proyecto | 47 archivos, 0 errores |
| 35 | 16:57 | Probar flujos HTTP con servidor integrado | Catálogo, carrito, pago, roles y 404 correctos |
| 36 | 16:59 | Probar casos límite; detectar sobrescritura de códigos 403/419 | Incidencia identificada |
| 37 | 17:00 | Corregir `redirect()` y repetir pruebas | 419 y 403 correctos; stock y carrito coherentes |
| 38 | 17:00 | Actualizar `README.md`, `claude.md` y `bitacora.md` | Documentación alineada |
| 39 | 17:02 | Hacer opcional el autoload de PHPMailer cuando no hay `vendor/` | La app funciona sin Composer mientras SMTP esté vacío |
| 40 | 17:05 | `php -l` final, prueba de `/health` sin `vendor/` y commit de la implementación | 47 archivos sin errores; health 200; 60 archivos versionados; árbol limpio |
| 41 | 17:10 | Preguntar al usuario por GitHub, SMTP y migración a MySQL | Ver respuestas registradas abajo |
| 42 | 17:10 | Registrar las decisiones en `claude.md` y `bitacora.md` | Documentación actualizada |

### 2026-11-26 17:10 — Decisiones de entrega y despliegue
- **Tipo:** decisión
- **Descripción:** El usuario indicó: (1) dejar pendiente la configuración del remote de GitHub y registrarlo en la bitácora; (2) sí desea configurar SMTP real, por lo que se esperan los valores de host, puerto, seguridad, usuario, contraseña y remitente; (3) en la migración a MySQL del VPS se deben importar también los datos de prueba generados en local (`migracion_datos.sql`).
- **Artefactos:** `claude.md` (flujo GitHub → VPS), `bitacora.md`, `.env` (pendiente)
- **Responsable:** Usuario
- **Acción derivada:** No ejecutar `git remote add origin` hasta recibir la URL; completar `.env` con SMTP cuando lleguen las credenciales; en el VPS ejecutar `schema.sql`, `seed.sql` y `migracion_datos.sql` en ese orden.

### 2026-11-26 17:15 — Sistema de correo creado sin credenciales ni instalaciones
- **Tipo:** entrega / decisión
- **Descripción:** El usuario pidió que preparara yo el correo. Como el envío real requiere una cuenta SMTP que no se proporcionó, se implementó un **modo local**: `CorreoLocal.php` guarda cada mensaje como `.eml` en `storage/correos/`, `Mailer.php` lo usa automáticamente cuando `SMTP_HOST` está vacío (además de guardar el aviso en `notificaciones`), y el administrador puede listar y abrir los mensajes en `/correos`. No se instaló ningún software. Si después llegan credenciales, basta con completar `.env` para que PHPMailer envíe por SMTP real sin tocar el código.
- **Artefactos:** `app/core/CorreoLocal.php`, `app/core/Mailer.php`, `app/controllers/AdminController.php`, `app/views/correos.php`, `public/index.php`, `app/views/layout.php`, `.gitignore`, `storage/correos/.gitkeep`, `README.md`, `claude.md`
- **Responsable:** Agente de IA, a petición del usuario
- **Acción derivada:** Probar la generación y lectura de `.eml`; documentar el modo local y la activación de SMTP; conservar el remote de GitHub pendiente.

### 2026-11-26 17:15 — Registro cronológico de actividades de la sesión (parte 4)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 43 | 17:12 | Crear `CorreoLocal.php` con guardado, listado y lectura segura de `.eml` | Bandeja local sin dependencias |
| 44 | 17:13 | Conectar `Mailer` al modo local y añadir bandeja `/correos` para el administrador | Correos visibles en el panel |
| 45 | 17:14 | Excluir `storage/correos/` de Git y documentar modo local y SMTP | Sin secretos ni correos versionados |
| 46 | 17:17 | Verificar sintaxis y flujo completo de generación/lectura de correos | 49 archivos PHP sin errores; `.eml` generado; bandeja y visor OK; 404/403 correctos |
| 47 | 17:17 | Reiniciar la base local y regenerar `migracion_datos.sql` | Datos de prueba coherentes para importar en MySQL |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Hacer commit de los cambios; el envío real queda condicionado a credenciales SMTP y el push a la URL de GitHub.

### 2026-11-26 17:17 — Verificación del correo local
- **Tipo:** verificación
- **Descripción:** Con el servidor integrado se confirmó un pedido aprobado y se generó el archivo `.eml` con asunto «Confirmación de tu pedido SV-20261126-A36CE4». El administrador obtuvo HTTP 200 en `/correos` y en el visor del mensaje; un intento de salto de ruta (`?archivo=../config.php`) devolvió 404 y un cliente que intentó entrar a `/correos` recibió 403. Se reinicializó la base SQLite local y se regeneró `migracion_datos.sql` para que los datos de prueba exportados coincidan con el estado final.
- **Artefactos:** `storage/correos/*.eml`, `database/migracion_datos.sql`, `database/sportvibes.sqlite`
- **Responsable:** Agente de IA
- **Acción derivada:** GitHub resuelto (ver entrada siguiente); sigue pendiente solo SMTP real y el despliegue en VPS.

### 2026-11-26 17:40 — Publicación del proyecto en GitHub
- **Tipo:** entrega
- **Descripción:** El usuario confirmó que ya había creado su repositorio. No estaba instalada la CLI de GitHub, así que se localizó el repo mediante la API pública de GitHub usando el usuario de Git configurado (`Leonardo72829`): `SportVibes`, creado el 2026-11-26, vacío y con rama por defecto `main`. Se añadió `origin = https://github.com/Leonardo72829/SportVibes.git` y se ejecutó `git push -u origin main` con éxito: la rama remota quedó en `403b86e4142d44e742276f80c262edf21e659acb` y el tracking `main...origin/main`. Se verificó por API que el commit existe en GitHub y que `.env`, `*.sqlite`, `migracion_datos.sql`, `vendor/` y `docs/SportVibes AVANCE.pdf` no fueron subidos. Se actualizó `README.md` y `claude.md` con la URL definitiva.
- **Artefactos:** remote `origin`, commit `403b86e`, `README.md`, `claude.md`, esta bitácora
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Usar `git push` para futuras actualizaciones; clonar en el VPS con la URL indicada; pendientes SMTP real y despliegue en VPS.

### 2026-11-26 17:40 — Registro cronológico de actividades de la sesión (parte 5)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 48 | 17:38 | Comprobar CLI de GitHub, remotes e identidad de Git | `gh` no instalado; sin remotes; usuario `Leonardo72829` |
| 49 | 17:39 | Localizar el repositorio creado con la API pública de GitHub | `Leonardo72829/SportVibes`, vacío, rama `main` |
| 50 | 17:40 | `git remote add origin` y `git push -u origin main` | Push correcto; `main...origin/main`; verificado por API |
| 51 | 17:40 | Verificar que no se subieron secretos, base local ni PDF pesado | Sin archivos sensibles en `HEAD` |
| 52 | 17:40 | Actualizar `README.md`, `claude.md` y `bitacora.md` con la URL final | Documentación alineada |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Hacer commit y push de esta última documentación; continuar con el despliegue en el VPS cuando el usuario lo indique.

### 2026-11-26 17:46 — Ejecución local y corrección de archivos estáticos
- **Tipo:** verificación / incidencia resuelta
- **Descripción:** El usuario pidió correr el sistema en local para verlo. Se inició el servidor integrado de PHP en `127.0.0.1:8000` con `public/` como document root y `public/index.php` como router (PID 7020), y `/health` respondió 200 con SQLite activo. Al abrir la página en el navegador se detectó que el router devolvía HTML para `/css/estilos.css` y `/js/app.js` (MIME `text/html` y 404 en el JS), por lo que la hoja de estilos y el menú móvil no cargaban. Se añadió al inicio del router una comprobación de archivo real dentro de `public/`; si existe, se devuelve `false` para que el servidor integrado lo sirva directamente (Nginx ya lo hace sin pasar por PHP). Tras recargar, CSS y JS devuelven 200 con MIME correcto, la consola no reporta errores y la página muestra el diseño aplicado.
- **Artefactos:** `public/index.php`, servidor integrado en `http://127.0.0.1:8000`
- **Responsable:** Agente de IA
- **Acción derivada:** Registrar la incidencia, hacer commit y push; el servidor queda corriendo para que el usuario explore el sistema.

### 2026-11-26 17:46 — Registro cronológico de actividades de la sesión (parte 6)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 53 | 17:45 | Levantar servidor integrado en el puerto 8000 y comprobar `/health` y `/` | 200 / 200, SQLite local activo |
| 54 | 17:45 | Abrir el sitio en el navegador y revisar la consola | CSS y JS bloqueados por MIME `text/html`; 404 en `app.js` |
| 55 | 17:46 | Corregir el router para servir archivos estáticos y recargar | CSS/JS 200, consola sin errores, diseño visible |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Ninguna; el servidor sigue activo en `http://127.0.0.1:8000` mientras dure la sesión.

### 2026-11-26 17:53 — Imágenes de producto con diseño único y variante local/visitante
- **Tipo:** mejora funcional / decisión aceptada por el usuario
- **Descripción:** El usuario pidió que los artículos muestren la imagen de la playera según su nombre, con un mismo diseño para todos y que se distinga si es local o visitante. Se creó el helper `imagen_producto()` en `app/core/helpers.php`, que genera un SVG de camiseta con la misma silueta para todas las prendas, paleta de colores según el equipo (América, Cruz Azul, Liverpool, Bayern, PSG, Inter, Flamengo, Kings League y Esports), nombre del equipo y una etiqueta visible `LOCAL` o `VISITANTE`. La versión visitante usa camiseta clara y franja del color del equipo; la local usa el color principal y franja oscura. El texto se ajusta a longitudes largas y se elige claro/oscuro según contraste. Se integró en catálogo, inicio y detalle de producto, y se ajustó el CSS para que el SVG llene el espacio disponible. Se añadió la columna `variante` (`local`/`visitante`) a los esquemas SQLite y MySQL, se actualizaron ambos seeds con 5 productos locales y 5 visitantes, y se hizo que `inicializar.php` añada la columna a bases ya existentes sin borrar datos. Se reinicializó la SQLite local y se regeneró `migracion_datos.sql` para que el VPS reciba la variante. Verificación: 10 SVG en el catálogo con etiquetas LOCAL/VISITANTE correctas, detalle de Bayern visitante con etiqueta y nombre visibles, consola sin errores, `/catalogo` y `/producto/4` con HTTP 200.
- **Artefactos:** `app/core/helpers.php`, `app/views/catalogo.php`, `app/views/inicio.php`, `app/views/producto.php`, `public/css/estilos.css`, `database/schema.sqlite.sql`, `database/schema.sql`, `database/seed.sqlite.sql`, `database/seed.sql`, `database/inicializar.php`, `database/migracion_datos.sql`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Registrar la mejora, hacer commit y push; en el VPS, al importar `schema.sql` y los datos, la columna `variante` estará incluida.

### 2026-11-26 17:53 — Registro cronológico de actividades de la sesión (parte 7)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 56 | 17:50 | Revisar productos, vistas y esquemas para ubicar la imagen | Sin imágenes reales; solo iniciales de liga |
| 57 | 17:51 | Crear helper SVG con diseño único, colores por equipo y etiqueta local/visitante | 10 productos con imagen generada |
| 58 | 17:52 | Integrar SVG en catálogo, inicio y detalle; ajustar CSS | SVG visible y sin errores de consola |
| 59 | 17:52 | Añadir columna `variante` a esquemas y seeds; migración automática en `inicializar.php` | SQLite actualizada sin perder datos |
| 60 | 17:53 | Regenerar `migracion_datos.sql` y verificar HTTP y navegador | Export con variante; 200 en catálogo y detalle |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Hacer commit y push de la mejora.

### 2026-11-26 18:04 — Fotos reales de la temporada actual para los clubes del catálogo
- **Tipo:** mejora funcional / incidencia técnica resuelta
- **Descripción:** El usuario pidió sustituir las ilustraciones por imágenes reales como la de referencia, con los jerseys de la temporada actual y adaptados proporcionalmente al mismo diseño. El modelo de generación de imágenes no pudo leer la referencia directamente y las 10 solicitudes al generador fallaron con `Invalid credential`; se consultó al usuario, quien eligió buscar y descargar imágenes de la web. Se localizaron galerías públicas de FootyLogos con fotografías oficiales de la temporada 2026/27 (Flamengo 2026) y se descargaron siete imágenes: América, Cruz Azul, Liverpool, Bayern visitante, PSG, Inter y Flamengo visitante. Como Kings League, Esports Atlas y Esports Gaming MX no son clubes reales, se preguntó al usuario y decidió conservar su SVG. `imagen_producto()` ahora muestra la foto cuando `productos.imagen` apunta a un archivo existente en `public/assets/img/`, con una insignia HTML de LOCAL/VISITANTE, y mantiene el SVG como respaldo. Se añadieron los nombres de archivo a ambos seeds, se normalizó el marco de las tarjetas a `4 / 5` con `object-fit: contain`, se reinicializó la SQLite y se regeneró `migracion_datos.sql`. Verificación: 7 fotos cargadas con `naturalWidth > 0`, 3 SVG restantes, 5 etiquetas LOCAL y 2 VISITANTE entre las fotos (más 3 visitantes en SVG), sin errores de consola y detalle de Bayern con imagen y etiqueta correctas. Las fuentes y el aviso de derechos quedaron en `docs/FUENTES_IMAGENES.md`.
- **Artefactos:** `public/assets/img/camiseta-*.jpg/.webp`, `app/core/helpers.php`, `public/css/estilos.css`, `database/seed.sqlite.sql`, `database/seed.sql`, `docs/FUENTES_IMAGENES.md`, `database/migracion_datos.sql`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Registrar la decisión, hacer commit y push; para uso comercial, sustituir las fotos por imágenes licenciadas.

### 2026-11-26 18:04 — Registro cronológico de actividades de la sesión (parte 8)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 61 | 17:58 | Revisar la imagen de referencia adjunta | El modelo no puede ver imágenes; se usa como referencia para el generador |
| 62 | 17:59 | Intentar generar 10 jerseys reales con la imagen de guía | Fallo `Invalid credential` en los 10 trabajos |
| 63 | 18:00 | Preguntar al usuario de dónde obtener las fotos | Eligió buscar y descargar de la web |
| 64 | 18:01 | Buscar galerías con fotos oficiales 2026/27 | FootyLogos con imágenes accesibles para 7 clubes |
| 65 | 18:02 | Descargar y verificar 7 imágenes reales | JPG/WebP válidos, 21 KB–230 KB cada una |
| 66 | 18:02 | Preguntar qué hacer con los 3 artículos ficticios | Eligió conservar SVG en esos 3 |
| 67 | 18:03 | Integrar fotos en el helper, CSS y seeds; documentar fuentes | 7 fotos + 3 SVG con etiqueta local/visitante |
| 68 | 18:03 | Reinicializar SQLite y regenerar exportación MySQL | Base y `migracion_datos.sql` con `imagen` y `variante` |
| 69 | 18:04 | Verificar catálogo y detalle en el navegador | 7/7 fotos cargadas, sin errores, marco 321×402 |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Hacer commit y push de las fotos, el código y la documentación.

### 2026-11-26 18:05 — Publicación de las fotos reales en GitHub
- **Tipo:** trazabilidad
- **Descripción:** Se verificó `php -l` en `app/core/helpers.php`, `database/inicializar.php` y `database/migrar_sqlite_a_mysql.php`, todos sin errores. El estado de Git solo contenía los archivos esperados: código, hojas de estilo, seeds, documentación y las siete imágenes. Se creó el commit `4e0aa6d` con mensaje `feat: fotos reales 2026/27 con etiqueta local/visitante` (el commit inicial `43c07c9` se enmendó para incluir este registro). No se versionaron secretos ni la base SQLite; `migracion_datos.sql` sigue excluido por `.gitignore`.
- **Artefactos:** commit `4e0aa6d`, rama `main`, repositorio `https://github.com/Leonardo72829/SportVibes.git`
- **Responsable:** Agente de IA
- **Acción derivada:** Subir la rama `main` a `origin`.

### 2026-11-26 18:11 — Cierre de la sesión y resumen integral del proyecto
- **Tipo:** cierre de sesión / trazabilidad
- **Descripción:** A petición del usuario se da por concluida la sesión de trabajo y se persiste aquí el estado completo del proyecto. **Alcance funcional:** SportVibes quedó como plataforma web (no app móvil nativa) con los 24 requisitos funcionales del SRS implementados; 11 controladores, 25 vistas y 38 rutas; sintaxis PHP verificada con `php -l` en 49 archivos; flujos HTTP comprobados para catálogo, carrito, registro, login, checkout, pago aprobado/rechazado, notificaciones, roles y soporte; CSRF devuelve 419 y los accesos no autorizados 403; el stock se descuenta al aprobar el pago y el correo local genera `.eml` en `storage/correos/`. **Datos y despliegue:** SQLite local para desarrollo y MySQL en VPS para producción; `migracion_datos.sql` se genera desde SQLite pero no se versiona; pendientes el acceso/IP/usuario del VPS, permisos para instalar Nginx/PHP/MySQL y credenciales SMTP reales. **Decisiones vigentes:** pago simulado sin guardar tarjeta; correo local activo con PHPMailer opcional por `.env`; tallas `CH/M/G/XG/XXG`; personalización ≤12 caracteres y dorsal ≤2 dígitos con filtro de ofensivas; SP07/SP08/SP09/SP10 aceptados (aviso, stock al aprobar, solo logística cambia estados, envío fijo `COSTO_ENVIO=99`); CFDI excluido; `docs/SportVibes AVANCE.pdf` excluido y purgado del historial. **Imágenes:** siete fotos reales 2026/27 (Flamengo 2026) en `public/assets/img/` con fuentes en `docs/FUENTES_IMAGENES.md`; Kings League, Esports Atlas y Esports Gaming MX conservan SVG por decisión del usuario; todas usan el mismo marco `4 / 5` y la insignia LOCAL/VISITANTE. **Verificación final antes del cierre:** `HEAD` local y `origin/main` coincidían en `e1d40fd`, conárbol de trabajo limpio; commits publicados `4e0aa6d` (fotos reales) y `e1d40fd` (corrección de bitácora). **Pendiente para uso comercial:** sustituir las fotos por imágenes propias o licenciadas. El servidor de pruebas local en `http://127.0.0.1:8000` no se detuvo porque no se solicitó.
- **Artefactos:** `bitacora.md`, `claude.md`, `README.md`, `docs/FUENTES_IMAGENES.md`, repositorio `https://github.com/Leonardo72829/SportVibes.git`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Registrar este cierre, hacer commit y push final; la sesión queda concluida en el registro.

### 2026-11-26 18:11 — Registro cronológico de actividades de la sesión (parte 9)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 70 | 18:06 | Confirmar que los cambios estaban en GitHub | `HEAD` y `origin/main` en `e1d40fd`, árbol limpio |
| 71 | 18:10 | Solicitar cierre de sesión y guardado total en bitácora | Se preparó resumen integral del estado y decisiones |
| 72 | 18:11 | Registrar cierre y publicar el último cambio | `bitacora.md` actualizado y subido a `origin/main` |

- **Tipo:** trazabilidad
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Ninguna; sesión cerrada según lo solicitado.

### 2026-11-26 20:08 — Reinicio del servidor local tras reinicio del entorno
- **Tipo:** incidencia técnica resuelta / verificación
- **Descripción:** Después de reiniciarse el servidor del entorno se canceló una tarea en segundo plano y el puerto 8000 quedó libre, por lo que la página dejó de responder. El usuario pidió correrla de nuevo. El primer intento de arranque se terminó prematuramente porque se usó un temporizador de 1 segundo; se reinició con un tiempo de ejecución ampliado y el servidor integrado de PHP quedó activo en `http://127.0.0.1:8000` (PID 14948), con `public/` como document root y `public/index.php` como router. Verificación HTTP: `/`, `/catalogo` y `/producto/4` devuelven 200 `text/html`; `/health` devuelve 200 `application/json`; `/css/estilos.css` devuelve 200 `text/css`; `/assets/img/camiseta-america-local.jpg` devuelve 200 `image/jpeg`.
- **Artefactos:** servidor integrado en `http://127.0.0.1:8000`, `public/index.php`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Registrar el reinicio y subir el cambio; el servidor permanece activo mientras dure el entorno.

### 2026-11-26 20:08 — Registro cronológico de actividades de la sesión (parte 10)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 73 | 20:08 | Detectar que el puerto 8000 estaba libre tras el reinicio | Sin respuesta HTTP |
| 74 | 20:08 | Reiniciar el servidor PHP con temporizador ampliado | Servidor activo, PID 14948 |
| 75 | 20:08 | Verificar rutas principales, CSS y foto real | Todas devuelven 200 con MIME correcto |

- **Tipo:** trazabilidad
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Ninguna; página disponible en `http://127.0.0.1:8000`.

### 2026-11-26 21:08 — Segundo reinicio del servidor local por vencimiento del temporizador
- **Tipo:** incidencia técnica resuelta / verificación
- **Descripción:** El servidor iniciado a las 20:08 con PID 14948 fue terminado automáticamente al cumplirse el plazo de 3600 segundos configurado en la tarea en segundo plano; el registro mostró tráfico normal de CSS, JS, imágenes y correos capturados hasta el momento del corte. Se reinició el servidor integrado de PHP con un plazo de 86400000 ms (24 horas) y quedó activo con PID 15224. Nueva verificación HTTP: `/`, `/health`, `/catalogo` y `/producto/4` devuelven 200; `/css/estilos.css` devuelve 200 `text/css`; `/assets/img/camiseta-america-local.jpg` devuelve 200 `image/jpeg`. No hubo cambios en el código de la aplicación.
- **Artefactos:** servidor integrado en `http://127.0.0.1:8000`, PID 15224, `bitacora.md`
- **Responsable:** Agente de IA
- **Acción derivada:** Registrar el evento y subirlo; el servidor permanece activo durante 24 horas o hasta nueva orden.

### 2026-11-26 21:08 — Registro cronológico de actividades de la sesión (parte 11)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 76 | 21:08 | Detectar corte del servidor por vencimiento del temporizador | PID 14948 terminado con SIGTERM |
| 77 | 21:08 | Reiniciar PHP con plazo de 24 horas | Servidor activo, PID 15224 |
| 78 | 21:08 | Verificar rutas, CSS y foto real | Todas devuelven 200 con MIME correcto |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Ninguna; página disponible en `http://127.0.0.1:8000`.

### 2026-11-26 22:09 — Unificar el estilo de las siete equipaciones con fondo transparente

- **Tipo:** decisión de diseño / cambio de recursos visuales / trazabilidad
- **Descripción:** El usuario pidió tomar como referencia el estilo de la camiseta de Liverpool para el resto de las imágenes, porque cada una tenía un diseño distinto y le gustaba que solo se viera la prenda sobre fondo transparente. Preguntó si debía enviar las fotos para evitar descargas de páginas dudosas y autorizó buscarlas solo si era seguro. Se inspeccionó el PNG adjunto (1371×787, canal alfa) y se aclaró que era una composición ancha, no una camiseta aislada; el usuario eligió la opción «Solo camiseta transparente» y confirmó que las tres imágenes WebP existentes (Liverpool, PSG e Inter) ya servían. No se instaló ningún software. Se descartaron los candidatos de `dreamleaguesoccerkits.com` para América y Cruz Azul porque tenían el fondo opaco; se continuó hasta encontrar versiones transparentes en `dlslogo.com`. Las cuatro imágenes finales se validaron como PNG de 512×512 con esquinas en alfa 0 y se comprobó su color dominante: América amarillo/azul, Cruz Azul azul, Bayern blanco y Flamengo blanco. Se reemplazaron los cuatro JPG por `camiseta-america-local.png`, `camiseta-cruz-azul-local.png`, `camiseta-bayern-visitante.png` y `camiseta-flamengo-visitante.png`; se eliminaron los JPG antiguos y la copia temporal de la referencia. Se actualizaron la base SQLite local, `database/seed.sql`, `database/seed.sqlite.sql` y el export generado `database/migracion_datos.sql`. Se documentaron las nuevas fuentes en `docs/FUENTES_IMAGENES.md` y el cambio de redacción en `README.md` y `CLAUDE.md`.
- **Artefactos:** `public/assets/img/camiseta-america-local.png`, `public/assets/img/camiseta-cruz-azul-local.png`, `public/assets/img/camiseta-bayern-visitante.png`, `public/assets/img/camiseta-flamengo-visitante.png`, `database/seed.sql`, `database/seed.sqlite.sql`, `database/migracion_datos.sql` (no versionado), `docs/FUENTES_IMAGENES.md`, `README.md`, `CLAUDE.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Verificar las rutas HTTP y el renderizado en el navegador; conservar el aviso de derechos para uso académico y sustituir las imágenes por propias o licenciadas si el proyecto pasa a uso comercial.

### 2026-11-26 22:09 — Registro cronológico de actividades de la sesión (parte 12)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 79 | 22:00 | Recibir la referencia visual y revisar sus datos técnicos | PNG 1371×787 con transparencia; composición ancha |
| 80 | 22:05 | Comprobar transparencia de las siete imágenes anteriores | Liverpool, PSG e Inter ya tenían alfa; las otras cuatro no |
| 81 | 22:08 | Preguntar el resultado deseado y confirmar el alcance | Usuario eligió solo camiseta transparente y aceptó las tres actuales |
| 82 | 22:09 | Buscar y validar PNG transparentes en fuentes conocidas | Cuatro PNG 512×512 con esquinas alfa 0 |
| 83 | 22:09 | Reemplazar archivos, base de datos, semillas y documentación | Siete equipaciones con fondo transparente |
| 84 | 22:09 | Verificar rutas HTTP y renderizado | Sin errores de consola; imágenes servidas desde el proyecto |

- **Tipo:** trazabilidad
- **Responsable:** Agente de IA
- **Acción derivada:** Ninguna; las imágenes quedan listas para la revisión visual del usuario.

### 2026-11-26 22:12 — Publicación del cambio de imágenes

- **Tipo:** control de versiones / trazabilidad
- **Descripción:** Se verificó el árbol de trabajo antes de subir, se confirmó que solo estaban incluidos los archivos de imagen, semillas, documentación y bitácora, y se publicó el cambio en la rama `main` de GitHub con el commit `05082f8` («Unificar imágenes de producto con fondo transparente»). No se versionaron secretos, correos capturados ni el export `database/migracion_datos.sql`.
- **Artefactos:** commit `05082f8`, `origin/main`
- **Responsable:** Agente de IA
- **Acción derivada:** El registro de esta publicación se conserva en el commit siguiente; el repositorio queda sincronizado con GitHub.

### 2026-11-26 22:18 — Compactación de la sesión de trabajo

- **Tipo:** mantenimiento de la sesión / trazabilidad
- **Descripción:** El usuario pidió liberar tokens de caché. Se aclaró que la caché de prompt del proveedor no se puede vaciar manualmente (solo caduca por TTL o se desactiva `warming`) y que la ventana de contexto sí se libera con compactación. El usuario eligió «Compactar sesión». Se ejecutó la compactación mediante la API de OpenCode; la respuesta confirmó la solicitud con el identificador `msg_21b3a35aa001LMaAPD1Ncz7ITD` para la sesión `ses_de76d5f91ffeyvFv9zR2tVXDoG`. El historial se conserva; solo se resumió la conversación antigua para liberar espacio en el contexto.
- **Artefactos:** sesión `ses_de76d5f91ffeyvFv9zR2tVXDoG`, mensaje `msg_21b3a35aa001LMaAPD1Ncz7ITD`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Ninguna; la configuración de `warming` y el TTL del proveedor quedan sin cambios.

### 2026-11-26 22:20 — Detención del servidor local de desarrollo

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 85 | 22:18 | Solicitar liberación de tokens y elegir compactación | Sesión resumida; historial conservado |
| 86 | 22:20 | Identificar el proceso del servidor local en `127.0.0.1:8000` | PHP 8.4.28, PID 23832 |
| 87 | 22:20 | Detener el servidor y comprobar el puerto | Proceso terminado; puerto 8000 libre |

- **Tipo:** cierre de sesión / trazabilidad
- **Descripción:** El usuario pidió finalizar la sesión junto con el servidor. Se identificó el proceso `php -S 127.0.0.1:8000 -t public public/index.php` (PID 23832), se detuvo y se verificó que el puerto 8000 quedó libre. La tarea en segundo plano del servidor finalizó con su registro de solicitudes HTTP. El código del proyecto sigue sin cambios pendientes y `main` continúa sincronizado con `origin/main` (`c5e61c5`, `05082f8`); esta única modificación de bitácora se publica a continuación.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Para volver a revisar el sitio en local, iniciar de nuevo `php -S 127.0.0.1:8000 -t public public/index.php` desde la raíz del proyecto.

### 2026-11-26 23:12 — Tercer reinicio del servidor local

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 88 | 23:12 | Solicitar el reinicio del servidor local | Servidor iniciado en segundo plano, PID 24464 |
| 89 | 23:12 | Verificar rutas `/health`, `/catalogo` y `/producto/1` | Las tres devuelven 200 |

- **Tipo:** trazabilidad / entorno de desarrollo
- **Descripción:** El usuario pidió volver a levantar el servidor. Se inició `php -S 127.0.0.1:8000 -t public public/index.php` desde la raíz del proyecto en segundo plano y se comprobó que `/health`, `/catalogo` y `/producto/1` responden con código 200. El sitio vuelve a estar disponible en `http://127.0.0.1:8000` para revisar las imágenes de producto.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Pendiente de que el usuario envíe las nuevas imágenes de las equipaciones para reemplazar las actuales.

### 2026-11-27 12:14 — Cuarto reinicio del servidor local (plazo ampliado)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 90 | 00:14 | Vencimiento del plazo de una hora del servidor anterior | Proceso terminado con SIGTERM; puerto 8000 libre |
| 91 | 12:13 | Solicitar reactivación del servidor | Nuevo proceso en segundo plano, PID 7508 |
| 92 | 12:14 | Verificar rutas `/health`, `/catalogo` y `/producto/1` | Las tres devuelven 200 |

- **Tipo:** trazabilidad / entorno de desarrollo
- **Descripción:** El servidor iniciado el 26 de noviembre a las 23:12 se detuvo automáticamente al vencer el plazo de 3600 segundos (00:14 del 27 de noviembre). El usuario pidió activarlo de nuevo. Se comprobó que el puerto 8000 estaba libre y se inició `php -S 127.0.0.1:8000 -t public public/index.php` con un plazo ampliado a 24 horas (PID 7508). Las rutas `/health`, `/catalogo` y `/producto/1` responden con código 200. El sitio vuelve a estar disponible en `http://127.0.0.1:8000`.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El servidor seguirá activo hasta el 28 de noviembre aproximadamente a las 12:13; cuando venza, reiniciarlo con el mismo comando. Pendiente de las nuevas imágenes de las equipaciones.

### 2026-11-27 12:47 — Catálogo con 21 productos, tres equipos por liga y imágenes del usuario

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 93 | 12:20 | Localizar la carpeta `Imagenes Sportvibes/` y listar su contenido | 18 imágenes nuevas |
| 94 | 12:25 | Validar MIME, dimensiones y canal alfa de las 18 imágenes | Todas son PNG o WebP con transparencia y esquinas alfa 0 |
| 95 | 12:30 | Investigar la liga de los equipos Esports | Gen.G y T1 → LCK; Leviatán → CBLOL/LTA South; agrupados en la liga comercial Esports |
| 96 | 12:35 | Copiar y normalizar las imágenes a `public/assets/img/` | 18 copias nuevas; se conservaron Liverpool, PSG e Inter; se eliminaron cuatro PNG anteriores |
| 97 | 12:40 | Eliminar Kings League y dar de alta los equipos faltantes | 7 ligas, 21 productos, exactamente 3 por liga |
| 98 | 12:42 | Ajustar esquemas, semillas, helper de imagen y documentación | Variante `unica` sin etiqueta LOCAL/VISITANTE en Esports |
| 99 | 12:45 | Verificar base, sintaxis PHP, rutas HTTP y catálogo en navegador | 21/21 productos con imagen, 21 respuestas 200, catálogo sin errores ni rastro de Kings League |

- **Tipo:** catálogo / imágenes / base de datos / documentación
- **Descripción:** El usuario entregó la carpeta `Imagenes Sportvibes/` con 18 playeras, pidió eliminar Kings League por falta de jerseys de sus equipos, dar de alta los equipos que faltaban y dejar tres equipos distintos por liga. Se validaron las 18 imágenes con `finfo_file()` (MIME `image/png` o `image/webp`), se comprobó el canal alfa en el encabezado y en un lienzo HTML las cuatro esquinas transparentes, y se copiaron con nombres normalizados a `public/assets/img/`. Se conservaron las tres imágenes que ya servían (Liverpool, PSG e Inter) y se retiraron los cuatro PNG sustituidos. La base SQLite local quedó con siete ligas (Liga MX, Premier League, Bundesliga, Ligue 1, Serie A, Brasil A y Esports) y 21 productos: tres por liga. Se agregaron Aston Villa, Manchester City, Santos Laguna, Dortmund, Leverkusen, Lens, Lyon, Milan, Roma, Fluminense y Palmeiras; en Esports se dieron de alta Gen.G, Leviatán y T1 con una sola playera cada uno (`variante = 'unica'`, sin insignia LOCAL/VISITANTE). Se actualizaron `database/schema.sql`, `database/schema.sqlite.sql`, `database/seed.sql` y `database/seed.sqlite.sql`; se regeneró `database/migracion_datos.sql` (no versionado). `imagen_producto()` ahora omite la etiqueta en la variante única; `app/views/inicio.php`, `README.md`, `claude.md` y `docs/FUENTES_IMAGENES.md` reflejan el nuevo catálogo. La carpeta original se añadió a `.gitignore`. Verificación: 21 productos con archivo de imagen existente, sintaxis PHP correcta, `/catalogo` y 21 rutas `/producto/{id}` con HTTP 200, 21 tarjetas en el navegador (18 con etiqueta y 3 de Esports sin ella), sin imágenes rotas y sin texto de Kings League.
- **Artefactos:** `public/assets/img/`, `database/schema.sql`, `database/schema.sqlite.sql`, `database/seed.sql`, `database/seed.sqlite.sql`, `database/migracion_datos.sql`, `app/core/helpers.php`, `app/views/inicio.php`, `.gitignore`, `README.md`, `claude.md`, `docs/FUENTES_IMAGENES.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Publicar el cambio en `main`; pendientes el despliegue en VPS, credenciales SMTP reales y licencias de uso comercial de las imágenes.

### 2026-11-27 12:54 — Cierre controlado del servidor local

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 100 | 12:52 | Solicitar registrar todo en la bitácora y cerrar la sesión del servidor | Entrada de las 12:47 (ítems 93-99) ya presente; repositorio sin cambios pendientes |
| 101 | 12:53 | Detener el servidor PHP (proceso real 14472, iniciado por el envoltorio 7508) | Proceso finalizado; la tarea en segundo plano concluyó al ser interrumpida |
| 102 | 12:54 | Verificar puerto 8000 y ruta `/health` | Sin proceso `php -S`, sin estado `Listen` y sin respuesta HTTP |

- **Tipo:** trazabilidad / entorno de desarrollo
- **Descripción:** El usuario pidió registrar todo en la bitácora y, después, cerrar la sesión del servidor. Se comprobó que la renovación del catálogo ya estaba asentada en la entrada de las 12:47 (ítems 93-99) y publicada en `main` con el commit `5ded43a`. A continuación se detuvo de forma controlada el servidor de desarrollo de `http://127.0.0.1:8000`: se finalizó el proceso PHP real 14472 y su proceso envoltorio 7508; la tarea en segundo plano terminó con código 1 al ser interrumpida, comportamiento esperado. Se verificó que no queda ningún proceso `php -S 127.0.0.1:8000`, que el puerto 8000 no tiene conexiones en estado `Listen` y que `/health` ya no responde. No se modificó código; el único artefacto nuevo de esta actividad es esta entrada.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Para volver a revisar el sitio localmente, reiniciar con `php -S 127.0.0.1:8000 -t public public/index.php` desde la raíz del proyecto. El sitio permanece apagado hasta nueva solicitud.

### 2026-11-27 18:17 — Quinto reinicio del servidor local

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 103 | 18:16 | Solicitar levantar el servidor; comprobar puerto y procesos | Sin proceso `php -S` y sin `Listen` en 8000 |
| 104 | 18:16 | Iniciar `php -S 127.0.0.1:8000 -t public public/index.php` en segundo plano | Proceso PHP real 27828, envoltorio 13416, plazo de 24 horas |
| 105 | 18:16 | Verificar `/health`, `/catalogo`, `/producto/1` y `/producto/21` | Las cuatro rutas devuelven 200 |

- **Tipo:** trazabilidad / entorno de desarrollo
- **Descripción:** El usuario pidió levantar de nuevo el servidor después del cierre controlado de las 12:54. Se comprobó que no quedaba proceso PHP escuchando en el puerto 8000 y se inició `php -S 127.0.0.1:8000 -t public public/index.php` desde la raíz del proyecto, en segundo plano con un plazo de 24 horas. El proceso PHP real tiene PID 27828 y el envoltorio de la tarea PID 13416. Se verificó que `/health`, `/catalogo`, `/producto/1` y `/producto/21` responden con código 200; el sitio vuelve a estar disponible en `http://127.0.0.1:8000`. No se modificó código; el único artefacto nuevo es esta entrada.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El servidor seguirá activo hasta el 28 de noviembre aproximadamente a las 18:16; cuando venza, reiniciarlo con el mismo comando.

### 2026-11-27 18:19 — Diagnóstico de visualización del catálogo

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 106 | 18:18 | Reportar que no se visualiza la página | Servidor activo, puerto 8000 en escucha y `/catalogo` con HTTP 200 |
| 107 | 18:18 | Abrir y enfocar la pestaña del navegador integrado en `/catalogo` | 21 tarjetas, 0 imágenes rotas y 0 errores de consola |
| 108 | 18:18 | Probar `127.0.0.1` y `localhost` desde la máquina | Ambos devuelven 200 en `/health` |

- **Tipo:** soporte / entorno de desarrollo
- **Descripción:** El usuario reportó que no podía visualizar la página. Se comprobó que el proceso PHP 27828 sigue activo, el puerto 8000 tiene conexión en estado `Listen` y `/catalogo` responde 200; `/health` responde 200 tanto por `127.0.0.1` como por `localhost`. Se abrió y enfocó la pestaña del navegador integrado en `http://127.0.0.1:8000/catalogo`: la página carga con 21 tarjetas, sin imágenes rotas ni errores de consola. La causa más probable es una pestaña anterior que quedó en el estado de «sitio no disponible» cuando se cerró el servidor a las 12:54, o un navegador externo/otro equipo desde el que `127.0.0.1` apunta a una máquina distinta. No se modificó código; el único artefacto nuevo es esta entrada.
- **Artefactos:** `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Si la pestaña sigue mostrando el error, hacer recarga forzada (`Ctrl+Mayús+R`) o usar la pestaña integrada ya enfocada. Si se abre desde otro equipo, reemplazar `127.0.0.1` por la IP o el nombre de la máquina donde corre el servidor.

### 2026-11-27 19:59 — Faze Clan sustituye a T1 e insignia ESPORTS en las playeras de Esports

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 109 | 19:56 | Localizar `Faze Clan Esports.webp` en la carpeta entregada | Imagen nueva de 96 042 bytes |
| 110 | 19:57 | Validar MIME, dimensiones, canal alfa y esquinas | WebP 1024×1024 con alfa VP8X; esquinas alfa 0 y centro 255 |
| 111 | 19:57 | Copiar la imagen, actualizar el producto 21 y regenerar el export | `Jersey Faze Clan`, sin referencias activas a T1 |
| 112 | 19:58 | Ajustar `imagen_producto()` y el CSS | Insignia ESPORTS en la esquina inferior derecha de los tres esports |
| 113 | 19:59 | Verificar catálogo y detalle de producto | 21 tarjetas (13 LOCAL, 5 VISITANTE, 3 ESPORTS), 0 imágenes rotas y `/producto/21` con HTTP 200 |

- **Tipo:** catálogo / imágenes / interfaz / base de datos / documentación
- **Descripción:** El usuario pidió sustituir la jersey de T1 por la de Faze Clan, cuya imagen añadió a `Imagenes Sportvibes/`, porque la de T1 no seguía los lineamientos de diseño; también pidió que en las tres playeras de Esports aparezca la leyenda **ESPORTS** en la esquina inferior derecha en lugar de LOCAL/VISITANTE. Se validó `Faze Clan Esports.webp` con `finfo_file()` (`image/webp`), se confirmó el canal alfa en el encabezado VP8X y en un lienzo HTML que sus cuatro esquinas son transparentes y el centro de la prenda opaco, y se copió como `public/assets/img/camiseta-faze-clan-esports.webp`. Se actualizó el producto 21 en SQLite (nombre, descripción e imagen; código `SV-ES-003` y variante `unica` sin cambios), se retiró `camiseta-t1-esports.png`, se ajustaron `database/seed.sql` y `database/seed.sqlite.sql` y se regeneró `database/migracion_datos.sql` (no versionado). En `app/core/helpers.php` la variante `unica` ahora genera la insignia `ESPORTS` tanto para la foto como para el SVG de respaldo, con `alt` y `aria-label` acordes; en `public/css/estilos.css` se añadió `.etiqueta-variante--esports` con el mismo color cian usado en el diseño. Se documentó que Gen.G compite en LCK, Leviatán en CBLOL/LTA South y Faze Clan en la Call of Duty League (FaZe Vegas), agrupados comercialmente en Esports. Verificación: sintaxis PHP correcta, `/health`, `/catalogo` y `/producto/21` con HTTP 200, 21 tarjetas con 13 LOCAL, 5 VISITANTE y 3 ESPORTS, sin texto de T1, sin imágenes rotas y detalle de Faze Clan con insignia ESPORTS e imagen cargada.
- **Artefactos:** `public/assets/img/camiseta-faze-clan-esports.webp`, `public/assets/img/camiseta-t1-esports.png` (eliminado), `database/seed.sql`, `database/seed.sqlite.sql`, `database/migracion_datos.sql`, `app/core/helpers.php`, `public/css/estilos.css`, `README.md`, `claude.md`, `docs/FUENTES_IMAGENES.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Publicar el cambio en `main`; pendientes el despliegue en VPS, credenciales SMTP reales y licencias de uso comercial de las imágenes.

### 2026-11-27 20:05 — Ajuste del encuadre de la camiseta de RC Lens Local

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 114 | 20:03 | Medir los marcos de la fila de Ligue 1 en el catálogo | Lens medía 430.9 px de alto frente a 401.8 px de las demás |
| 115 | 20:04 | Añadir `min-height: 0` a `.tarjeta__imagen`, `.imagen-producto` y `.imagen-producto--foto img` | La celda de Lens baja a 401.8 px y respeta `aspect-ratio: 4 / 5` |
| 116 | 20:05 | Verificar catálogo y playera visible | Los 21 marcos miden 401.8 px; Lens queda en 282 × 382 px sin imágenes rotas |

- **Tipo:** interfaz / catálogo
- **Descripción:** El usuario reportó que la camiseta del RC Lens Local se sobresalía respecto a las demás playeras de su fila. Se comprobó en el navegador que el marco de esa tarjeta medía 430.9 px de alto, mientras que el resto medía 401.8 px: la imagen natural de Lens es más alta (`1475 × 2000`) y su contenido forzaba la fila de la cuadrícula pese a la proporción `4 / 5` definida. No se modificó el archivo de imagen; se ajustó `public/css/estilos.css` con `min-height: 0` en el contenedor, el envoltorio y la etiqueta `<img>` para que la celda pueda respetar su proporción y `object-fit: contain` reduzca la prenda de forma proporcional. Verificación: los 21 marcos del catálogo quedan con la misma altura (401.8 px), la imagen de Lens se muestra dentro del marco en 305.4 × 385 px con la playera visible en aproximadamente 282 × 382 px, y no hay imágenes rotas. El ajuste es general y evita que cualquier otra imagen muy alta vuelva a deformar su fila.
- **Artefactos:** `public/css/estilos.css`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Publicar el cambio en `main`; pendientes el despliegue en VPS, credenciales SMTP reales y licencias de uso comercial de las imágenes.

### 2026-11-28 15:34 — Capa visual v2 aislada tras interruptor `TEMA_V2`

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 117 | 14:05 | Descartar la prueba previa y restaurar `main` | `estilos.css`, `catalogo.php` y `bitacora.md` vuelven a su estado original; diff guardado fuera del repo |
| 118 | 14:08 | Crear la rama `rediseno-v2` desde `main` | Sin merge ni push; `main` queda en `3b05a33` |
| 119 | 14:12 | Verificar sintaxis PHP y capturar base con `TEMA_V2=0` | 53 PHP sin errores; cinco rutas en 200 y HTML base guardado |
| 120 | 14:20 | Añadir el interruptor `TEMA_V2` y el selector de vistas | `cc2b6e4`; con `0` las cinco rutas siguen idénticas byte a byte |
| 121 | 14:26 | Normalizar las 21 imágenes para v2 | `cb46221`; 21 WebP de 1000×1000 con alfa y esquinas transparentes |
| 122 | 14:31 | Añadir tipografía local, CSS y JS del tema | `ef71ef9`; Barlow Condensed 700/800 bajo licencia OFL, sin dependencias externas |
| 123 | 14:44 | Crear las cinco vistas v2 | `ab1bf72`; catálogo con 21 tarjetas, ficha con vista previa y resumen de carrito corregido solo en v2 |
| 124 | 15:12 | Probar `TEMA_V2=1` | Cinco rutas en 200, 27 recursos estáticos en 200, 0 imágenes rotas y 0 errores de consola |
| 125 | 15:31 | Probar carrito → checkout → pago aprobado | Subtotal 2697, envío 99 y total 2796; pago confirmado; base restaurada después |
| 126 | 15:32 | Verificar CSRF y roles con el tema activo | CSRF inválido 419; cliente 403 en `/admin`, `/inventario` y `/logistica` |
| 127 | 15:33 | Comprobar responsive en 1366×768 y 390×844 | Cinco rutas sin desplazamiento horizontal ni imágenes rotas en ambos tamaños |
| 128 | 15:34 | Documentar el interruptor y la reversión | `README.md`, `claude.md` y esta entrada actualizados; sin merge ni push a `main` |

- **Tipo:** interfaz / rediseño aislado / documentación / verificación
- **Descripción:** El usuario pidió un rediseño visual temporal que no afectara el sitio actual ni `main`. Se restauró la prueba anterior aplicada directamente en `public/css/estilos.css` y `app/views/catalogo.php`, se guardó su diff en la carpeta temporal y se creó `rediseno-v2` desde `main`. La capa se controla con `TEMA_V2`: `.env.example` incluye `TEMA_V2=0`, `app/config/config.php` define la constante con valor por defecto `0` y registra un autoloader que solo con `1` antepone `app/v2/View.php` para elegir `app/views/v2/` cuando existe. `layout.php` añade condicionalmente `class="v2"`, el CSS/JS v2, el SVG de marca, los enlaces del pie y el contador del carrito; `helpers.php` usa las copias normalizadas de `public/assets/img/v2/` con caída a la original. Se generaron 21 WebP de 1000×1000 desde las imágenes originales sin editarlas, con `database/herramientas/normalizar_imagenes.php`; las tres de baja resolución (Liverpool, PSG e Inter) no se ampliaron y se listan en `public/assets/img/v2/baja-resolucion.txt`. La identidad v2 usa Barlow Condensed alojada localmente, paleta oscura con verde neón reservado a botón principal y precio, escenario con sombra para las playeras, tarjetas de liga con imagen, ficha con tallas tipo radio y vista previa en vivo, carrito en tarjetas y checkout con pasos. CSRF, roles, PDO y validación del servidor quedaron intactos; el funcionamiento sin JavaScript se conserva salvo la vista previa y el menú desplegable. Verificación final: `php -l` sin errores; con `TEMA_V2=0` las cinco rutas son byte a byte idénticas a la captura base (comparando hashes con el token CSRF normalizado); con `TEMA_V2=1` hay 21 tarjetas, 27 recursos en 200, flujo de pago correcto, CSRF 419, roles 403 y sin desplazamiento horizontal a 1366×768 ni a 390 px. Se restauró la base SQLite y se borraron los dos `.eml` generados por la prueba para no dejar datos de prueba.
- **Artefactos:** rama `rediseno-v2`, commits `cc2b6e4`, `cb46221`, `ef71ef9` y `ab1bf72`, `.env.example`, `app/config/config.php`, `app/core/helpers.php`, `app/views/layout.php`, `app/v2/View.php`, `app/views/v2/`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `public/fonts/`, `public/assets/img/v2/`, `database/herramientas/normalizar_imagenes.php`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El usuario debe revisar y aprobar antes de cualquier merge o push a `main`. Sin corregir: `camiseta-leverkusen-local.png` corresponde a VfB Stuttgart y la imagen de Bayern es modelo 2023/24; baja resolución: Liverpool, PSG e Inter.

### 2026-11-28 17:10 — Correcciones y portada ampliada del tema v2

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 129 | 16:35 | Restaurar `public/css/estilos.css` y `app/views/catalogo.php` desde `main` | Diff vacío; el diseño original sigue intacto |
| 130 | 16:42 | Añadir lista blanca de orden por precio en `CatalogoController.php` | `precio_asc` y `precio_desc`; valores inválidos ignorados |
| 131 | 16:48 | Rehacer el catálogo v2 | Chips de liga, búsqueda conservada, conteo con `count()` y stock con texto legible |
| 132 | 16:55 | Escalar Inter, Liverpool y PSG con Lanczos3 en v2 | Tres WebP ampliados ×1.71 (máximo 2×); 21 copias de 1000×1000 validadas |
| 133 | 17:00 | Ajustar botones, verde neón, ligas y tipografía | «Crear cuenta» con texto oscuro, «Ver detalle» en contorno, siete ligas con miniaturas de 104 px, `text-wrap: balance` |
| 134 | 17:03 | Rediseñar la portada y mover la vista previa | Hero con rotación de 4 s, demostración en vivo, marquee, «Colección 2026/27» y espalda teñida en la ficha |
| 135 | 17:05 | Verificar tema y seguridad | `TEMA_V2=0` idéntico en cinco rutas; 21 tarjetas, orden correcto, pago aprobado y rechazado, CSRF 419, roles 403 |
| 136 | 17:08 | Comprobar responsive y geometría | 1366×768 y 390×844 sin scroll horizontal; tres playeras secundarias sin solape; vista previa dentro del visual |
| 137 | 17:10 | Documentar y hacer commits parciales | Tres commits nuevos en `rediseno-v2`; sin merge ni push a `main` |

- **Tipo:** interfaz / catálogo / imágenes / documentación / verificación
- **Descripción:** El usuario pidió una nueva ronda de ajustes visuales sin tocar `main`. Se ejecutó el `git checkout main -- public/css/estilos.css app/views/catalogo.php` solicitado y se confirmó que no había diferencias. En `CatalogoController.php` se añadió una lista blanca para `?orden=precio_asc|precio_desc`: cualquier otro valor mantiene el orden histórico por `id`, sin inyección SQL. La vista v2 del catálogo sustituye el `<select>` de liga por chips, conserva la búsqueda, usa `count($productos)` y muestra el stock como «Últimas N piezas» (N ≤ 5), «N disponibles» (N > 5) o «Agotado». En `estilos-v2.css` el verde neón quedó reservado al botón principal y al precio, «Ver detalle» pasó a contorno/texto, «Crear cuenta» conserva texto oscuro, las siete ligas usan `repeat(7, 1fr)` con miniaturas de 104 px en escritorio y scroll-snap en móvil, y los títulos aplican `text-wrap: balance`; el texto de pago dice «Pago en línea (modo demo)». `normalizar_imagenes.php` incorpora Lanczos3 separable con alfa premultiplicado para ampliar únicamente las tres fotos de baja resolución (Inter, Liverpool y PSG) hasta un máximo de 2×; se regeneraron las 21 copias y se actualizó `baja-resolucion.txt`, sin modificar las imágenes originales ni el contenido de Leverkusen y Bayern. La portada v2 incorpora un hero protagonista de ~500 px con foco de color de equipo y texto gigante en contorno, tres playeras secundarias sin solape, rotación automática cada 4 segundos con fundido (pausa en hover, en foco y con `prefers-reduced-motion`; sin JS permanece la primera), demostración de personalización en vivo, marquee CSS de ligas pausable, sección «Colección 2026/27» entre Destacados y «Cómo funciona», y `--color-equipo` por tarjeta. La vista previa de personalización se movió dentro de `.detalle-producto__visual`, con espalda SVG teñida por el color dominante y nombre/dorsal escalados con `clamp()` y unidades `cqi`; los límites de 12 caracteres y 2 dígitos siguen validados en servidor. Verificación: 56 archivos PHP sin errores de sintaxis; con `TEMA_V2=0` las cinco rutas base son byte a byte idénticas a la captura original; con `TEMA_V2=1` hay 21 tarjetas, orden ascendente y descendente correcto, valor inválido ignorado, pago aprobado (subtotal 2697 + envío 99 = total 2796) y rechazado, CSRF inválido 419, cliente 403 en rutas de rol y sin desplazamiento horizontal a 1366×768 ni 390×844. La base SQLite se restauró y se retiraron los correos `.eml` generados por las pruebas.
- **Artefactos:** commits `01b7b6e`, `0aa23af` y `0205b68` en `rediseno-v2`, `app/controllers/CatalogoController.php`, `app/core/helpers.php`, `app/views/v2/`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `database/herramientas/normalizar_imagenes.php`, `public/assets/img/v2/`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El interruptor local quedó en `TEMA_V2=1` para que el usuario revise la vista; no se hizo merge ni push. Quedan pendientes las imágenes correctas de Leverkusen (la actual es VfB Stuttgart) y Bayern (modelo 2023/24), además de la aprobación del usuario para integrar el tema.

### 2026-11-28 20:10 - Portada de campañas, carrito, personalización en diálogo y checkout en tres pasos (v2)

| # | Hora | Actividad | Resultado |
|---|---|---|---|
| 138 | 18:20 | Añadir helpers de slug, logo de liga, espaldas e indicador de pasos | `app/core/helpers.php` y nuevo `app/v2/espaldas.php` con 21 configuraciones |
| 139 | 18:35 | Corregir carrito v2 | Imagen v2 visible, `display:grid` con resumen a la derecha, −/+ con `requestSubmit()`, «Quitar» igualado y enlace de encabezado como icono accesible |
| 140 | 18:55 | Rehacer la portada v2 | Banner de cuatro campañas exactas, sin marquee ni demostración; siete ligas con logo o texto de respaldo; destacados y colección sin repetir playeras |
| 141 | 19:10 | Rehacer la ficha v2 | `<dialog>` nativo con espalda real o SVG, vista previa en vivo y campos enviados solo al aplicar; respaldo `<details>` sin JS |
| 142 | 19:25 | Extender el normalizador a espaldas | Misma normalización al 84 % en `v2/espaldas/`; 21 frentes siguen en 1000×1000 con alfa |
| 143 | 19:45 | Añadir el checkout en tres pasos | Ruta nueva `/checkout/pago`, vista de pago y vista v2 de confirmación; aprobado al detalle, rechazado al paso 2 |
| 144 | 19:58 | Verificar sintaxis y flujo completo | 59 PHP sin errores; pago aprobado y rechazado, dirección inválida redirige, GET no cambia estados |
| 145 | 20:02 | Comparar con `main` en worktree temporal | Con `TEMA_V2=0`, cinco rutas byte a byte idénticas (CSRF normalizado) y ruta nueva redirige |
| 146 | 20:05 | Probar portada, diálogo y carrito en navegador | Cuatro diapositivas, flechas/puntos/teclado, Esc y «Aplicar», icono del carrito y sin errores de consola |
| 147 | 20:07 | Corregir altura del banner en móvil | A 390 px se colapsaba a 2 px; ahora mide 700 px y no recorta contenido |
| 148 | 20:09 | Comprobar responsive | 1366×768 sin desbordes y resumen a la derecha; 390×844 sin scroll horizontal y ligas con scroll-snap |
| 149 | 20:10 | Documentar y limpiar datos de prueba | `README.md`, `claude.md`, base restaurada y `.eml` borrados; worktree y servidor auxiliar retirados |

- **Tipo:** interfaz / checkout / documentación / verificación
- **Descripción:** El usuario pidió una nueva ronda dentro de `rediseno-v2`, sin tocar `main` ni los archivos originales `public/css/estilos.css` y `app/views/catalogo.php`. Se sustituyó la portada anterior por un banner de campañas de cuatro diapositivas («Personaliza tu jersey», «Esports», «Liga MX» y «Clásicos de Europa») a todo el ancho, con rotación cada 5 s, fundido, flechas, puntos accesibles, pausa en hover/foco y respeto a `prefers-reduced-motion`; sin JS queda visible la primera. «Compra por liga» usa `logo_liga_v2()`, que busca el logo en `public/assets/img/ligas/` y muestra el nombre en texto cuando no existe; hay siete tarjetas en fila y scroll-snap en móvil. `CatalogoController.php` excluye por id las playeras del banner de Destacados y de «Colección 2026/27». La ficha v2 cambió la vista previa antigua por un `<dialog>` nativo con la espalda de la prenda, campos de 12 caracteres y 2 dígitos, actualización en vivo y «Aplicar»; si no se aplica, los campos no se envían y sin JS se usan los mismos campos dentro de un `<details>`. La configuración visual por prenda vive en `app/v2/espaldas.php` y el normalizador ya procesa también `public/assets/img/espaldas/`; al no haber fotos entregadas se usa un SVG genérico teñido con el color del equipo. El carrito corrigió la ruta base de imágenes, el resumen en dos columnas, los botones −/+, el tamaño de «Quitar» y el enlace del encabezado (icono + contador con texto solo para lectores). El checkout quedó en tres pasos con indicador: dirección en `/checkout`, pago en la ruta nueva `/checkout/pago?direccion=ID` (que con `TEMA_V2=0` redirige al checkout) y confirmación en `pedido_detalle.php`; la pasarela simulada elige aprobar o rechazar dentro de la caja de demostración, la GET no escribe, el pago aprobado lleva al detalle con paso 3 y el rechazado conserva el carrito y vuelve al paso 2. Durante la revisión en navegador se detectó que el banner se colapsaba a 2 px a 390 px de ancho porque sus diapositivas son absolutas; se fijó una altura mínima de 700 px y se comprobó que el contenido cabe. Verificación final: 59 PHP sin errores; con `TEMA_V2=0` las cinco rutas base son byte a byte idénticas a un worktree de `main`; con `TEMA_V2=1` el flujo aprobado/rechazado, CSRF, roles, carrusel por teclado, diálogo y envío condicional funcionan, sin errores de consola ni desplazamiento horizontal a 1366×768 o 390×844. Se restauró la SQLite previa, se borraron los `.eml` de prueba y se retiraron el worktree y el servidor auxiliar del puerto 8001.
- **Artefactos:** `app/core/helpers.php`, `app/v2/espaldas.php`, `app/controllers/CatalogoController.php`, `app/controllers/PedidosController.php`, `public/index.php`, `app/views/v2/inicio.php`, `app/views/v2/producto.php`, `app/views/v2/carrito.php`, `app/views/v2/checkout.php`, `app/views/v2/checkout/pago.php`, `app/views/v2/pedido_detalle.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `database/herramientas/normalizar_imagenes.php`, `public/assets/img/ligas/.gitkeep`, `public/assets/img/espaldas/.gitkeep`, `public/assets/img/v2/espaldas/.gitkeep`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El interruptor local sigue en `TEMA_V2=1` para revisión. Faltan los siete logos de ligas y las fotos de espalda; mientras tanto se usan los respaldo de texto y SVG. Sin merge ni push a `main`: se requiere aprobación expresa del usuario. Siguen pendientes las imágenes correctas de Leverkusen (VfB Stuttgart) y Bayern (modelo 2023/24).

### 2026-11-29 — Sustituir el hero v2 por el carrusel de banners aprobado
- **Tipo:** interfaz / documentación / verificación
- **Descripción:** El usuario pidió reemplazar por completo el hero de `app/views/v2/inicio.php` con las cuatro diapositivas de la referencia aprobada, copiando el CSS de `.slide` y sus variantes sin reinterpretar tamaños, degradados ni tipografías. Se creó `app/v2/banners.php` con los textos exactos, variables CSS, medidas reales de las imágenes y resolución del enlace por nombre de liga mediante consulta preparada; si falta una imagen se omite la diapositiva y se anota en un comentario HTML. Las cuatro fotos se copiaron sin modificar de `"Banners sportvibes/referencia/banners-referencia/"` a `public/assets/img/banners/`; la carpeta entregada sigue siendo solo de lectura y el sitio nunca apunta a `referencia/`. La nueva portada apila las diapositivas en `grid-area: 1 / 1`, tiene un único `<h1>` oculto, `<h2>` por diapositiva, `aria-hidden`/`inert` en las inactivas, `fetchpriority="high"` en la primera y `loading="lazy"` en las demás, y mueve las tres ventajas a una franja delgada fuera del banner. `public/css/estilos-v2.css` incorpora el diseño de la referencia con alcance `body.v2`, incluida la variante «completa» de personalización y el degradado diagonal/móvil de Esports. `public/js/app-v2.js` gestiona fundido de 600 ms, rotación cada 5 s, flechas, puntos de 30 px, teclado, swipe, pausa en hover/foco y `prefers-reduced-motion`. Verificación: todos los PHP sin errores de sintaxis; con `TEMA_V2=0` las cinco rutas base son byte a byte idénticas a un worktree de `main`; con `TEMA_V2=1` se comprobaron las cuatro diapositivas, igual altura, enlaces resueltos, NBSP en «Ligue 1», atributos de carga, teclado, puntos, swipe, pausa, fallback sin JS y ausencia de desplazamiento horizontal a 1346 px y 390 px, sin errores de consola. Se documentó el cambio en `README.md` y `claude.md`.
- **Artefactos:** `app/v2/banners.php`, `app/views/v2/inicio.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `public/assets/img/banners/01-liga-mx.png`, `public/assets/img/banners/02-europa.png`, `public/assets/img/banners/03-esports.png`, `public/assets/img/banners/04-personaliza.png`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin corregir, por decisión del usuario: `04-personaliza.png` mide 1173 × 293 px y parece generada con IA; los banners de Liga MX y Europa muestran clubes fuera del catálogo; las fotos de jugadores requieren licencia antes de publicar. El interruptor local sigue en `TEMA_V2=1` para revisión. Sin merge ni push a `main` sin aprobación expresa.

### 2026-11-30 - Sustituir playeras, añadir La Liga y espaldas reales
- **Tipo:** catálogo / base de datos / inventario / documentación / verificación
- **Descripción:** A petición del usuario se sustituyeron cuatro frentes y se añadió La Liga, manteniendo tres equipos por liga. Flamengo conserva el id 7 con foto nueva; id 13 pasa de Borussia Dortmund Visitante a Borussia Dortmund Local; id 14 pasa de Bayer Leverkusen Local a Stuttgart Local; id 20 pasa de Palmeiras Visitante a Bahia Local; se añaden Barcelona Local, Betis Local y Real Madrid Visitante con ids 22–24 en la liga 7 (La Liga) y categoría 7 (Fútbol español). El catálogo queda en 24 productos y 8 ligas. Se añadió `productos.imagen_espalda`, con fallback a la deducción por slug desde `productos.imagen`; se copiaron 24 espaldas reales a `public/assets/img/espaldas/` y se normalizaron a 750×1000. `database/herramientas/normalizar_imagenes.php` ahora genera frentes de 1000×1000 y espaldas de 750×1000, con prenda al 84 % y Lanczos3 separable. Se creó `database/herramientas/actualizar_catalogo_2026_11_30.php` para actualizar la SQLite local sin perder pedidos ni existencias; se aplicó sobre la base viva (6 pedidos conservados) y se regeneró `database/migracion_datos.sql`. `app/core/helpers.php` añade colores de Barcelona, Betis, Real Madrid, Stuttgart y Bahia y `imagen_espalda_v2()` prefiere el archivo guardado en BD; `app/v2/espaldas.php` incluye las 24 espaldas con colores y posiciones calibradas; `app/views/v2/producto.php` usa la espalda guardada. `app/views/v2/inicio.php` y `app/views/v2/catalogo.php` incluyen La Liga; `public/css/estilos-v2.css` usa 8 columnas para las tarjetas de liga; `InventarioController::guardar()` y `inventario_crear.php` permiten capturar frente, espalda y variante. `README.md`, `claude.md` y `docs/FUENTES_IMAGENES.md` documentan 24 productos, 8 ligas y 24 espaldas. Verificación: 61 PHP sin errores, semillas idempotentes con 8 ligas, 24 productos y 120 filas de inventario, 4 diapositivas, 3 productos de La Liga, orden ascendente/descendente correcto, personalización y diálogo funcionando, sin errores de consola ni desplazamiento horizontal a 1097 px. Se añadieron `Banners sportvibes/` y `Logos sportvibes/` a `.gitignore`.
- **Artefactos:** `database/schema.sql`, `database/schema.sqlite.sql`, `database/seed.sql`, `database/seed.sqlite.sql`, `database/inicializar.php`, `database/herramientas/actualizar_catalogo_2026_11_30.php`, `database/migracion_datos.sql`, `app/core/helpers.php`, `app/v2/espaldas.php`, `app/views/v2/producto.php`, `app/views/v2/inicio.php`, `app/views/v2/catalogo.php`, `app/controllers/InventarioController.php`, `app/views/inventario_crear.php`, `app/views/inventario.php`, `public/css/estilos-v2.css`, `public/assets/img/camiseta-*`, `public/assets/img/espaldas/`, `public/assets/img/ligas/`, `public/assets/img/v2/`, `README.md`, `claude.md`, `docs/FUENTES_IMAGENES.md`, `.gitignore`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El interruptor local sigue en `TEMA_V2=1` para revisión. Sin merge ni push a `main` sin aprobación expresa. Siguen pendientes las imágenes correctas de Leverkusen (VfB Stuttgart) y Bayern (modelo 2023/24), además de la licencia de las fotos de jugadores de los banners.

### 2026-12-02 - Ajustes del catálogo y banner de personalización (v2)

- **Tipo:** interfaz / catálogo / verificación / documentación
- **Descripción:** Se ajustó únicamente la parte superior del catálogo: se quitó la etiqueta «Tienda», se añadió el subtítulo «Encuentra el jersey de tu liga favorita y personalízalo con tu nombre y dorsal.», se eliminó el contador «24 prendas» y se retiró la palabra «Buscar» fuera del recuadro. Se corrigieron las variables `liga_activa`, `busqueda` y `orden_activo`, y el `use` del closure que genera las URL de filtros; con ello los chips de liga y el orden por precio vuelven a navegar. En `app/v2/banners.php` y `public/css/estilos-v2.css` el banner «Personaliza tu jersey» pasó a la composición de la referencia: imagen a sangre completa, degradado desde `#111726`, texto superpuesto a la izquierda, borde `#293040`, tipografía Commissioner para etiqueta y descripción, y botón «Personalizar ahora» con icono `edit`. En móvil la imagen conserva su flujo normal con proporción 4:3 y degradado vertical. La URL de imagen de la referencia de Stitch redirige a inicio de sesión de Google, por lo que se mantiene la imagen local `public/assets/img/banners/04-personaliza.png`, de 1376×768. Verificación: PHP sin errores de sintaxis; con el navegador se comprobó la diapositiva 4 activa, sin errores de consola, 440 px de alto en escritorio y contenido dentro de 390 px en la prueba móvil.
- **Artefactos:** `app/views/v2/catalogo.php`, `app/views/v2/inicio.php`, `app/v2/banners.php`, `public/css/estilos-v2.css`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambios publicados solo en `rediseno-v2`. Si el usuario entrega el archivo de la nueva imagen, se sustituye `04-personaliza.png` y se recalibran `--pos` y el recorte.

### 2026-12-02 - Nueva imagen del banner de Europa y del apartado de colecciones (v2)

- **Tipo:** interfaz / imágenes / documentación / verificación
- **Descripción:** A petición del usuario se sustituyó la imagen del banner «Europa» por `"Banners sportvibes/banner prueba europa.jpg"` y la del apartado «Colección 2026/27» por `"Imagenes Sportvibes/equipaciones.jpg"`. Ambas se convirtieron a WebP con `database/herramientas/convertir_imagenes_2026_12_02.php` (GD, sin tocar los originales): el banner queda en 1920×1072 y 285 KB, y la colección en 1128×1400 y 159 KB, frente a los 2.8 MB y 612 KB de los PNG anteriores. En `app/v2/banners.php` el banner de Europa usa `02-europa.webp`, fondo `#021234`, glows azules, `--foto-ancho: 100%`, degradado `18%`/`62%` y `object-position: 65% 45%`; en `public/css/estilos-v2.css` se aplica la misma composición a sangre completa que a «Personaliza tu jersey», con una sola columna de texto. La imagen de colecciones se ajustó a `aspect-ratio: 1 / 1` para mostrar el encuadre completo sin recortes verticales y el `alt` pasa a «Equipaciones de la colección 2026/27». Verificación: PHP sin errores; en navegador cargan `02-europa.webp` (1920×1072) y `coleccion-grupal-2026.webp` (1128×1400), la diapositiva de Europa mide 906×440 px con texto de 600 px, la colección 404×404 px en escritorio y 280×280 px en la prueba de 390 px, sin errores de consola ni desbordes en esas secciones.
- **Artefactos:** `app/v2/banners.php`, `app/views/v2/inicio.php`, `public/css/estilos-v2.css`, `public/assets/img/banners/02-europa.webp`, `public/assets/img/coleccion-grupal-2026.webp`, `database/herramientas/convertir_imagenes_2026_12_02.php`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambios publicados solo en `rediseno-v2`. Los archivos entregados en `"Banners sportvibes/"` e `"Imagenes Sportvibes/"` siguen sin versionarse.

### 2026-12-02 - Encuadre del banner de Europa y equilibrio de la colección (v2)

- **Tipo:** interfaz / imágenes / verificación / documentación
- **Descripción:** El usuario pidió adaptar mejor la imagen del banner de Europa y ampliar la de la colección para que se vieran todos los jugadores, equilibrando el texto. El banner de Europa dejó la composición a sangre completa (que recortaba el 34 % de la altura de una foto de 1920 × 1072 en un marco de 1200 × 440) y volvió al esquema lateral: `--foto-ancho: 66%`, `--fade-1: 8%`, `--fade-2: 42%`, `--opaco: 100%` y `--pos: 50% 50%`, sin la regla `grid-template-columns: 1fr` ni el `inset: 0` que forzaban el ancho completo. En 1200 px de contenido la foto queda en 791 × 438 (proporción 1,81 frente a 1,79 del original), de modo que se ve prácticamente entera (solo se recorta el 1 % del ancho) y el degradado apenas cubre el borde izquierdo; el texto se mantiene sobre fondo sólido y solo el titular grande toca la zona fundida. La sección «Colección 2026/27» pasó a `grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr)`, `aspect-ratio: 4 / 5` en lugar de `1 / 1` (la foto es 1128 × 1400, así que el recorte baja del 19 % al 0,3 % y no se cortan las cabezas), y se reequilibró el texto: titular `clamp(2.9rem, 4.7vw, 4.2rem)`, descripción a `1.3rem`, etiqueta a `1rem` con `letter-spacing`, y una lista de tres ventajas (nombre y dorsal personalizados, tallas CH a XXG, envío a todo México) separada por una línea, con botón más grande. En una columna (≤ 900 px) la imagen se limita a 420 px de ancho para que no invada la tarjeta. Verificación: PHP sin errores; con el navegador, a 1440 px la colección mide 1200 × 713 con foto de 519 × 648 y texto de 405 px de alto, a 1280 px 507 × 634, a 768 px 420 × 525; el banner de Europa mide 791 × 438 a 1440/1900 px y 344 × 193 en móvil; no hay desbordes ni desplazamiento horizontal de 390 a 1900 px y la consola queda sin errores. No se modificaron los otros banners, `public/css/estilos.css`, `app/views/catalogo.php` ni el comportamiento con `TEMA_V2=0`.
- **Artefactos:** `public/css/estilos-v2.css`, `app/v2/banners.php`, `app/views/v2/inicio.php`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambios publicados solo en `rediseno-v2`. El encuadre del banner puede requerir otro ajuste fino de `--pos` si el usuario detecta que algún jugador queda tapado por el degradado.

### 2026-12-02 - Nuevo inicio de sesión v2 con el diseño aprobado

- **Tipo:** interfaz / acceso / verificación / documentación
- **Descripción:** El usuario entregó el HTML del nuevo inicio de sesión (tarjeta centrada, etiqueta «Bienvenido de nuevo», título, correo, contraseña con botón de mostrar/ocultar, pie con «Crea una aquí» y cuentas de demostración con autocompletado) y pidió aplicarlo. Se creó `app/views/v2/login.php`, que conserva el `POST` a `/login`, el campo CSRF, los nombres `correo` y `clave`, el valor previo con `old('correo')` y los enlaces a `/recuperar` y `/registro`; el formulario ya no se bloquea en el cliente. Las cinco cuentas sembradas (cliente, administrador, inventario, logística y soporte) se listan como botones con `data-correo`/`data-clave`; al pulsarlos rellenan los campos y dejan el foco en «Entrar». El botón `data-ver-clave` alterna el tipo del campo, cambia el icono entre `visibility` y `visibility_off` y actualiza `aria-pressed` y `aria-label`. En `public/js/app-v2.js` se añadió el bloque del inicio de sesión y el generador genérico de «Ver» ahora omite los campos dentro de `[data-clave-campo]` para no duplicar el botón; en `public/css/estilos-v2.css` se añadieron las reglas `body.v2 .acceso*` con las medidas del diseño: tarjeta de 448 px, fondo `#141b2a`, borde `#293040`, radio de 20 px, titular de 36 px en escritorio y 28 px en móvil, campos de 15 px con foco verde, botón `#C8FF3D` con hover `#99B658` y bloque de cuentas demo en `#111726` con chevron que gira al abrirse. Verificación: `php -l` y `node --check` sin errores; 5 cuentas demo, un solo botón de contraseña (0 `.clave-toggle` genéricos), autocompletado correcto, `POST` con credenciales erróneas muestra «Correo o contraseña incorrectos.» y conserva el correo; a 1440 px la tarjeta mide 448 × 440, a 768 px 448 × 440 y a 390 px 345 × 408, sin desbordes ni desplazamiento horizontal y sin errores de consola; `/registro` conserva sus dos botones «Ver». La vista original `app/views/login.php` no se modificó, por lo que con `TEMA_V2=0` todo sigue igual.
- **Artefactos:** `app/views/v2/login.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. Si el usuario quiere que la lista muestre correo y contraseña en texto, se añaden como segunda línea de cada cuenta demo.

### 2026-12-02 - Nuevo registro de cuentas v2 con el diseño aprobado

- **Tipo:** interfaz / acceso / verificación / documentación
- **Descripción:** El usuario entregó el HTML del nuevo registro de cuentas y pidió aplicarlo con el mismo lenguaje visual del inicio de sesión. Se creó `app/views/v2/registro.php`: tarjeta centrada con etiqueta «Únete a SportVibes», título «Crear cuenta», introducción, cuatro campos (nombre completo, correo, contraseña y confirmación con botón propio de mostrar/ocultar), botón «Crear mi cuenta» y pie con «Inicia sesión». La vista conserva el `POST` a `/registro`, el campo CSRF, los nombres `nombre`, `correo`, `clave` y `confirmacion`, las restricciones `required`, `maxlength="100"` y `minlength="8"`, los valores previos con `old('nombre')` y `old('correo')` y los `autocomplete` (name, email y new-password). En `public/js/app-v2.js` el bloque de acceso se generalizó: cada botón `data-ver-clave` alterna únicamente su propio campo usando `closest('.acceso__clave')`, con `data-etiqueta` para el texto accesible («contraseña» y «confirmación de contraseña»), y el autocompletado de cuentas demo del login sigue funcionando y restablece el estado del botón; la validación en vivo de coincidencia ahora inserta su mensaje después del contenedor `[data-clave-campo]` para que no rompa el `display:flex` del campo. Se reutilizan las reglas `body.v2 .acceso*` del login, sin CSS nuevo. Verificación: `php -l` y `node --check` sin errores; 4 campos y 2 botones de contraseña independientes (0 `.clave-toggle` genéricos), mensaje «Las contraseñas no coinciden.» fuera del contenedor flex, envío con contraseña corta muestra «La contraseña debe tener al menos 8 caracteres y coincidir con la confirmación.» y conserva nombre y correo; tarjeta de 448 × 577 en escritorio y 359 × 563 a 390 px, sin desbordes ni desplazamiento horizontal; el login conserva 1 botón y el autocompletado. La vista original `app/views/registro.php` no se modificó, por lo que con `TEMA_V2=0` todo sigue igual.
- **Artefactos:** `app/views/v2/registro.php`, `app/views/v2/login.php`, `public/js/app-v2.js`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. No se creó ninguna cuenta de prueba: la base de datos queda intacta.

### 2026-12-02 - Nueva bandeja de notificaciones v2 con el diseño aprobado

- **Tipo:** interfaz / notificaciones / verificación / documentación
- **Descripción:** El usuario entregó el HTML de la bandeja de notificaciones y pidió aplicarlo. Se creó `app/views/v2/notificaciones.php`: etiqueta «Bandeja», título «Notificaciones» con contador («N sin leer» o «Al día»), botón «Marcar todas como leídas», chips de filtro (Todas, Sin leer, Pedidos, Soporte) y tarjetas con icono de 44 px, tipo y fecha en tipografía mono, punto verde para las no leídas, asunto en mayúsculas, mensaje y acciones «Ver pedido» (solo si la notificación tiene `pedido_id`) y «Marcar como leída». Las tarjetas leídas usan fondo `#111726`, borde `#293040`, icono atenuado y la etiqueta «Leída». El marcado individual conserva el `POST` a `/notificaciones/{id}/leida` con CSRF. Para el marcado masivo se añadió `NotificacionesController::marcarTodas()`, que actualiza solo las notificaciones no leídas del usuario autenticado, y la ruta `POST /notificaciones/leidas` en `public/index.php`; el formulario de la cabecera envía CSRF y el botón queda deshabilitado cuando no hay pendientes. En `public/css/estilos-v2.css` se añadieron 201 líneas con las reglas `body.v2 .notif*` y `body.v2 .notif-card*` (panel de 1024 px, tarjetas de 20 px de radio y 24 px de relleno, titular de 36/28 px, asunto de 24 px, chips de 12 px y botones de 16/13 px). En `public/js/app-v2.js` se añadió el filtrado por `data-filtro` con `data-leida` y `data-categoria`, estado `aria-pressed` y aviso cuando no hay resultados. Verificación: `php -l` y `node --check` sin errores; con la cuenta de cliente hay 19 tarjetas (18 sin leer y 1 leída) y los filtros muestran 18, 17 y 2 según corresponda; «Marcar todas» responde con «Al día», deshabilita el botón y deja las 19 tarjetas como leídas; «Marcar como leída» individual funciona y el contador baja a 17; después de las pruebas la base local se restauró a sus 18 notificaciones sin leer originales. Medidas: a 1440 px el panel mide 1024 px, el titular 36 px, el asunto 24 px, la tarjeta 1024 × 208 px con 24 px de relleno y radio de 20 px, y el icono 44 × 44 px; a 390 px el panel mide 345 px, el titular 28 px y las tarjetas se apilan en una columna, sin desbordes internos ni errores de consola. El encabezado compartido del sitio, ya existente, aún desborda unos 76 px a 375 px cuando hay sesión iniciada por el menú de usuario; no se modificó porque queda fuera de esta vista. La vista original `app/views/notificaciones.php` no se tocó, así que con `TEMA_V2=0` todo sigue igual.
- **Artefactos:** `app/views/v2/notificaciones.php`, `app/controllers/NotificacionesController.php`, `public/index.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. Si el usuario quiere el marcado como leído sin recargar la página, se puede convertir en una petición `fetch` con actualización local de las tarjetas y del contador.

### 2026-12-02 - Corrección de las etiquetas HTML visibles en la bandeja v2

- **Tipo:** interfaz / notificaciones / verificación
- **Descripción:** El usuario reportó que en las tarjetas de notificaciones aparecían las etiquetas `<p>` y `<strong>` como texto. La causa es que `notificaciones.mensaje` guarda HTML básico para el correo y la vista lo escapaba completo con `e()`/`nl2br()`. En `app/views/v2/notificaciones.php` el mensaje ahora se convierte a texto plano antes de escaparlo: se sustituyen `<p>` y `<br>` por un espacio, se eliminan el resto de etiquetas con `strip_tags()`, se decodifican las entidades HTML y se colapsan los espacios repetidos. Así la tarjeta muestra «Hola Cliente Demo: Tu pedido SV-… fue confirmado por un total de …» sin ninguna etiqueta. Verificación: `php -l` sin errores; las 19 tarjetas quedan sin `<`/`<strong>` visibles ni entidades sueltas, y las notificaciones de cambio de estado conservan el número de guía. La vista original `app/views/notificaciones.php` no se modificó, por lo que con `TEMA_V2=0` el comportamiento (incluido este defecto) sigue igual.
- **Artefactos:** `app/views/v2/notificaciones.php`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; el arreglo queda solo en `rediseno-v2`. Si se quiere corregir también la bandeja original, se aplica el mismo tratamiento en `app/views/notificaciones.php` en una ronda aparte.

### 2026-12-02 - Nueva vista del carrito v2 con el diseño aprobado

- **Tipo:** interfaz / carrito / verificación / documentación
- **Descripción:** El usuario entregó el HTML del carrito y pidió aplicarlo. Se reescribió `app/views/v2/carrito.php` con la composición de dos columnas (lista de 2/3 y resumen de 1/3, 32 px de separación), encabezado «Tu selección» + «Mi carrito» y enlace «Seguir comprando» con icono. Cada artículo es una tarjeta de 20 px de radio y borde `#293040`: miniatura de 96 × 96 px con la foto real, chip de talla en mono, liga del producto, nombre, precio unitario, personalización («Nombre · #10» o «Sin personalizar»), subtotal en verde y controles de cantidad (− / valor / +) y «Quitar» con icono. El resumen muestra «N artículos», subtotal, envío fijo, total en 36 px y el botón «Finalizar compra» con flecha, más la nota de envío rastreable. Se conservan el `POST` con CSRF de `/carrito/actualizar` y `/carrito/quitar`, los campos `producto_id`, `talla_id` y `carrito_id`, y el envío automático de `data-cantidad-form`; el botón «Actualizar» sigue oculto solo cuando hay JavaScript. El estado vacío pasó a una tarjeta centrada con icono, mensaje y botón al catálogo. En `public/css/estilos-v2.css` se sustituyó el bloque `body.v2 .carrito*` por 280 líneas que replican las medidas del diseño (titular de 36/28 px, tarjeta de 146 px de alto en escritorio, precio de 24 px, resumen de 389 px) y se añadieron reglas para los avisos. En `app/views/layout.php` los avisos de `TEMA_V2=1` ahora llevan icono, texto y botón de cierre (con el HTML original intacto cuando `TEMA_V2=0`), y `public/js/app-v2.js` los oculta al pulsar la X. Para mostrar la liga se añadió `l.nombre AS liga` con `LEFT JOIN ligas` en `CarritoController::obtenerItems()`. Al probar la suma de artículos se detectó que `CarritoController::agregar()` creaba una fila nueva por cada adición en SQLite porque comparaba `COALESCE(dorsal, -1)` (entero) contra un parámetro de texto; se cambió a `COALESCE(CAST(dorsal AS CHAR), '')`, que funciona igual en SQLite y MySQL. Verificación: `php -l` y `node --check` sin errores; con la cuenta de cliente el carrito muestra 1 artículo (Cruz Azul Visitante, talla M, 3 piezas), liga Liga MX, subtotal $2,697.00 MXN y total $2,796.00 MXN; agregar la misma prenda fusiona la fila (3 → 4) y el aviso «Agregaste Camiseta Cruz Azul Visitante al carrito.» aparece con icono y botón de cierre; −/+ actualizan la cantidad y el resumen; el estado vacío se comprobó retirando y restaurando la fila. Medidas: a 1440 px el artículo mide 779 × 146 px con miniatura de 96 px, el resumen 389 × 323 px y el titular 36 px; a 375 px el artículo mide 345 × 307 px, la miniatura 96 px, los controles se apilan debajo del total, el aviso mide 345 × 78 px y no hay desbordes dentro del carrito ni del aviso. El menú de usuario del encabezado compartido sigue desbordando a 375 px (problema previo, ajeno a esta vista). La base local quedó con la fila original de 3 piezas y la vista original `app/views/carrito.php` no se tocó.
- **Artefactos:** `app/views/v2/carrito.php`, `app/controllers/CarritoController.php`, `app/views/layout.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. La corrección de fusión de artículos también aplica con `TEMA_V2=0` porque vive en el controlador.

### 2026-12-02 - Estudio 3D interactivo en la ficha de producto v2

- **Tipo:** interfaz / catálogo / personalización / verificación / documentación
- **Descripción:** El usuario entregó el HTML de un «Estudio 3D» y pidió aplicarlo como prueba sobre las prendas reales. Se reescribió `app/views/v2/producto.php` con la composición de dos columnas: a la izquierda el escenario del visor y a la derecha la información y el formulario. El escenario (cuadrado, fondo `#111726` con cuadrícula de estadio y resplandor verde) muestra la pastilla «Gira en 3D», otra con el lado visible y los grados (`FRENTE · 0°`), un foco radial que sigue al cursor y la barra inferior con los controles Frente, Espalda, Auto-giro, Zoom y reiniciar. La prenda es un `div` con `transform-style: preserve-3d` y dos caras con `backface-visibility: hidden`: el frente y la espalda reales (con respaldo al frente si el producto no tiene espalda). La capa de nombre y dorsal vive dentro de la cara trasera y hereda de `configuracionEspaldaV2()`/`colorEquipoV2()` el color del texto, las posiciones `--nombre-y`/`--dorsal-y`, los tamaños en `cqi` y la curvatura. La columna derecha conserva la etiqueta liga · categoría, el título, la descripción, el precio y el formulario real a `/carrito/agregar` con CSRF y los campos `producto_id`, `talla_id`, `cantidad`, `nombre_personalizado`, `dorsal` y `fuente_personalizada`. El formulario tiene dos pestañas («Talla y compra» y «Personalizar»): la primera con las tallas reales, existencias, rotuladas en la pastilla de stock («N disponibles en X»), y el contador de cantidad con −/+; la segunda con los campos nombre (máximo 12) y dorsal (solo dígitos, máximo 2), cuatro estilos de tipografía (Clásico, Moderno, Impacto y Atigrado → Barlow Condensed, Oswald, Anton y Bebas Neue), la tarjeta de resumen («Personalizado: LEO #10» y «Tipografía Moderno») con botón para quitar y la nota de validación del servidor. El botón final muestra el total en vivo con `dinero()` («Agregar al carrito — $2,697.00 MXN»), sin el sobreprecio de $150 del pegado porque el backend no lo cobra. En `public/css/estilos-v2.css` se añadieron 331 líneas con las reglas `body.v2 .estudio*` y `body.v2 .jersey3d*` (rejilla 1.4fr/1fr, escenario 1:1, jersey de 430 px de alto, pestañas, tallas de 5 columnas con ancho máximo de 520 px, stepper, fuentes, resumen y botón verde) y sus medios de 900, 640 y `prefers-reduced-motion`. En `public/js/app-v2.js` se añadieron 341 líneas: arrastre con puntero y captura tolerante a punteros sintéticos, rotación de 0,55° por píxel, foco que sigue al cursor, auto-giro con `requestAnimationFrame` (0,6° por cuadro), zoom a 1.35, botones Frente/Espalda/Reiniciar, teclado (flechas ±15°, Home/End), pestañas con `aria-selected`/`tabindex`/`hidden` (al abrir «Personalizar» gira a 180°), sincronización de existencias y máximo de cantidad con la talla, contador, capa de nombre/dorsal en vivo con filtrado de dígitos y mayúsculas, selector de tipografía que actualiza la variable CSS y el resumen, y botón para quitar la personalización. Sin JavaScript se ven ambas pestañas y el formulario sigue funcionando. Verificación: `php -l` y `node --check` sin errores; los productos 1 (América), 9 (Gen.G) y 24 (Real Madrid) cargan el frente v2 de 1000 × 1000 y la espalda de 750 × 1000, con colores de texto `#0b1a3a`, `#0b1a3a` y `#ffffff`; Espalda deja `rotateY(180deg)`, Frente vuelve a 0°, el auto-giro avanza y se detiene al pulsarlo de nuevo, el zoom aplica `scale(1.35)` y el reinicio devuelve todo; las flechas y Home/End giran y cambian la etiqueta del lado; «Personalizar» oculta el panel de compra, gira a 180° y `aria-selected`/`tabindex` se alternan con el teclado; escribir «leo» y «1a0» produce `LEO` y `10`, la capa y el resumen aparecen, Oswald cambia la familia computada y el resumen a «Tipografía Moderno», y «Quitar» limpia campos, capa y resumen; la cantidad se limita a las existencias de la talla (7 en CH, 5 en XG) y el total pasa a `$2,697.00` con 3 piezas; un envío real con talla M, 2 piezas, «leo · #10» y Oswald llegó al carrito (2 artículos, 5 piezas, $4,594.00) y después se restauró la fila original (id 3, producto 2, talla 2, 3 piezas). Medidas: a 1440 px el escenario mide 681 × 681 px y la prenda 323 × 430 px; a 1024 px se mantienen dos columnas con 531 × 531 y 292 × 389; a 768 px pasa a una columna con 693 × 519; a 390 px el escenario mide 345 × 480 y la prenda 225 × 300; a 320 px, 280 × 480 y 225 × 300. En todos los anchos la prenda no se solapa con las barras superior e inferior ni hay desbordes dentro del estudio, y la consola queda sin errores. El desbordamiento horizontal del encabezado a 375 px sigue siendo el problema previo del menú de usuario, ajeno a esta vista.
- **Artefactos:** `app/views/v2/producto.php`, `public/css/estilos-v2.css`, `public/js/app-v2.js`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. La ficha original `app/views/producto.php` no se tocó, así que con `TEMA_V2=0` la página sigue igual.

### 2026-12-03 - Gráficas del reporte mensual v2 con datos reales

- **Tipo:** interfaz / reportes / datos / verificación / documentación
- **Descripción:** El usuario entregó el HTML de un reporte con tres gráficas (ingresos por día en barras SVG, top 5 de productos y pedidos por estado) y pidió aplicarlo conectado a datos reales. La imagen de referencia adjunta no se pudo abrir porque el modelo no admite imágenes, así que el diseño se trasladó desde el HTML. `app/views/v2/reportes_completo.php` reproduce la composición (migas, selector de periodo, tarjeta de ingresos con total y pastilla del pico, top 5 con barras y pedidos por estado con leyenda) y consume `app/core/DatosReporte.php`, que ejecuta `python/graficas_datos.py` y normaliza el JSON. `graficas_datos.py` se reescribió para leer la base de `.env` con `cargar_configuracion()/validar_mes()/conectar()` de `reporte_ventas.py`, consultar solo `SELECT`, emitir UTF-8 y validar el mes; `dias_en_mes` sale de `calendar.monthrange` y el eje Y se calcula con el máximo real (1, 2, 4, 5, 8 o 10 × potencia de diez), no con el tope fijo del HTML. `AdminController::reportes()` deja de generar los PNG, exige `TEMA_V2` (con `0` redirige a `/admin`), valida el mes con `checkdate` y ofrece los meses con pedidos; `DatosReporte` guarda 60 s la respuesta en el temporal. El `tailwind.config` de `layout.php` añade `success`, `warning`, `error`, `primary-container`, `on-*`, `fontSize` y transiciones para que las barras tomen color; el bloque nuevo de `public/js/app-v2.js` cambia de mes con `requestSubmit()` y actualiza la pastilla del pico o del día al pasar el cursor o enfocar una barra. Se añadieron `python/requirements.txt` y el apartado de instalación en `README.md`; `PYTHON_BIN` queda documentado en `.env.example` y su valor por omisión es `python3` fuera de Windows. Verificación: `php -l`, `node --check` y `py_compile` sin errores; 2026-12 suma $6,088.00 con 2 días de venta y pico del día 3 ($3,094.00), 2026-11 suma $8,787.00 con pico de $4,693.00 (eje hasta $5,000), 2026-13 vuelve a 2026-12 y 2026-10 muestra ceros con «Sin pedidos»; 3 estados en diciembre (Pagado 3, Enviado 1, Entregado 2) y 2 en noviembre; sin desplazamiento horizontal a 390, 1200 y 1440 px (tarjeta de 345 px en móvil y 1200 px en escritorio) y sin errores de consola; con `TEMA_V2=0` `/admin/reportes` responde 302 a `/admin`. No se tocaron `public/css/estilos.css` ni las vistas originales, y el panel `/admin` sigue usando `ReporteGraficas`.
- **Artefactos:** `app/views/v2/reportes_completo.php`, `app/core/DatosReporte.php`, `python/graficas_datos.py`, `python/requirements.txt`, `python/README.md`, `.gitignore`, `app/controllers/AdminController.php`, `app/config/config.php`, `app/views/layout.php`, `public/js/app-v2.js`, `public/css/estilos-v2.css`, `.env.example`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin merge ni push a `main`; cambio publicado solo en `rediseno-v2`. Queda pendiente comparar pixel a pixel con la imagen de referencia y, si el usuario la vuelve a describir, ajustar textos o proporciones. La caché de 60 s puede mostrar una venta recién registrada con un minuto de retraso.

### 2026-12-03 - Unificación del repositorio en `main` y política de colaboradores

- **Tipo:** repositorio / despliegue / documentación / seguridad
- **Descripción:** A petición del usuario se consolidó todo el proyecto en `main`, que queda como única rama local y remota para simplificar la subida al VPS. **Este registro se escribió antes de borrar las versiones** y reúne las instrucciones para deshacer cada paso.
- **Estado previo (para reversión):**
  - `main` local y `origin/main`: `3b05a33`.
  - `rediseno-v2` local: `4b8e2d1` (4 commits sin subir; ancestro: `3b05a33`).
  - `origin/rediseno-v2`: `f528d0c` (desactualizada).
  - `origin/feature/python-reportes`: `3730ab9` (reportes Python ya superados por el trabajo actual).
  - Alrededor de 65 archivos con cambios o sin seguimiento (vistas v2, reportes, módulo Python e imágenes).
- **Acciones:** fast-forward de `main` a `rediseno-v2` (sin conflictos porque `main` era ancestro), push de `main` y borrado de `rediseno-v2` local, `rediseno-v2` remoto y `feature/python-reportes` remoto. Todo el historial queda en `main`; el commit de consolidación es el primero posterior a `4b8e2d1` (se localiza con `git log --oneline -1`). `TEMA_V2=1` pasa a ser el valor por defecto de `.env.example`; el VPS debe cambiar su `.env` si tenía `0`. `.agents/` y `css/` de la raíz quedan ignorados por Git por ser notas y copias locales.
- **Colaboradores:** no debe haber colaboradores externos. El repositorio es público y su propietario es `Leonardo72829`; solo el propietario hace push. Si en GitHub apareciera un acceso ajeno, se retira en *Settings → Collaborators*. El equipo no tiene `gh` ni un token con permisos de administración, así que ese ajuste se hace a mano. Para impedir forks o copias del proyecto, valorar cambiar la visibilidad a privada.
- **Reversión (cualquier cambio de esta entrada):**
  - Volver `main` al estado anterior: `git reset --hard 3b05a33` y `git push --force-with-lease origin main`.
  - Revertir solo el commit de consolidación sin perder historia: `git revert SHA` (el SHA se consulta con `git log --oneline -1`).
  - Restaurar la rama de trabajo: `git branch rediseno-v2 main` y `git push origin main:refs/heads/rediseno-v2`.
  - Restaurar la rama de reportes Python: `git push origin 3730ab9:refs/heads/feature/python-reportes`.
  - Volver al diseño anterior: `TEMA_V2=0` en `.env` (o en `.env.example`) y recargar.
  - Volver a permitir `.agents/` y `css/`: quitar sus líneas de `.gitignore`.
- **Artefactos:** `.gitignore`, `.env.example`, `README.md`, `claude.md`, `bitacora.md` y todo el trabajo pendiente consolidado en `main`.
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** Sin ramas adicionales; el despliegue sigue con `sudo bash deploy/deploy.sh` sobre `main`. **Resultado:** el commit de consolidación es `1f77ca2`; `main` local y `origin/main` están sincronizados (este registro se añadió en un commit posterior) y `git ls-remote --heads origin` solo devuelve `refs/heads/main`. No quedan ramas locales adicionales y el árbol de trabajo está limpio (solo archivos ignorados). Los 74 commits del historial pertenecen a `Leonardo72829 <sanchezleo8291@gmail.com>`, sin autores externos. La lista de colaboradores de GitHub no se pudo consultar sin token de administración (HTTP 401), así que debe revisarse a mano en *Settings → Collaborators*.

### 2026-12-03 - Sello de versión en CSS y JS para evitar la caché del navegador

- **Tipo:** despliegue / rendimiento / interfaz / documentación
- **Descripción:** Al explicar el flujo GitHub → VPS se detectó que `deploy/nginx.conf.example` sirve `.css`, `.js` e imágenes con `expires 7d` y `Cache-Control: public, immutable`, y que las etiquetas `<link>`/`<script>` no llevaban versión. Después de un despliegue, el navegador podía seguir usando el diseño anterior hasta siete días (o hasta un Ctrl + F5). A petición del usuario se añadió `asset_url()` en `app/core/helpers.php`: devuelve la URL del archivo con `?v=<filemtime>` (fecha de modificación) y, si el archivo no existe, la URL simple. Se aplicó a `estilos.css`, `estilos-v2.css`, `app.js` y `app-v2.js` en `app/views/layout.php`, `app/views/checkout-layout.php`, `app/views/v2/checkout.php`, `app/views/v2/checkout/pago.php` y `app/views/v2/checkout/confirmacion.php`. El sello cambia solo cuando cambia el archivo, así que cada despliegue invalida su propia caché sin renombrar recursos ni tocar Nginx. No se cachean con sello las imágenes ni el favicon.
- **Verificación:** `php -l` sin errores en `helpers.php` y en las cinco plantillas. En `http://127.0.0.1:8000/` el HTML sirve `css/estilos.css?v=1796362605`, `css/estilos-v2.css?v=1796362605`, `js/app.js?v=1795711632` y `js/app-v2.js?v=1796362605`; el CSS con sello responde `200 text/css` y 90 122 bytes, y el diseño v2 sigue aplicándose. `/`, `/catalogo`, `/producto/1` y `/carrito` responden 200 con el tema v2, sin errores de consola. Los sellos de `app.js` y de los demás archivos difieren porque sus fechas de modificación son distintas, lo que confirma que cada recurso toma su propio sello. Consecuencia: con `TEMA_V2=0` el HTML ya no es byte a byte el del diseño original; solo difiere en el `?v=` de CSS y JS.
- **Reversión:** volver `url(...)` en lugar de `asset_url(...)` en las cinco plantillas y eliminar la función `asset_url()` de `app/core/helpers.php`. No hay cambios de datos ni de configuración del servidor.
- **Artefactos:** `app/core/helpers.php`, `app/views/layout.php`, `app/views/checkout-layout.php`, `app/views/v2/checkout.php`, `app/views/v2/checkout/pago.php`, `app/views/v2/checkout/confirmacion.php`, `README.md`, `claude.md`, `bitacora.md`
- **Responsable:** Usuario / Agente de IA
- **Acción derivada:** El despliegue sigue con `sudo bash deploy/deploy.sh`. Si en el VPS se actualizó un recurso sin cambiar su fecha de modificación (`git` sí la cambia, así que no es lo habitual), bastará Ctrl + F5 una vez. Se puede aplicar el mismo sello a las imágenes si en el futuro se reemplazan con frecuencia.
