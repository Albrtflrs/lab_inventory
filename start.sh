#!/bin/bash
set -e

cat > .env <<EOF
APP_NAME="FelSciLabventory"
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

# ─── Payment Block Toggle ──────────────────────────────────────────
PAYMENT_BLOCK_ENABLED=${PAYMENT_BLOCK_ENABLED:-true}
EOF

php artisan key:generate --force --no-interaction
php artisan optimize:clear

echo "🚀 Running migrations on production database..."
php artisan migrate --force

echo "🚀 Seeding database..."
php artisan db:seed --force

# ─── 🔐 ACTIVATE PAYMENT BLOCK (only if enabled) ──────────────────
if [ "$PAYMENT_BLOCK_ENABLED" = "true" ]; then
    echo "🔐 Activating payment block for ALL users..."
    php artisan tinker --execute="
        App\Models\User::query()->update(['paid' => false]);

        \$total = App\Models\User::count();
        \$blocked = App\Models\User::where('paid', false)->count();
        \$allowed = App\Models\User::where('paid', true)->count();

        echo '✅ Payment block activated!';
        echo '📊 Total users: ' . \$total;
        echo '🔒 Blocked (paid=0): ' . \$blocked;
        echo '🔓 Allowed (paid=1): ' . \$allowed;
    "
else
    echo "✅ Payment block is DISABLED. All users can access the system."
fi

echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080