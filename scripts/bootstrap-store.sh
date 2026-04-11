#!/bin/sh
set -eu

WP_PATH="/var/www/html"
MAX_ATTEMPTS=60

log() {
  printf '[bootstrap] %s\n' "$1"
}

wait_for_file() {
  file_path="$1"
  attempts=0

  until [ -f "$file_path" ]; do
    attempts=$((attempts + 1))
    if [ "$attempts" -ge "$MAX_ATTEMPTS" ]; then
      log "Timed out waiting for $file_path."
      exit 1
    fi
    sleep 2
  done
}

wait_for_wp_db() {
  attempts=0
  until wp db check --path="$WP_PATH" >/dev/null 2>&1; do
    attempts=$((attempts + 1))
    if [ "$attempts" -ge "$MAX_ATTEMPTS" ]; then
      log "Timed out waiting for database connection."
      exit 1
    fi
    sleep 2
  done
}

cd "$WP_PATH"

log "Waiting for WordPress core files..."
wait_for_file "$WP_PATH/wp-includes/version.php"

log "Waiting for database readiness..."
wait_for_wp_db

if ! wp core is-installed --path="$WP_PATH" >/dev/null 2>&1; then
  log "Installing WordPress..."
  wp core install \
    --path="$WP_PATH" \
    --url="${WORDPRESS_URL}" \
    --title="${WORDPRESS_TITLE}" \
    --admin_user="${WORDPRESS_ADMIN_USER}" \
    --admin_password="${WORDPRESS_ADMIN_PASSWORD}" \
    --admin_email="${WORDPRESS_ADMIN_EMAIL}" \
    --skip-email
else
  log "WordPress is already installed."
fi

log "Installing and activating WooCommerce..."
wp plugin install woocommerce --activate --path="$WP_PATH"

log "Activating storefront theme..."
if ! wp theme activate "${STORE_THEME}" --path="$WP_PATH" >/dev/null 2>&1; then
  wp theme install "${STORE_THEME}" --activate --path="$WP_PATH"
fi

log "Configuring permalink structure..."
wp rewrite structure '/%postname%/' --hard --path="$WP_PATH"
wp rewrite flush --hard --path="$WP_PATH"

log "Ensuring WooCommerce base pages exist..."
wp eval "if ( function_exists( 'wc_create_pages' ) ) { wc_create_pages(); }" --path="$WP_PATH"

log "Seeding fake products..."
wp eval-file /scripts/seed-products.php --path="$WP_PATH"

log "Store bootstrap complete."
