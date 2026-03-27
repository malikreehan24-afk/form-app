# Use official Apache + PHP image
FROM php:7.4-apache

# Copy project files into container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80

# Run Apache in foreground
CMD ["apache2-foreground"]
