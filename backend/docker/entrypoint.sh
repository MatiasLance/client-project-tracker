#!/bin/sh
set -e

echo "Waiting for MySQL..."
until php -r "new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: '3306') . ';dbname=' . getenv('DB_DATABASE'),
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD')
);" >/dev/null 2>&1; do
  sleep 2
done

echo "MySQL is ready."

php artisan config:clear --no-interaction
php artisan migrate --force --no-interaction

if [ "${RUN_SEEDERS:-true}" = "true" ]; then
  php artisan db:seed --force --no-interaction
fi

exec "$@"
