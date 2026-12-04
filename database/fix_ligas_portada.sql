-- Fix: Marcar todas las ligas para mostrar en portada
UPDATE ligas SET mostrar_en_portada = 1, activa = 1;

-- Verificación
SELECT id, nombre, activa, mostrar_en_portada FROM ligas;
