FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    nginx \
    supervisor \
    nodejs \
    npm \
    curl \
    bash

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN docker-php-ext-install pdo_mysql bcmath

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader && \
    npm install --ignore-scripts && \
    npm run build && \
    php artisan storage:link && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/start.sh /start.sh

RUN chmod +x /start.sh && \
    chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 8080

CMD ["/start.sh"]
