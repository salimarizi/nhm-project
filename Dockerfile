FROM php:8.2-apache

# Install PostgreSQL PDO extension
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

# Apache config: serve from project root so /handlers/ and /public/ are both reachable
RUN printf '<VirtualHost *:80>\n\
    DocumentRoot /var/www/html\n\
    RedirectMatch ^/$ /public/\n\
    <Directory /var/www/html>\n\
        Options -Indexes +FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>\n' > /etc/apache2/sites-available/000-default.conf

# Copy project files
COPY . /var/www/html/

# Ensure uploads and storage are writable
RUN mkdir -p /var/www/html/uploads /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/uploads /var/www/html/storage
