#!/bin/bash
set -euo pipefail

echo "==> Creating demo coupons..."

COUPON_COUNT=$(wp post list --post_type=shop_coupon --format=count 2>/dev/null || echo "0")
if [ "$COUPON_COUNT" -gt "0" ]; then
  echo "    Coupons already exist. Skipping."
  exit 0
fi

wp wc shop_coupon create \
  --code="WELCOME10" \
  --discount_type="percent" \
  --amount="10" \
  --description="Скидка 10% для новых покупателей" \
  --individual_use=true \
  --usage_limit=100 \
  --user=1 2>/dev/null || true

wp wc shop_coupon create \
  --code="SALE500" \
  --discount_type="fixed_cart" \
  --amount="500" \
  --description="Скидка 500 ₽ на заказ от 5000 ₽" \
  --minimum_amount="5000" \
  --individual_use=true \
  --usage_limit=50 \
  --user=1 2>/dev/null || true

wp wc shop_coupon create \
  --code="FREESHIP" \
  --discount_type="percent" \
  --amount="0" \
  --description="Бесплатная доставка" \
  --free_shipping=true \
  --usage_limit=200 \
  --user=1 2>/dev/null || true

echo "==> Coupons created: WELCOME10, SALE500, FREESHIP"
