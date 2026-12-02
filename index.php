<?php
/**
 * Every list view: the blog, archives and search results.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="fl-canvas-container fl-canvas-container--narrow fl-canvas-archive">
	<?php get_template_part( 'parts/archive-header' ); ?>

	<?php if ( have_posts() ) : ?>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_loop_before' ); ?>
		<div class="fl-canvas-loop">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'parts/loop-item' );
			endwhile;
			?>
		</div>
		<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_loop_after' ); ?>
		<?php
		the_posts_pagination(
			array(
				'prev_text' => esc_html__( 'Newer', 'beaver-builder-canvas' ),
				'next_text' => esc_html__( 'Older', 'beaver-builder-canvas' ),
			)
		);
		?>
	<?php else : ?>
		<?php get_template_part( 'parts/no-results' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
