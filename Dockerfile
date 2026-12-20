FROM php:8.2-apache

RUN docker-php-ext-install mysqli \
    && a2enmod rewrite \
    && printf '%s\n' '<Directory /var/www/html/mvc-project>' \
        '    AllowOverride FileInfo' '</Directory>' \
        'RedirectMatch 302 ^/$ /mvc-project/users' \
        > /etc/apache2/conf-available/mvc-project.conf \
    && a2enconf mvc-project

COPY . /var/www/html/mvc-project/
