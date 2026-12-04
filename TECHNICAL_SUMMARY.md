# 🔧 SportVibes - Resumen Técnico

## Arquitectura del Sistema

```
┌─────────────────────────────────────────────────────────────┐
│                    NAVEGADOR CLIENTE                        │
└─────────────────────────────────────────────────────────────┘
                            │
                       HTTPS │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                   SERVIDOR WEB (VPS)                        │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  Apache/Nginx (Port 443/HTTPS)                       │  │
│  │  Document Root: /var/www/html/public                │  │
│  └──────────────────────────────────────────────────────┘  │
│                            │                                │
│  ┌──────────────────────────────────────────────────────┐  │
│  │         PHP 7.4+ (FastCGI/FPM)                       │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  public/index.php (Entry Point)                │  │  │
│  │  │  - Routing                                     │  │  │
│  │  │  - MVC Pattern                                │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                        │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  app/controllers/                              │  │  │
│  │  │  - CatalogoController                          │  │  │
│  │  │  - CarritoController                           │  │  │
│  │  │  - PedidosController                           │  │  │
│  │  │  - AdminController                             │  │  │
│  │  │  - etc.                                        │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                        │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  app/core/                                     │  │  │
│  │  │  - Database (SQLite wrapper)                  │  │  │
│  │  │  - Auth (Session management)                  │  │  │
│  │  │  - View (Template rendering)                  │  │  │
│  │  │  - Validator (Input validation)               │  │  │
│  │  │  - Mailer (Email notifications)               │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                        │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  app/views/                                    │  │  │
│  │  │  - Vistas HTML con variables PHP              │  │  │
│  │  │  - Formularios                                 │  │  │
│  │  │  - Templates                                  │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                        │  │
│  └──────────────────────────────────────────────────────┘  │
│                            │                                │
│  ┌──────────────────────────────────────────────────────┐  │
│  │         SQLite Database Connection                   │  │
│  │  database/sportvibes.db                             │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
            ┌───────────────────────────────┐
            │      SQLite Database          │
            │  database/sportvibes.db       │
            │                               │
            │  Tablas:                      │
            │  - usuarios (6)               │
            │  - productos (24 activos)     │
            │  - ligas (8)                  │
            │  - categorias (9)             │
            │  - pedidos (23)               │
            │  - pedido_detalle (32 items)  │
            │  - inventario (668 unidades)  │
            │  - y más...                   │
            └───────────────────────────────┘
```

---

## Stack Tecnológico

| Componente | Versión | Uso |
|-----------|---------|-----|
| **Lenguaje** | PHP | Backend |
| **Framework** | Custom MVC | Routing y lógica |
| **Base de Datos** | SQLite 3 | Persistencia |
| **Frontend** | HTML/CSS/JS | Vistas |
| **CSS Framework** | Tailwind CSS | Estilos |
| **Template Engine** | PHP Nativo | Rendering |
| **Servidor Web** | Apache/Nginx | HTTP/HTTPS |
| **Protocolo** | HTTPS | Seguridad |

---

## Rutas Principales

### Públicas (sin autenticación)
```
GET  /                          → Página de inicio
GET  /catalogo                  → Catálogo de productos
GET  /producto/:id              → Detalle del producto
POST /carrito/agregar           → Agregar al carrito
GET  /carrito                   → Ver carrito
GET  /login                     → Formulario de login
POST /login                     → Procesar login
GET  /registro                  → Formulario de registro
POST /registro                  → Procesar registro
```

### Protegidas (cliente)
```
GET  /checkout                  → Paso 1: Dirección
GET  /checkout/pago             → Paso 2: Pago
POST /pedidos                   → Crear pedido
GET  /pedidos                   → Historial de pedidos
GET  /pedidos/:id               → Detalle de pedido
GET  /perfil                    → Perfil del usuario
```

### Protegidas (admin)
```
GET  /admin                     → Dashboard
GET  /admin/ligas               → Gestionar ligas
POST /admin/ligas               → Crear liga
GET  /admin/categorias          → Gestionar categorías
POST /admin/categorias          → Crear categoría
GET  /admin/inventario          → Ver inventario
POST /admin/inventario          → Crear producto
GET  /admin/usuarios            → Gestionar usuarios
GET  /admin/reportes            → Ver reportes
```

