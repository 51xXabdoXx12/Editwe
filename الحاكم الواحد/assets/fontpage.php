<?php
/**
 * Front page, after the client mockup: hero (portrait, name, intro, quote, live counts), then one block
 * per section in the menu's order. Search, the ask button and the section links live once, in the
 * masthead and section bar, so the body does not repeat them. Each block is laid out for its
 * kind of content (inc/cards.php variants). Hero copy: Appearance > Customize > الواجهة الرئيسية.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Published posts in a section (0 when the section does not exist yet). */
function hk_section_count( $key ) {
	$term = hk_section_term( $key );
	return $term ? (int) $term->count : 0;
}

function hk_home_hero() {
	$stats = array(
		// Captions over the counts, so plural at any number (the row only shows once every count is above zero).
		'qa'         => array( hk_section_count( 'qa' ), 'أسئلة وأجوبة' ),
		'lectures'   => array( hk_section_count( 'lectures' ), 'محاضرات ملخّصة' ),
		'statements' => array( hk_section_count( 'statements' ), 'بيانات وإعلانات' ),
		'total'      => array( (int) wp_count_posts( 'post' )->publish, 'مواد منشورة' ),
	);
	$quote = hk_mod( 'hk_hero_quote' );
	$first = hk_section_term( 'qa' );
	?>
	<section class="hk-hero-home" aria-labelledby="hk-site-title">
		<div class="hk-hero-home__inner">
			<div class="hk-hero-home__text">
				<p class="hk-hero-home__kicker"><?php echo esc_html( hk_mod( 'hk_hero_kicker' ) ); ?></p>
				<h1 class="hk-hero-home__title" id="hk-site-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
				<p class="hk-hero-home__sub"><?php echo esc_html( hk_mod( 'hk_hero_sub' ) ); ?></p>
				<p class="hk-hero-home__intro"><?php echo esc_html( hk_mod( 'hk_hero_intro' ) ); ?></p>
				<?php if ( $quote ) : ?>
					<blockquote class="hk-hero-home__quote">
						<p>«<?php echo esc_html( $quote ); ?>»</p>
						<?php if ( hk_mod( 'hk_hero_cite' ) ) : ?>
							<cite><?php echo esc_html( hk_mod( 'hk_hero_cite' ) ); ?></cite>
						<?php endif; ?>
					</blockquote>
				<?php endif; ?>
			</div>
			<figure class="hk-hero-home__figure">
				<div class="hk-hero-home__frame"><?php echo hk_portrait(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<figcaption>
					<span class="hk-hero-home__name"><?php echo esc_html( hk_mod( 'hk_hero_name' ) ); ?></span>
					<span class="hk-hero-home__role"><?php echo esc_html( hk_mod( 'hk_hero_role' ) ); ?></span>
				</figcaption>
			</figure>
		</div>
		<?php if ( min( array_column( $stats, 0 ) ) > 0 ) : // a new paper shows no row of zeros ?>
		<dl class="hk-stats">
			<?php foreach ( $stats as $key => $stat ) : ?>
				<div class="hk-stats__item" data-hk-stat="<?php echo esc_attr( $key ); ?>">
					<dt class="hk-stats__label"><?php echo esc_html( $stat[1] ); ?></dt>
					<dd class="hk-stats__num"><?php echo esc_html( number_format_i18n( $stat[0] ) ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<?php endif; ?>
	</section>
	<?php
}

/** Section block head: kicker, heading, description, link to the archive. */
function hk_home_section_head( $key, $section, $term ) {
	$desc = trim( wp_strip_all_tags( term_description( $term ) ) );
	?>
	<header class="hk-home-section__head">
		<div>
			<p class="hk-home-section__kicker"><?php echo esc_html( $section['kicker'] ); ?></p>
			<h2 class="hk-home-section__title" id="hk-h-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $section['heading'] ); ?></h2>
			<?php if ( $desc ) : ?>
				<p class="hk-home-section__desc"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
		<a class="hk-home-section__all" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( $section['all'] ); ?><?php echo hk_icon( 'arrow' ); // phpcs:ignore ?></a>
	</header>
	<?php
}

function hk_home_section( $key, $section ) {
	$term = hk_section_term( $key );
	if ( ! $term ) {
		return;
	}
	$ids = hk_pick( $term->term_id, $section['count'] );
	if ( ! $ids ) {
		return;
	}
	$layout = $section['layout'];
	printf( '<section class="hk-home-section hk-home-section--%1$s" id="section-%1$s" aria-labelledby="hk-h-%1$s">', esc_attr( $key ) );
	hk_home_section_head( $key, $section, $term );

	switch ( $layout ) {
		case 'qa':
			echo '<div class="hk-qa__list">';
			foreach ( $ids as $id ) {
				echo hk_card( $id, 'qa' ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
			break;

		case 'articles':
			echo '<div class="hk-lead">';
			echo hk_card( array_shift( $ids ), 'lead' ); // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $ids ) {
				echo '<div class="hk-lead__list">';
				foreach ( $ids as $id ) {
					echo hk_card( $id, 'row' ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div>';
			}
			echo '</div>';
			break;

		default:
			$variants = array(
				'lectures'   => 'lecture',
				'news'       => 'card',
				'occasions'  => 'event',
				'statements' => 'statement',
				'opinions'   => 'opinion',
			);
			$variant = isset( $variants[ $layout ] ) ? $variants[ $layout ] : 'card';
			echo '<div class="hk-grid hk-grid--' . esc_attr( $layout ) . '">';
			foreach ( $ids as $id ) {
				echo hk_card( $id, $variant ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
	}
	echo '</section>';
}

get_header();
?>
	<div <?php generate_do_attr( 'content' ); ?>>
		<main <?php generate_do_attr( 'main' ); ?>>
			<?php hk_home_hero(); ?>
			<?php
			$hk_any = false;
			foreach ( hk_sections() as $key => $section ) {
				$hk_term = hk_section_term( $key );
				if ( $hk_term && $hk_term->count ) {
					$hk_any = true;
				}
				hk_home_section( $key, $section );
			}
			if ( ! $hk_any ) {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>
		</main>
	</div>
<?php
get_footer();
