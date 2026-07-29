#!/usr/bin/env bash
set -e

# Instala dependencias de PHP si faltan (el volumen nombrado crea el
# directorio vacío al montarse, así que hay que chequear el contenido,
# no solo la existencia del directorio)
if [ -z "$(ls -A vendor 2>/dev/null)" ]; then
    composer install --no-interaction --prefer-dist
fi

# Instala dependencias de Node si faltan (mismo motivo)
if [ -z "$(ls -A node_modules 2>/dev/null)" ]; then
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
    intentos=0
    until mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT}" -u"${DB_USERNAME}" ${DB_PASSWORD:+-p$DB_PASSWORD} --protocol=tcp --skip-ssl --silent; do
        intentos=$((intentos + 1))
        if [ "$intentos" -ge 15 ]; then
            echo "No se pudo conectar a MySQL tras 15 intentos. Mostrando el error real:"
            mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT}" -u"${DB_USERNAME}" ${DB_PASSWORD:+-p$DB_PASSWORD} --protocol=tcp --skip-ssl
            exit 1
        fi
        sleep 2
    done
    echo "MySQL disponible."
fi


php artisan config:clear
php artisan migrate --force

# Los seeders del proyecto no son idempotentes (usan create()/insert() sin
# comprobar duplicados), así que fallan a partir del segundo arranque. Se
# ejecutan sin abortar el contenedor cuando la base ya tiene datos.
php artisan db:seed --force || echo "Siembra omitida: la base ya contiene datos."

# Construye assets una vez (para producción/uso normal); en dev usa `npm run dev` aparte
npm run build || true

exec php artisan serve --host=0.0.0.0 --port=8000