FROM php:8.2-apache

# 1. Instala dependências do sistema primeiro (incluindo git, unzip e bibliotecas do Postgres)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libpng-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql gd

# 2. Ativa o mod_rewrite do Apache
RUN a2enmod rewrite

WORKDIR /var/www/html

# 3. Copia os arquivos do projeto para dentro do container
COPY . .

# 4. Instala o Composer vindo da imagem oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Agora o composer vai funcionar porque o unzip e git foram instalados no passo 1
RUN composer install --no-dev --optimize-autoloader

# 6. Ajusta permissões das pastas necessárias pelo Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 7. Configura o Apache para apontar para a pasta /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

EXPOSE 80

# 8. Executa migrations e inicia o servidor
CMD php artisan migrate --force && apache2-foreground