#!/bin/bash
set -euo pipefail

echo "==> Populating store with fake products..."

PRODUCT_COUNT=$(wp post list --post_type=product --format=count 2>/dev/null || echo "0")
if [ "$PRODUCT_COUNT" -gt "5" ]; then
  echo "    Store already has $PRODUCT_COUNT products. Skipping."
  exit 0
fi

# ── Helper: download placeholder image and attach to product ──
attach_image() {
  local post_id="$1"
  local image_url="$2"
  local title="$3"

  local att_id
  att_id=$(wp media import "$image_url" \
    --title="$title" \
    --porcelain 2>/dev/null || echo "")

  if [ -n "$att_id" ] && [ "$att_id" -gt 0 ] 2>/dev/null; then
    wp post meta update "$post_id" _thumbnail_id "$att_id"
    echo "$att_id"
  else
    echo ""
  fi
}

# ── Create product categories ──
echo "==> Creating categories..."

declare -A CATS
create_cat() {
  local slug="$1" name="$2" parent="${3:-0}"
  local id
  id=$(wp wc product_cat create --name="$name" --slug="$slug" --parent="$parent" --user=1 --porcelain 2>/dev/null || echo "")
  if [ -z "$id" ]; then
    id=$(wp term list product_cat --slug="$slug" --field=term_id 2>/dev/null || echo "0")
  fi
  CATS["$slug"]="$id"
  echo "    Category: $name (ID: $id)"
}

create_cat "electronics"   "Электроника"
create_cat "smartphones"   "Смартфоны"        "${CATS[electronics]}"
create_cat "laptops"       "Ноутбуки"         "${CATS[electronics]}"
create_cat "accessories"   "Аксессуары"       "${CATS[electronics]}"
create_cat "clothing"      "Одежда"
create_cat "mens"          "Мужская одежда"   "${CATS[clothing]}"
create_cat "womens"        "Женская одежда"   "${CATS[clothing]}"
create_cat "home"          "Дом и сад"
create_cat "kitchen"       "Кухня"            "${CATS[home]}"
create_cat "decor"         "Декор"            "${CATS[home]}"
create_cat "sports"        "Спорт и отдых"
create_cat "books"         "Книги"

# ── Create product tags ──
echo "==> Creating product tags..."
for tag in "новинка" "хит продаж" "распродажа" "премиум" "эко" "подарок" "лимитированная серия"; do
  wp wc product_tag create --name="$tag" --user=1 2>/dev/null || true
done

# ── Helper to create a product ──
create_product() {
  local name="$1"
  local regular_price="$2"
  local sale_price="$3"
  local category_ids="$4"
  local description="$5"
  local short_desc="$6"
  local sku="$7"
  local stock="$8"
  local image_keyword="$9"
  local tags="${10:-}"
  local weight="${11:-}"
  local featured="${12:-false}"

  local img_url="https://picsum.photos/seed/${sku}/800/800"

  local args=(
    --name="$name"
    --type=simple
    --regular_price="$regular_price"
    --description="$description"
    --short_description="$short_desc"
    --sku="$sku"
    --manage_stock=true
    --stock_quantity="$stock"
    --categories="$category_ids"
    --status=publish
    --user=1
    --porcelain
  )

  if [ -n "$sale_price" ] && [ "$sale_price" != "0" ]; then
    args+=(--sale_price="$sale_price")
  fi

  if [ -n "$weight" ]; then
    args+=(--weight="$weight")
  fi

  if [ "$featured" = "true" ]; then
    args+=(--featured=true)
  fi

  local product_id
  product_id=$(wp wc product create "${args[@]}" 2>/dev/null || echo "")

  if [ -n "$product_id" ] && [ "$product_id" -gt 0 ] 2>/dev/null; then
    echo "    ✓ Product: $name (ID: $product_id)"
    attach_image "$product_id" "$img_url" "$name" > /dev/null 2>&1 || true

    if [ -n "$tags" ]; then
      wp wc product update "$product_id" --tags="$tags" --user=1 2>/dev/null || true
    fi
  else
    echo "    ✗ Failed to create: $name"
  fi
}

echo ""
echo "==> Creating products..."

# ── SMARTPHONES ──
cat_smartphones="[{\"id\":${CATS[smartphones]}}]"

