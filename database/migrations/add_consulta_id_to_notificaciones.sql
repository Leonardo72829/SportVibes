-- Migration: Add consulta_id column to notificaciones table
-- Purpose: Enable support notifications to link to consultations instead of orders
-- Executed on: Production MySQL deployment

-- Check if column already exists before adding
SET @dbname = DATABASE();
SET @tablename = "notificaciones";
SET @columnname = "consulta_id";
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE 
    (TABLE_NAME = @tablename) AND 
    (COLUMN_NAME = @columnname) AND
    (TABLE_SCHEMA = @dbname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @dbname, ".", @tablename, " ADD COLUMN ", @columnname, " INT UNSIGNED NULL AFTER pedido_id, ADD CONSTRAINT fk_notificaciones_consulta FOREIGN KEY (", @columnname, ") REFERENCES consultas(id) ON DELETE CASCADE")
));

PREPARE stmt FROM @preparedStatement;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
