# Build stage
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader

# Node build stage
FROM node:20-alpine AS node
WORKDIR /app
COPY package*.json ./
RUN npm ci

# Application stage
FROM php:8.3-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    curl \
    git \
    libpq-dev \
    libzip-dev \
    oniguruma-dev \
    sqlite-dev \
    && docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pdo_sqlite \
    zip \
    mbstring \
    opcache \
    && rm -rf /var/cache/apk/*

# Configure PHP
COPY --from=php:8.3-fpm-alpine /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini
RUN echo "memory_limit = 512M" >> /usr/local/etc/php/php.ini && \
    echo "upload_max_filesize = 100M" >> /usr/local/etc/php/php.ini && \
    echo "post_max_size = 100M" >> /usr/local/etc/php/php.ini

# Configure Nginx
RUN mkdir -p /var/log/nginx /var/run/nginx
COPY .docker/nginx.conf /etc/nginx/nginx.conf
COPY .docker/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /app

# Copy composer vendor
COPY --from=vendor /app/vendor ./vendor

# Copy node modules and built assets
COPY --from=node /app/node_modules ./node_modules
COPY --from=node /app/package*.json ./

# Copy application code
COPY . .

# Generate optimized autoloader
RUN composer dump-autoload --no-dev --optimize

# Build assets
COPY public ./public
RUN npm run build

# Create necessary directories
RUN mkdir -p storage/logs bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache

# Set Laravel environment to production
ENV APP_ENV=production

# Expose port
EXPOSE 8080

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
    CMD curl -f http://localhost:8080/health || exit 1

# Start script
COPY .docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

ENTRYPOINT ["/usr/local/bin/start.sh"]
