-- Fix definitivo: marcar todas las ligas para portada
-- Ejecutar: mysql -u sportvibes sportvibes < database/fix_ligas_final.sql

-- 1. Verificar estado actual
SELECT 'Estado ANTES del fix:' as estado;
SELECT id, nombre, activa, mostrar_en_portada FROM ligas ORDER BY id;

-- 2. Aplicar fix
UPDATE ligas SET activa = 1, mostrar_en_portada = 1;

-- 3. Verificar estado final
SELECT 'Estado DESPUÉS del fix:' as estado;
SELECT id, nombre, activa, mostrar_en_portada FROM ligas ORDER BY id;

-- 4. Verificar que la consulta de portada devuelve algo
SELECT 'Resultado de consulta de portada (lo que ve el usuario):' as estado;
SELECT id, nombre FROM ligas WHERE activa = 1 AND mostrar_en_portada = 1 ORDER BY id;
