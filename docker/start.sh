#!/bin/sh
set -e

# Pasang dependency kalau folder vendor belum ada
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction
fi

php artisan package:discover --ansi || true

# Buat APP_KEY otomatis kalau .env lokal belum punya
if [ -f .env ] && ! grep -q '^APP_KEY=base64' .env; then
  php artisan key:generate --force
fi

# Buat/ubah tabel sesuai migration terbaru
php artisan migrate --force

# Isi data contoh sekali saja (set RUN_SEED=true di environment cloud)
if [ "$RUN_SEED" = "true" ]; then
  php artisan db:seed --force
fi

# PORT diisi otomatis oleh platform cloud ; lokal pakai 8000
php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
