<?php
/**
 * Document open: head, page frame, header slot, main content open.
 *
 * Hook order here is API; see Beaver_Canvas_Hooks::map().
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="fl-canvas-skip-link screen-reader-text" href="#fl-canvas-content"><?php esc_html_e( 'Skip to content', 'beaver-builder-canvas' ); ?></a>
<div class="fl-canvas-page">
	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_page_open' ); ?>

	<?php if ( Beaver_Canvas_Chrome::show_header_footer() ) : ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_header_before' ); ?>
		<?php
		// Native header renders here; Themer swaps the callback when a header layout applies.
		do_action( 'beaver_canvas_header' );
		?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_header_after' ); ?>
	<?php endif; ?>

	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_content_before' ); ?>
	<main id="fl-canvas-content" class="fl-canvas-content <?php echo esc_attr( Beaver_Canvas_Design_System::page_class() ); ?>">
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_content_open' ); ?>
