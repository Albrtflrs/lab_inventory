# ─── Base image ────────────────────────────────────────────────────
FROM php:8.2-fpm AS base

# ─── System dependencies ──────────────────────────────────────────
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libpq-dev zip unzip nodejs npm \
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
RUN npm run build || (echo "❌ Build failed" && exit 1)

# ─── Verify and generate manifest if missing ────────────────────
RUN echo "📂 Contents of public/build:" && ls -la public/build/ || (echo "❌ public/build missing!" && exit 1)

RUN if [ ! -f public/build/manifest.json ]; then \
        echo "⚠️  Manifest missing – generating from existing files..." && \
        JS_FILE=$(ls public/build/app-*.js 2>/dev/null | head -n1) && \
        CSS_FILE=$(ls public/build/app-*.css 2>/dev/null | head -n1) && \
        if [ -n "$JS_FILE" ] && [ -n "$CSS_FILE" ]; then \
            echo "{\"resources/js/app.js\": {\"file\": \"$(basename $JS_FILE)\", \"src\": \"resources/js/app.js\", \"isEntry\": true, \"css\": [\"$(basename $CSS_FILE)\"]}}" > public/build/manifest.json; \
            echo "✅ Manifest created with $(basename $JS_FILE) and $(basename $CSS_FILE)"; \
        else \
            echo "❌ Could not find app.js or app.css – build may have failed"; \
            exit 1; \
        fi \
    else \
        echo "✅ Manifest found"; \
    fi

RUN echo "📄 Final manifest content:" && cat public/build/manifest.json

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