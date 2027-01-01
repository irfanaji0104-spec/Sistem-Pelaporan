#!/bin/sh
set -e

cd /var/www/html

# Render gives a PORT (default 10000). Make Apache listen on it.
PORT="${PORT:-10000}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf
a2enconf servername >/dev/null

# Render sets RENDER_EXTERNAL_URL; use it as APP_URL when APP_URL is empty.
if [ -n "$RENDER_EXTERNAL_URL" ] && [ -z "$APP_URL" ]; then
  export APP_URL="$RENDER_EXTERNAL_URL"
fi

# Render's generated secret has no "base64:" prefix; Laravel needs it.
if [ -n "$APP_KEY" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ]; then
  export APP_KEY="base64:${APP_KEY}"
fi

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# SQLite fallback: make sure the database file exists.
if [ -z "$DB_CONNECTION" ] || [ "$DB_CONNECTION" = "sqlite" ]; then
  DB_FILE="${DB_DATABASE:-database/database.sqlite}"
  case "$DB_FILE" in
    /*) : ;;
    *) DB_FILE="/var/www/html/${DB_FILE#./}" ;;
  esac
  mkdir -p "$(dirname "$DB_FILE")"
  [ -f "$DB_FILE" ] || touch "$DB_FILE"
fi

chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link --force >/dev/null 2>&1 || true

php artisan migrate --force

# Seed master data (idempotent: updateOrCreate only).
if [ "$SEED_DATABASE" = "true" ]; then
  for seeder in UserSeeder KategoriSeeder LokasiSeeder PetugasSeeder; do
    php artisan db:seed --class="Database\\Seeders\\${seeder}" --force
  done
fi

php artisan config:cache
php artisan view:cache

exec apache2-foreground
