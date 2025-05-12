FROM php:8.3-fpm-bullseye
SHELL ["/bin/bash", "-oeux", "pipefail", "-c"]

# timezone environment
ENV TZ=Asia/Tokyo \
  LANG=ja_JP.UTF-8 \
  LANGUAGE=ja_JP:ja

# Install dependencies and Composer
RUN apt-get update && \
    apt-get -y install git libicu-dev libonig-dev libzip-dev unzip locales ghostscript imagemagick libpng-dev libjpeg-dev libjpeg62-turbo-dev libfreetype6-dev supervisor cron sudo procps && \
    # curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer && \
    pecl install xdebug && \
    docker-php-ext-configure gd --with-jpeg --with-freetype && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* && \
    locale-gen ja_JP.UTF-8 && \
    localedef -f UTF-8 -i ja_JP ja_JP.UTF-8 && \
    mkdir /var/run/php-fpm && \
    docker-php-ext-install intl pdo_mysql zip bcmath gd

# Composer install for Laravel dependencies
WORKDIR /var/www/html
# RUN composer install --no-dev --optimize-autoloader

# PHP設定
COPY ./php/zzz-www.conf /usr/local/etc/php-fpm.d/zzz-www.conf
COPY ./php/php.ini /usr/local/etc/php/conf.d/php.ini

# Supervisor 設定
COPY ./php/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY ./php/crontab /etc/cron.d/crontab

RUN chmod 0644 /etc/cron.d/crontab
RUN touch /var/log/cron.log
RUN crontab /etc/cron.d/crontab

CMD bash -c "cron && /usr/bin/supervisord -c /etc/supervisor/supervisord.conf && php-fpm"
# CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
