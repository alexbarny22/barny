<?php
/**
 * WooCommerce fake products import script.
 * Run via: wp eval-file setup-products.php --allow-root --path=/workspace/wordpress
 */

$products = [
    // Электроника (cat ID: 16)
    [
        'name'              => 'Смартфон Samsung Galaxy S25',
        'type'              => 'simple',
        'regular_price'     => '89990',
        'sale_price'        => '79990',
        'description'       => 'Флагманский смартфон Samsung Galaxy S25 с процессором Snapdragon 8 Elite, 6,2" Dynamic AMOLED 2X дисплеем 120 Гц, тройной камерой 50+12+10 МП и аккумулятором 4000 мАч. Поддержка 5G, Wi-Fi 7, Bluetooth 5.4.',
        'short_description' => 'Флагманский смартфон 2025 года с камерой 50 МП и поддержкой 5G.',
        'categories'        => [['id' => 16]],
        'sku'               => 'SGS25-256-BLK',
        'stock_quantity'    => 42,
        'manage_stock'      => true,
        'weight'            => '0.167',
        'attributes'        => [
            ['name' => 'Цвет', 'options' => ['Чёрный', 'Белый', 'Серебристый'], 'visible' => true],
            ['name' => 'Память', 'options' => ['128 ГБ', '256 ГБ', '512 ГБ'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Ноутбук Apple MacBook Air M4',
        'type'              => 'simple',
        'regular_price'     => '129990',
        'sale_price'        => '119990',
        'description'       => 'MacBook Air с чипом Apple M4, 13,6" дисплеем Liquid Retina, 16 ГБ унифицированной памяти, SSD 512 ГБ. Время автономной работы до 18 часов. Вес всего 1,24 кг.',
        'short_description' => 'Самый тонкий и лёгкий MacBook с чипом M4.',
        'categories'        => [['id' => 16]],
        'sku'               => 'MBA-M4-512-SLV',
        'stock_quantity'    => 18,
        'manage_stock'      => true,
        'weight'            => '1.24',
    ],
    [
        'name'              => 'Беспроводные наушники Sony WH-1000XM6',
        'type'              => 'simple',
        'regular_price'     => '34990',
        'sale_price'        => '29990',
        'description'       => 'Лучшее шумоподавление в своём классе. Время воспроизведения 40 часов, быстрая зарядка (10 мин = 5 ч). Поддержка LDAC, Multipoint (2 устройства), Google Assistant и Alexa.',
        'short_description' => 'Премиальные наушники с лучшим ANC на рынке.',
        'categories'        => [['id' => 16]],
        'sku'               => 'WH1000XM6-BLK',
        'stock_quantity'    => 65,
        'manage_stock'      => true,
        'weight'            => '0.25',
        'attributes'        => [
            ['name' => 'Цвет', 'options' => ['Чёрный', 'Серебристый', 'Синий'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Планшет iPad Air 13" M3',
        'type'              => 'simple',
        'regular_price'     => '89990',
        'sale_price'        => '',
        'description'       => 'iPad Air с 13" дисплеем Liquid Retina, чипом Apple M3, поддержкой Apple Pencil Pro и Magic Keyboard. Wi-Fi 6E, Bluetooth 5.3. Аккумулятор до 10 часов.',
        'short_description' => 'Мощный и лёгкий планшет для работы и творчества.',
        'categories'        => [['id' => 16]],
        'sku'               => 'IPADAIR13-M3-256',
        'stock_quantity'    => 25,
        'manage_stock'      => true,
        'weight'            => '0.617',
    ],
    [
        'name'              => 'Умные часы Garmin Fenix 8',
        'type'              => 'simple',
        'regular_price'     => '79990',
        'sale_price'        => '69990',
        'description'       => 'Мультиспортивные GPS-часы с AMOLED дисплеем 1,4", встроенной картой, фонариком и пульсоксиметром. Батарея до 29 дней в режиме смарт-часов. Водонепроницаемость 10 ATM.',
        'short_description' => 'Профессиональные спортивные часы для экстремальных условий.',
        'categories'        => [['id' => 16]],
        'sku'               => 'FENIX8-47-SLT',
        'stock_quantity'    => 12,
        'manage_stock'      => true,
        'weight'            => '0.082',
    ],

    // Одежда и обувь (cat ID: 17)
    [
        'name'              => 'Кроссовки Nike Air Max 270',
        'type'              => 'simple',
        'regular_price'     => '12990',
        'sale_price'        => '9990',
        'description'       => 'Культовые кроссовки Nike Air Max 270 с крупнейшей воздушной подушкой Max Air. Верх из дышащей сетки, подошва из вспененного ЭВА. Идеальны для города и лёгких прогулок.',
        'short_description' => 'Иконические кроссовки с максимальной амортизацией Air Max.',
        'categories'        => [['id' => 17]],
        'sku'               => 'NIKEAM270-WHT-42',
        'stock_quantity'    => 110,
        'manage_stock'      => true,
        'weight'            => '0.8',
        'attributes'        => [
            ['name' => 'Размер', 'options' => ['39', '40', '41', '42', '43', '44', '45'], 'visible' => true],
            ['name' => 'Цвет', 'options' => ['Белый/Синий', 'Чёрный/Красный', 'Серый/Оранжевый'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Куртка The North Face Himalayan',
        'type'              => 'simple',
        'regular_price'     => '24990',
        'sale_price'        => '19990',
        'description'       => 'Тёплая мужская куртка с утеплителем 700-fill-power гусиный пух. Мембрана DryVent блокирует ветер и влагу. Регулируемый капюшон, множество карманов. Температурный диапазон -20°C.',
        'short_description' => 'Тёплая пуховая куртка для зимних приключений.',
        'categories'        => [['id' => 17]],
        'sku'               => 'TNF-HIMAL-BLK-M',
        'stock_quantity'    => 35,
        'manage_stock'      => true,
        'weight'            => '0.9',
        'attributes'        => [
            ['name' => 'Размер', 'options' => ['S', 'M', 'L', 'XL', 'XXL'], 'visible' => true],
            ['name' => 'Цвет', 'options' => ['Чёрный', 'Синий', 'Оливковый'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Джинсы Levi\'s 501 Original',
        'type'              => 'simple',
        'regular_price'     => '6990',
        'sale_price'        => '5490',
        'description'       => 'Легендарные прямые джинсы Levi\'s 501 из 100% хлопка. Классический пятикарманный крой, медные заклёпки и пуговичная застёжка. Производство с использованием технологии WaterLess™.',
        'short_description' => 'Легендарные прямые джинсы для любого случая.',
        'categories'        => [['id' => 17]],
        'sku'               => 'LEVIS501-IND-3232',
        'stock_quantity'    => 85,
        'manage_stock'      => true,
        'weight'            => '0.7',
        'attributes'        => [
            ['name' => 'Размер', 'options' => ['28/30', '30/32', '32/32', '34/34', '36/34'], 'visible' => true],
        ],
    ],

    // Дом и сад (cat ID: 18)
    [
        'name'              => 'Робот-пылесос Xiaomi Robot Vacuum X20 Pro',
        'type'              => 'simple',
        'regular_price'     => '39990',
        'sale_price'        => '34990',
        'description'       => 'Умный робот-пылесос и мойщик полов. Мощность всасывания 10000 Па, лазерная навигация LDS, автоматическая мойка швабр горячей водой 75°C. Работает до 180 минут.',
        'short_description' => 'Робот-пылесос и мойщик с мощностью 10000 Па и мойкой швабр.',
        'categories'        => [['id' => 18]],
        'sku'               => 'XMRVX20PRO-WHT',
        'stock_quantity'    => 28,
        'manage_stock'      => true,
        'weight'            => '4.1',
    ],
    [
        'name'              => 'Кофемашина De\'Longhi Magnifica Evo',
        'type'              => 'simple',
        'regular_price'     => '54990',
        'sale_price'        => '47990',
        'description'       => 'Полностью автоматическая кофемашина с встроенной кофемолкой. Давление 15 бар, система LatteCrema для капучино и латте одним нажатием. Настройка крепости и температуры. Резервуар 1,8 л.',
        'short_description' => 'Полностью автоматическая кофемашина для кофе-гурманов.',
        'categories'        => [['id' => 18]],
        'sku'               => 'DLMAGNEVO-SLV',
        'stock_quantity'    => 15,
        'manage_stock'      => true,
        'weight'            => '7.0',
    ],
    [
        'name'              => 'Набор садового инструмента Gardena Premium',
        'type'              => 'simple',
        'regular_price'     => '8990',
        'sale_price'        => '6990',
        'description'       => 'Профессиональный набор из 4 предметов: лопатка, вилка, грабли и рыхлитель. Эргономичные рукоятки из FSC-сертифицированной древесины, лезвия из нержавеющей стали. Пожизненная гарантия.',
        'short_description' => 'Профессиональный садовый набор из нержавеющей стали с пожизненной гарантией.',
        'categories'        => [['id' => 18]],
        'sku'               => 'GARD-PREM-SET4',
        'stock_quantity'    => 50,
        'manage_stock'      => true,
        'weight'            => '0.95',
    ],

    // Спорт и отдых (cat ID: 19)
    [
        'name'              => 'Велосипед Trek Marlin 7 Gen 3',
        'type'              => 'simple',
        'regular_price'     => '79990',
        'sale_price'        => '72990',
        'description'       => 'Горный велосипед с алюминиевой рамой Alpha Silver, вилкой SR Suntour XCM 100 мм, тормозами Shimano Hydraulic Disc и трансмиссией Shimano Deore 1x12. Колёса 29".',
        'short_description' => 'Надёжный горный велосипед для трейлов и everyday-катания.',
        'categories'        => [['id' => 19]],
        'sku'               => 'TREK-MARLIN7-M-GRN',
        'stock_quantity'    => 8,
        'manage_stock'      => true,
        'weight'            => '14.5',
        'attributes'        => [
            ['name' => 'Размер рамы', 'options' => ['S', 'M', 'L', 'XL'], 'visible' => true],
            ['name' => 'Цвет', 'options' => ['Зелёный', 'Синий', 'Чёрный'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Гантели разборные Bowflex 552',
        'type'              => 'simple',
        'regular_price'     => '49990',
        'sale_price'        => '44990',
        'description'       => 'Набор из 2 разборных гантелей от 2 до 24 кг. Быстрая смена веса одним движением диска. Заменяют 15 пар обычных гантелей. Компактное хранение.',
        'short_description' => 'Гантели 2–24 кг. Заменяют 15 пар гантелей.',
        'categories'        => [['id' => 19]],
        'sku'               => 'BOWFLEX552-SET',
        'stock_quantity'    => 20,
        'manage_stock'      => true,
        'weight'            => '32.0',
    ],
    [
        'name'              => 'Коврик для йоги Manduka PRO',
        'type'              => 'simple',
        'regular_price'     => '12990',
        'sale_price'        => '',
        'description'       => 'Профессиональный коврик 6 мм из экологичного ПВХ без вредных добавок. Закрытая структура ячеек не впитывает пот, антибактериальная поверхность. Гарантия на всю жизнь. Размер 180×61 см.',
        'short_description' => 'Коврик для йоги 6 мм с пожизненной гарантией.',
        'categories'        => [['id' => 19]],
        'sku'               => 'MANDUKA-PRO-BLK',
        'stock_quantity'    => 45,
        'manage_stock'      => true,
        'weight'            => '3.2',
        'attributes'        => [
            ['name' => 'Цвет', 'options' => ['Чёрный', 'Фиолетовый', 'Бирюзовый', 'Серый'], 'visible' => true],
        ],
    ],

    // Красота и здоровье (cat ID: 20)
    [
        'name'              => 'Электрическая зубная щётка Oral-B iO Series 9',
        'type'              => 'simple',
        'regular_price'     => '14990',
        'sale_price'        => '11990',
        'description'       => 'Умная зубная щётка с технологией iO™ Micro-Vibrations, датчиком давления и дисплеем Smart. 7 режимов чистки, распознавание области рта, 3D-трекинг. Заряда хватает на 2 недели.',
        'short_description' => 'Умная щётка с 7 режимами и трекером чистки зубов.',
        'categories'        => [['id' => 20]],
        'sku'               => 'OBiO9-WHT',
        'stock_quantity'    => 55,
        'manage_stock'      => true,
        'weight'            => '0.35',
        'attributes'        => [
            ['name' => 'Цвет', 'options' => ['Белый', 'Чёрный', 'Розовый', 'Синий'], 'visible' => true],
        ],
    ],
    [
        'name'              => 'Парфюм Chanel Bleu de Chanel EDP 100 мл',
        'type'              => 'simple',
        'regular_price'     => '18990',
        'sale_price'        => '16490',
        'description'       => 'Стойкий мужской парфюм Eau de Parfum. Верхние ноты: лимон, мята; средние: жасмин, имбирь; базовые: сандал, кедр, мускус. Стойкость 10–12 часов, шлейф 4–6 часов.',
        'short_description' => 'Культовый мужской аромат с дубово-свежим характером.',
        'categories'        => [['id' => 20]],
        'sku'               => 'CHBLEU-EDP-100',
        'stock_quantity'    => 30,
        'manage_stock'      => true,
        'weight'            => '0.38',
    ],
    [
        'name'              => 'Крем для лица La Mer Moisturizing Cream 60 мл',
        'type'              => 'simple',
        'regular_price'     => '24990',
        'sale_price'        => '22490',
        'description'       => 'Легендарный крем на основе Miracle Broth™ из морских водорослей. Глубокое увлажнение, восстановление кожного барьера, уменьшение видимости морщин. Для всех типов кожи.',
        'short_description' => 'Люксовый увлажняющий крем с Miracle Broth™ из морских водорослей.',
        'categories'        => [['id' => 20]],
        'sku'               => 'LAMER-MC-60ML',
        'stock_quantity'    => 22,
        'manage_stock'      => true,
        'weight'            => '0.2',
    ],
];

$created = 0;
foreach ($products as $data) {
    $product = new WC_Product_Simple();
    $product->set_name($data['name']);
    $product->set_status('publish');
    $product->set_description($data['description']);
    $product->set_short_description($data['short_description']);
    $product->set_regular_price($data['regular_price']);
    if (!empty($data['sale_price'])) {
        $product->set_sale_price($data['sale_price']);
    }
    $product->set_sku($data['sku']);
    $product->set_manage_stock(true);
    $product->set_stock_quantity($data['stock_quantity']);
    $product->set_stock_status('instock');
    $product->set_category_ids(array_column($data['categories'], 'id'));
    if (isset($data['weight'])) {
        $product->set_weight($data['weight']);
    }

    // Set attributes
    if (!empty($data['attributes'])) {
        $attrs = [];
        foreach ($data['attributes'] as $attr_data) {
            $attr = new WC_Product_Attribute();
            $attr->set_name($attr_data['name']);
            $attr->set_options($attr_data['options']);
            $attr->set_visible(true);
            $attr->set_variation(false);
            $attrs[] = $attr;
        }
        $product->set_attributes($attrs);
    }

    $id = $product->save();
    if ($id) {
        $created++;
        WP_CLI::success("Created: {$data['name']} (ID: $id)");
    } else {
        WP_CLI::warning("Failed: {$data['name']}");
    }
}

WP_CLI::success("Done! Created $created products.");
