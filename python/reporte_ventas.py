#!/usr/bin/env python3
"""Reporte mensual de ventas de SportVibes (solo lectura).

Replica las reglas de cálculo de AdminController::reporte():
- Pedidos: pedidos del mes excluyendo los que están en estado 'cancelado'.
- Ingresos: suma de pedidos.total.
- Envíos: suma de pedidos.envio.
- Utilidad: suma de (detalle.precio_unitario - producto.costo) * detalle.cantidad.

El script únicamente ejecuta consultas SELECT y genera un HTML autocontenido en
python/reportes/reporte-AAAA-MM.html.
"""

from __future__ import annotations

import argparse
import base64
import calendar
import html
import io
import os
import re
import sqlite3
import sys
from datetime import date, datetime
from pathlib import Path
from string import Template

RAIZ = Path(__file__).resolve().parent.parent
DIR_PYTHON = Path(__file__).resolve().parent
DIR_REPORTES = DIR_PYTHON / "reportes"
ARCHIVO_ENV = RAIZ / ".env"
PATRON_MES = re.compile(r"^(\d{4})-(\d{2})$")
ANIO_MINIMO = 2000
ANIO_MAXIMO = 2100


class ErrorReporte(Exception):
    """Error controlado con un mensaje entendible para el usuario."""


# ---------------------------------------------------------------------------
# Configuración y conexión
# ---------------------------------------------------------------------------

def cargar_configuracion() -> None:
    """Carga el .env de la raíz sin sobrescribir variables ya definidas."""
    if not ARCHIVO_ENV.exists():
        if "DB_DRIVER" not in os.environ:
            raise ErrorReporte(
                "No se encontró el archivo .env en la raíz del proyecto "
                f"({ARCHIVO_ENV}). Copia .env.example como .env y configura "
                "DB_DRIVER y la ruta o credenciales de la base de datos."
            )
        return

    try:
        from dotenv import load_dotenv
    except ImportError as exc:
        raise ErrorReporte(
            "Falta la dependencia python-dotenv. Instala las dependencias con: "
            "python -m pip install -r python/requirements.txt"
        ) from exc

    load_dotenv(ARCHIVO_ENV)


def validar_mes(valor: str) -> str:
    """Valida AAAA-MM y devuelve el mes normalizado."""
    coincidencia = PATRON_MES.match(valor)
    if not coincidencia:
        raise ErrorReporte(
            f"El mes '{valor}' no es válido. Usa el formato AAAA-MM, "
            "por ejemplo 2026-12."
        )

    anio = int(coincidencia.group(1))
    mes = int(coincidencia.group(2))

    if mes < 1 or mes > 12:
        raise ErrorReporte(
            f"El mes '{valor}' no es válido: el mes debe estar entre 01 y 12."
        )
    if anio < ANIO_MINIMO or anio > ANIO_MAXIMO:
        raise ErrorReporte(
            f"El año de '{valor}' está fuera de rango "
            f"({ANIO_MINIMO}-{ANIO_MAXIMO})."
        )

    return f"{anio:04d}-{mes:02d}"


class BaseDatos:
    """Envoltorio mínimo para usar el mismo código con SQLite y MySQL."""

    def __init__(self, conexion, marcador: str) -> None:
        self.conexion = conexion
        self.marcador = marcador

    def _consultar(self, sql: str, parametros: tuple) -> list[dict]:
        cursor = self.conexion.cursor()
        try:
            cursor.execute(sql, parametros)
            filas = cursor.fetchall()
        finally:
            cursor.close()
        return [dict(fila) for fila in filas]

    def todos(self, sql: str, parametros: tuple = ()) -> list[dict]:
        return self._consultar(sql, parametros)

    def uno(self, sql: str, parametros: tuple = ()) -> dict:
        filas = self._consultar(sql, parametros)
        return filas[0] if filas else {}

    def cerrar(self) -> None:
        self.conexion.close()


