# Dockerfile
FROM php:8.2-apache

# Instala a extensão mysqli para se conectar ao MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilita o módulo rewrite do Apache (opcional, mas bom ter)
RUN a2enmod rewrite

# Define o diretório de trabalho
WORKDIR /var/www/html