<?php
/**
 * Empty search or empty archive.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="hk-none">
	<h2 class="hk-none__title"><?php echo is_search() ? 'لا توجد نتائج' : 'لا توجد منشورات بعد'; ?></h2>
	<?php
	if ( is_search() ) {
		$hk_msg = 'لم نجد ما يطابق بحثك. جرّب كلمة أخرى.';
	} elseif ( is_front_page() ) {
		$hk_msg = 'لم يُنشر شيء بعد.';
	} else {
		$hk_msg = 'لم يُنشر شيء في هذا القسم حتى الآن.';
	}
	?>
	<p><?php echo esc_html( $hk_msg ); ?></p>
</div>
