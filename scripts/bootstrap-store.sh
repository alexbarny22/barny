#!/usr/bin/env bash
set -euo pipefail

SITE_URL="${SITE_URL:-http://localhost:${WORDPRESS_PORT:-8080}}"
SITE_TITLE="${SITE_TITLE:-Demo Store}"
ADMIN_USER="${ADMIN_USER:-admin}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-admin12345}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@example.com}"

wp() {
  docker compose run --rm wpcli "$@" --allow-root
}

echo "Waiting for WordPress container..."
until docker compose exec -T wordpress php -v >/dev/null 2>&1; do
  sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress core..."
  wp core install \
    --url="${SITE_URL}" \
    --title="${SITE_TITLE}" \
    --admin_user="${ADMIN_USER}" \
    --admin_password="${ADMIN_PASSWORD}" \
    --admin_email="${ADMIN_EMAIL}" \
    --skip-email
fi

echo "Installing WooCommerce plugin..."
wp plugin is-installed woocommerce >/dev/null 2>&1 || wp plugin install woocommerce
wp plugin activate woocommerce >/dev/null

echo "Applying WooCommerce defaults..."
wp theme is-installed storefront >/dev/null 2>&1 || wp theme install storefront
wp theme activate storefront >/dev/null
wp rewrite structure "/%postname%/" >/dev/null
wp eval 'if ( function_exists( "wc_create_pages" ) ) { wc_create_pages(); }' >/dev/null
wp option update woocommerce_onboarding_profile "{\"skipped\":true}" --format=json >/dev/null
wp option update woocommerce_currency "RUB" >/dev/null
wp option update woocommerce_default_country "RU:MSK" >/dev/null

echo "Creating demo pages..."
if ! wp post list --post_type=page --post_status=publish --search="О магазине" --field=ID | rg -q .; then
  wp post create \
    --post_type=page \
    --post_status=publish \
    --post_title="О магазине" \
    --post_content="Демонстрационный интернет-магазин на WordPress + WooCommerce." >/dev/null
fi

if ! wp post list --post_type=page --post_status=publish --search="Доставка и оплата" --field=ID | rg -q .; then
  wp post create \
    --post_type=page \
    --post_status=publish \
    --post_title="Доставка и оплата" \
    --post_content="Условия доставки и оплаты для демонстрационного проекта." >/dev/null
fi

echo "Seeding fake products..."
wp eval-file /scripts/seed-products.php

echo "Store bootstrap complete."
echo "Open: ${SITE_URL}"
echo "Admin: ${ADMIN_USER} / ${ADMIN_PASSWORD}"
