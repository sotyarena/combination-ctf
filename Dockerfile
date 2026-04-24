FROM php:7.4-apache

COPY ./src /var/www/html/

COPY ./flag.txt /flag.txt

EXPOSE 80
