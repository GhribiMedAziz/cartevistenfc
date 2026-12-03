#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-10000}"

# Adapter le port Apache à la variable $PORT fournie par Render
sed -ri "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT_TO_USE}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/{cache,sessions,views} storage/app/public/logos storage/app/public/photos bootstrap/cache

# Copier le logo démo Mhirsi si absent (utile sur disque éphémère Render)
if [ -f resources/assets/mhirsi-logo.png ] && [ ! -f storage/app/public/logos/mhirsi-logo.png ]; then
    cp resources/assets/mhirsi-logo.png storage/app/public/logos/mhirsi-logo.png
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

# Envoyer les logs Laravel vers Render Logs par défaut
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"

# Générer une clé applicative si APP_KEY n'est pas fourni dans Render
if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache

php artisan migrate --force

if [ "${SEED_DEMO:-false}" = "true" ]; then
    php artisan db:seed --class=MhirsiDemoSeeder --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
