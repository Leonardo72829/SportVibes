#!/usr/bin/env python3
"""Genera las gráficas del reporte mensual para el panel PHP.

Reutiliza las consultas y el estilo de `reporte_ventas.py`. Escribe en la salida
estándar un JSON con las tres gráficas codificadas en base64:

    {"mes": "2026-12", "graficas": {"dias": "...", "productos": "...", "estados": "..."}}

Los errores se envían a la salida de error y el proceso termina con código 1.
"""

from __future__ import annotations

import argparse
import json
import sys

import reporte_ventas as reporte


def main(argv: list[str] | None = None) -> int:
    analizador = argparse.ArgumentParser(
        description="Genera las gráficas del reporte mensual de SportVibes."
    )
    analizador.add_argument(
        "--mes",
        required=True,
        help="Mes en formato AAAA-MM (por ejemplo 2026-12).",
    )
    argumentos = analizador.parse_args(argv)

    try:
        mes = reporte.validar_mes(argumentos.mes)
        reporte.cargar_configuracion()

        base = reporte.conectar()
        try:
            datos = reporte.consultar(base, mes)
        finally:
            base.cerrar()

        anio, numero_mes = (int(parte) for parte in mes.split("-"))
        graficas = reporte.generar_graficas(datos, anio, numero_mes)
    except reporte.ErrorReporte as exc:
        print(str(exc), file=sys.stderr)
        return 1
    except Exception as exc:  # noqa: BLE001: se reporta al panel PHP
        print(f"Error inesperado al generar las gráficas: {exc}", file=sys.stderr)
        return 1

    json.dump(
        {"mes": mes, "graficas": graficas},
        sys.stdout,
        ensure_ascii=False,
    )
    return 0


if __name__ == "__main__":
    sys.exit(main())
