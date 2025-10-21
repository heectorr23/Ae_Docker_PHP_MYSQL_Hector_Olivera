# Dockerfile para la aplicación de Login con registro en BBDD
# Basado en PHP 8.1 con Apache

FROM php:8.1-apache

# Instalar extensiones de PHP necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar módulos de Apache necesarios
RUN a2enmod rewrite ssl headers

# Configurar PHP
RUN echo "display_errors = On" >> /usr/local/etc/php/php.ini-production && \
    echo "error_reporting = E_ALL" >> /usr/local/etc/php/php.ini-production && \
    cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini

# Copiar archivos de la aplicación
COPY . /var/www/html/

# Establecer permisos correctos
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

# Crear directorio para certificados SSL
RUN mkdir -p /etc/apache2/ssl

# Crear directorio para archivos de autenticación
RUN mkdir -p /etc/apache2/auth

# Exponer puertos HTTP y HTTPS
EXPOSE 80 443

# Comando por defecto
CMD ["apache2-foreground"]
