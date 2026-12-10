<?php
/**
 * A native (non-builder) singular entry: title, meta, image, content, footer.
 *
 * The header keeps BB's fl-post-header class so the builder's "Default Page
 * Heading" global setting can still hide it.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

$beaver_canvas_is_post = 'post' === get_post_type();

Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_before' );
?>
<article <?php post_class( 'fl-canvas-entry' ); ?>>
	<header class="fl-canvas-entry__header fl-post-header">
		<h1 class="fl-canvas-entry__title"><?php the_title(); ?></h1>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_meta_open' ); ?>
		<?php beaver_canvas_entry_meta(); ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_meta_close' ); ?>
	</header>

	<?php if ( $beaver_canvas_is_post && has_post_thumbnail() ) : ?>
		<figure class="fl-canvas-entry__thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
	<?php endif; ?>

	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_content_before' ); ?>
	<div class="fl-canvas-entry__content fl-canvas-prose">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="fl-canvas-page-links">' . esc_html__( 'Pages:', 'beaver-builder-canvas' ),
				'after'  => '</nav>',
			)
		);
		?>
	</div>
	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_content_after' ); ?>

	<footer class="fl-canvas-entry__footer">
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_footer_open' ); ?>
		<?php if ( $beaver_canvas_is_post ) : ?>
			<?php the_tags( '<p class="fl-canvas-entry__tags">' . esc_html__( 'Tagged:', 'beaver-builder-canvas' ) . ' ', ', ', '</p>' ); ?>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="fl-canvas-post-nav__label">' . esc_html__( 'Previous', 'beaver-builder-canvas' ) . '</span> %title',
					'next_text' => '<span class="fl-canvas-post-nav__label">' . esc_html__( 'Next', 'beaver-builder-canvas' ) . '</span> %title',
				)
			);
			?>
		<?php endif; ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_footer_close' ); ?>
	</footer>
</article>
<?php
Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_after' );
