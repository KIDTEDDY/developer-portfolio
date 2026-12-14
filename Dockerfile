FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql mysqli
RUN a2enmod rewrite
COPY . /var/www/html/
RUN rm -rf /var/www/html/.git
RUN printf '<Directory /var/www/html>\nAllowOverride All\n</Directory>\n<Directory /var/www/html/database>\nRequire all denied\n</Directory>\n' > /etc/apache2/conf-enabled/app.conf
