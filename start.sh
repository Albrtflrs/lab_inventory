#!/bin/bash
set -e

# ─── Debug: show current directory and files ──────────────────────
echo "Current directory: $(pwd)"
ls -la

# ─── Remove any existing .env ─────────────────────────────────────
rm -f .env

# ─── Create .env from environment variables ──────────────────────
cat > .env <<EOF
APP_NAME="Felsci Labventory"
APP_ENV=${APP_ENV:-production}
APP_DEBUG=true   # debug enabled
APP_URL=${APP_URL:-https://felscilabventory.onrender.com}
APP_KEY=

DB_CONNECTION=${DB_CONNECTION:-pgsql}
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT:-5432}
DB_DATABASE=${DB_DATABASE}
DB_USERNAME=${DB_USERNAME}
DB_PASSWORD=${DB_PASSWORD}

SESSION_DRIVER=file
CACHE_DRIVER=file
EOF

# ─── Generate application key ────────────────────────────────────
php artisan key:generate --force --no-interaction

# ─── Clear all cache ─────────────────────────────────────────────
php artisan optimize:clear

# ─── Run migrations (including session table if needed) ──────────
echo "🚀 Running migrations..."
php artisan migrate --force

# ─── Cache configuration, routes, and views ──────────────────────
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ─── Start the server ────────────────────────────────────────────
echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080