#!/bin/bash
set -e

echo "🚀 Running migrations..."
php artisan migrate --force

echo "🚀 Clearing config cache..."
php artisan config:clear

echo "🚀 Starting PHP server..."
php artisan serve --host=0.0.0.0 --port=8080