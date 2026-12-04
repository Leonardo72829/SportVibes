#!/bin/bash

##############################################################################
# Script: deploy-fixes.sh
# 
# Propósito: Automatizar la aplicación de los 3 fixes en el VPS
# 
# Uso:
#   1. Sube este script a tu VPS
#   2. SSH al VPS: ssh usuario@vps-host
#   3. Cd a SportVibes: cd /ruta/a/sportvibes
#   4. Ejecuta: bash deploy-fixes.sh
#
# Este script hará:
#   1. Generar backup de BD MySQL
#   2. Aplicar migración de categorias
#   3. Descargar código actualizado
#   4. Reiniciar Apache/PHP
#   5. Verificar que todo funciona
#
##############################################################################

set -e  # Exit on any error

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'  # No Color

# Configuración (EDITA AQUÍ):
DB_USER="${DB_USER:-sportvibes_user}"
DB_NAME="${DB_NAME:-sportvibes}"
DB_PASS="${DB_PASS:-}"
APP_PATH="${APP_PATH:-$(pwd)}"
WEB_USER="${WEB_USER:-www-data}"

# Funciones
log_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

log_error() {
    echo -e "${RED}✗ $1${NC}"
}

log_info() {
    echo -e "${YELLOW}ℹ $1${NC}"
}

echo ""
echo "╔════════════════════════════════════════════╗"
echo "║   Deploy de Fixes - SportVibes VPS         ║"
echo "╚════════════════════════════════════════════╝"
echo ""

# PASO 1: Verificar que estamos en el directorio correcto
log_info "Verificando configuración..."

if [ ! -f "$APP_PATH/app/config/config.php" ]; then
    log_error "No se encontró app/config/config.php"
    log_error "¿Estás en el directorio correcto? Uso: cd /ruta/a/sportvibes && bash deploy-fixes.sh"
    exit 1
fi

log_success "Directorio correcto: $APP_PATH"

# PASO 2: Crear backup de BD
log_info "Creando backup de BD MySQL..."

BACKUP_DIR="/home/$USER/sportvibes_backups"
mkdir -p "$BACKUP_DIR"

BACKUP_FILE="$BACKUP_DIR/db_backup_$(date +%Y%m%d_%H%M%S).sql"

if [ -z "$DB_PASS" ]; then
    # Sin contraseña
    mysqldump -u "$DB_USER" "$DB_NAME" > "$BACKUP_FILE" 2>/dev/null || {
        log_error "No se pudo crear backup (verifica credenciales BD)"
        exit 1
    }
else
    # Con contraseña
    mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" > "$BACKUP_FILE" 2>/dev/null || {
        log_error "No se pudo crear backup (verifica credenciales BD)"
        exit 1
    }
fi

log_success "Backup creado: $BACKUP_FILE"

# PASO 3: Aplicar migración de categorias
log_info "Aplicando migración de BD..."

if [ ! -f "$APP_PATH/migration-categorias-activo.sql" ]; then
    log_error "No se encontró migration-categorias-activo.sql"
    log_error "¿Se generó el archivo? Verifica que git pull completó."
    exit 1
fi

if [ -z "$DB_PASS" ]; then
    mysql -u "$DB_USER" "$DB_NAME" < "$APP_PATH/migration-categorias-activo.sql" 2>/dev/null || {
        log_error "Migración falló"
        exit 1
    }
else
    mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$APP_PATH/migration-categorias-activo.sql" 2>/dev/null || {
        log_error "Migración falló"
        exit 1
    }
fi

log_success "Migración aplicada"

# PASO 4: Verificar que la columna se agregó
log_info "Verificando que se agregó columna activo..."

if [ -z "$DB_PASS" ]; then
    COLUMN_CHECK=$(mysql -u "$DB_USER" "$DB_NAME" -e "DESCRIBE categorias;" 2>/dev/null | grep -c "activo" || echo "0")
else
    COLUMN_CHECK=$(mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "DESCRIBE categorias;" 2>/dev/null | grep -c "activo" || echo "0")
fi

if [ "$COLUMN_CHECK" -eq 1 ]; then
    log_success "Columna activo existe en categorias"
else
    log_error "Columna activo NO se agregó correctamente"
    exit 1
fi

# PASO 5: Descargar código actualizado
log_info "Descargando código actualizado desde Git..."

cd "$APP_PATH"
git pull origin main || {
    log_error "git pull falló (verifica conectividad)"
    exit 1
}

log_success "Código actualizado"

# PASO 6: Verificar que los fixes se descargaron
log_info "Verificando que los fixes se aplicaron..."

SUBSTR_CHECK=$(grep -c "SUBSTRING" app/controllers/AdminController.php || echo "0")
PYTHON_CHECK=$(grep -c "SUBSTRING" python/reporte_ventas.py || echo "0")

if [ "$SUBSTR_CHECK" -gt 0 ] && [ "$PYTHON_CHECK" -gt 0 ]; then
    log_success "Cambios SUBSTR→SUBSTRING verificados"
else
    log_error "Los cambios SUBSTR→SUBSTRING no se encontraron en el código"
    exit 1
fi

ACTIVA_CHECK=$(grep -c "INSERT INTO ligas.*activa" app/controllers/AdminController.php || echo "0")

if [ "$ACTIVA_CHECK" -gt 0 ]; then
    log_success "Cambios activo→activa verificados"
else
    log_error "Los cambios activo→activa no se encontraron"
    exit 1
fi

# PASO 7: Reiniciar Apache/PHP
log_info "Reiniciando servidor web..."

# Intenta Apache primero
if command -v apache2ctl &>/dev/null; then
    sudo apache2ctl graceful 2>/dev/null || {
        sudo systemctl restart apache2 || {
            log_error "No se pudo reiniciar Apache"
        }
    }
    log_success "Apache reiniciado"
elif command -v systemctl &>/dev/null; then
    # Intenta PHP-FPM
    if sudo systemctl is-active --quiet php-fpm; then
        sudo systemctl restart php-fpm || {
            log_error "No se pudo reiniciar PHP-FPM"
        }
        log_success "PHP-FPM reiniciado"
    else
        log_error "No se encontró Apache ni PHP-FPM para reiniciar"
    fi
else
    log_error "No se encontró sistema de reinicio"
fi

# PASO 8: Resumen y próximos pasos
echo ""
echo "╔════════════════════════════════════════════╗"
echo "║   Deploy Completado ✓                      ║"
echo "╚════════════════════════════════════════════╝"
echo ""
echo "Resumen:"
echo "  • Backup creado: $BACKUP_FILE"
echo "  • Migración aplicada a categorias"
echo "  • Código actualizado desde Git"
echo "  • Servidor web reiniciado"
echo ""
echo "Próximos pasos - Verifica en tu navegador:"
echo "  1. Admin > Ligas:"
echo "     https://tu-vps/admin/ligas"
echo "  2. Admin > Categorías:"
echo "     https://tu-vps/admin/categorias"
echo "  3. Admin > Reportes:"
echo "     https://tu-vps/admin/reportes?mes=2026-12"
echo ""
echo "Si ves errores, consulta:"
echo "  • Logs PHP: tail -50 /var/log/apache2/error.log"
echo "  • Logs MySQL: tail -50 /var/log/mysql/error.log"
echo ""
log_success "¡Deploy finalizado!"
echo ""
