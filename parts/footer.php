<?php
/**
 * Native footer: the copyright line and the footer menu. No widgets.
 *
 * The footer open/close positions sit outside the inner container so a Part placed there keeps the full width;
 * they fire only here on the native footer, so an override of this part must keep both calls.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="fl-canvas-footer">
	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_footer_open' ); ?>

	<div class="fl-canvas-container fl-canvas-footer__inner">
		<p class="fl-canvas-copyright"><?php echo esc_html( Beaver_Canvas_Chrome::copyright() ); ?></p>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="fl-canvas-footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'beaver-builder-canvas' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'fl-canvas-footer-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>

	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_footer_close' ); ?>
</footer>
