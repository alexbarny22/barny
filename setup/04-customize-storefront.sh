#!/bin/bash
set -euo pipefail

echo "==> Customizing storefront and homepage..."

wp option update show_on_front "page"

SHOP_PAGE_ID=$(wp option get woocommerce_shop_page_id 2>/dev/null || echo "0")
if [ "$SHOP_PAGE_ID" -gt 0 ] 2>/dev/null; then
  wp option update page_on_front "$SHOP_PAGE_ID"
  echo "    Shop page set as front page (ID: $SHOP_PAGE_ID)"
fi

wp post delete $(wp post list --post_type=post --field=ID 2>/dev/null) --force 2>/dev/null || true

wp widget reset --all 2>/dev/null || true

echo "==> Deactivating default plugins..."
wp plugin deactivate akismet hello 2>/dev/null || true
wp plugin delete akismet hello 2>/dev/null || true

echo "==> Setting up menus..."
MENU_EXISTS=$(wp menu list --format=count 2>/dev/null || echo "0")
if [ "$MENU_EXISTS" = "0" ]; then
  wp menu create "Main Menu"
  SHOP_ID=$(wp option get woocommerce_shop_page_id 2>/dev/null || echo "")
  CART_ID=$(wp option get woocommerce_cart_page_id 2>/dev/null || echo "")
  ACCT_ID=$(wp option get woocommerce_myaccount_page_id 2>/dev/null || echo "")

  [ -n "$SHOP_ID" ] && wp menu item add-post "Main Menu" "$SHOP_ID" --title="Каталог" 2>/dev/null || true

  wp menu item add-custom "Main Menu" "Электроника" "/product-category/electronics/" 2>/dev/null || true
  wp menu item add-custom "Main Menu" "Одежда" "/product-category/clothing/" 2>/dev/null || true
  wp menu item add-custom "Main Menu" "Дом и сад" "/product-category/home/" 2>/dev/null || true
  wp menu item add-custom "Main Menu" "Спорт" "/product-category/sports/" 2>/dev/null || true
  wp menu item add-custom "Main Menu" "Книги" "/product-category/books/" 2>/dev/null || true

  [ -n "$CART_ID" ] && wp menu item add-post "Main Menu" "$CART_ID" --title="Корзина" 2>/dev/null || true
  [ -n "$ACCT_ID" ] && wp menu item add-post "Main Menu" "$ACCT_ID" --title="Мой аккаунт" 2>/dev/null || true

  wp menu location assign "Main Menu" primary 2>/dev/null || true
  echo "    Main menu created and assigned."
fi

echo "==> Storefront customization complete!"
