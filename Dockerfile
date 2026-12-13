# ==========================================
# 1. Frontend Build
# ==========================================
FROM node:20-bookworm-slim AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm install

COPY . .

RUN npm run build


# ==========================================
# 2. Composer Dependencies
# ==========================================
FROM composer:2 AS vendor

WORKDIR /app

COPY . .

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader


# ==========================================
# 3. Production Application
# ==========================================
FROM php:8.2-fpm-bookworm

WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y
    nginx
    supervisor
    libzip-dev
    libpng-dev
    libjpeg62-turbo-dev
    libfreetype6-dev
    libicu-dev
    libonig-dev
    unzip
    curl
    && docker-php-ext-configure gd --with-freetype --with-jpeg
    && docker-php-ext-install
        pdo_mysql
        mbstring
        bcmath
        exif
        pcntl
        gd
        zip
        intl
        opcache
    && apt-get clean
    && rm -rf /var/lib/apt/lists/*


# Copy Laravel application
COPY --from=vendor /app /var/www/html

# Copy compiled frontend assets
COPY --from=frontend /app/public/build /var/www/html/public/build

# Copy TiDB SSL certificate
COPY certs/isrgrootx1.pem /var/www/html/certs/isrgrootx1.pem

# Copy Nginx configuration
COPY docker/nginx.conf /etc/nginx/sites-available/default

# Copy Supervisor configuration
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf


# ==========================================
# 4. Laravel Directory Permissions
# ==========================================
RUN mkdir -p
    /var/www/html/storage/framework/cache
    /var/www/html/storage/framework/sessions
    /var/www/html/storage/framework/views
    /var/www/html/storage/logs
    /var/www/html/bootstrap/cache
    && chown -R www-data:www-data
        /var/www/html/storage
        /var/www/html/bootstrap/cache


# ==========================================
# 5. Render Configuration
# ==========================================
ENV PORT=10000

EXPOSE 10000

CMD ["/usr/bin/supervisord", "-n"]
