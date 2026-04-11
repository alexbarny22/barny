<?php
/**
 * Index template fallback.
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
		<section class="barny-page__content">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<article <?php post_class(); ?>>
						<h1 class="barny-page__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<h1 class="barny-page__title">Контент пока не добавлен</h1>
				<p>Основная витрина этого проекта находится на главной странице и в каталоге WooCommerce.</p>
			<?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();
