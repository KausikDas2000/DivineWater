# ==========================================
# 1. FRONTEND BUILD
# ==========================================
FROM node:20-bookworm-slim AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==========================================
# 2. COMPOSER DEPENDENCIES
# ==========================================
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

COPY . .

RUN composer dump-autoload \
    --no-dev \
    --optimize


# ==========================================
# 3. PRODUCTION APPLICATION
# ==========================================
FROM php:8.2-fpm-bookworm

WORKDIR /var/www/html

# System dependencies
RUN apt-get update && apt-get install -y \
    nginx \
    supervisor \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libicu-dev \
    libonig-dev \
    unzip \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        bcmath \
        exif \
        pcntl \
        gd \
        zip \
        intl \
        opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*


# Copy Laravel application
COPY --from=vendor /app /var/www/html

# Copy compiled Tailwind and Vite assets
COPY --from=frontend /app/public/build /var/www/html/public/build

# Copy TiDB SSL certificate
COPY certs/isrgrootx1.pem /var/www/html/certs/isrgrootx1.pem

# Copy server configurations
COPY docker/nginx.conf /etc/nginx/sites-available/default

COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf


# Create Laravel directories
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache


# Render port
ENV PORT=10000

EXPOSE 10000

CMD ["/usr/bin/supervisord", "-n"]
