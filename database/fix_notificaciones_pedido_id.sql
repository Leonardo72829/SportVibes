-- Fix: Corregir pedido_id en notificaciones basándose en numero_pedido
-- Las notificaciones de soporte NO deben tener pedido_id
-- Las de pedidos deben apuntar al pedido correcto

USE sportvibes;

-- 1. Marcar notificaciones de soporte como NULL (no tienen pedido asociado)
UPDATE notificaciones SET pedido_id = NULL WHERE tipo = 'respuesta_soporte';

-- 2. Para las demás, extraer numero_pedido del asunto y buscar el ID correcto
-- Ejemplo: "Confirmación de tu pedido SV-20261126-5EB759" → SV-20261126-5EB759
UPDATE notificaciones n
SET pedido_id = (
  SELECT p.id FROM pedidos p 
  WHERE p.numero_pedido = SUBSTRING_INDEX(SUBSTRING_INDEX(n.asunto, 'SV-', -1), ' ', 1)
  LIMIT 1
)
WHERE tipo IN ('confirmacion', 'cambio_estado') AND pedido_id IS NULL;

-- 3. Verificar resultado
SELECT 'Notificaciones de soporte (NULL):' as tipo;
SELECT id, asunto, pedido_id FROM notificaciones WHERE tipo = 'respuesta_soporte' LIMIT 5;

SELECT 'Notificaciones de pedidos (con ID):' as tipo;
SELECT id, asunto, pedido_id FROM notificaciones WHERE tipo IN ('confirmacion', 'cambio_estado') LIMIT 10;