def conectar() -> BaseDatos:
    """Abre la base configurada en .env (SQLite en desarrollo, MySQL en producción)."""
    driver = (os.environ.get("DB_DRIVER") or "").strip().lower()

    if not driver:
        raise ErrorReporte(
            "Falta la variable DB_DRIVER en .env. Usa 'sqlite' o 'mysql'."
        )

    if driver == "sqlite":
        ruta = Path(os.environ.get("DB_PATH") or "database/sportvibes.sqlite")
        if not ruta.is_absolute():
            ruta = RAIZ / ruta
        ruta = ruta.resolve()

        if not ruta.exists():
            raise ErrorReporte(
                f"No existe la base SQLite en {ruta}. "
                "Ejecuta primero: php database/inicializar.php"
            )

        try:
            conexion = sqlite3.connect(f"{ruta.as_uri()}?mode=ro", uri=True)
        except sqlite3.Error as exc:
            raise ErrorReporte(
                f"No se pudo abrir la base SQLite en {ruta}: {exc}"
            ) from exc

        conexion.row_factory = sqlite3.Row
        return BaseDatos(conexion, "?")

    if driver == "mysql":
        try:
            import pymysql
        except ImportError as exc:
            raise ErrorReporte(
                "Falta la dependencia pymysql para conectarse a MySQL. "
                "Instálala con: python -m pip install -r python/requirements.txt"
            ) from exc

        try:
            conexion = pymysql.connect(
                host=os.environ.get("DB_HOST", "127.0.0.1"),
                port=int(os.environ.get("DB_PORT", "3306")),
                user=os.environ.get("DB_USER", ""),
                password=os.environ.get("DB_PASS", ""),
                database=os.environ.get("DB_NAME", ""),
                charset="utf8mb4",
                cursorclass=pymysql.cursors.DictCursor,
            )
        except Exception as exc:  # pymysql expone varios tipos de error
            raise ErrorReporte(
                f"No se pudo conectar a MySQL ({os.environ.get('DB_HOST', '127.0.0.1')}"
                f":{os.environ.get('DB_PORT', '3306')}): {exc}"
            ) from exc

        return BaseDatos(conexion, "%s")

    raise ErrorReporte(
        f"DB_DRIVER '{driver}' no es válido. Usa 'sqlite' o 'mysql'."
    )


# ---------------------------------------------------------------------------
# Consultas (solo SELECT)
# ---------------------------------------------------------------------------

def consultar(db: BaseDatos, mes: str) -> dict:
    m = db.marcador

    resumen = db.uno(
        f"""
        SELECT COUNT(*) AS pedidos,
               COALESCE(SUM(total), 0) AS ingresos,
               COALESCE(SUM(envio), 0) AS envios
        FROM pedidos
        WHERE SUBSTRING(fecha_pedido, 1, 7) = {m}
          AND estado <> 'cancelado'
        """,
        (mes,),
    )

    utilidad = db.uno(
        f"""
        SELECT COALESCE(SUM((d.precio_unitario - p.costo) * d.cantidad), 0) AS utilidad
        FROM pedido_detalle d
        JOIN productos p ON p.id = d.producto_id
        JOIN pedidos pe ON pe.id = d.pedido_id
        WHERE SUBSTRING(pe.fecha_pedido, 1, 7) = {m}
          AND pe.estado <> 'cancelado'
        """,
        (mes,),
    )

    por_dia = db.todos(
        f"""
        SELECT SUBSTRING(fecha_pedido, 1, 10) AS dia,
               COUNT(*) AS pedidos,
               COALESCE(SUM(total), 0) AS ingresos
        FROM pedidos
        WHERE SUBSTRING(fecha_pedido, 1, 7) = {m}
          AND estado <> 'cancelado'
        GROUP BY SUBSTRING(fecha_pedido, 1, 10)
        ORDER BY dia
        """,
        (mes,),
    )

    top_productos = db.todos(
        f"""
        SELECT p.nombre AS producto,
               COALESCE(SUM(d.cantidad), 0) AS unidades,
               COALESCE(SUM(d.precio_unitario * d.cantidad), 0) AS ingresos
        FROM pedido_detalle d
        JOIN pedidos pe ON pe.id = d.pedido_id
        JOIN productos p ON p.id = d.producto_id
        WHERE SUBSTRING(pe.fecha_pedido, 1, 7) = {m}
          AND pe.estado <> 'cancelado'
        GROUP BY p.id, p.nombre
        ORDER BY unidades DESC, ingresos DESC
        LIMIT 10
        """,
        (mes,),
    )

    por_estado = db.todos(
        f"""
        SELECT estado,
               COUNT(*) AS pedidos,
               COALESCE(SUM(total), 0) AS ingresos
        FROM pedidos
        WHERE SUBSTRING(fecha_pedido, 1, 7) = {m}
          AND estado <> 'cancelado'
        GROUP BY estado
        ORDER BY pedidos DESC, estado
        """,
        (mes,),
    )

    return {
        "pedidos": int(resumen.get("pedidos") or 0),
        "ingresos": float(resumen.get("ingresos") or 0),
        "envios": float(resumen.get("envios") or 0),
        "utilidad": float(utilidad.get("utilidad") or 0),
        "por_dia": por_dia,
        "top_productos": top_productos,
        "por_estado": por_estado,
    }


