FROM php:8.1-apache

# Enable Apache mod_rewrite and headers
RUN a2enmod rewrite headers

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Copy startup script
COPY start.sh /start.sh
RUN chmod +x /start.sh

# Set appropriate permissions for data directory
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    chmod -R 777 /var/www/html/data

# Expose dynamic port (Render will assign the actual port)
EXPOSE 8080

# Use startup script
CMD ["/start.sh"]
