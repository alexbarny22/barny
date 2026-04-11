<?php

if (! function_exists('wc_get_product')) {
    WP_CLI::error('WooCommerce is not active.');
}

function barny_upsert_page(string $slug, string $title, string $content = ''): int
{
    $page = get_page_by_path($slug, OBJECT, 'page');

    $page_data = [
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => $content,
        'post_status' => 'publish',
        'post_type' => 'page',
    ];

    if ($page instanceof WP_Post) {
        $page_data['ID'] = $page->ID;

        return wp_update_post($page_data);
    }

    return wp_insert_post($page_data);
}

function barny_ensure_menu(string $menu_name, array $items, array $locations = []): void
{
    $menu = wp_get_nav_menu_object($menu_name);
    $menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu($menu_name);

    $existing_titles = [];
    foreach (wp_get_nav_menu_items($menu_id) ?: [] as $item) {
        $existing_titles[$item->title] = true;
    }

    foreach ($items as $item) {
        if (isset($existing_titles[$item['title']])) {
            continue;
        }

        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $item['title'],
            'menu-item-object-id' => $item['object_id'],
            'menu-item-object' => 'page',
            'menu-item-type' => 'post_type',
            'menu-item-status' => 'publish',
        ]);
    }

    if ($locations !== []) {
        $current_locations = get_theme_mod('nav_menu_locations', []);
        foreach ($locations as $location) {
            $current_locations[$location] = $menu_id;
        }

        set_theme_mod('nav_menu_locations', $current_locations);
    }
}

function barny_upsert_product(array $product_data): int
{
    $product_id = wc_get_product_id_by_sku($product_data['sku']);
    $product = $product_id ? wc_get_product($product_id) : new WC_Product_Simple();

    $product->set_name($product_data['name']);
    $product->set_slug($product_data['slug']);
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');
    $product->set_sku($product_data['sku']);
    $product->set_short_description($product_data['short_description']);
    $product->set_description($product_data['description']);
    $product->set_regular_price((string) $product_data['regular_price']);
    $product->set_sale_price($product_data['sale_price'] !== null ? (string) $product_data['sale_price'] : '');
    $product->set_manage_stock(true);
    $product->set_stock_quantity($product_data['stock_quantity']);
    $product->set_stock_status('instock');
    $product->set_featured($product_data['featured']);
    $product->set_category_ids($product_data['category_ids']);

    return $product->save();
}

update_option('blogname', 'Barny Store');
update_option('woocommerce_currency', 'RUB');
update_option('woocommerce_allow_tracking', 'no');
update_option('woocommerce_onboarding_profile', ['skipped' => true]);

$home_page_id = barny_upsert_page(
    'home',
    'Главная',
    "Добро пожаловать в Barny Store.\n\nЭто демонстрационный магазин на WordPress и WooCommerce."
);
$shop_page_id = barny_upsert_page('shop', 'Каталог', '');
$cart_page_id = barny_upsert_page('cart', 'Корзина', '[woocommerce_cart]');
$checkout_page_id = barny_upsert_page('checkout', 'Оформление заказа', '[woocommerce_checkout]');
$account_page_id = barny_upsert_page('my-account', 'Мой аккаунт', '[woocommerce_my_account]');
$contacts_page_id = barny_upsert_page(
    'contacts',
    'Контакты',
    '<h2>Связаться с нами</h2><p>Этот сайт создан как готовый демо-магазин. Используйте страницу как основу под реальные контакты бренда.</p><ul><li>Email: hello@barny-store.test</li><li>Телефон: +7 (900) 555-12-34</li><li>Адрес: Москва, ул. Примерная, 7</li></ul>'
);

update_option('show_on_front', 'page');
update_option('page_on_front', $home_page_id);
update_option('woocommerce_shop_page_id', $shop_page_id);
update_option('woocommerce_cart_page_id', $cart_page_id);
update_option('woocommerce_checkout_page_id', $checkout_page_id);
update_option('woocommerce_myaccount_page_id', $account_page_id);

