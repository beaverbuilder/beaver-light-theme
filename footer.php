<?php
/**
 * Document close: main content close, footer slot, page frame close.
 *
 * Mirrors header.php; hook order here is API.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_content_close' ); ?>
	</main>
	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_content_after' ); ?>

	<?php if ( Beaver_Canvas_Chrome::show_header_footer() ) : ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_footer_before' ); ?>
		<?php
		// Native footer renders here; Themer swaps the callback when a footer layout applies.
		do_action( 'beaver_canvas_footer' );
		?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_footer_after' ); ?>
	<?php endif; ?>

	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_page_close' ); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
