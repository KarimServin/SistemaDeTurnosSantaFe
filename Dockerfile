FROM php:8.1-apache

# Habilitar el módulo rewrite de Apache para nuestro enrutador (index.php)
RUN a2enmod rewrite

# Instalar dependencias del sistema y extensiones de PHP necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd

# Configurar el Document Root de Apache apuntando a la carpeta /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Habilitar .htaccess en el directorio public
RUN echo "<Directory /var/www/html/public>\n\tAllowOverride All\n</Directory>" > /etc/apache2/conf-available/override.conf \
    && a2enconf override

# Copiar el código fuente
COPY . /var/www/html/

# Dar permisos al usuario de Apache
RUN chown -R www-data:www-data /var/www/html/
