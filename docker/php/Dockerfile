FROM php:8.3-fpm

# -------------------------
# System dependencies
# -------------------------
RUN apt update \
    && apt install -y zlib1g-dev g++ git libicu-dev zip libzip-dev libpq-dev curl \
    && docker-php-ext-install intl opcache pdo pdo_pgsql pgsql \
    && pecl install apcu \
    && docker-php-ext-enable apcu \
    && docker-php-ext-configure zip \
    && docker-php-ext-install zip

# -------------------------
# Composer
# -------------------------
RUN curl -sS https://getcomposer.org/installer \
    | php -- --install-dir=/usr/local/bin --filename=composer

# -------------------------
# Symfony CLI
# -------------------------
RUN curl -sS https://get.symfony.com/cli/installer | bash \
    && mv /root/.symfony5/bin/symfony /usr/local/bin/symfony

# -------------------------
# Create non-root user
# -------------------------
ARG UID=1000
ARG GID=1000

RUN groupadd -g ${GID} appuser \
    && useradd -u ${UID} -g appuser -m appuser

# -------------------------
# Workdir & permissions
# -------------------------
WORKDIR /var/www/html
RUN chown -R appuser:appuser /var/www

# -------------------------
# Switch user
# -------------------------
USER appuser