create_product \
  "Смартфон ProMax X15" \
  "89990" "79990" \
  "$cat_smartphones" \
  "Флагманский смартфон с 6.7-дюймовым AMOLED-дисплеем 120 Гц, процессором последнего поколения, тройной камерой 108 Мп и аккумулятором 5000 мАч. Поддержка 5G, NFC, беспроводная зарядка 50 Вт." \
  "Флагман с камерой 108 Мп и экраном 120 Гц" \
  "PHONE-001" "25" "smartphone" \
  '[{"id":1},{"id":2}]' "0.21" "true"

create_product \
  "Смартфон NeoLite A8" \
  "24990" "19990" \
  "$cat_smartphones" \
  "Стильный смартфон среднего сегмента с 6.5-дюймовым IPS-дисплеем, 8 ГБ оперативной памяти, двойной камерой 48 Мп и ёмким аккумулятором 4500 мАч. Идеален для повседневного использования." \
  "Доступный смартфон с отличной камерой" \
  "PHONE-002" "50" "phone" \
  '[{"id":3}]' "0.18" "false"

create_product \
  "Смартфон UltraVision S22" \
  "64990" "0" \
  "$cat_smartphones" \
  "Смартфон с невероятной камерой 200 Мп и оптической стабилизацией, 8К-видеозаписью, AMOLED 2K-дисплеем и защитой IP68. 256 ГБ встроенной памяти, зарядка до 100% за 25 минут." \
  "200 Мп камера, 8К видео, зарядка за 25 минут" \
  "PHONE-003" "15" "camera-phone" \
  '[{"id":1},{"id":4}]' "0.19" "true"

create_product \
  "Смартфон EcoPhone Green" \
  "34990" "29990" \
  "$cat_smartphones" \
  "Экологичный смартфон в корпусе из переработанного пластика. 6.1-дюймовый OLED-экран, 6 ГБ ОЗУ, камера 64 Мп, батарея 4000 мАч. Углеродно-нейтральное производство." \
  "Экологичный смартфон из переработанных материалов" \
  "PHONE-004" "40" "green-phone" \
  '[{"id":5}]' "0.17" "false"

# ── LAPTOPS ──
cat_laptops="[{\"id\":${CATS[laptops]}}]"

create_product \
  "Ноутбук ProBook 15 Ultra" \
  "129990" "114990" \
  "$cat_laptops" \
  "Профессиональный ноутбук с 15.6-дюймовым 4K IPS-дисплеем, процессором Intel Core i9, 32 ГБ DDR5, SSD 1 ТБ, видеокартой RTX 4060. Алюминиевый корпус, подсветка клавиатуры." \
  "Мощный ноутбук для работы и творчества" \
  "LAPTOP-001" "10" "laptop" \
  '[{"id":2},{"id":4}]' "1.85" "true"

create_product \
  "Ноутбук AirSlim 14" \
  "74990" "0" \
  "$cat_laptops" \
  "Ультратонкий ноутбук весом 1.1 кг с 14-дюймовым 2.8K OLED-дисплеем, процессором AMD Ryzen 7, 16 ГБ LPDDR5, SSD 512 ГБ. Время автономной работы до 18 часов." \
  "Ультратонкий ноутбук, 18 часов автономности" \
  "LAPTOP-002" "20" "ultrabook" \
  '[{"id":1}]' "1.1" "true"

create_product \
  "Игровой ноутбук ThunderBolt G7" \
  "159990" "139990" \
  "$cat_laptops" \
  "Мощный игровой ноутбук: 17.3-дюймовый QHD 240 Гц дисплей, Intel Core i9-14900HX, RTX 4080, 64 ГБ DDR5, SSD 2 ТБ. RGB-подсветка, система охлаждения с жидким металлом." \
  "Топовый игровой ноутбук с RTX 4080" \
  "LAPTOP-003" "8" "gaming-laptop" \
  '[{"id":4}]' "2.7" "false"

# ── ACCESSORIES ──
cat_accessories="[{\"id\":${CATS[accessories]}}]"

create_product \
  "Беспроводные наушники SoundPro Max" \
  "14990" "11990" \
  "$cat_accessories" \
  "Премиальные наушники с активным шумоподавлением, драйверами 40 мм, кодеком LDAC, временем работы 36 часов. Складная конструкция, чехол в комплекте." \
  "Наушники с шумоподавлением, 36 часов работы" \
  "ACC-001" "60" "headphones" \
  '[{"id":2}]' "0.25" "true"

