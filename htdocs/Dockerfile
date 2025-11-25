FROM php:7.4-apache
RUN docker-php-ext-install mysqli
COPY apache-php.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite
