<?php
/**
 * 404: message and latest posts. Search and sections are in the masthead and section bar.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header(); ?>
	<div <?php generate_do_attr( 'content' ); ?>>
		<main <?php generate_do_attr( 'main' ); ?>>
			<div class="hk-404">
				<p class="hk-404__code" aria-hidden="true">404</p>
				<h1 class="hk-404__title">الصفحة غير موجودة</h1>
				<p>ربما نُقلت الصفحة أو حُذفت.</p>
			</div>
			<?php
			$hk_latest = get_posts( array( 'numberposts' => 3, 'fields' => 'ids', 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
			if ( $hk_latest ) {
				echo '<section class="hk-related"><h2 class="hk-section-title">آخر المنشورات</h2><div class="hk-grid hk-grid--3">';
				foreach ( $hk_latest as $hk_id ) {
					echo hk_card_auto( $hk_id, true ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div></section>';
			}
			?>
		</main>
	</div>
<?php
get_footer();
