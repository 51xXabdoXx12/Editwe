<?php
/**
 * Archives (sections, tags, authors, dates) and the posts page: hero (inc/heroes.php) + card grid.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header(); ?>
	<div <?php generate_do_attr( 'content' ); ?>>
		<main <?php generate_do_attr( 'main' ); ?>>
			<?php
			if ( have_posts() ) {
				hk_loop_grid();
			} else {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>
		</main>
	</div>
<?php
get_footer();
