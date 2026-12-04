-- Migración: Renombrar columna activo a activa en tabla ligas
-- Esto asegura consistencia entre SQLite (desarrollo) y MySQL (producción)
-- Fecha: 2026-12-04

-- SQLite no permite ALTER COLUMN directamente, así que se debe recrear la tabla
-- Pasos:
-- 1. Deshabilitar foreign keys temporalmente
-- 2. Crear tabla temporal con la estructura correcta
-- 3. Copiar datos desde tabla antigua
-- 4. Eliminar tabla antigua
-- 5. Renombrar tabla temporal a nombre original
-- 6. Reabilitar foreign keys

PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

-- Crear tabla temporal con nombre correcto para la columna
CREATE TABLE IF NOT EXISTS ligas_new (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre TEXT NOT NULL UNIQUE,
  activa INTEGER NOT NULL DEFAULT 1,
  mostrar_en_portada INTEGER NOT NULL DEFAULT 0
);

-- Copiar datos desde tabla antigua
INSERT INTO ligas_new (id, nombre, activa, mostrar_en_portada)
SELECT id, nombre, activo, COALESCE(mostrar_en_portada, 0) FROM ligas;

-- Eliminar tabla antigua
DROP TABLE ligas;

-- Renombrar tabla nueva al nombre original
ALTER TABLE ligas_new RENAME TO ligas;

COMMIT;

PRAGMA foreign_keys = ON;
