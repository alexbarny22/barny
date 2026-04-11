#!/usr/bin/env sh
set -eu

log() {
  printf '[setup] %s\n' "$1"
}

WP="wp --allow-root --path=/var/www/html"

cd /var/www/html

log "Waiting for wp-config.php to appear"
until [ -f /var/www/html/wp-config.php ]; do
  sleep 5
done

log "Checking database availability"
until $WP db check >/dev/null 2>&1; do
  sleep 5
done

if ! $WP core is-installed >/dev/null 2>&1; then
  log "Installing WordPress core"
  $WP core install \
    --url="${WORDPRESS_URL}" \
    --title="${WORDPRESS_TITLE}" \
    --admin_user="${WORDPRESS_ADMIN_USER}" \
    --admin_password="${WORDPRESS_ADMIN_PASSWORD}" \
    --admin_email="${WORDPRESS_ADMIN_EMAIL}" \
    --skip-email
fi

if ! $WP plugin is-installed woocommerce >/dev/null 2>&1; then
  log "Installing WooCommerce"
  $WP plugin install woocommerce --activate
else
  log "Activating WooCommerce"
  $WP plugin activate woocommerce
fi

log "Activating custom theme"
$WP theme activate barny-store

log "Applying site options"
$WP option update blogdescription "${WORDPRESS_TAGLINE}"
$WP option update timezone_string "Europe/Moscow"
$WP option update date_format "j F Y"
$WP option update time_format "H:i"
$WP option update permalink_structure "/%postname%/"
$WP option update woocommerce_currency "RUB"
$WP option update woocommerce_default_country "RU"
$WP option update woocommerce_store_address "Большая Дмитровка, 24"
$WP option update woocommerce_store_city "Москва"
$WP option update woocommerce_store_postcode "125009"
$WP option update woocommerce_weight_unit "kg"
$WP option update woocommerce_dimension_unit "cm"
$WP option update woocommerce_price_num_decimals "0"
$WP option update woocommerce_currency_pos "right_space"
$WP rewrite structure "/%postname%/" --hard
$WP rewrite flush --hard

log "Ensuring WooCommerce pages exist"
$WP eval 'if ( function_exists("wc_create_pages") ) { wc_create_pages(); }'

log "Seeding demo pages, menu, categories and products"
$WP eval 'if ( class_exists("Barny_Store_Seeder") ) { Barny_Store_Seeder::run(); } else { fwrite(STDERR, "Barny_Store_Seeder class is missing.\n"); exit(1); }'

$WP cache flush >/dev/null 2>&1 || true
log "Store bootstrap complete"
