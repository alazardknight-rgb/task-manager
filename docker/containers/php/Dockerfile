FROM php:7.4.3-fpm-alpine

# Системные зависимости
RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    icu-dev \
    libxml2-dev \
    mysql-client \
    supervisor \
    tzdata

# PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mysqli \
        mbstring \
        zip \
        exif \
        pcntl \
        gd \
        intl \
        soap \
        xml \
        opcache

# Redis
#RUN pecl install redis \
#    && docker-php-ext-enable redis \
#    && rm -rf /tmp/pear

RUN echo "memory_limit = 2G" > /usr/local/etc/php/conf.d/memory-limit.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP configuration
COPY php.ini /usr/local/etc/php/conf.d/40-custom.ini

WORKDIR /var/www

EXPOSE 9000

CMD ["php-fpm", "-F"]