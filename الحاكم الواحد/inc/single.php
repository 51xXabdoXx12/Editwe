<?php
/**
 * Single post: section, title, byline, date, featured image, content, previous/next, related, comments.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header(); ?>
	<div <?php generate_do_attr( 'content' ); ?>>
		<main <?php generate_do_attr( 'main' ); ?>>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'hk-single' ); ?>>
					<div class="inside-article hk-sheet">
						<?php hk_single_header(); ?>
						<div class="entry-content">
							<?php
							the_content();
							wp_link_pages( array(
								'before' => '<div class="page-links">الصفحات:',
								'after'  => '</div>',
							) );
							?>
						</div>
						<?php
						$hk_tags = get_the_tag_list( '<div class="hk-tags">', '', '</div>' );
						if ( $hk_tags && ! is_wp_error( $hk_tags ) ) {
							echo $hk_tags; // phpcs:ignore WordPress.Security.EscapeOutput -- core markup.
						}
						hk_post_nav();
						?>
					</div>
				</article>
				<?php
				hk_related();
				if ( comments_open() || get_comments_number() ) {
					echo '<div class="comments-area-wrap">';
					comments_template();
					echo '</div>';
				}
			endwhile;
			?>
		</main>
	</div>
<?php
get_footer();