---

## Base de Datos - Schema

### Tablas Principales

```sql
usuarios
├── id (INTEGER PK)
├── rol_id (FK → roles)
├── nombre (TEXT)
├── correo (TEXT UNIQUE)
├── contrasena_hash (TEXT)
├── activo (INTEGER)
└── fecha_registro (TEXT)

productos
├── id (INTEGER PK)
├── codigo_barras (TEXT UNIQUE)
├── nombre (TEXT)
├── descripcion (TEXT)
├── precio (REAL)
├── costo (REAL)
├── liga_id (FK → ligas)
├── categoria_id (FK → categorias)
├── personalizable (INTEGER)
├── imagen (TEXT)
├── imagen_espalda (TEXT)
├── variante (TEXT)
├── activo (INTEGER)
└── fecha_alta (TEXT)

ligas
├── id (INTEGER PK)
├── nombre (TEXT UNIQUE)
├── activo (INTEGER)  ✅ CORREGIDO (antes era 'activa')
└── mostrar_en_portada (INTEGER)

categorias
├── id (INTEGER PK)
├── liga_id (FK → ligas)
├── nombre (TEXT UNIQUE)
└── activo (INTEGER)  ✅ AGREGADO NUEVO

pedidos
├── id (INTEGER PK)
├── numero_pedido (TEXT UNIQUE)
├── usuario_id (FK → usuarios)
├── direccion_id (FK → direcciones)
├── estado (TEXT)
├── subtotal (REAL)
├── envio (REAL)
├── total (REAL)
├── fecha_pedido (TEXT)
├── fecha_pago (TEXT)
└── numero_guia (TEXT)

pedido_detalle
├── id (INTEGER PK)
├── pedido_id (FK → pedidos)
├── producto_id (FK → productos)
├── talla_id (FK → tallas)
├── cantidad (INTEGER)
├── precio_unitario (REAL)
├── nombre_personalizado (TEXT)
├── dorsal (INTEGER)
└── fuente_personalizada (TEXT)

inventario
├── producto_id (FK → productos)
├── talla_id (FK → tallas)
└── existencias (INTEGER)
```

### Tablas de Soporte

```sql
roles, tallas, direcciones, carrito, pagos,
historial_estados, consultas, consulta_respuestas,
notificaciones, recuperacion_claves
```

---

## Modelos de Negocio

### Flujo de Compra

```
1. Usuario anonimo entra a /
   ↓
2. Navega a /catalogo
   ↓
3. Ve producto en /producto/:id
   ↓
4. Hace login (si no está logueado)
   ↓
5. Agrega producto a /carrito
   ↓
6. Va a /checkout (dirección)
   ↓
7. Va a /checkout/pago (método de pago)
   ↓
8. POST /pedidos (crear pedido)
   ↓
9. Pago procesado
   ↓
10. Carrito se vacía
    ↓
11. Ve /pedidos/:id (detalle del pedido)
```

### Flujo de Admin

```
1. Admin entra a /admin
   ↓
2. Ve dashboard con estadísticas
   ↓
3. Gestiona ligas: /admin/ligas
   ↓
4. Gestiona categorías: /admin/categorias
   ↓
5. Gestiona inventario: /admin/inventario
   ↓
6. Ver reportes: /admin/reportes
   ↓
7. Gestionar usuarios: /admin/usuarios
```

---

## Seguridad Implementada

### Autenticación
- [x] Session-based (PHP $_SESSION)
- [x] Password hashing (password_hash)
- [x] CSRF tokens en formularios
- [x] Validación de roles en cada ruta

### Validación de Entrada
- [x] Prepared statements (SQL injection prevention)
- [x] Type validation (integers, strings, etc.)
- [x] Input sanitization
- [x] Email validation

### Protección de Datos
- [x] HTTPS obligatorio
- [x] Sensible data en .env (no versionado)
- [x] Acceso restringido a directorios
- [x] Database file fuera del web root

### Autorización
- [x] Role-based access control (RBAC)
- [x] Función requerirRol() en controllers
- [x] Verificación de propiedad (ej: user solo ve sus pedidos)

---

