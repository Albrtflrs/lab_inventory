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

# ─── Copy application files (excluding .dockerignore) ────────────────
COPY . .

# ─── Install PHP dependencies ────────────────────────────────────────
RUN composer install --no-dev --optimize-autoloader --no-interaction

# ─── Install Node dependencies and build frontend assets ────────────
RUN npm install --legacy-peer-deps
RUN npm run build

# ─── Set permissions for Laravel storage and cache ──────────────────
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ─── Prepare environment ─────────────────────────────────────────────
# Copy .env.example to .env (will be overwritten by Render's env vars)
RUN cp .env.example .env || true
RUN php artisan key:generate --force

# ─── Expose port and start the server ────────────────────────────────
EXPOSE 8080
CMD php artisan serve --host=0.0.0.0 --port=8080