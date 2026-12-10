<?php
/**
 * Heading and description for blog, archive and search views.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

$beaver_canvas_title       = beaver_canvas_archive_title();
$beaver_canvas_description = get_the_archive_description();

if ( '' === $beaver_canvas_title ) {
	return;
}
?>
<header class="fl-canvas-archive-header">
	<h1 class="fl-canvas-archive-title"><?php echo wp_kses_post( $beaver_canvas_title ); ?></h1>
	<?php if ( $beaver_canvas_description ) : ?>
		<div class="fl-canvas-archive-description"><?php echo wp_kses_post( $beaver_canvas_description ); ?></div>
	<?php endif; ?>
</header>
