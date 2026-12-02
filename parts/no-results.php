<?php
/**
 * Shown when a loop has nothing to list.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fl-canvas-no-results fl-canvas-prose">
	<p>
		<?php
		if ( is_search() ) {
			esc_html_e( 'Nothing matched your search. Try different words.', 'beaver-builder-canvas' );
		} else {
			esc_html_e( 'There is nothing here yet.', 'beaver-builder-canvas' );
		}
		?>
	</p>
	<?php get_search_form(); ?>
</div>
