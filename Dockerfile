FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

RUN mkdir -p /var/lib/php/sessions \
    && chown www-data:www-data /var/lib/php/sessions \
    && chmod 770 /var/lib/php/sessions

RUN echo "session.save_path = /var/lib/php/sessions" > /usr/local/etc/php/conf.d/sessions.ini

COPY *.php *.html *.js *.css /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80