#!/usr/bin/env python3
"""Extrae los datos estructurados del reporte mensual para las gráficas del panel.

Escribe en la salida estándar un JSON en UTF-8. Solo ejecuta `SELECT`:

    {
      "mes": "2026-12",
      "datos": {
        "dias": {
          "total": 6095.0,
          "valores": {"1": 2995.0, "3": 3100.0},
          "pico": {"dia": 3, "monto": 3100.0},
          "dias_en_mes": 31
        },
        "productos": [{"nombre": "Camiseta ...", "unidades": 2}],
        "estados": [
          {"estado": "pagado", "etiqueta": "Pagado", "count": 3, "color": "primary"}
        ]
      }
    }

Reutiliza la conexión y la validación de `reporte_ventas.py`, de modo que en
desarrollo lee SQLite y en el VPS lee MySQL según el `.env`.

Los errores se envían a la salida de error y el proceso termina con código 1.
"""

from __future__ import annotations

import argparse
import calendar
import json
import sys

import reporte_ventas as reporte

# Etiqueta visible y color del tema v2 para cada estado de pedido.
ESTADOS = {
    "pagado": ("Pagado", "primary"),
    "en_preparacion": ("En preparación", "secondary"),
    "enviado": ("Enviado", "warning"),
    "entregado": ("Entregado", "success"),
    "pendiente": ("Pendiente", "outline"),
    "cancelado": ("Cancelado", "error"),
}
ORDEN_ESTADOS = list(ESTADOS)


def datos_dias(db: reporte.BaseDatos, mes: str) -> dict:
    """Ingresos por día del mes, total y día con mayor venta."""
    marcador = db.marcador
    filas = db.todos(
        f"""
        SELECT SUBSTRING(fecha_pedido, 9, 2) AS dia,
               COALESCE(SUM(total), 0) AS monto
        FROM pedidos
        WHERE SUBSTRING(fecha_pedido, 1, 7) = {marcador}
          AND estado <> 'cancelado'
        GROUP BY dia
        ORDER BY dia
        """,
        (mes,),
    )

    valores: dict[int, float] = {}
    for fila in filas:
        try:
            dia = int(str(fila["dia"]))
        except (TypeError, ValueError):
            continue
        valores[dia] = round(float(fila["monto"] or 0), 2)

    pico = None
    if valores:
        dia_pico = max(valores, key=lambda numero: valores[numero])
        pico = {"dia": dia_pico, "monto": valores[dia_pico]}

    anio, numero_mes = (int(parte) for parte in mes.split("-"))

    return {
        "total": round(sum(valores.values()), 2),
        "valores": valores,
        "pico": pico,
        "dias_en_mes": calendar.monthrange(anio, numero_mes)[1],
    }


def datos_productos(db: reporte.BaseDatos, mes: str) -> list[dict]:
    """Top 5 de productos por unidades vendidas."""
    marcador = db.marcador
    filas = db.todos(
        f"""
        SELECT p.nombre,
               SUM(d.cantidad) AS unidades
        FROM pedido_detalle d
        JOIN pedidos pe ON pe.id = d.pedido_id
        JOIN productos p ON p.id = d.producto_id
        WHERE SUBSTRING(pe.fecha_pedido, 1, 7) = {marcador}
          AND pe.estado <> 'cancelado'
        GROUP BY p.id, p.nombre
        ORDER BY unidades DESC
        LIMIT 5
        """,
        (mes,),
    )

    return [
        {
            "nombre": str(fila["nombre"]),
            "unidades": int(float(fila["unidades"] or 0)),
        }
        for fila in filas
    ]


def datos_estados(db: reporte.BaseDatos, mes: str) -> list[dict]:
    """Pedidos por estado, en el orden natural del proceso."""
    marcador = db.marcador
    filas = db.todos(
        f"""
        SELECT estado,
               COUNT(*) AS cantidad
        FROM pedidos
        WHERE SUBSTRING(fecha_pedido, 1, 7) = {marcador}
          AND estado <> 'cancelado'
        GROUP BY estado
        """,
        (mes,),
    )

    estados = []
    for fila in filas:
        estado = str(fila["estado"] or "").strip().lower()
        etiqueta, color = ESTADOS.get(
            estado, (estado.replace("_", " ").capitalize(), "outline")
        )
        estados.append(
            {
                "estado": estado,
                "etiqueta": etiqueta,
                "count": int(fila["cantidad"] or 0),
                "color": color,
            }
        )

    posicion = {nombre: indice for indice, nombre in enumerate(ORDEN_ESTADOS)}
    estados.sort(
        key=lambda item: (posicion.get(item["estado"], len(ORDEN_ESTADOS)), -item["count"])
    )
    return estados


def main(argv: list[str] | None = None) -> int:
    """Imprime el JSON con los datos de las tres gráficas del mes."""
    analizador = argparse.ArgumentParser(
        description="Extrae los datos de las gráficas del reporte mensual."
    )
    analizador.add_argument(
        "--mes",
        required=True,
        help="Mes en formato AAAA-MM (por ejemplo 2026-12).",
    )
    argumentos = analizador.parse_args(argv)

    try:
        sys.stdout.reconfigure(encoding="utf-8")
    except (AttributeError, ValueError):
        pass

    try:
        reporte.cargar_configuracion()
        mes = reporte.validar_mes(argumentos.mes)
        db = reporte.conectar()
        try:
            datos = {
                "dias": datos_dias(db, mes),
                "productos": datos_productos(db, mes),
                "estados": datos_estados(db, mes),
            }
        finally:
            db.cerrar()
    except reporte.ErrorReporte as exc:
        print(f"Error: {exc}", file=sys.stderr)
        return 1
    except Exception as exc:  # noqa: BLE001 - se informa al panel PHP
        print(f"Error inesperado: {exc}", file=sys.stderr)
        return 1

    json.dump({"mes": mes, "datos": datos}, sys.stdout, ensure_ascii=False)
    return 0


if __name__ == "__main__":
    sys.exit(main())
