<?php
/**
 * Barny Store theme bootstrap.
 *
 * @package BarnyStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function barny_store_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 72,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'barny-store' ),
		)
	);
}
add_action( 'after_setup_theme', 'barny_store_setup' );

function barny_store_enqueue_assets(): void {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? (string) filemtime( $style_path ) : null;

	wp_enqueue_style( 'barny-store-style', get_stylesheet_uri(), array(), $version );
}
add_action( 'wp_enqueue_scripts', 'barny_store_enqueue_assets' );

function barny_store_register_woocommerce_wrappers(): void {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

	add_action( 'woocommerce_before_main_content', 'barny_store_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'barny_store_wrapper_end', 10 );
}
add_action( 'after_setup_theme', 'barny_store_register_woocommerce_wrappers', 20 );

function barny_store_wrapper_start(): void {
	echo '<main class="barny-main"><div class="barny-container barny-woocommerce">';
}

function barny_store_wrapper_end(): void {
	echo '</div></main>';
}

function barny_store_placeholder_image( string $src ): string {
	return get_theme_file_uri( '/assets/placeholders/store-placeholder.svg' );
}
add_filter( 'woocommerce_placeholder_img_src', 'barny_store_placeholder_image' );

function barny_store_body_classes( array $classes ): array {
	$classes[] = 'barny-theme';

	return $classes;
}
add_filter( 'body_class', 'barny_store_body_classes' );

function barny_store_cart_count(): int {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}

	return 0;
}

function barny_store_primary_menu_fallback(): void {
	$links = array(
		esc_url( home_url( '/' ) )                         => 'Главная',
		esc_url( get_permalink( get_option( 'woocommerce_shop_page_id' ) ) ) => 'Магазин',
		esc_url( home_url( '/about/' ) )                   => 'О магазине',
		esc_url( home_url( '/delivery/' ) )                => 'Доставка',
		esc_url( home_url( '/contacts/' ) )                => 'Контакты',
	);

	echo '<ul class="barny-menu">';

	foreach ( $links as $url => $label ) {
		if ( ! $url ) {
			continue;
		}

		printf(
			'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}

	echo '</ul>';
}
