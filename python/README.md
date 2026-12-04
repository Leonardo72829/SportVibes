# Módulo Python · Reportes de ventas

Scripts de **solo lectura** para consultar la base de datos de SportVibes y generar los reportes del panel de administración. Ninguno inserta, actualiza ni elimina datos.

| Script | Salida | Lo usa |
|---|---|---|
| `reporte_ventas.py` | HTML autocontenido en `python/reportes/reporte-AAAA-MM.html` | Ejecución manual |
| `graficas_datos.py` | JSON por la salida estándar | `app/core/DatosReporte.php` → vista v2 `/admin/reportes` |
| `graficas_admin.py` | JSON con tres PNG en base64 | `app/core/ReporteGraficas.php` → panel `/admin` con `TEMA_V2=0` |

## Reglas del reporte

Todos los scripts replican las reglas de `AdminController::reporte`:

- **Pedidos:** pedidos del mes excluyendo los que están en estado `cancelado`.
- **Ingresos:** suma de `pedidos.total`.
- **Envíos:** suma de `pedidos.envio`.
- **Utilidad:** suma de `(pedido_detalle.precio_unitario - productos.costo) * pedido_detalle.cantidad`.
- **Gráficas:** ingresos por día, productos más vendidos y pedidos por estado.

La conexión se lee del `.env` de la raíz: SQLite en desarrollo y MySQL en el VPS.

## Instalación

Desde la raíz del proyecto:

```bash
python -m venv python/venv
python -m pip install -r python/requirements.txt
```

En Windows, si `python` no está en el `PATH`, usa `py` en lugar de `python`.

> `pymysql` solo se necesita cuando `DB_DRIVER=mysql`. Si su instalación falla en desarrollo con SQLite, los reportes siguen funcionando.

## Uso

```bash
# Reporte HTML de un mes específico (formato AAAA-MM; el mes es obligatorio)
python python/reporte_ventas.py --mes 2026-11

# JSON que consume la vista /admin/reportes
python python/graficas_datos.py --mes 2026-11

# PNG del reporte clásico
python python/graficas_admin.py --mes 2026-11
```

El HTML generado se abre directamente en el navegador:

```text
python/reportes/reporte-2026-11.html
```

También puedes usar el intérprete del entorno virtual:

```bash
python/venv/Scripts/python.exe python/reporte_ventas.py --mes 2026-11   # Windows
python/venv/bin/python python/reporte_ventas.py --mes 2026-11           # Linux/macOS
```

El mes se valida: `--mes 2026-13` termina con un mensaje de error claro y código de salida distinto de cero.

## Cómo lo llama PHP

`app/core/DatosReporte.php` busca el intérprete en este orden: `python/venv` (Windows o Linux/macOS), la constante `PYTHON_BIN` de `.env` y, por último, `python`/`python3` del `PATH`. Después ejecuta:

```text
graficas_datos.py --mes AAAA-MM
```

La respuesta se valida, se normaliza y se guarda **60 segundos** en el directorio temporal del sistema (`sys_get_temp_dir()/sportvibes-datos-reporte`). Así una recarga de la página no vuelve a lanzar Python, pero una venta recién registrada puede tardar hasta un minuto en aparecer. Si Python no está disponible o la consulta falla, la vista muestra una tarjeta de error en lugar de las gráficas.

`graficas_datos.py` calcula el eje Y con el máximo real de ventas del día (1, 2, 4, 5, 8 o 10 por potencia de diez) y usa `calendar.monthrange` para los días del mes, de modo que febrero cambia con los años bisiestos.

## Configuración de la base de datos

Para desarrollo local con SQLite:

```dotenv
DB_DRIVER=sqlite
DB_PATH=database/sportvibes.sqlite
```

Si la base no existe, créala desde la raíz con:

```bash
php database/inicializar.php
```

Para producción con MySQL:

```dotenv
DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=sportvibes
DB_USER=sportvibes_user
DB_PASS=tu_contraseña
```

No guardes contraseñas reales en archivos versionados: el `.env` ya está excluido por `.gitignore`.

Las variables de entorno del sistema tienen prioridad sobre el `.env`, lo que permite probar con otra base sin modificar el archivo:

```bash
DB_DRIVER=sqlite DB_PATH=/ruta/a/prueba.sqlite python python/reporte_ventas.py --mes 2026-11
```

## Requisitos

- Python 3.10 o superior.
- `python-dotenv` para leer el `.env`.
- `matplotlib` para los PNG de `graficas_admin.py` y del reporte HTML.
- `pymysql` solo si `DB_DRIVER=mysql`.
