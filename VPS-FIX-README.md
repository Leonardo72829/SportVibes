# 🚀 Fixes para Errores VPS - SportVibes

## ⚡ TL;DR (Lo Más Importante)

Tu VPS tiene 3 bugs:
1. Gráficas no se muestran (Python usa SUBSTR en MySQL)
2. Categorías no se cargan (falta columna activo)
3. Ligas no se pueden crear (nombre columna incorrecto: activo vs activa)

**Solución**: 2 minutos en tu máquina + 5 minutos en el VPS.

---

## 📥 Paso 1: Descargar Fixes (Tu Máquina - Ahora)

```bash
cd c:\Proyecto  SportVibes
git pull origin main
```

Verifica que descargaste:
```bash
git log --oneline -1
# Debe mostrar un commit reciente con "fixes" en el mensaje
```

---

## 🖥️ Paso 2: Aplicar en VPS (SSH)

### Opción A: Script Automático (Recomendado - 1 minuto)

```bash
# En tu máquina:
# 1. Sube el script
scp deploy-fixes.sh usuario@tu-vps:/home/usuario/

# En el VPS (SSH):
ssh usuario@tu-vps
cd /ruta/a/sportvibes
bash ~/deploy-fixes.sh

# El script hace:
# - Backup de BD
# - Migración DB
# - Pull de código
# - Reinicia Apache
```

### Opción B: Manual (3 minutos)

```bash
# SSH al VPS
ssh usuario@tu-vps

# Cd al proyecto
cd /ruta/a/sportvibes

# Descargar código
git pull origin main

# Aplicar migración
mysql -u sportvibes_user -p sportvibes < migration-categorias-activo.sql
# Ingresa tu contraseña cuando solicite

# Reiniciar Apache
sudo systemctl restart apache2
```

---

## ✅ Paso 3: Verificar (Tu Navegador - 1 minuto)

Abre estos links y verifica que funcionan:

| Prueba | URL | Esperado |
|--------|-----|----------|
| **Ligas** | `https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host/admin/ligas` | 8 ligas listadas |
| **Categorías** | `https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host/admin/categorias` | 9 categorías listadas |
| **Gráficas** | `https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host/admin/reportes?mes=2026-12` | 3 gráficas (Ingresos, Productos, Estados) |

**Si todo ✅**: ¡Listo! Los errores están resueltos.

**Si algo ❌**: Ve a la sección "Troubleshooting" abajo.

---

## 🔧 Troubleshooting

### "Las gráficas siguen sin verse"

```bash
# En VPS, prueba Python:
ssh usuario@tu-vps
cd /ruta/a/sportvibes
python python/graficas_datos.py --mes 2026-12

# Debe mostrar JSON válido sin errores
# Si ve "Syntax error near SUBSTR", el código no se actualizó
# Solución: git pull de nuevo
```

### "Las categorías siguen vacías"

```bash
# En VPS, verifica la columna:
mysql -u sportvibes_user -p sportvibes -e "DESCRIBE categorias;"
# Cuando pida contraseña, ingresa tu contraseña MySQL

# Deberías ver una fila con:
# activo | tinyint(1) | NO | | 1 |

# Si NO la ves, la migración no corrió
# Solución: 
mysql -u sportvibes_user -p sportvibes < migration-categorias-activo.sql
```

### "Error al crear liga o categoría"

```bash
# En VPS, revisa logs:
tail -50 /var/log/apache2/error.log | grep -i "unknown column\|syntax"

# Si ves "unknown column 'activo'", el código PHP no se actualizó
# Solución: git pull de nuevo y reinicia Apache
```

---

## 📋 Detalles Técnicos (Para Referencia)

### Fix 1: SUBSTR → SUBSTRING
- **Archivos**: `python/reporte_ventas.py`, `python/graficas_datos.py`, `app/controllers/AdminController.php`
- **Cambios**: 7 reemplazos de SUBSTR() por SUBSTRING()
- **Razón**: MySQL no soporta SUBSTR(), solo SUBSTRING()

### Fix 2: activo → activa (ligas)
- **Archivo**: `app/controllers/AdminController.php`
- **Cambios**: 4 reemplazos en operaciones INSERT/UPDATE de tabla ligas
- **Razón**: La columna en BD se llama "activa" pero código usaba "activo"

### Fix 3: Agregar columna activo (categorias)
- **Archivo**: `database/schema.sql` + `migration-categorias-activo.sql`
- **Cambios**: Agregar columna `activo TINYINT(1) DEFAULT 1` a tabla categorias
- **Razón**: El código esperaba la columna pero no existía en MySQL

---

## 🆘 Si Necesitas Más Ayuda

Hemos generado documentación completa en `.agents/tasks/`:

1. **vps-fix-plan.md** - Plan detallado de cada fix (con líneas exactas)
2. **vps-admin-diagnostic.md** - Diagnóstico técnico completo
3. **Plan Final: Implementar Fixes en VPS** - Guía paso a paso
4. **Resumen Ejecutivo - Solución VPS** - Vista de alto nivel

---

## ⏱️ Tiempo Estimado

- Descargar fixes (tu máquina): **1 minuto**
- Aplicar en VPS (automatizado): **5 minutos**
- Verificar en navegador: **1 minuto**
- **Total**: ~7 minutos

---

## 🔐 Seguridad

- ✅ Se genera backup automático de BD
- ✅ Los cambios son reversibles
- ✅ Sin pérdida de datos
- ✅ Probados localmente antes de deployear

---

## 📞 Resumen

| Paso | Acción | Tiempo |
|------|--------|--------|
| 1 | `git pull origin main` | 1 min |
| 2 | `bash deploy-fixes.sh` en VPS | 5 min |
| 3 | Verificar en navegador | 1 min |
| **TOTAL** | | **7 min** |

¡Listo! 🚀
