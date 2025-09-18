# Use the official PHP image with Apache
FROM php:8.2-apache

# Install system dependencies for GD and other extensions
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libwebp-dev \
    libxpm-dev \
    && docker-php-ext-configure gd \
       --with-freetype \
       --with-jpeg \
       --with-webp \
       --with-xpm \
    && docker-php-ext-install -j$(nproc) \
       pdo \
       pdo_mysql \
       gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# (Optional) Add other extensions like exif if needed
# RUN docker-php-ext-install exif

# Apache document root is /var/www/html (mapped in docker-compose)