create_product \
  "Умные часы FitWatch Pro" \
  "19990" "16990" \
  "$cat_accessories" \
  "Умные часы с AMOLED-дисплеем 1.4\", GPS, пульсоксиметром, мониторингом сна и 100+ спортивных режимов. Водозащита 5 ATM, время работы до 14 дней." \
  "Умные часы с GPS и пульсоксиметром" \
  "ACC-002" "35" "smartwatch" \
  '[{"id":1},{"id":2}]' "0.05" "false"

create_product \
  "Портативная колонка BassBox Mini" \
  "5990" "4490" \
  "$cat_accessories" \
  "Компактная Bluetooth-колонка с мощным звуком 20 Вт, защитой IPX7, временем работы 12 часов. Возможность объединения двух колонок в стерео-пару." \
  "Водонепроницаемая колонка 20 Вт" \
  "ACC-003" "80" "speaker" \
  '[{"id":3},{"id":6}]' "0.35" "false"

create_product \
  "Зарядная станция PowerHub 6-in-1" \
  "7990" "0" \
  "$cat_accessories" \
  "Универсальная зарядная станция: беспроводная зарядка Qi 15 Вт, 2x USB-C PD 65 Вт, 2x USB-A QC 3.0, подставка для телефона и часов. Компактный дизайн." \
  "Зарядная станция 6-в-1 с беспроводной зарядкой" \
  "ACC-004" "45" "charger" \
  '[{"id":1}]' "0.3" "false"

create_product \
  "Чехол для смартфона EcoCase" \
  "1990" "1490" \
  "$cat_accessories" \
  "Биоразлагаемый чехол из растительных материалов. Защита от падений с высоты 2 метра, совместим с беспроводной зарядкой. Доступен в 8 цветах." \
  "Экологичный защитный чехол" \
  "ACC-005" "200" "phone-case" \
  '[{"id":5},{"id":3}]' "0.03" "false"

# ── MEN'S CLOTHING ──
cat_mens="[{\"id\":${CATS[mens]}}]"

create_product \
  "Куртка мужская Urban Tech" \
  "12990" "9990" \
  "$cat_mens" \
  "Стильная мужская куртка с мембраной 10000 мм, утеплителем Thinsulate, множеством карманов и регулируемым капюшоном. Подходит для города и путешествий." \
  "Непромокаемая городская куртка" \
  "CLO-M-001" "30" "mens-jacket" \
  '[{"id":2}]' "0.8" "false"

create_product \
  "Кроссовки мужские AirStep Pro" \
  "8990" "6990" \
  "$cat_mens" \
  "Лёгкие беговые кроссовки с амортизирующей подошвой, дышащим верхом из сетки и поддержкой свода стопы. Вес всего 280 г." \
  "Лёгкие беговые кроссовки 280 г" \
  "CLO-M-002" "45" "mens-shoes" \
  '[{"id":2},{"id":3}]' "0.56" "true"

create_product \
  "Рубашка мужская Classic Fit" \
  "4990" "3490" \
  "$cat_mens" \
  "Классическая мужская рубашка из 100% хлопка. Не мнётся, приятна к телу. Доступна в белом, голубом, светло-сером и розовом цветах. Размеры S-3XL." \
  "Хлопковая классическая рубашка" \
  "CLO-M-003" "70" "shirt" \
  '[{"id":3}]' "0.2" "false"

create_product \
  "Джинсы мужские Slim Denim" \
  "5990" "0" \
  "$cat_mens" \
  "Джинсы прямого кроя из эластичного денима с добавлением лайкры. Классическая пятикарманная конструкция, петли для ремня. Размеры 28-38." \
  "Удобные джинсы с эластичным денимом" \
  "CLO-M-004" "55" "jeans" \
  '[]' "0.6" "false"

# ── WOMEN'S CLOTHING ──
cat_womens="[{\"id\":${CATS[womens]}}]"

