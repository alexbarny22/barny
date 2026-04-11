<?php

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$categories = get_terms([
    'taxonomy' => 'product_cat',
    'hide_empty' => false,
    'parent' => 0,
    'number' => 4,
]);

$featured_products = function_exists('wc_get_products')
    ? wc_get_products([
        'status' => 'publish',
        'limit' => 4,
        'featured' => true,
    ])
    : [];

$latest_products = function_exists('wc_get_products')
    ? wc_get_products([
        'status' => 'publish',
        'limit' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
    ])
    : [];

$sale_product_ids = function_exists('wc_get_product_ids_on_sale') ? wc_get_product_ids_on_sale() : [];
$sale_products = $sale_product_ids !== [] && function_exists('wc_get_products')
    ? wc_get_products([
        'include' => array_slice($sale_product_ids, 0, 4),
        'orderby' => 'post__in',
    ])
    : [];

$icons = [
    'healthy-snacks' => '🥜',
    'coffee-tea' => '☕',
    'drinks' => '🥤',
    'sweets' => '🍫',
];

$product_count = (int) (wp_count_posts('product')->publish ?? 0);
$category_count = is_array($categories) ? count($categories) : 0;

function barny_render_home_product_card(WC_Product $product): void
{
    $post_object = get_post($product->get_id());

    if (! $post_object instanceof WP_Post) {
        return;
    }

    global $post;
    $post = $post_object;
    setup_postdata($post);
    ?>
    <article class="product-card">
        <a class="product-card__media" href="<?php the_permalink(); ?>">
            <?php
            if ($product->get_image_id()) {
                echo $product->get_image('woocommerce_thumbnail');
            } else {
                echo barny_store_placeholder_markup();
            }
            ?>
        </a>
        <div class="product-card__meta"><?php echo wp_kses_post(wc_get_product_category_list($product->get_id(), ', ')); ?></div>
        <h3 class="product-card__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
        <div class="product-card__price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
        <?php woocommerce_template_loop_add_to_cart(); ?>
    </article>
    <?php
}
?>

<section class="hero">
    <div class="barny-container hero__grid">
        <div class="hero__content">
            <span class="barny-pill"><?php esc_html_e('WordPress + WooCommerce', 'barny-store'); ?></span>
            <h1 class="hero__title"><?php esc_html_e('Готовый магазин с уже наполненным каталогом.', 'barny-store'); ?></h1>
            <p class="hero__lead"><?php esc_html_e('Barny Store разворачивается одной командой: современная витрина, каталог, корзина, checkout и демо-товары уже настроены для презентации или дальнейшей доработки под бренд.', 'barny-store'); ?></p>

            <div class="hero__actions">
                <a class="barny-button" href="<?php echo esc_url(home_url('/shop/')); ?>">
                    <?php esc_html_e('Открыть каталог', 'barny-store'); ?>
                </a>
                <a class="barny-button barny-button--ghost" href="<?php echo esc_url(home_url('/contacts/')); ?>">
                    <?php esc_html_e('Смотреть контакты', 'barny-store'); ?>
                </a>
            </div>

            <div class="hero__stats">
                <div class="hero__stat">
                    <strong><?php echo esc_html((string) $product_count); ?></strong>
                    <span><?php esc_html_e('товаров уже добавлено', 'barny-store'); ?></span>
                </div>
                <div class="hero__stat">
                    <strong><?php echo esc_html((string) $category_count); ?></strong>
                    <span><?php esc_html_e('категории каталога', 'barny-store'); ?></span>
                </div>
                <div class="hero__stat">
                    <strong><?php esc_html_e('1', 'barny-store'); ?></strong>
                    <span><?php esc_html_e('готовая витрина для запуска', 'barny-store'); ?></span>
                </div>
            </div>
        </div>

        <aside class="hero__card">
            <span class="barny-pill"><?php esc_html_e('Что уже есть', 'barny-store'); ?></span>
            <h2><?php esc_html_e('Магазин выглядит как живой проект, а не пустая заготовка.', 'barny-store'); ?></h2>
            <p><?php esc_html_e('Подходит для быстрого показа заказчику, наполнения реальными товарами и адаптации под конкретный референс.', 'barny-store'); ?></p>
            <ul>
                <li><span>01</span> <?php esc_html_e('Каталог и карточки товара', 'barny-store'); ?></li>
                <li><span>02</span> <?php esc_html_e('Корзина и оформление заказа', 'barny-store'); ?></li>
                <li><span>03</span> <?php esc_html_e('Фейковые товары и категории', 'barny-store'); ?></li>
                <li><span>04</span> <?php esc_html_e('Кастомная главная страница', 'barny-store'); ?></li>
            </ul>
        </aside>
    </div>
</section>

