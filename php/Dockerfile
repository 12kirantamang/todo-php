FROM php:8.2-apache

# PHP拡張インストール
RUN apt-get update && apt-get install -y \
    libonig-dev \
    libzip-dev \
    unzip \
    default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql mysqli

# DocumentRoot を public に変更
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# .htaccess 有効化
RUN echo '<Directory /var/www/html/public>\n\
    AllowOverride All\n\
</Directory>' >> /etc/apache2/apache2.conf

# mod_rewrite 有効化
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html/

CMD ["apache2-foreground"]
