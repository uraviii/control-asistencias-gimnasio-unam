#!/usr/bin/env bash
set -e

# Instala dependencias de PHP si no existen (o si se montó un volumen vacío)
if [ ! -d "vendor" ]; then
    composer install --no-interaction --prefer-dist
fi

# Instala dependencias de Node y construye assets si no existen
if [ ! -d "node_modules" ]; then
    npm install
fi

# Prepara el .env si no existe
if [ ! -f ".env" ]; then
    cp .env.example .env
fi

# Genera la APP_KEY si no está definida
if ! grep -q "^APP_KEY=base64" .env; then
    php artisan key:generate --ansi
fi

# Espera a que MySQL esté disponible antes de migrar
if [ "${DB_CONNECTION}" = "mysql" ]; then
    echo "Esperando a MySQL en ${DB_HOST}:${DB_PORT}..."
    until mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT}" -u"${DB_USERNAME}" ${DB_PASSWORD:+-p$DB_PASSWORD} --silent; do
        sleep 2
    done
fi

php artisan config:clear
php artisan migrate --seed --force

# Construye assets una vez (para producción/uso normal); en dev usa `npm run dev` aparte
npm run build || true

exec php artisan serve --host=0.0.0.0 --port=8000