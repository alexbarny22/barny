<?php
/**
 * Barny demo content seeder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Barny_Store_Seeder {
	public static function run(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
			return;
		}

		self::configure_store();

		$page_ids = self::ensure_pages();

		self::assign_pages( $page_ids );
		self::ensure_menu( $page_ids );

		$categories = self::ensure_categories();
		self::ensure_products( $categories );

		update_option( 'barny_store_seeded_at', current_time( 'mysql' ) );
	}

	private static function configure_store(): void {
		update_option( 'blogname', 'Barny Store' );
		update_option( 'woocommerce_currency', 'RUB' );
		update_option( 'woocommerce_default_country', 'RU' );
		update_option( 'woocommerce_store_address', 'Большая Дмитровка, 24' );
		update_option( 'woocommerce_store_city', 'Москва' );
		update_option( 'woocommerce_store_postcode', '125009' );
		update_option( 'woocommerce_calc_taxes', 'no' );
		update_option( 'woocommerce_enable_reviews', 'yes' );
		update_option( 'woocommerce_price_num_decimals', '0' );
		update_option( 'woocommerce_currency_pos', 'right_space' );
	}

	private static function ensure_pages(): array {
		$about_content = <<<'HTML'
<p>Barny Store — это демонстрационная витрина для интернет-магазина мебели и декора. Она нужна, чтобы быстро показать структуру будущего проекта и уже иметь под рукой работающий магазин на WordPress и WooCommerce.</p>
<h2>Что уже подготовлено</h2>
<ul>
  <li>главная страница с hero-блоком, категориями и хитами каталога;</li>
  <li>магазин, корзина, оформление заказа и личный кабинет;</li>
  <li>фейковые товары с ценами, описаниями и категориями;</li>
  <li>страницы доставки, контактов и FAQ.</li>
</ul>
<h2>Как адаптировать дальше</h2>
<p>Подмените тексты, изображения, цветовую палитру и реальные товарные позиции — и заготовка превратится в полноценный брендовый магазин.</p>
HTML;

		$delivery_content = <<<'HTML'
<p>Этот раздел заполнен демонстрационным контентом, который можно заменить на реальные условия доставки и оплаты.</p>
<h2>Доставка</h2>
<ul>
  <li>Курьер по Москве: на следующий день после подтверждения заказа.</li>
  <li>Доставка по России: через транспортные компании и курьерские службы.</li>
  <li>Самовывоз: ежедневно с 11:00 до 20:00 из шоурума.</li>
</ul>
<h2>Оплата</h2>
<ul>
  <li>банковской картой на сайте;</li>
  <li>безналичный расчёт для юридических лиц;</li>
  <li>оплата наличными или картой при самовывозе.</li>
</ul>
HTML;

		$contacts_content = <<<'HTML'
<p>Контактная информация также является демо-данными и служит заполнителем до подключения реального бренда.</p>
<h2>Шоурум</h2>
<p>Москва, Большая Дмитровка, 24</p>
<h2>Как связаться</h2>
<ul>
  <li>Телефон: <a href="tel:+74951234567">+7 (495) 123-45-67</a></li>
  <li>Email: <a href="mailto:hello@barny.local">hello@barny.local</a></li>
  <li>График: ежедневно, 11:00–20:00</li>
</ul>
HTML;

		$faq_content = <<<'HTML'
<h2>Частые вопросы</h2>
<h3>Можно ли использовать этот магазин как основу под продакшн?</h3>
<p>Да, это рабочая заготовка на WordPress и WooCommerce. Для реального запуска останется заменить демо-контент, подключить оплаты, логистику и аналитику.</p>
<h3>Товары настоящие?</h3>
<p>Нет, в каталоге используются фейковые позиции с демонстрационными названиями и ценами.</p>
<h3>Как заново развернуть магазин?</h3>
<p>Запустите Docker Compose заново или повторно выполните сервис setup — он отработает идемпотентно и не создаст дубликаты.</p>
HTML;

		$pages = array(
			'home'       => array(
				'title'   => 'Главная',
				'slug'    => 'home',
				'content' => '<p>Главная страница магазина Barny Store.</p>',
			),
			'shop'       => array(
				'title'   => 'Магазин',
				'slug'    => 'shop',
				'content' => '<p>Подборка фейковых товаров для демонстрации структуры интернет-магазина.</p>',
			),
			'about'      => array(
				'title'   => 'О магазине',
				'slug'    => 'about',
				'content' => $about_content,
			),
			'delivery'   => array(
				'title'   => 'Доставка и оплата',
				'slug'    => 'delivery',
				'content' => $delivery_content,
			),
			'contacts'   => array(
				'title'   => 'Контакты',
				'slug'    => 'contacts',
				'content' => $contacts_content,
			),
			'faq'        => array(
				'title'   => 'FAQ',
				'slug'    => 'faq',
				'content' => $faq_content,
			),
			'cart'       => array(
				'title'   => 'Корзина',
				'slug'    => 'cart',
				'content' => '[woocommerce_cart]',
			),
			'checkout'   => array(
				'title'   => 'Оформление заказа',
				'slug'    => 'checkout',
				'content' => '[woocommerce_checkout]',
			),
			'my-account' => array(
				'title'   => 'Личный кабинет',
				'slug'    => 'my-account',
				'content' => '[woocommerce_my_account]',
			),
		);

		$page_ids = array();

		foreach ( $pages as $key => $page_data ) {
			$page_ids[ $key ] = self::upsert_page( $page_data );
		}

		return $page_ids;
	}

	private static function assign_pages( array $page_ids ): void {
		if ( ! empty( $page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_ids['home'] );
		}

		if ( ! empty( $page_ids['shop'] ) ) {
			update_option( 'woocommerce_shop_page_id', $page_ids['shop'] );
		}

		if ( ! empty( $page_ids['cart'] ) ) {
			update_option( 'woocommerce_cart_page_id', $page_ids['cart'] );
		}

		if ( ! empty( $page_ids['checkout'] ) ) {
			update_option( 'woocommerce_checkout_page_id', $page_ids['checkout'] );
		}

		if ( ! empty( $page_ids['my-account'] ) ) {
			update_option( 'woocommerce_myaccount_page_id', $page_ids['my-account'] );
		}
	}

	private static function ensure_menu( array $page_ids ): void {
		$menu_name = 'Основное меню';
		$menu      = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_name );

		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return;
		}

		$menu_id = (int) $menu_id;

		$existing_items = wp_get_nav_menu_items( $menu_id ) ?: array();
		$existing_pages = array();

		foreach ( $existing_items as $item ) {
			if ( 'post_type' === $item->type && 'page' === $item->object ) {
				$existing_pages[ (int) $item->object_id ] = true;
			}
		}

		$order = array( 'home', 'shop', 'about', 'delivery', 'faq', 'contacts' );

		foreach ( $order as $position => $page_key ) {
			if ( empty( $page_ids[ $page_key ] ) || isset( $existing_pages[ $page_ids[ $page_key ] ] ) ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => get_the_title( $page_ids[ $page_key ] ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_ids[ $page_key ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position + 1,
				)
			);
		}

		$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private static function ensure_categories(): array {
		$definitions = array(
			'living-room' => array(
				'name'        => 'Гостиная',
				'description' => 'Диваны, кресла и журнальные столики для спокойного современного интерьера.',
			),
			'lighting'    => array(
				'name'        => 'Освещение',
				'description' => 'Подвесные светильники, бра и торшеры для мягкой сценарной подсветки.',
			),
			'decor'       => array(
				'name'        => 'Декор',
				'description' => 'Зеркала, вазы и акцентные предметы, которые собирают интерьер.',
			),
			'textiles'    => array(
				'name'        => 'Текстиль',
				'description' => 'Пледы, покрывала и комплектующие для спальни и гостиной.',
			),
			'dining'      => array(
				'name'        => 'Столовая',
				'description' => 'Обеденные столы и предметы для пространства вокруг кухни.',
			),
			'bedroom'     => array(
				'name'        => 'Спальня',
				'description' => 'Прикроватные предметы и мягкая мебель для приватной зоны дома.',
			),
		);

		$category_ids = array();

		foreach ( $definitions as $slug => $definition ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );

			if ( ! $term instanceof WP_Term ) {
				$result = wp_insert_term(
					$definition['name'],
					'product_cat',
					array(
						'slug'        => $slug,
						'description' => $definition['description'],
					)
				);

				if ( is_wp_error( $result ) ) {
					continue;
				}

				$category_ids[ $slug ] = (int) $result['term_id'];
				continue;
			}

			wp_update_term(
				$term->term_id,
				'product_cat',
				array(
					'name'        => $definition['name'],
					'description' => $definition['description'],
				)
			);

			$category_ids[ $slug ] = (int) $term->term_id;
		}

		return $category_ids;
	}

	private static function ensure_products( array $categories ): void {
		$products = array(
			array(
				'name'              => 'Модульный диван Nord',
				'slug'              => 'modular-sofa-nord',
				'sku'               => 'BARNY-001',
				'price'             => 124900,
				'sale_price'        => 116900,
				'featured'          => true,
				'categories'        => array( 'living-room' ),
				'tags'              => array( 'Хит', 'Новинка' ),
				'short_description' => 'Низкий модульный диван в натуральной ткани для просторной гостиной.',
				'description'       => '<p>Демо-модель дивана с мягкими широкими секциями, низкой посадкой и нейтральным оттенком обивки. Отлично подходит для интерьерной визуализации магазина мебели.</p>',
			),
			array(
				'name'              => 'Кресло Cloud',
				'slug'              => 'armchair-cloud',
				'sku'               => 'BARNY-002',
				'price'             => 45900,
				'featured'          => true,
				'categories'        => array( 'living-room', 'bedroom' ),
				'tags'              => array( 'Бестселлер' ),
				'short_description' => 'Мягкое акцентное кресло с округлой спинкой и текстурной тканью.',
				'description'       => '<p>Фейковое кресло для демо-каталога. Визуально поддерживает премиальный сегмент: скруглённые формы, фактурная обивка, компактный размер.</p>',
			),
			array(
				'name'              => 'Журнальный стол Frame',
				'slug'              => 'coffee-table-frame',
				'sku'               => 'BARNY-003',
				'price'             => 28900,
				'featured'          => true,
				'categories'        => array( 'living-room', 'decor' ),
				'tags'              => array( 'Хит' ),
				'short_description' => 'Низкий столик из шпона дуба и металла в спокойной матовой отделке.',
				'description'       => '<p>Подходит для раздела гостиной и визуально дополняет интерьерные подборки. Описание оставлено демонстрационным и может быть заменено на реальные характеристики.</p>',
			),
			array(
				'name'              => 'Обеденный стол Linea',
				'slug'              => 'dining-table-linea',
				'sku'               => 'BARNY-004',
				'price'             => 73900,
				'featured'          => true,
				'categories'        => array( 'dining' ),
				'tags'              => array( 'Коллекция Dining' ),
				'short_description' => 'Стол на шесть персон с тонкой столешницей и устойчивым основанием.',
				'description'       => '<p>Демонстрационный обеденный стол для визуализации каталога. Отлично подходит для витрины магазина мебели, кухни и столовой зоны.</p>',
			),
			array(
				'name'              => 'Подвесной светильник Halo',
				'slug'              => 'pendant-lamp-halo',
				'sku'               => 'BARNY-005',
				'price'             => 21900,
				'sale_price'        => 18900,
				'featured'          => true,
				'categories'        => array( 'lighting' ),
				'tags'              => array( 'Освещение', 'Новинка' ),
				'short_description' => 'Лаконичный светильник в молочном стекле для кухонных островов и dining-зон.',
				'description'       => '<p>Фейковый продукт для демо-магазина. Помогает собрать раздел освещения с современным дизайнерским настроением.</p>',
			),
			array(
				'name'              => 'Торшер Soft Light',
				'slug'              => 'floor-lamp-soft-light',
				'sku'               => 'BARNY-006',
				'price'             => 32900,
				'featured'          => true,
				'categories'        => array( 'lighting', 'living-room' ),
				'tags'              => array( 'Хит' ),
				'short_description' => 'Высокий торшер для мягкой вечерней подсветки у дивана или кресла.',
				'description'       => '<p>Демо-товар для интерьеров в тёплой нейтральной палитре. Можно использовать как основу для реального ассортимента светильников.</p>',
			),
			array(
				'name'              => 'Настенное зеркало Arc',
				'slug'              => 'mirror-arc',
				'sku'               => 'BARNY-007',
				'price'             => 24900,
				'categories'        => array( 'decor' ),
				'tags'              => array( 'Декор' ),
				'short_description' => 'Арочное зеркало в тонкой металлической раме для прихожей или спальни.',
				'description'       => '<p>Фейковое зеркало помогает заполнить категорию декора и собрать более живой каталог без подключения реального ассортимента.</p>',
			),
			array(
				'name'              => 'Ваза Stone',
				'slug'              => 'vase-stone',
				'sku'               => 'BARNY-008',
				'price'             => 6900,
				'categories'        => array( 'decor' ),
				'tags'              => array( 'Аксессуары' ),
				'short_description' => 'Керамическая ваза сложной формы в песочном оттенке.',
				'description'       => '<p>Лёгкий акцентный продукт для демонстрации ассортиментной глубины. Описание можно позже заменить на реальный состав и размеры.</p>',
			),
			array(
				'name'              => 'Комплект Air Cotton',
				'slug'              => 'bedding-air-cotton',
				'sku'               => 'BARNY-009',
				'price'             => 14900,
				'categories'        => array( 'textiles', 'bedroom' ),
				'tags'              => array( 'Текстиль' ),
				'short_description' => 'Демонстрационный комплект постельного белья из мягкого хлопкового сатина.',
				'description'       => '<p>Позиция создана для раздела текстиля и спальни. Хорошо работает в подборках с мягкой мебелью и прикроватным декором.</p>',
			),
			array(
				'name'              => 'Плед Warm Sand',
				'slug'              => 'throw-warm-sand',
				'sku'               => 'BARNY-010',
				'price'             => 8900,
				'categories'        => array( 'textiles', 'living-room' ),
				'tags'              => array( 'Новинка' ),
				'short_description' => 'Плотный декоративный плед в тёплом песочном оттенке.',
				'description'       => '<p>Небольшая акцентная позиция для интерьерного магазина. Используется как фейковый товар в комплекте с диванами и креслами.</p>',
			),
			array(
				'name'              => 'Прикроватная тумба Oak One',
				'slug'              => 'bedside-table-oak-one',
				'sku'               => 'BARNY-011',
				'price'             => 26900,
				'categories'        => array( 'bedroom' ),
				'tags'              => array( 'Спальня' ),
				'short_description' => 'Компактная тумба из дубового шпона с выдвижным ящиком.',
				'description'       => '<p>Демонстрационная позиция для спальни. Можно легко заменить фотографию, материал и технические параметры на реальные.</p>',
			),
			array(
				'name'              => 'Банкетка Muse',
				'slug'              => 'bench-muse',
				'sku'               => 'BARNY-012',
				'price'             => 31900,
				'categories'        => array( 'bedroom', 'living-room' ),
				'tags'              => array( 'Бестселлер' ),
				'short_description' => 'Мягкая банкетка с тканевой обивкой для спальни, гардеробной или прихожей.',
				'description'       => '<p>Фейковый товар завершает подборку мягкой мебели и помогает показать ассортимент небольших интерьерных предметов.</p>',
			),
		);

		foreach ( $products as $product_data ) {
			$product_id = wc_get_product_id_by_sku( $product_data['sku'] );

			if ( ! $product_id ) {
				$existing_product = get_page_by_path( $product_data['slug'], OBJECT, 'product' );
				$product_id       = $existing_product ? (int) $existing_product->ID : 0;
			}

			$product = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();

			if ( ! $product instanceof WC_Product ) {
				continue;
			}

			$product->set_name( $product_data['name'] );
			$product->set_slug( $product_data['slug'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_regular_price( (string) $product_data['price'] );
			$product->set_sale_price( isset( $product_data['sale_price'] ) ? (string) $product_data['sale_price'] : '' );
			$product->set_description( $product_data['description'] );
			$product->set_short_description( $product_data['short_description'] );
			$product->set_sku( $product_data['sku'] );
			$product->set_featured( ! empty( $product_data['featured'] ) );
			$product->set_stock_status( 'instock' );
			$product->set_reviews_allowed( true );
			$product->set_manage_stock( false );
			$product->save();

			$category_ids = array();

			foreach ( $product_data['categories'] as $category_slug ) {
				if ( ! empty( $categories[ $category_slug ] ) ) {
					$category_ids[] = $categories[ $category_slug ];
				}
			}

			if ( $category_ids ) {
				wp_set_object_terms( $product->get_id(), $category_ids, 'product_cat' );
			}

			if ( ! empty( $product_data['tags'] ) ) {
				wp_set_object_terms( $product->get_id(), $product_data['tags'], 'product_tag' );
			}

			update_post_meta( $product->get_id(), '_barny_seed_signature', md5( wp_json_encode( $product_data ) ) );
		}
	}

	private static function upsert_page( array $page_data ): int {
		$existing_page = get_page_by_path( $page_data['slug'], OBJECT, 'page' );

		$postarr = array(
			'post_title'   => $page_data['title'],
			'post_name'    => $page_data['slug'],
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_content' => $page_data['content'],
		);

		if ( $existing_page instanceof WP_Post ) {
			$postarr['ID'] = $existing_page->ID;

			$result = wp_update_post( wp_slash( $postarr ), true );

			return is_wp_error( $result ) ? 0 : (int) $result;
		}

		$result = wp_insert_post( wp_slash( $postarr ), true );

		return is_wp_error( $result ) ? 0 : (int) $result;
	}
}
