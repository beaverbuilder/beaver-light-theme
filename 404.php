<?php
/**
 * Not found: a search form and a way home.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="fl-canvas-container fl-canvas-container--narrow fl-canvas-404">
	<h1 class="fl-canvas-archive-title"><?php esc_html_e( 'Page not found', 'beaver-builder-canvas' ); ?></h1>
	<div class="fl-canvas-prose">
		<p><?php esc_html_e( 'The page you were looking for is not here. Try a search, or head back to the home page.', 'beaver-builder-canvas' ); ?></p>
		<?php get_search_form(); ?>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'beaver-builder-canvas' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
