# ─── Base image ────────────────────────────────────────────────────
FROM php:8.2-fpm AS base

# ─── System dependencies ──────────────────────────────────────────
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# ─── PHP extensions ──────────────────────────────────────────────
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd pdo_pgsql pgsql

# ─── Composer ────────────────────────────────────────────────────
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ─── Working directory ───────────────────────────────────────────
WORKDIR /var/www/html

# ─── Copy application files ──────────────────────────────────────
COPY . .

# ─── Install PHP dependencies ────────────────────────────────────
RUN composer install --no-dev --optimize-autoloader --no-interaction

# ─── Install Node dependencies ──────────────────────────────────
RUN npm install --legacy-peer-deps

# ─── Build frontend assets ──────────────────────────────────────
RUN npm run build || (echo "❌ npm run build failed" && exit 1)

# ─── Verify build output ────────────────────────────────────────
RUN echo "📂 Contents of public/build:" && ls -la public/build/ || (echo "❌ public/build missing!" && exit 1)
RUN test -f public/build/manifest.json && echo "✅ Manifest found" || (echo "❌ Manifest missing – check build configuration" && exit 1)
RUN echo "📄 Manifest content:" && cat public/build/manifest.json

# ─── Create Laravel cache & storage directories ──────────────────
RUN mkdir -p /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ─── Copy startup script ──────────────────────────────────────────
COPY start.sh /start.sh
RUN chmod +x /start.sh

# ─── Port ─────────────────────────────────────────────────────────
EXPOSE 8080

# ─── Entrypoint ──────────────────────────────────────────────────
ENTRYPOINT ["/start.sh"]