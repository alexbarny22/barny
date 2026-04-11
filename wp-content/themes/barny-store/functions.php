<?php
/**
 * Barny Store - Child Theme Functions
 *
 * @package BarnyStore
 */

defined('ABSPATH') || exit;

/**
 * Enqueue parent and child theme styles.
 */
function barny_store_enqueue_styles() {
    $parent_style = 'storefront-style';

    wp_enqueue_style(
        $parent_style,
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme('storefront')->get('Version')
    );

    wp_enqueue_style(
        'barny-store-style',
        get_stylesheet_uri(),
        [$parent_style],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'barny-store-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'barny_store_enqueue_styles');

/**
 * Custom WooCommerce support & tweaks.
 */
function barny_store_woocommerce_setup() {
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 400,
        'single_image_width'    => 600,
        'product_grid'          => [
            'default_rows'    => 4,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ],
    ]);

    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'barny_store_woocommerce_setup');

/**
 * Change the number of products displayed per page.
 */
function barny_store_products_per_page($cols) {
    return 12;
}
add_filter('loop_shop_per_page', 'barny_store_products_per_page');

/**
 * Customize Storefront credit in footer.
 */
function barny_store_credit() {
    ?>
    <div class="site-info">
        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
    </div>
    <?php
}
add_action('storefront_credits', 'barny_store_credit', 1);
remove_action('storefront_credits', 'storefront_credit', 10);

/**
 * Custom body class for the child theme.
 */
function barny_store_body_class($classes) {
    $classes[] = 'barny-store';
    return $classes;
}
add_filter('body_class', 'barny_store_body_class');
