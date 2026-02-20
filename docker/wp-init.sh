#!/bin/sh
set -eu

if [ ! -f /var/www/html/wp-load.php ]; then
  wp core download --path=/var/www/html --allow-root
fi

if [ ! -f /var/www/html/wp-config.php ]; then
  wp config create \
    --path=/var/www/html \
    --dbname="${WORDPRESS_DB_NAME}" \
    --dbuser="${WORDPRESS_DB_USER}" \
    --dbpass="${WORDPRESS_DB_PASSWORD}" \
    --dbhost="${WORDPRESS_DB_HOST}" \
    --skip-check \
    --allow-root
fi

if ! wp core is-installed --path=/var/www/html --allow-root; then
  until wp core install \
    --path=/var/www/html \
    --url="http://localhost:8080" \
    --title="Cyberpunk 2077" \
    --admin_user="admin" \
    --admin_password="admin" \
    --admin_email="admin@example.com" \
    --skip-email \
    --allow-root; do
    sleep 2
  done
fi

wp theme activate cyberpunk --path=/var/www/html --allow-root
wp option update blogdescription "Cyberpunk local site" --path=/var/www/html --allow-root
wp option update permalink_structure '/%postname%/' --path=/var/www/html --allow-root
wp rewrite flush --hard --path=/var/www/html --allow-root
