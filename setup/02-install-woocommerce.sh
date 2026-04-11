#!/bin/bash
set -euo pipefail

echo "==> Installing WooCommerce..."
if wp plugin is-installed woocommerce 2>/dev/null; then
  echo "    WooCommerce already installed."
  wp plugin activate woocommerce 2>/dev/null || true
else
  wp plugin install woocommerce --activate
fi

echo "==> Installing Storefront theme..."
if wp theme is-installed storefront 2>/dev/null; then
  echo "    Storefront already installed."
else
  wp theme install storefront
fi
wp theme activate storefront

echo "==> Creating WooCommerce pages..."
wp wc --user=1 tool run install_pages 2>/dev/null || \
  wp eval '
    if ( class_exists("WC_Install") ) {
      WC_Install::create_pages();
    }
  ' || echo "    Pages may already exist."

echo "==> Configuring WooCommerce settings..."
wp option update woocommerce_store_address "123 Main Street"
wp option update woocommerce_store_address_2 ""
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
wp option update woocommerce_enable_myaccount_registration "yes"
wp option update woocommerce_registration_generate_password "yes"

wp option update woocommerce_ship_to_countries "specific"
wp option update woocommerce_specific_ship_to_countries --format=json '["RU"]'

echo "==> Enabling Cash on Delivery payment..."
wp eval '
  $gateways = WC()->payment_gateways->payment_gateways();
  if ( isset( $gateways["cod"] ) ) {
    update_option( "woocommerce_cod_settings", array(
      "enabled"      => "yes",
      "title"        => "Оплата при получении",
      "description"  => "Оплатите заказ наличными или картой при получении.",
      "instructions" => "Оплатите заказ при получении курьеру.",
    ));
  }
  if ( isset( $gateways["bacs"] ) ) {
    update_option( "woocommerce_bacs_settings", array(
      "enabled"      => "yes",
      "title"        => "Банковский перевод",
      "description"  => "Оплатите заказ банковским переводом.",
    ));
  }
'

echo "==> Configuring flat-rate shipping..."
wp eval '
  $zones = WC_Shipping_Zones::get_zones();
  $has_russia = false;
  foreach ( $zones as $z ) {
    foreach ( $z["zone_locations"] as $loc ) {
      if ( $loc->code === "RU" ) { $has_russia = true; break 2; }
    }
  }
  if ( ! $has_russia ) {
    $zone = new WC_Shipping_Zone();
    $zone->set_zone_name("Россия");
    $zone->add_location("RU", "country");
    $zone->save();
    $instance_id = $zone->add_shipping_method("flat_rate");
    update_option( "woocommerce_flat_rate_" . $instance_id . "_settings", array(
      "title"   => "Доставка",
      "cost"    => "350",
    ));
    $free_id = $zone->add_shipping_method("free_shipping");
    update_option( "woocommerce_free_shipping_" . $free_id . "_settings", array(
      "title"      => "Бесплатная доставка",
      "min_amount" => "5000",
      "requires"   => "min_amount",
    ));
  }
'

echo "==> WooCommerce configured!"
