FROM php:8.3-apache
RUN apt-get update && apt-get install -y ca-certificates \
    && rm -rf /var/lib/apt/lists/*
# Install PHP database extensions
RUN docker-php-ext-install pdo_mysql mysqli

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy project files
WORKDIR /var/www/html
COPY . /var/www/html/

# Remove Git files
RUN rm -rf /var/www/html/.git
# Create writable project image upload directory
RUN mkdir -p /var/www/html/public/uploads/projects \
    && chown -R www-data:www-data /var/www/html/public/uploads \
    && chmod -R 775 /var/www/html/public/uploads


# Set public as Apache document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
    /etc/apache2/sites-available/000-default.conf

# Configure Apache permissions and protect database directory
RUN printf '<Directory /var/www/html/public>\n\
Options FollowSymLinks\n\
AllowOverride All\n\
Require all granted\n\
</Directory>\n\
<Directory /var/www/html/database>\n\
Require all denied\n\
</Directory>\n' > /etc/apache2/conf-available/app.conf \
    && a2enconf app

# Configure Apache to listen on port 10000
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

CMD ["apache2-foreground"]
