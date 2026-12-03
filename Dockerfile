FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.html formulaire.php script.js style.css ./
COPY images/ ./images/

EXPOSE 80