<?php
/**
 * Generic page template.
 *
 * @package BarnyStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="barny-main">
	<div class="barny-container barny-page">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'barny-page__content' ); ?>>
				<h1 class="barny-page__title"><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
