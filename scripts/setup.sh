#!/bin/bash
set -euo pipefail

# ============================================
# Barny Store — WordPress + WooCommerce Setup
# ============================================
# This script is designed to run inside the wpcli container:
#   docker compose run --rm wpcli sh /scripts/setup.sh

WP_URL="${WP_URL:-http://localhost:8080}"
WP_TITLE="${WP_TITLE:-Barny Store}"
WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"
WP_ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-admin123}"
WP_ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@barny-store.local}"

echo "========================================"
echo "  Barny Store — Setup"
echo "========================================"
echo ""

# Wait for WordPress files
echo "[1/8] Waiting for WordPress core files..."
until [ -f /var/www/html/wp-includes/version.php ]; do
    sleep 2
done
echo "  ✓ WordPress files detected"

# Install WordPress
echo "[2/8] Installing WordPress..."
if wp core is-installed 2>/dev/null; then
    echo "  ✓ WordPress already installed"
else
    wp core install \
        --url="$WP_URL" \
        --title="$WP_TITLE" \
        --admin_user="$WP_ADMIN_USER" \
        --admin_password="$WP_ADMIN_PASSWORD" \
        --admin_email="$WP_ADMIN_EMAIL" \
        --skip-email
    echo "  ✓ WordPress installed"
fi

# Set timezone and locale
echo "[3/8] Configuring WordPress settings..."
wp option update timezone_string "Europe/Moscow"
wp option update date_format "d.m.Y"
wp option update time_format "H:i"
wp option update blogdescription "Your favourite online store"
wp rewrite structure '/%postname%/' --hard
echo "  ✓ Settings configured"

# Install and activate Storefront parent theme
echo "[4/8] Installing Storefront theme..."
if wp theme is-installed storefront 2>/dev/null; then
    echo "  ✓ Storefront already installed"
else
    wp theme install storefront --activate
    echo "  ✓ Storefront installed"
fi

# Activate child theme
echo "[5/8] Activating Barny Store child theme..."
wp theme activate barny-store
echo "  ✓ Barny Store theme activated"

# Install WooCommerce
echo "[6/8] Installing WooCommerce..."
if wp plugin is-installed woocommerce 2>/dev/null; then
    wp plugin activate woocommerce 2>/dev/null || true
    echo "  ✓ WooCommerce already installed"
else
    wp plugin install woocommerce --activate
    echo "  ✓ WooCommerce installed and activated"
fi

# Configure WooCommerce
echo "[7/8] Configuring WooCommerce..."
wp option update woocommerce_store_address "123 Main Street"
wp option update woocommerce_store_address_2 "Suite 100"
wp option update woocommerce_store_city "Moscow"
wp option update woocommerce_default_country "RU"
wp option update woocommerce_store_postcode "101000"
wp option update woocommerce_currency "RUB"
wp option update woocommerce_currency_pos "right_space"
wp option update woocommerce_price_thousand_sep " "
wp option update woocommerce_price_decimal_sep ","
wp option update woocommerce_price_num_decimals "0"
wp option update woocommerce_weight_unit "kg"
wp option update woocommerce_dimension_unit "cm"
wp option update woocommerce_calc_taxes "no"
wp option update woocommerce_enable_reviews "yes"
wp option update woocommerce_enable_signup_and_login_from_checkout "yes"
wp option update woocommerce_shop_page_display "both"
wp option update woocommerce_category_archive_display "both"

# Create WooCommerce pages
wp wc --user="$WP_ADMIN_USER" tool run install_pages 2>/dev/null || true

echo "  ✓ WooCommerce configured"

# Create product categories
echo "[8/8] Creating product categories..."
declare -a CATEGORIES=(
    "Electronics"
    "Clothing"
    "Home & Garden"
    "Sports & Outdoors"
    "Books"
    "Toys & Games"
)

for cat in "${CATEGORIES[@]}"; do
    wp wc product_cat create --name="$cat" --user="$WP_ADMIN_USER" 2>/dev/null || true
done
echo "  ✓ Categories created"

# Set shop page as front page
SHOP_PAGE_ID=$(wp option get woocommerce_shop_page_id)
wp option update show_on_front "page"
wp option update page_on_front "$SHOP_PAGE_ID"

# Delete default post and page
wp post delete 1 --force 2>/dev/null || true
wp post delete 2 --force 2>/dev/null || true

echo ""
echo "========================================"
echo "  Setup complete!"
echo "========================================"
echo ""
echo "  Store URL:     $WP_URL"
echo "  Admin URL:     $WP_URL/wp-admin"
echo "  Admin User:    $WP_ADMIN_USER"
echo "  Admin Pass:    $WP_ADMIN_PASSWORD"
echo "  phpMyAdmin:    http://localhost:8081"
echo ""
echo "  Next: Run product seeder:"
echo "    docker compose run --rm wpcli sh /scripts/seed-products.sh"
echo ""
