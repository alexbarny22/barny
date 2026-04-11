<?php
/**
 * Front page template.
 *
 * @package BarnyStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url      = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$contact_url   = home_url( '/contacts/' );
$delivery_url  = home_url( '/delivery/' );
$category_list = array(
	array(
		'slug'  => 'living-room',
		'label' => '01',
	),
	array(
		'slug'  => 'lighting',
		'label' => '02',
	),
	array(
		'slug'  => 'decor',
		'label' => '03',
	),
	array(
		'slug'  => 'textiles',
		'label' => '04',
	),
);
?>
<main class="barny-main">
	<section class="barny-hero">
		<div class="barny-container barny-hero__grid">
			<div class="barny-hero__content">
				<p class="barny-eyebrow">Barny / ready demo store</p>
				<h1>Готовый интерьерный магазин на WordPress и WooCommerce.</h1>
				<p class="barny-hero__lead">
					Витрина уже заполнена демо-товарами, разделами каталога, страницами доставки, контактами и корзиной.
					Можно использовать как основу под реальный бренд и быстро доработать под ваш визуальный образец.
				</p>

				<div class="barny-actions">
					<a class="barny-button" href="<?php echo esc_url( $shop_url ); ?>">Перейти в каталог</a>
					<a class="barny-button barny-button--ghost" href="<?php echo esc_url( $delivery_url ); ?>">Условия доставки</a>
				</div>

				<ul class="barny-hero__facts">
					<li>
						<strong>12+</strong>
						<span>Демо-товаров в каталоге</span>
					</li>
					<li>
						<strong>6</strong>
						<span>Готовых товарных категорий</span>
					</li>
					<li>
						<strong>100%</strong>
						<span>Локальный запуск через Docker</span>
					</li>
				</ul>
			</div>

			<div class="barny-hero__panel">
				<div class="barny-hero__panel--grid">
					<div class="barny-hero__stat">
						<strong>RUB</strong>
						<span>Валюта магазина уже настроена на рубли</span>
					</div>
					<div class="barny-hero__stat">
						<strong>Shop + Cart</strong>
						<span>Подготовлены каталог, корзина, checkout и личный кабинет</span>
					</div>
				</div>
				<div class="barny-hero__collection">
					<h3>Что входит в заготовку</h3>
					<p>Современная главная страница, стилизованный каталог, базовые служебные разделы и WooCommerce-настройки для старта.</p>
					<ul>
						<li>мебель, свет, декор и текстиль;</li>
						<li>фейковые описания, цены и категории;</li>
						<li>навигация, контакты и FAQ;</li>
						<li>готовый bootstrap-скрипт для повторного разворачивания.</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="barny-section">
		<div class="barny-section__head">
			<div>
				<p class="barny-eyebrow">Каталог</p>
				<h2>Основные категории магазина</h2>
			</div>
			<p>Карточки автоматически ведут в соответствующие разделы WooCommerce.</p>
		</div>

		<div class="barny-categories">
			<?php foreach ( $category_list as $category_card ) : ?>
				<?php
				$term = get_term_by( 'slug', $category_card['slug'], 'product_cat' );
				if ( ! $term instanceof WP_Term ) {
					continue;
				}

				$term_link = get_term_link( $term );
				if ( is_wp_error( $term_link ) ) {
					continue;
				}
				?>
				<article class="barny-category">
					<div class="barny-category__icon"><?php echo esc_html( $category_card['label'] ); ?></div>
					<h3><?php echo esc_html( $term->name ); ?></h3>
					<p><?php echo esc_html( $term->description ); ?></p>
					<a class="barny-category__link" href="<?php echo esc_url( $term_link ); ?>">Открыть раздел</a>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="barny-section barny-section--alt">
		<div class="barny-section__head">
			<div>
				<p class="barny-eyebrow">Featured</p>
				<h2>Хиты каталога</h2>
			</div>
			<p>Эти товары помечены как featured и выводятся на главной автоматически.</p>
		</div>

		<?php echo do_shortcode( '[products limit="6" columns="3" visibility="featured" orderby="date" order="DESC"]' ); ?>
	</section>

	<section class="barny-section">
		<div class="barny-section__head">
			<div>
				<p class="barny-eyebrow">Сервис</p>
				<h2>Почему эта заготовка удобна для старта</h2>
			</div>
			<p>Можно сразу показывать клиенту концепт, а затем заменить контент на реальный.</p>
		</div>
		<div class="barny-benefits">
			<div class="barny-benefit">
				<strong>Быстрый запуск</strong>
				<p>Достаточно поднять Docker Compose, и WordPress сам установится вместе с WooCommerce.</p>
			</div>
			<div class="barny-benefit">
				<strong>Готовая структура</strong>
				<p>Уже существуют главная, магазин, контакты, доставка, FAQ, корзина и оформление заказа.</p>
			</div>
			<div class="barny-benefit">
				<strong>Демо-данные</strong>
				<p>Каталог заполнен фейковыми товарами, категориями и ценами для визуальной презентации.</p>
			</div>
			<div class="barny-benefit">
				<strong>Легко адаптировать</strong>
				<p>Всю тему и сидер можно быстро переделать под новый фирменный стиль и номенклатуру.</p>
			</div>
		</div>
	</section>

	<section class="barny-section barny-section--alt">
		<div class="barny-story">
			<div class="barny-story__media">
				<p class="barny-eyebrow">About the concept</p>
				<h3>Основа под интерьерный бренд с современным спокойным визуалом.</h3>
				<p>Макет рассчитан на магазины мебели, декора, света, текстиля или lifestyle-товаров. В нём легко заменить цвета, тексты и ассортимент.</p>
				<a class="barny-button" href="<?php echo esc_url( $contact_url ); ?>">Открыть контакты</a>
			</div>
			<div class="barny-story__copy">
				<p class="barny-eyebrow">Что делать дальше</p>
				<h3>Как использовать проект дальше</h3>
				<p>Если вы пришлёте точный визуальный референс, эту базу можно быстро адаптировать под конкретный образец: поменять структуру главной, типографику, карточки товара и контент.</p>
				<ul>
					<li>заменить демо-товары на реальные;</li>
					<li>подключить платёжные и доставочные плагины;</li>
					<li>доработать фирменные страницы и баннеры;</li>
					<li>настроить SEO, аналитику и интеграции с CRM.</li>
				</ul>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
