FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip git \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/fittrack
COPY . .

RUN composer install --working-dir=backend --no-dev --no-interaction --optimize-autoloader

RUN sed -i 's/\r$//' docker/start.sh docker/apache.conf \
    && cp docker/apache.conf /etc/apache2/sites-available/000-default.conf \
    && printf 'display_errors=Off\nlog_errors=On\nexpose_php=Off\ndate.timezone=Europe/Sarajevo\n' > /usr/local/etc/php/conf.d/fittrack.ini \
    && mkdir -p backend/logs \
    && chown -R www-data:www-data backend/logs

ENV APP_ENV=production

CMD ["sh", "docker/start.sh"]