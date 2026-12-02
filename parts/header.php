<?php
/**
 * Native header: branding, then the header menu with a toggle below the breakpoint.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="fl-canvas-header">
	<div class="fl-canvas-container fl-canvas-header__inner">
		<div class="fl-canvas-branding">
			<?php beaver_canvas_site_branding(); ?>
		</div>

		<?php if ( has_nav_menu( 'header' ) ) : ?>
			<button class="fl-canvas-nav-toggle" aria-expanded="false" aria-controls="fl-canvas-nav">
				<span class="fl-canvas-nav-toggle__bars" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'beaver-builder-canvas' ); ?></span>
			</button>
			<nav id="fl-canvas-nav" class="fl-canvas-nav" aria-label="<?php esc_attr_e( 'Primary', 'beaver-builder-canvas' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header',
						'container'      => false,
						'menu_class'     => 'fl-canvas-menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</header>
