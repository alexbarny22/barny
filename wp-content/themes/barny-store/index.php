<?php

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="content-shell">
    <article class="page-card">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <h1 class="page-title"><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <h1 class="page-title"><?php esc_html_e('Ничего не найдено', 'barny-store'); ?></h1>
        <?php endif; ?>
    </article>
</div>
<?php
get_footer();
