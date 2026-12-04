-- Migration: Add mostrar_en_portada column to ligas table
-- Date: 2026-12-04
-- Description: Add boolean column to track which leagues should be displayed on the homepage
-- Status: Fixes HTTP 500 error when accessing homepage due to missing column

USE sportvibes;

ALTER TABLE ligas ADD COLUMN mostrar_en_portada TINYINT(1) NOT NULL DEFAULT 0 AFTER activa;
