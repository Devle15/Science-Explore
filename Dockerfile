FROM php:8.1-apache

# Cài extension mysqli
RUN docker-php-ext-install mysqli

# Copy toàn bộ mã nguồn vào thư mục web
COPY . /var/www/html/
