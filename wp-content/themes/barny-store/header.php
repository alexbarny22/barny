<?php

if (! defined('ABSPATH')) {
    exit;
}

$cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="barny-container site-header__inner">
        <div class="site-branding">
            <a class="site-branding__mark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Go to homepage', 'barny-store'); ?>">
                B
            </a>
            <div>
                <p class="site-branding__title">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                </p>
                <p class="site-branding__description"><?php bloginfo('description'); ?></p>
            </div>
        </div>

        <nav class="primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'barny-store'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => false,
            ]);
            ?>
        </nav>

        <div class="site-header__actions">
            <a class="header-cart-link" href="<?php echo esc_url($cart_url); ?>">
                <span><?php esc_html_e('Корзина', 'barny-store'); ?></span>
                <span class="header-cart-link__count"><?php echo esc_html((string) barny_store_cart_count()); ?></span>
            </a>
        </div>
    </div>
</header>
<main id="content" class="site-main">
