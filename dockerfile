# ─── Use the official PHP image with FPM ────────────────────────────
FROM php:8.2-fpm AS base

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ─── Set working directory ────────────────────────────────────────────
WORKDIR /var/www/html

# ─── Copy application files ──────────────────────────────────────────
COPY . .

# ─── Install PHP dependencies ────────────────────────────────────────
RUN composer install --no-dev --optimize-autoloader --no-interaction

# ─── Install Node dependencies and build frontend assets ────────────
RUN npm install --legacy-peer-deps
RUN npm run build

# ─── Create required directories and set permissions ────────────────
RUN mkdir -p /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ─── Prepare environment ─────────────────────────────────────────────
RUN cp .env.example .env || true
RUN php artisan key:generate --force

# ─── Cache configuration, routes, and views ──────────────────────────
RUN php artisan config:cache
RUN php artisan route:cache
RUN php artisan view:cache

# ─── Create startup script ───────────────────────────────────────────
COPY start.sh /start.sh
RUN chmod +x /start.sh

# ─── Expose port ──────────────────────────────────────────────────────
EXPOSE 8080

# ─── Use startup script to run migrations before serving ────────────
ENTRYPOINT ["/start.sh"]