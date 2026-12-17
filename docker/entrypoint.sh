#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Fallback variabel MySQL bawaan Railway jika DB_* belum diisi manual
if [ -z "${DB_HOST:-}" ] && [ -n "${MYSQLHOST:-}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-mysql}"
    export DB_HOST="${MYSQLHOST}"
    export DB_PORT="${MYSQLPORT:-3306}"
    export DB_DATABASE="${MYSQLDATABASE:-railway}"
    export DB_USERNAME="${MYSQLUSER:-root}"
    export DB_PASSWORD="${MYSQLPASSWORD:-}"
fi

if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY belum diatur, membuat key sementara..."
    export APP_KEY="$(php -r "echo 'base64:'.base64_encode(random_bytes(32));")"
fi

php artisan storage:link --force || true

# Tunggu database siap lalu jalankan migrasi
for i in $(seq 1 15); do
    if php artisan migrate --force; then
        break
    fi
    echo "Menunggu koneksi database (${i}/15)..."
    sleep 2
done

# Isi data awal otomatis hanya jika tabel users masih kosong
USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "0")
if [ "${USER_COUNT}" = "0" ]; then
    echo "Mengisi data awal (seeder)..."
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
