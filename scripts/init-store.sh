#!/bin/sh

set -eu

cd /var/www/html

echo "Waiting for WordPress configuration..."
until [ -f wp-config.php ]; do
  sleep 2
done

echo "Waiting for database connection..."
until wp db check --allow-root >/dev/null 2>&1; do
  sleep 5
done

if ! wp core is-installed --allow-root >/dev/null 2>&1; then
  echo "Installing WordPress core..."
  wp core install \
    --url="${WP_HOME}" \
    --title="${WP_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email \
    --allow-root
fi

if ! wp plugin is-installed woocommerce --allow-root >/dev/null 2>&1; then
  echo "Installing WooCommerce..."
  wp plugin install woocommerce --activate --allow-root
else
  wp plugin activate woocommerce --allow-root >/dev/null 2>&1 || true
fi

echo "Activating theme..."
wp theme activate barny-store --allow-root

echo "Configuring store content..."
wp option update blogdescription "Готовый демо-магазин на WordPress + WooCommerce" --allow-root
wp rewrite structure '/%postname%/' --hard --allow-root
wp rewrite flush --allow-root
wp eval-file /scripts/seed-store.php --allow-root

echo "Store setup completed."
