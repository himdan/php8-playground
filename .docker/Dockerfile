FROM php:8.4.1-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions (optional but common)
#RUN docker-php-ext-install pdo pdo_mysql

# Install Xdebug
RUN pecl install xdebug  && docker-php-ext-enable xdebug
COPY ./.docker/php-ini/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini
# Install coverage
RUN pecl install pcov && docker-php-ext-enable pcov
COPY ./.docker/php-ini/pcov.ini /usr/local/etc/php/conf.d/pcov.ini


# Install Composer (from official image)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

#  copy the source code
COPY ./app /app

WORKDIR /app

RUN useradd -u 1000 -m phpuser
USER phpuser