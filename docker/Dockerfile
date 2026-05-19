FROM php:8.3-fpm-alpine

# set perm into 33:33
RUN apk add --no-cache shadow && \
    usermod -u 33 www-data && \
    groupmod -g 33 www-data

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    postgresql-dev \
    libzip-dev \
    linux-headers \
    rabbitmq-c-dev \
    autoconf \
    g++ \
    make \
    icu-data-full

# Install PHP extensions
RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd zip sockets

# Install AMQP extension for RabbitMQ
RUN pecl install amqp && docker-php-ext-enable amqp

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

RUN id

# Fix permissions (not need for now/ see fix-perm.sh)
#RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
#    mkdir -p /var/www/storage/framework/{sessions,views,cache,testing} && \
#    chmod -R 755 /var/www/storage /var/www/bootstrap/cache

USER www-data
