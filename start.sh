#!/bin/bash
set -e

# ─── Debug: print environment variables ──────────────────────────
echo "🔍 Environment variables:"
echo "APP_ENV: $APP_ENV"
echo "DB_HOST: $DB_HOST"
echo "DB_DATABASE: $DB_DATABASE"

# ─── Remove existing .env ────────────────────────────────────────
rm -f .env

# ─── Create .env ──────────────────────────────────────────────────
cat > .env <<EOF
APP_NAME="Felsci Labventory"
APP_ENV=${APP_ENV:-production}
APP_DEBUG=true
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
LOG_CHANNEL=stderr
EOF

# ─── Generate key ─────────────────────────────────────────────────
php artisan key:generate --force --no-interaction

# ─── Clear everything ─────────────────────────────────────────────
php artisan optimize:clear

# ─── Run migrations ──────────────────────────────────────────────
echo "🚀 Running migrations..."
php artisan migrate --force

# ─── List routes (debug) ─────────────────────────────────────────
echo "📋 Registered routes:"
php artisan route:list --columns=method,uri,name

# ─── Start server with error output to stderr ────────────────────
echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080 2>&1