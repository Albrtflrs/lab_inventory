#!/bin/bash
set -e

# ─── Create .env from environment variables ──────────────────────
cat > .env <<EOF
APP_NAME="Felsci Labventory"
APP_ENV=${APP_ENV:-production}
APP_DEBUG=${APP_DEBUG:-false}
APP_URL=${APP_URL:-https://felscilabventory.onrender.com}
APP_KEY=

DB_CONNECTION=${DB_CONNECTION:-pgsql}
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT:-5432}
DB_DATABASE=${DB_DATABASE}
DB_USERNAME=${DB_USERNAME}
DB_PASSWORD=${DB_PASSWORD}

SESSION_DRIVER=${SESSION_DRIVER:-file}
CACHE_DRIVER=${CACHE_DRIVER:-file}
EOF

# ─── Debug: list build directory ──────────────────────────────────
echo "📂 Contents of public/build:"
ls -la /var/www/html/public/build || echo "public/build not found!"
echo "📄 Manifest content:"
cat /var/www/html/public/build/manifest.json || echo "manifest.json not found!"

# ─── Generate application key ────────────────────────────────────
php artisan key:generate --force --no-interaction

# ─── Clear any cached config, routes, views ─────────────────────
php artisan config:clear
php artisan route:clear
php artisan view:clear

# ─── Cache configuration, routes, and views ──────────────────────
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ─── Run migrations ──────────────────────────────────────────────
echo "🚀 Running migrations..."
php artisan migrate --force

# ─── Start the server ────────────────────────────────────────────
echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080