#!/bin/sh
set -e

cd /var/www/html

# Render gives a PORT (default 10000). Make Apache listen on it.
PORT="${PORT:-10000}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf
a2enconf servername >/dev/null

# Keep the Apache memory footprint small (free hosts give 256 MB RAM).
cat > /etc/apache2/mods-available/mpm_prefork.conf <<'MPM'
<IfModule mpm_prefork_module>
    StartServers             2
    MinSpareServers          1
    MaxSpareServers          3
    MaxRequestWorkers        10
    MaxConnectionsPerChild   500
</IfModule>
MPM

# Render sets RENDER_EXTERNAL_URL; use it as APP_URL when APP_URL is empty.
if [ -n "$RENDER_EXTERNAL_URL" ] && [ -z "$APP_URL" ]; then
  export APP_URL="$RENDER_EXTERNAL_URL"
fi

# Render's generated secret has no "base64:" prefix; Laravel needs it.
if [ -n "$APP_KEY" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ]; then
  export APP_KEY="base64:${APP_KEY}"
fi

# Hosts that do not provide APP_KEY (e.g. Back4App): make one for this container.
if [ -z "$APP_KEY" ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
  echo "APP_KEY not set; generated a temporary key for this container."
fi

# Sensible defaults for hosts without a blueprint (e.g. Back4App).
: "${APP_ENV:=production}"
: "${APP_DEBUG:=false}"
: "${LOG_CHANNEL:=stderr}"
export APP_ENV APP_DEBUG LOG_CHANNEL

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# Hosts with managed databases (e.g. EthioDeploy addons) inject DATABASE_URL.
# Map it to Laravel's DB settings so the app uses MySQL instead of SQLite.
if [ -n "$DATABASE_URL" ]; then
  case "$DATABASE_URL" in
    mysql://*|mysql2://*|mariadb://*) : "${DB_CONNECTION:=mysql}" ;;
    postgres://*|postgresql://*) : "${DB_CONNECTION:=pgsql}" ;;
  esac
  : "${DB_URL:=$DATABASE_URL}"
  export DB_CONNECTION DB_URL
  echo "Using database from DATABASE_URL (connection: ${DB_CONNECTION:-default})."
fi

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

# Seed master data (idempotent: updateOrCreate only). Set SEED_DATABASE=false to skip.
if [ "${SEED_DATABASE:-true}" != "false" ]; then
  for seeder in UserSeeder KategoriSeeder LokasiSeeder PetugasSeeder; do
    php artisan db:seed --class="Database\\Seeders\\${seeder}" --force
  done
fi

php artisan config:cache

# SQLite files created by root during migrate must be writable by Apache (www-data).
chown -R www-data:www-data database storage bootstrap/cache

php artisan view:cache

exec apache2-foreground