create_product \
  "Платье женское Elegance" \
  "7990" "5990" \
  "$cat_womens" \
  "Элегантное платье А-силуэта длиной до колена, выполнено из мягкого крепа. Потайная молния, подкладка. Идеально для офиса и вечеринок. Размеры XS-XL." \
  "Элегантное платье А-силуэта" \
  "CLO-W-001" "35" "dress" \
  '[{"id":2}]' "0.3" "true"

create_product \
  "Сумка женская CityBag" \
  "6990" "4990" \
  "$cat_womens" \
  "Вместительная женская сумка из экокожи с тремя отделениями, карманом для ноутбука до 13\", регулируемым ремнём. Стильный минималистичный дизайн." \
  "Стильная сумка из экокожи" \
  "CLO-W-002" "40" "bag" \
  '[{"id":1},{"id":5}]' "0.45" "false"

create_product \
  "Пальто женское WoolCraft" \
  "18990" "14990" \
  "$cat_womens" \
  "Женское пальто из итальянской шерсти с кашемиром (80/20), двубортная застёжка, пояс в комплекте. Длина ниже колена, подкладка из вискозы. Размеры XS-XL." \
  "Кашемировое пальто итальянской шерсти" \
  "CLO-W-003" "15" "coat" \
  '[{"id":4},{"id":7}]' "1.2" "false"

# ── KITCHEN ──
cat_kitchen="[{\"id\":${CATS[kitchen]}}]"

create_product \
  "Кофемашина BrewMaster Pro" \
  "34990" "29990" \
  "$cat_kitchen" \
  "Автоматическая кофемашина с встроенной кофемолкой, 15 бар давления, капучинатором, сенсорным дисплеем и 12 программами приготовления. Резервуар 1.8 л." \
  "Автоматическая кофемашина, 12 программ" \
  "HOME-001" "12" "coffee" \
  '[{"id":2},{"id":4}]' "7.5" "true"

create_product \
  "Набор ножей ChefPro (8 шт.)" \
  "9990" "7490" \
  "$cat_kitchen" \
  "Профессиональный набор из 8 ножей из дамасской стали 67 слоёв с эргономичными ручками из палисандра. В комплекте магнитная подставка." \
  "Набор ножей из дамасской стали" \
  "HOME-002" "20" "knives" \
  '[{"id":4},{"id":6}]' "2.5" "false"

create_product \
  "Мультиварка SmartCook 6L" \
  "11990" "8990" \
  "$cat_kitchen" \
  "Мультиварка с Wi-Fi управлением через приложение, 20 автоматических программ, отложенный старт до 24 часов, керамическая чаша 6 литров с антипригарным покрытием." \
  "Умная мультиварка с Wi-Fi" \
  "HOME-003" "25" "multicooker" \
  '[{"id":1},{"id":2}]' "4.2" "false"

create_product \
  "Чайник электрический ThermoKettle" \
  "4990" "3990" \
  "$cat_kitchen" \
  "Электрический чайник из нержавеющей стали объёмом 1.7 л с терморегулятором (40–100 °C), функцией поддержания температуры и LED-индикацией. Мощность 2200 Вт." \
  "Чайник с терморегулятором 40–100 °C" \
  "HOME-004" "50" "kettle" \
  '[]' "1.1" "false"

# ── DECOR ──
cat_decor="[{\"id\":${CATS[decor]}}]"

create_product \
  "Торшер напольный LoftLight" \
  "8990" "6990" \
  "$cat_decor" \
  "Стильный торшер в стиле лофт с регулируемым по высоте штативом (120–180 см), тканевым абажуром и тёплым светом. Цоколь E27, совместим с умными лампами." \
  "Торшер в стиле лофт, регулируемая высота" \
  "HOME-005" "18" "lamp" \
  '[{"id":1}]' "3.5" "false"

create_product \
  "Набор ваз керамических (3 шт.)" \
  "5490" "0" \
  "$cat_decor" \
  "Набор из трёх керамических ваз ручной работы в скандинавском стиле. Высота 15, 22 и 30 см. Матовое покрытие, нейтральные тона: белый, серый, терракотовый." \
  "Керамические вазы ручной работы" \
  "HOME-006" "22" "vases" \
  '[{"id":5},{"id":6}]' "2.0" "false"

