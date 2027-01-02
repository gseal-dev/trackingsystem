#!/bin/sh
# ============================================================================
#  Entrypoint for the local testing container.
#  Generates key, runs migrations + seed, links storage, then serves on :8000.
# ============================================================================
set -e

cd /app

# Make sure .env exists (testing defaults to sqlite)
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Force sqlite for testing (no MariaDB container needed)
sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env

# Ensure sqlite database file exists (bind mount may not have it on host yet)
if [ ! -f database/database.sqlite ]; then
    mkdir -p database
    touch database/database.sqlite
fi

# Ensure writable dirs exist (bind mount may not have them)
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# Generate application key if missing
if ! grep -q '^APP_KEY=' .env 2>/dev/null || [ -z "$(grep '^APP_KEY=' .env | cut -d= -f2)" ]; then
    php artisan key:generate --force --ansi 2>/dev/null || true
fi

# Fix permissions (bind mounts from Windows can reset bits)
chmod -R u+rwX,g+rwX storage bootstrap/cache database 2>/dev/null || true

# Run migrations and seeders
php artisan migrate --force --ansi 2>/dev/null || true
php artisan db:seed --force --ansi 2>/dev/null || true

# Link storage
php artisan storage:link 2>/dev/null || true

# Serve
exec php artisan serve --host=0.0.0.0 --port=8000
