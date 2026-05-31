FROM php:7.4-apache

RUN apt-get update && \
    apt-get install -y libxml2-dev

RUN docker-php-ext-install soap

RUN a2enmod rewrite

RUN apt-get install -y \
        libzip-dev \
        zip \
  && docker-php-ext-install zip

RUN curl -sS https://getcomposer.org/installer | \
    php -- --install-dir=/usr/bin/ --filename=composer

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y cron

RUN echo "*/30 * * * * www-data /usr/local/bin/php /var/www/html/www/index.php app:check-xchange >> /var/www/html/log/cron.log 2>&1" > /etc/cron.d/abra-cron \
    && chmod 0644 /etc/cron.d/abra-cron

CMD cron && apache2-foreground