# ---------------------------------------------------------------------------
# Gráficas
# ---------------------------------------------------------------------------

def _dinero(valor: float) -> str:
    return f"${valor:,.2f}"


def generar_graficas(datos: dict, anio: int, mes: int) -> dict[str, str]:
    """Genera tres gráficas PNG y las devuelve codificadas en base64."""
    try:
        import matplotlib

        matplotlib.use("Agg")
        import matplotlib.pyplot as plt
    except ImportError as exc:
        raise ErrorReporte(
            "Falta la dependencia matplotlib para generar las gráficas. "
            "Instálala con: python -m pip install -r python/requirements.txt"
        ) from exc

    def guardar(figura) -> str:
        buffer = io.BytesIO()
        figura.savefig(
            buffer,
            format="png",
            dpi=150,
            bbox_inches="tight",
            facecolor="#141b2a",
        )
        plt.close(figura)
        return base64.b64encode(buffer.getvalue()).decode("ascii")

    def estilizar_eje(eje) -> None:
        """Aplica la paleta oscura del sistema a un eje de matplotlib."""
        eje.set_facecolor("#141b2a")
        eje.tick_params(colors="#a4abbf")
        eje.xaxis.label.set_color("#a4abbf")
        eje.yaxis.label.set_color("#a4abbf")
        eje.title.set_color("#f6f8fc")
        eje.spines["bottom"].set_color("#293040")
        eje.spines["left"].set_color("#293040")
        eje.spines["top"].set_visible(False)
        eje.spines["right"].set_visible(False)

    def figura_vacia(mensaje: str):
        figura, eje = plt.subplots(figsize=(9.5, 3.6), facecolor="#141b2a")
        eje.set_facecolor("#141b2a")
        eje.axis("off")
        eje.text(
            0.5,
            0.5,
            mensaje,
            ha="center",
            va="center",
            fontsize=14,
            color="#a4abbf",
            transform=eje.transAxes,
        )
        figura.tight_layout()
        return figura

    sin_pedidos = datos["pedidos"] == 0

    # 1) Ingresos por día del mes.
    if sin_pedidos:
        grafica_dias = guardar(figura_vacia("Sin pedidos en el mes"))
    else:
        dias_del_mes = calendar.monthrange(anio, mes)[1]
        ingresos_por_dia = {
            int(fila["dia"][8:10]): float(fila["ingresos"] or 0)
            for fila in datos["por_dia"]
            if fila.get("dia")
        }
        dias = list(range(1, dias_del_mes + 1))
        valores = [ingresos_por_dia.get(dia, 0.0) for dia in dias]

        figura, eje = plt.subplots(figsize=(9.5, 3.6), facecolor="#141b2a")
        eje.bar(dias, valores, color="#c8ff3d", width=0.75)
        eje.set_title(
            f"Ingresos por día — {anio}-{mes:02d}",
            fontsize=12,
            loc="left",
            color="#f6f8fc",
        )
        eje.set_xlabel("Día del mes")
        eje.set_ylabel("Ingresos (MXN)")
        eje.set_xticks(dias)
        eje.tick_params(axis="x", labelsize=7)
        eje.grid(axis="y", color="#293040", linewidth=0.8)
        eje.set_axisbelow(True)
        estilizar_eje(eje)
        figura.tight_layout()
        grafica_dias = guardar(figura)

    # 2) Productos más vendidos (unidades).
    if not datos["top_productos"]:
        grafica_productos = guardar(figura_vacia("Sin productos vendidos en el mes"))
    else:
        top = list(reversed(datos["top_productos"]))
        nombres = [html.unescape(str(fila["producto"])) for fila in top]
        unidades = [float(fila["unidades"] or 0) for fila in top]

        figura, eje = plt.subplots(figsize=(9.5, 3.8), facecolor="#141b2a")
        barras = eje.barh(nombres, unidades, color="#99b658")
        eje.set_title(
            "Productos más vendidos (unidades)",
            fontsize=12,
            loc="left",
            color="#f6f8fc",
        )
        eje.set_xlabel("Unidades vendidas")
        eje.tick_params(axis="y", labelsize=8)
        eje.grid(axis="x", color="#293040", linewidth=0.8)
        eje.set_axisbelow(True)
        estilizar_eje(eje)
        limite = max(unidades) if unidades else 0
        eje.set_xlim(0, limite * 1.15 if limite > 0 else 1)
        for barra, valor in zip(barras, unidades):
            eje.text(
                valor,
                barra.get_y() + barra.get_height() / 2,
                f" {valor:g}",
                va="center",
                fontsize=8,
                color="#f6f8fc",
            )
        figura.tight_layout()
        grafica_productos = guardar(figura)

    # 3) Pedidos por estado.
    if not datos["por_estado"]:
        grafica_estados = guardar(figura_vacia("Sin pedidos en el mes"))
    else:
        estados = [str(fila["estado"]) for fila in datos["por_estado"]]
        pedidos = [int(fila["pedidos"] or 0) for fila in datos["por_estado"]]

        figura, eje = plt.subplots(figsize=(9.5, 3.6), facecolor="#141b2a")
        eje.bar(estados, pedidos, color="#5aa0ff", width=0.6)
        eje.set_title(
            "Pedidos por estado",
            fontsize=12,
            loc="left",
            color="#f6f8fc",
        )
        eje.set_ylabel("Pedidos")
        eje.tick_params(axis="x", labelsize=9)
        eje.grid(axis="y", color="#293040", linewidth=0.8)
        eje.set_axisbelow(True)
        estilizar_eje(eje)
        for indice, valor in enumerate(pedidos):
            eje.text(
                indice,
                valor,
                f" {valor}",
                ha="center",
                va="bottom",
                fontsize=9,
                color="#f6f8fc",
            )
        figura.tight_layout()
        grafica_estados = guardar(figura)

    return {
        "dias": grafica_dias,
        "productos": grafica_productos,
        "estados": grafica_estados,
    }


# ---------------------------------------------------------------------------
# Punto de entrada
# ---------------------------------------------------------------------------

def main(argv: list[str] | None = None) -> int:
    analizador = argparse.ArgumentParser(
        description="Genera gráficas del reporte mensual de SportVibes."
    )
    analizador.add_argument(
        "--mes",
        required=True,
        help="Mes en formato AAAA-MM (por ejemplo 2026-12).",
    )
    argumentos = analizador.parse_args(argv)

    try:
        mes = validar_mes(argumentos.mes)
        cargar_configuracion()

        base = conectar()
        try:
            datos = consultar(base, mes)
        finally:
            base.cerrar()

        anio, numero_mes = (int(parte) for parte in mes.split("-"))
        graficas = generar_graficas(datos, anio, numero_mes)
    except ErrorReporte as exc:
        print(str(exc), file=sys.stderr)
        return 1
    except Exception as exc:  # noqa: BLE001: se reporta al panel PHP
        print(f"Error inesperado al generar las gráficas: {exc}", file=sys.stderr)
        return 1

    import json
    json.dump(
        {"mes": mes, "graficas": graficas},
        sys.stdout,
        ensure_ascii=False,
    )
    return 0


if __name__ == "__main__":
    sys.exit(main())