<?php if (is_array($categories) && $categories !== []) : ?>
<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Категории', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Ассортимент разбит на понятные разделы.', 'barny-store'); ?></h2>
            </div>
            <p class="section__text"><?php esc_html_e('Структура каталога уже готова: можно сразу показывать пользователям и при необходимости заменить демо-позиции на реальные.', 'barny-store'); ?></p>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $category) : ?>
                <a class="category-card" href="<?php echo esc_url(get_term_link($category)); ?>">
                    <div class="category-card__icon"><?php echo esc_html($icons[$category->slug] ?? '✨'); ?></div>
                    <h3><?php echo esc_html($category->name); ?></h3>
                    <p><?php echo esc_html($category->description ?: __('Готовая категория для каталога.', 'barny-store')); ?></p>
                    <span class="category-card__meta">
                        <?php
                        /* translators: %s: number of products */
                        printf(esc_html__('%s товаров', 'barny-store'), esc_html((string) $category->count));
                        ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($featured_products !== []) : ?>
<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Хиты', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Фокусная подборка товаров на главной.', 'barny-store'); ?></h2>
            </div>
            <a class="barny-button barny-button--ghost" href="<?php echo esc_url(home_url('/shop/')); ?>">
                <?php esc_html_e('Все товары', 'barny-store'); ?>
            </a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured_products as $product) : ?>
                <?php barny_render_home_product_card($product); ?>
            <?php endforeach; ?>
        </div>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>

<?php if ($sale_products !== []) : ?>
<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Акции', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Часть ассортимента уже отмечена скидками.', 'barny-store'); ?></h2>
            </div>
            <p class="section__text"><?php esc_html_e('Эта секция помогает показать, как магазин будет выглядеть в промо-периоды и распродажи.', 'barny-store'); ?></p>
        </div>

        <div class="product-grid">
            <?php foreach ($sale_products as $product) : ?>
                <?php barny_render_home_product_card($product); ?>
            <?php endforeach; ?>
        </div>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>

<?php if ($latest_products !== []) : ?>
<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Новинки', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Свежие позиции тоже готовы к показу.', 'barny-store'); ?></h2>
            </div>
            <p class="section__text"><?php esc_html_e('Подборка автоматически собирается из последних добавленных товаров, так что после замены демо-данных секция останется полезной.', 'barny-store'); ?></p>
        </div>

        <div class="product-grid">
            <?php foreach ($latest_products as $product) : ?>
                <?php barny_render_home_product_card($product); ?>
            <?php endforeach; ?>
        </div>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Преимущества', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Что делает этот шаблон удобной стартовой точкой.', 'barny-store'); ?></h2>
            </div>
        </div>

        <div class="benefits-grid">
            <article class="benefit-card">
                <span class="benefit-card__number">01</span>
                <h3><?php esc_html_e('Готов к показу', 'barny-store'); ?></h3>
                <p><?php esc_html_e('Не нужно вручную собирать каталог с нуля: после запуска уже есть товары, категории и работающая витрина.', 'barny-store'); ?></p>
            </article>
            <article class="benefit-card">
                <span class="benefit-card__number">02</span>
                <h3><?php esc_html_e('Легко адаптируется', 'barny-store'); ?></h3>
                <p><?php esc_html_e('Цвета, тексты, разделы и карточки можно быстро перестроить под конкретный бренд или референс.', 'barny-store'); ?></p>
            </article>
            <article class="benefit-card">
                <span class="benefit-card__number">03</span>
                <h3><?php esc_html_e('Основан на WooCommerce', 'barny-store'); ?></h3>
                <p><?php esc_html_e('За каталог, корзину и checkout отвечает стандартный WooCommerce, так что дальше можно наращивать реальный функционал магазина.', 'barny-store'); ?></p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="barny-container">
        <div class="section__header">
            <div>
                <span class="barny-pill"><?php esc_html_e('Отзывы', 'barny-store'); ?></span>
                <h2 class="section__title"><?php esc_html_e('Демо-секция, которая делает витрину более живой.', 'barny-store'); ?></h2>
            </div>
        </div>

        <div class="testimonial-grid">
            <article class="testimonial-card">
                <div class="testimonial-card__rating">★★★★★</div>
                <h3><?php esc_html_e('Для презентации клиенту идеально', 'barny-store'); ?></h3>
                <p><?php esc_html_e('Сайт не выглядит пустым, и сразу понятно, как будет работать магазин после наполнения реальными товарами.', 'barny-store'); ?></p>
            </article>
            <article class="testimonial-card">
                <div class="testimonial-card__rating">★★★★★</div>
                <h3><?php esc_html_e('Хороший старт под кастомизацию', 'barny-store'); ?></h3>
                <p><?php esc_html_e('Можно быстро заменить текст, фирменные цвета и фотографии, сохранив готовую механику каталога.', 'barny-store'); ?></p>
            </article>
            <article class="testimonial-card">
                <div class="testimonial-card__rating">★★★★★</div>
                <h3><?php esc_html_e('Все базовые страницы уже есть', 'barny-store'); ?></h3>
                <p><?php esc_html_e('Главная, каталог, корзина, checkout и контакты не нужно собирать вручную после установки.', 'barny-store'); ?></p>
            </article>
        </div>
    </div>
</section>

<?php
wp_reset_postdata();
get_footer();
