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

PAYMENT_BLOCK_ENABLED=${PAYMENT_BLOCK_ENABLED:-true}
EOF

php artisan key:generate --force --no-interaction
php artisan optimize:clear

# ─── Use migrate:fresh with CASCADE (PostgreSQL specific) ──────────
echo "🚀 Refreshing database (using migrate:fresh)..."
php artisan migrate:fresh --seed --force

# ─── Alternative: Use raw SQL to drop all tables with CASCADE ──────
# echo "🚀 Dropping all tables with CASCADE..."
# php artisan tinker --execute="
#     DB::statement('DROP SCHEMA public CASCADE;');
#     DB::statement('CREATE SCHEMA public;');
# "
# php artisan migrate --force
# php artisan db:seed --force

# ─── Fix: Update transactions status check constraint ──────────────
echo "🔧 Updating transactions status check constraint..."
php artisan tinker --execute="
try {
    DB::statement('ALTER TABLE transactions DROP CONSTRAINT IF EXISTS transactions_status_check;');
    DB::statement(\"ALTER TABLE transactions ADD CONSTRAINT transactions_status_check CHECK (status IN ('pending', 'approved', 'returned', 'overdue', 'pending_return', 'rejected'));\");
    echo '✅ Transactions status check constraint updated successfully!';
} catch (\Exception \$e) {
    echo '⚠️ Could not update constraint: ' . \$e->getMessage();
}
"

# ─── Payment block ──────────────────────────────────────────────────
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