$categories = [
    'healthy-snacks' => [
        'name' => 'Полезные снеки',
        'description' => 'Гранола, батончики и легкие перекусы на каждый день.',
    ],
    'coffee-tea' => [
        'name' => 'Кофе и чай',
        'description' => 'Авторские бленды, specialty кофе и травяные миксы.',
    ],
    'drinks' => [
        'name' => 'Напитки',
        'description' => 'Лимонады, комбуча и холодный кофе.',
    ],
    'sweets' => [
        'name' => 'Сладости',
        'description' => 'Печенье, шоколад и десерты с ярким вкусом.',
    ],
];

$category_ids = [];

foreach ($categories as $slug => $category) {
    $term = term_exists($slug, 'product_cat');

    if (! $term) {
        $term = wp_insert_term($category['name'], 'product_cat', [
            'slug' => $slug,
            'description' => $category['description'],
        ]);
    }

    $term_id = is_array($term) ? (int) $term['term_id'] : (int) $term;
    $category_ids[$slug] = $term_id;
}

$products = [
    [
        'sku' => 'BARNY-001',
        'slug' => 'granola-mindal',
        'name' => 'Гранола с миндалем',
        'regular_price' => 690,
        'sale_price' => 590,
        'stock_quantity' => 24,
        'featured' => true,
        'category_ids' => [$category_ids['healthy-snacks']],
        'short_description' => 'Хрустящая гранола с миндалем, медом и семенами.',
        'description' => 'Подходит для завтрака и легкого перекуса. Отлично сочетается с йогуртом и фруктами.',
    ],
    [
        'sku' => 'BARNY-002',
        'slug' => 'ovsyanye-batonchiki-yagody',
        'name' => 'Овсяные батончики с ягодами',
        'regular_price' => 340,
        'sale_price' => null,
        'stock_quantity' => 32,
        'featured' => false,
        'category_ids' => [$category_ids['healthy-snacks']],
        'short_description' => 'Мягкие батончики с овсом, клюквой и клубникой.',
        'description' => 'Удобный формат для перекуса в дороге или после тренировки.',
    ],
    [
        'sku' => 'BARNY-003',
        'slug' => 'kokosovye-chipsy',
        'name' => 'Кокосовые чипсы',
        'regular_price' => 290,
        'sale_price' => null,
        'stock_quantity' => 20,
        'featured' => false,
        'category_ids' => [$category_ids['healthy-snacks']],
        'short_description' => 'Запеченные кокосовые лепестки с карамельной ноткой.',
        'description' => 'Идеальны к кофе и как хрустящий топпинг для десертов.',
    ],
    [
        'sku' => 'BARNY-004',
        'slug' => 'ethiopia-sunrise',
        'name' => 'Кофе Ethiopia Sunrise',
        'regular_price' => 1190,
        'sale_price' => null,
        'stock_quantity' => 18,
        'featured' => true,
        'category_ids' => [$category_ids['coffee-tea']],
        'short_description' => 'Зерновой кофе со вкусом цитруса, жасмина и карамели.',
        'description' => 'Легкая обжарка раскрывает яркую кислотность и сладкое послевкусие.',
    ],
    [
        'sku' => 'BARNY-005',
        'slug' => 'matcha-citrus',
        'name' => 'Матча Citrus Blend',
        'regular_price' => 780,
        'sale_price' => 690,
        'stock_quantity' => 16,
        'featured' => false,
        'category_ids' => [$category_ids['coffee-tea']],
        'short_description' => 'Японская матча с легкой цитрусовой ароматикой.',
        'description' => 'Подходит для латте, десертов и холодных напитков.',
    ],
    [
        'sku' => 'BARNY-006',
        'slug' => 'travyanoy-chay-relax',
        'name' => 'Травяной чай Relax',
        'regular_price' => 520,
        'sale_price' => null,
        'stock_quantity' => 28,
        'featured' => false,
        'category_ids' => [$category_ids['coffee-tea']],
        'short_description' => 'Мята, ромашка и мелисса для вечернего ритуала.',
        'description' => 'Мягкий и ароматный чай для спокойного завершения дня.',
    ],
    [
        'sku' => 'BARNY-007',
        'slug' => 'berry-lemonade',
        'name' => 'Ягодный лимонад',
        'regular_price' => 260,
        'sale_price' => 220,
        'stock_quantity' => 40,
        'featured' => true,
        'category_ids' => [$category_ids['drinks']],
        'short_description' => 'Освежающий лимонад с малиной и черной смородиной.',
        'description' => 'Яркий вкус и легкая газированность для жарких дней.',
    ],
    [
        'sku' => 'BARNY-008',
        'slug' => 'kombucha-imbir',
        'name' => 'Комбуча с имбирем',
        'regular_price' => 310,
        'sale_price' => null,
        'stock_quantity' => 22,
        'featured' => false,
        'category_ids' => [$category_ids['drinks']],
        'short_description' => 'Ферментированный чайный напиток с пикантным имбирем.',
        'description' => 'Отлично сочетается с ланчем и легкими салатами.',
    ],
    [
        'sku' => 'BARNY-009',
        'slug' => 'cold-brew-vanilla',
        'name' => 'Cold Brew Vanilla',
        'regular_price' => 360,
        'sale_price' => null,
        'stock_quantity' => 26,
        'featured' => false,
        'category_ids' => [$category_ids['drinks']],
        'short_description' => 'Холодный кофе с мягким ванильным акцентом.',
        'description' => 'Освежающий формат specialty-кофе для городского ритма.',
    ],
    [
        'sku' => 'BARNY-010',
        'slug' => 'pechenye-solenaya-karamel',
        'name' => 'Печенье с соленой карамелью',
        'regular_price' => 390,
        'sale_price' => null,
        'stock_quantity' => 30,
        'featured' => false,
        'category_ids' => [$category_ids['sweets']],
        'short_description' => 'Песочное печенье с насыщенной карамельной начинкой.',
        'description' => 'Сбалансированный вкус сладости и легкой солоноватости.',
    ],
    [
        'sku' => 'BARNY-011',
        'slug' => 'trufeli-dark-chocolate',
        'name' => 'Трюфели Dark Chocolate',
        'regular_price' => 640,
        'sale_price' => 560,
        'stock_quantity' => 14,
        'featured' => true,
        'category_ids' => [$category_ids['sweets']],
        'short_description' => 'Шоколадные трюфели с какао и кремовой текстурой.',
        'description' => 'Премиальный десерт для подарка или уютного вечера дома.',
    ],
    [
        'sku' => 'BARNY-012',
        'slug' => 'proteinovye-konfety-arakhis',
        'name' => 'Протеиновые конфеты с арахисом',
        'regular_price' => 470,
        'sale_price' => null,
        'stock_quantity' => 18,
        'featured' => false,
        'category_ids' => [$category_ids['sweets']],
        'short_description' => 'Насыщенный вкус арахиса и шоколада без лишней тяжести.',
        'description' => 'Хороший вариант сладкого перекуса после активного дня.',
    ],
];

foreach ($products as $product) {
    barny_upsert_product($product);
}

barny_ensure_menu('Главное меню', [
    ['title' => 'Главная', 'object_id' => $home_page_id],
    ['title' => 'Каталог', 'object_id' => $shop_page_id],
    ['title' => 'Контакты', 'object_id' => $contacts_page_id],
], ['primary']);

update_option('woocommerce_store_address', 'ул. Примерная, 7');
update_option('woocommerce_store_city', 'Москва');
update_option('woocommerce_default_country', 'RU:MSK');

WP_CLI::success('Barny demo store content is ready.');
