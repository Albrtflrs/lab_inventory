#!/bin/bash
set -e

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

php artisan key:generate --force --no-interaction
php artisan optimize:clear

echo "🚀 Resetting database and seeding..."
php artisan migrate:fresh --seed --force

echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080