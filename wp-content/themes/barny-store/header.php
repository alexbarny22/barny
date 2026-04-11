<?php
/**
 * Theme header.
 *
 * @package BarnyStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="barny-site-shell">
	<header class="barny-header">
		<div class="barny-notice">
			<div class="barny-container">Готовый демо-магазин: каталог, корзина, оформление заказа и служебные страницы уже настроены.</div>
		</div>
		<div class="barny-container barny-header__row">
			<a class="barny-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="barny-brand__mark">B</span>
				<span class="barny-brand__copy">
					<strong><?php bloginfo( 'name' ); ?></strong>
					<span><?php bloginfo( 'description' ); ?></span>
				</span>
			</a>

			<nav class="barny-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'barny-store' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'barny_store_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="barny-header__actions">
				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<a class="barny-header__link barny-header__link--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Каталог</a>
				<?php endif; ?>

				<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
					<a class="barny-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<span><?php echo esc_html( (string) barny_store_cart_count() ); ?></span>
						Корзина
					</a>
				<?php endif; ?>
			</div>
		</div>
	</header>
