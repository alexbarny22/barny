<?php

if (! defined('ABSPATH')) {
    exit;
}
?>
</main>

<footer class="site-footer">
    <div class="barny-container site-footer__panel">
        <div class="site-footer__top">
            <div>
                <span class="barny-pill"><?php esc_html_e('Готовый demo-store', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Barny Store легко адаптировать под реальный бренд.', 'barny-store'); ?></h2>
            </div>
            <a class="barny-button barny-button--ghost" href="<?php echo esc_url(home_url('/contacts/')); ?>">
                <?php esc_html_e('Связаться', 'barny-store'); ?>
            </a>
        </div>

        <div class="footer-grid">
            <div class="footer-card">
                <h3><?php bloginfo('name'); ?></h3>
                <p><?php esc_html_e('Демо-магазин на WordPress и WooCommerce: каталог, корзина, checkout и наполненные фейковые товары уже готовы.', 'barny-store'); ?></p>
            </div>
            <div class="footer-card">
                <h4><?php esc_html_e('Разделы', 'barny-store'); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/shop/')); ?>"><?php esc_html_e('Каталог', 'barny-store'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/cart/')); ?>"><?php esc_html_e('Корзина', 'barny-store'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/checkout/')); ?>"><?php esc_html_e('Оформление заказа', 'barny-store'); ?></a></li>
                </ul>
            </div>
            <div class="footer-card">
                <h4><?php esc_html_e('Контакты', 'barny-store'); ?></h4>
                <ul>
                    <li><?php esc_html_e('hello@barny-store.test', 'barny-store'); ?></li>
                    <li><?php esc_html_e('+7 (900) 555-12-34', 'barny-store'); ?></li>
                    <li><?php esc_html_e('Москва, ул. Примерная, 7', 'barny-store'); ?></li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <?php echo esc_html(date_i18n('Y')); ?> - <?php bloginfo('name'); ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
