# ─── Base image: PHP 8.2 with FPM ──────────────────────────────────
FROM php:8.2-fpm AS base

# ─── System dependencies ────────────────────────────────────────────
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

# ─── PHP extensions ────────────────────────────────────────────────
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# ─── Composer ──────────────────────────────────────────────────────
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ─── Working directory ─────────────────────────────────────────────
WORKDIR /var/www/html

# ─── Copy application files ────────────────────────────────────────
COPY . .

# ─── Install PHP dependencies (production) ────────────────────────
RUN composer install --no-dev --optimize-autoloader --no-interaction

# ─── Install Node dependencies and build frontend ─────────────────
RUN npm install --legacy-peer-deps
RUN npm run build

# ─── Create Laravel cache & storage directories ──────────────────
RUN mkdir -p /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ─── Prepare .env and generate app key ─────────────────────────────
RUN cp .env.example .env || true
RUN php artisan key:generate --force

# ─── Pre‑cache Laravel configuration, routes, and views ──────────
RUN php artisan config:cache
RUN php artisan route:cache
RUN php artisan view:cache

# ─── Copy startup script ────────────────────────────────────────────
COPY start.sh /start.sh
RUN chmod +x /start.sh

# ─── Port ───────────────────────────────────────────────────────────
EXPOSE 8080

# ─── Entrypoint: run migrations then start the server ──────────────
ENTRYPOINT ["/start.sh"]