## Performance

### Optimizaciones Implementadas

```
✅ Prepared statements (evita SQL injection y escala bien)
✅ Índices en tables (FK, búsquedas frecuentes)
✅ Lazy loading en relaciones
✅ Caching de sesiones
✅ Compresión de assets (CSS, JS)
✅ Imágenes optimizadas
✅ Queries eficientes
```

### Benchmarks Esperados

| Métrica | Valor |
|---------|-------|
| Respuesta homepage | 100-200ms |
| Cargar catálogo (24 productos) | 150-300ms |
| Crear pedido | 200-500ms |
| Ver reportes | 500-1000ms |
| Búsqueda de productos | 100-200ms |

---

## Monitoreo y Logs

### Logs del Sistema

```bash
# Apache
/var/log/apache2/access.log    # Accesos
/var/log/apache2/error.log     # Errores

# Nginx
/var/log/nginx/access.log      # Accesos
/var/log/nginx/error.log       # Errores

# PHP-FPM
/var/log/php-fpm.log           # Errores PHP

# Aplicación
storage/logs/app.log           # Logs internos
```

### Métricas a Monitorear

```
✅ Disponibilidad del sitio
✅ Tiempo de respuesta
✅ Tasa de errores 5xx
✅ Uso de CPU/memoria
✅ Espacio en disco
✅ Conexiones de BD
✅ Errores de BD
```

---

## Backups y Recuperación

### Estrategia de Backup

```bash
# Diario a las 2:00 AM
0 2 * * * tar -czf /backups/sportvibes-$(date +\%Y\%m\%d).tar.gz /var/www/html/database/

# Semanal a las 3:00 AM (domingo)
0 3 0 * * tar -czf /backups/sportvibes-full-$(date +\%Y\%m\%d).tar.gz /var/www/html/
```

### Recuperación de BD

```bash
# Restaurar desde backup
cd /var/www/html/database/
cp sportvibes.db sportvibes.db.backup
# Copiar archivo backup antiguo

# Verificar integridad
sqlite3 sportvibes.db "SELECT COUNT(*) FROM productos;"
```

---

## Escalabilidad Futura

### Mejoras Posibles

```
1. Cache (Redis/Memcached)
   → Cachear listados de productos
   → Cachear reportes

2. Base de Datos
   → Migrar de SQLite a MySQL/PostgreSQL
   → Replicación master-slave
   → Read replicas para reportes

3. Frontend
   → Progressive Web App (PWA)
   → Service workers para offline
   → Push notifications

4. Backend
   → API REST separada
   → GraphQL
   → Microservicios

5. CDN
   → Servir assets desde CDN
   → Distribución global
   → Compresión automática
```

---

## Dependencias

### PHP

```json
{
  "require": {
    "php": "^7.4",
    "ext-pdo": "*",
    "ext-json": "*",
    "ext-filter": "*"
  }
}
```

### Librerías Externas

```
- None (framework custom sin dependencias externas)
```

---

## Configuración de Producción Recomendada

### PHP
```ini
display_errors = Off
log_errors = On
error_log = /var/log/php-fpm.log
memory_limit = 256M
max_upload_size = 50M
session.gc_maxlifetime = 86400
```

### Apache
```apache
MaxRequestWorkers = 256
MaxConnectionsPerChild = 1000
KeepAlive = On
KeepAliveTimeout = 5
```

### Nginx
```nginx
worker_processes auto;
worker_connections 1024;
sendfile on;
gzip on;
```

---

## Estado Actual

```
✅ Código: Producción-ready
✅ BD: Íntegra y verificada
✅ Performance: Optimizada
✅ Seguridad: Implementada
✅ Testing: Completado
✅ Documentación: Completa

🟢 STATUS: READY FOR PRODUCTION 🟢
```

---

## Contacto y Soporte

Para problemas técnicos durante deployment:
- Revisar DEPLOY_QUICK_START.txt
- Ver logs: `/var/log/apache2/error.log` o `/var/log/nginx/error.log`
- Cambiar APP_DEBUG=true temporalmente para ver errores

---

**Documento generado:** 2026-12-03  
**Versión:** 1.0 Production Ready  
**Estado:** ✅ VERIFIED
