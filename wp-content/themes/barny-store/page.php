<?php

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="content-shell">
    <?php while (have_posts()) : the_post(); ?>
        <article class="page-card">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>
<?php
get_footer();
