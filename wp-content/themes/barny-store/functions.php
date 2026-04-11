<?php

if (! defined('ABSPATH')) {
    exit;
}

function barny_store_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Primary Menu', 'barny-store'),
    ]);
}
add_action('after_setup_theme', 'barny_store_setup');

function barny_store_enqueue_assets(): void
{
    wp_enqueue_style(
        'barny-store-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'barny_store_enqueue_assets');

function barny_store_cart_count(): int
{
    if (! function_exists('WC')) {
        return 0;
    }

    return (int) WC()->cart?->get_cart_contents_count();
}

function barny_store_placeholder_markup(string $class_name = ''): string
{
    $placeholder_url = function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src() : '';
    $classes = trim('barny-placeholder ' . $class_name);

    if ($placeholder_url === '') {
        return '';
    }

    return sprintf(
        '<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" />',
        esc_attr($classes),
        esc_url($placeholder_url),
        esc_attr__('Product placeholder', 'barny-store')
    );
}
