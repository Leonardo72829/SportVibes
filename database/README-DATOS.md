# Sincronización de Datos SportVibes

## 📊 Contenido Exportado

El archivo `datos_exportados.sql` contiene una exportación completa de la base de datos local de SportVibes, incluyendo:

- **23 Pedidos** (números SV-20261204-*, SV-20261203-*, SV-20261201-*, etc.)
- **6 Usuarios** registrados
- **24 Productos** en catálogo
- **120 Registros de inventario** (combinaciones producto-talla)
- **Historial de 59 cambios de estado** de pedidos
- **70 Notificaciones** enviadas
- **8 Ligas** configuradas
- **9 Categorías** de productos
- **5 Tallas** (disponibles)

## 🔄 Cómo Restaurar los Datos

### Opción 1: Script PHP (Recomendado)
```bash
cd c:\Proyecto  SportVibes
php database/restaurar_bd.php
```

Este script:
- Conecta a tu BD local SQLite
- Carga todos los datos desde `datos_exportados.sql`
- Verifica la integridad de la importación
- Muestra el resumen de datos importados

### Opción 2: CLI de SQLite (si tienes sqlite3 instalado)
```bash
sqlite3 database/sportvibes.sqlite < database/datos_exportados.sql
```

### Opción 3: Desde otra máquina
1. Haz clone del repositorio
2. Elimina `database/sportvibes.sqlite` si existe
3. Ejecuta: `php database/restaurar_bd.php`

## ⚠️ Notas Importantes

- **Sobrescribe datos**: La restauración reemplazará todos los datos existentes
- **Respeta restricciones**: El script respeta claves foráneas y restricciones de BD
- **Compatible**: Funciona en cualquier máquina con PHP y SQLite
- **No versiona BD local**: El archivo `.sqlite` real no se sube a Git, solo esta exportación

## 📝 Contenido por Tabla

| Tabla | Registros | Propósito |
|-------|-----------|----------|
| usuarios | 6 | Cuentas de clientes + admin |
| productos | 24 | Catálogo de playeras |
| pedidos | 23 | Órdenes de compra |
| pedido_detalle | 32 | Items dentro de pedidos |
| inventario | 120 | Stock por producto-talla |
| direcciones | 3 | Direcciones de envío |
| ligas | 8 | Ligas deportivas (Liga MX, etc.) |
| categorias | 9 | Categorías de productos |
| tallas | 5 | Tallas disponibles (XS-XXL) |
| historial_estados | 59 | Cambios de estado de pedidos |
| notificaciones | 70 | Notificaciones enviadas |
| roles | 5 | Roles del sistema |

## 🔐 Privacidad y Seguridad

Este archivo puede contener datos personales de clientes. Nunca se debe hacer público o compartir sin autorización.

**En `.gitignore`:**
- `database/*.sqlite` está ignorado (BD local no se sube)
- Solo se versiona `database/datos_exportados.sql` (exportación de datos)
- Solo se versiona `database/schema.sqlite.sql` (estructura vacía)
