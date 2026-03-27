FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

# Optional: Apache Rewrite aktivieren
RUN a2enmod rewrite