create_product \
  "Ковёр ручной работы Bohemia 160×230" \
  "15990" "12990" \
  "$cat_decor" \
  "Ковёр ручной работы с этническим орнаментом, 100% хлопок. Размер 160×230 см, высота ворса 10 мм. Подходит для пола с подогревом." \
  "Хлопковый ковёр с этническим узором" \
  "HOME-007" "10" "carpet" \
  '[{"id":5},{"id":4}]' "4.5" "false"

# ── SPORTS ──
cat_sports="[{\"id\":${CATS[sports]}}]"

create_product \
  "Велосипед горный TrailRider 29\"" \
  "49990" "42990" \
  "$cat_sports" \
  "Горный велосипед с алюминиевой рамой, 29-дюймовыми колёсами, вилкой с ходом 120 мм, гидравлическими дисковыми тормозами Shimano и 21-скоростной трансмиссией." \
  "Горный велосипед 29\" с гидравликой" \
  "SPORT-001" "7" "bicycle" \
  '[{"id":2}]' "13.5" "true"

create_product \
  "Коврик для йоги EcoMat Premium" \
  "3990" "2990" \
  "$cat_sports" \
  "Коврик для йоги из натурального каучука, размер 183×68 см, толщина 5 мм. Антискользящее покрытие с обеих сторон, экологичная упаковка. Ремень для переноски в комплекте." \
  "Каучуковый коврик для йоги 183×68 см" \
  "SPORT-002" "60" "yoga" \
  '[{"id":5}]' "1.8" "false"

create_product \
  "Гантели разборные 2×20 кг" \
  "8990" "7490" \
  "$cat_sports" \
  "Набор разборных гантелей с хромированным грифом и обрезиненными дисками. 2 гантели по 20 кг каждая, шаг регулировки 1.25 кг. Кейс для хранения в комплекте." \
  "Разборные гантели с обрезиненными дисками" \
  "SPORT-003" "30" "dumbbells" \
  '[]' "40" "false"

create_product \
  "Палатка туристическая WindShield 3" \
  "12990" "9990" \
  "$cat_sports" \
  "Трёхместная палатка с двумя входами, тамбуром, водостойкостью 5000 мм, алюминиевыми дугами. Вес 2.8 кг, быстрая установка за 5 минут. Комплект оттяжек и колышков." \
  "3-местная палатка, водостойкость 5000 мм" \
  "SPORT-004" "15" "tent" \
  '[]' "2.8" "false"

# ── BOOKS ──
cat_books="[{\"id\":${CATS[books]}}]"

create_product \
  "Книга «Чистый код» — Роберт Мартин" \
  "1490" "0" \
  "$cat_books" \
  "Культовая книга для программистов о написании чистого, поддерживаемого кода. Практические примеры, рефакторинг, паттерны проектирования. Твёрдый переплёт, 464 стр." \
  "Классика по написанию качественного кода" \
  "BOOK-001" "100" "book-code" \
  '[{"id":2}]' "0.6" "false"

create_product \
  "Книга «Атомные привычки» — Джеймс Клир" \
  "990" "790" \
  "$cat_books" \
  "Бестселлер о том, как маленькие изменения приводят к впечатляющим результатам. Научный подход к формированию полезных привычек и избавлению от вредных. 320 стр." \
  "Бестселлер о силе маленьких привычек" \
  "BOOK-002" "120" "book-habits" \
  '[{"id":2},{"id":6}]' "0.4" "false"

create_product \
  "Книга «Sapiens. Краткая история человечества»" \
  "1290" "0" \
  "$cat_books" \
  "Юваль Ной Харари рассказывает историю человечества от каменного века до эпохи искусственного интеллекта. Увлекательное научно-популярное повествование. 512 стр." \
  "История человечества от Юваля Харари" \
  "BOOK-003" "80" "book-sapiens" \
  '[]' "0.55" "false"

create_product \
  "Книга «Думай медленно, решай быстро»" \
  "1190" "890" \
  "$cat_books" \
  "Даниэль Канеман — нобелевский лауреат — о двух системах мышления и когнитивных искажениях, которые влияют на наши решения. 656 стр." \
  "Нобелевский лауреат о системах мышления" \
  "BOOK-004" "90" "book-thinking" \
  '[{"id":6}]' "0.65" "false"

echo ""
echo "==> Product population complete!"
echo "    Total products: $(wp post list --post_type=product --format=count 2>/dev/null)"
