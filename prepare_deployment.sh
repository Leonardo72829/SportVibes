#!/bin/bash
# Script para preparar SportVibes para deployment
# Ejecutar en el VPS después de clonar/subir el repositorio

set -e  # Exit on error

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║           PREPARANDO SPORTVIBES PARA PRODUCCIÓN                ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

# 1. Verificar que estamos en el directorio correcto
if [ ! -f "public/index.php" ]; then
    echo "❌ Error: No se encuentra public/index.php"
    echo "   Ejecuta este script desde la raíz del proyecto SportVibes"
    exit 1
fi

echo "1️⃣  Verificando estructura del proyecto..."
test -d "app" && echo "   ✅ Carpeta app/ existe"
test -d "public" && echo "   ✅ Carpeta public/ existe"
test -d "database" && echo "   ✅ Carpeta database/ existe"
test -f "composer.json" && echo "   ✅ composer.json existe"
echo ""

# 2. Crear archivo .env si no existe
echo "2️⃣  Configurando variables de ambiente..."
if [ ! -f ".env" ]; then
    echo "   Creando .env desde .env.example..."
    cp .env.example .env
    echo "   ⚠️  Edita .env con la configuración correcta para producción"
    echo "   APP_DEBUG=false"
    echo "   APP_URL=https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host"
else
    echo "   ✅ .env ya existe"
fi
echo ""

# 3. Instalar dependencias PHP
echo "3️⃣  Instalando dependencias PHP..."
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
    echo "   ✅ Dependencias instaladas"
else
    echo "   ⚠️  Composer no encontrado. Instálalo con:"
    echo "   curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer"
fi
echo ""

# 4. Configurar permisos
echo "4️⃣  Configurando permisos de archivos..."
chmod 755 public
chmod 644 public/index.php public/*.html
chmod 755 app
chmod 755 database
chmod 644 database/sportvibes.db
echo "   ✅ Permisos configurados"
echo ""

# 5. Verificar base de datos
echo "5️⃣  Verificando base de datos..."
if [ -f "database/sportvibes.db" ]; then
    echo "   ✅ Base de datos existe"
    # Verificar que la BD es válida
    if sqlite3 database/sportvibes.db "SELECT COUNT(*) FROM productos;" &> /dev/null; then
        echo "   ✅ Base de datos es válida"
    else
        echo "   ❌ Error: Base de datos corrupta o inaccesible"
        exit 1
    fi
else
    echo "   ❌ Error: database/sportvibes.db no encontrada"
    exit 1
fi
echo ""

# 6. Crear directorios necesarios
echo "6️⃣  Creando directorios necesarios..."
mkdir -p storage/logs
mkdir -p storage/cache
mkdir -p public/assets
chmod 755 storage storage/logs storage/cache
echo "   ✅ Directorios creados"
echo ""

# 7. Verificar acceso a web
echo "7️⃣  Verificando configuración web..."
if [ -f "public/.htaccess" ]; then
    echo "   ✅ .htaccess existe (Apache)"
else
    echo "   ⚠️  .htaccess no encontrado. Verifica la configuración del servidor web."
fi
echo ""

# 8. Resumen
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                    DEPLOYMENT COMPLETADO                      ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""
echo "✅ SportVibes está listo para producción"
echo ""
echo "📋 Próximos pasos:"
echo "   1. Edita .env con configuración de producción"
echo "   2. Verifica que el servidor web apunta a ./public/"
echo "   3. Reinicia el servidor web"
echo "   4. Accede a: https://0eff9e15-8d1c-467d-ad17-b090a94f5d73.clouding.host"
echo ""
echo "🔒 Recuerda:"
echo "   - APP_DEBUG=false en producción"
echo "   - Cambiar credenciales de demo"
echo "   - Configurar HTTPS correctamente"
echo "   - Hacer backup de la BD regularmente"
echo ""
