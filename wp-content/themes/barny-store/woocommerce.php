<?php

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="content-shell">
    <div class="page-card">
        <?php woocommerce_content(); ?>
    </div>
</div>
<?php
get_footer();
