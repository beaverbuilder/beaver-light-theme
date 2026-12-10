<?php
/**
 * One post in an archive loop.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_before' );
?>
<article <?php post_class( 'fl-canvas-loop-item' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="fl-canvas-loop-item__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large' ); ?></a>
	<?php endif; ?>
	<div class="fl-canvas-loop-item__body">
		<h2 class="fl-canvas-loop-item__title">
			<?php
			// Core's own condition for the sticky class, whose border is otherwise the only sign of a sticky post.
			if ( is_sticky() && is_home() && ! is_paged() ) {
				/* translators: Screen reader prefix to a sticky post's title. */
				printf( '<span class="screen-reader-text">%s</span>', esc_html__( 'Featured:', 'beaver-builder-canvas' ) );
			}
			?>
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_meta_open' ); ?>
		<?php beaver_canvas_entry_meta(); ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_meta_close' ); ?>
		<div class="fl-canvas-loop-item__excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
<?php
Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_after' );
