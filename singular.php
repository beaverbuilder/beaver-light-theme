<?php
/**
 * Posts and pages. A Beaver Builder layout gets the full width and no theme
 * title; native content gets a reading measure.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	if ( Beaver_Canvas_Chrome::is_builder_page() ) :
		Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_before' );
		?>
		<article <?php post_class( 'fl-canvas-builder-entry' ); ?>>
			<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_content_before' ); ?>
			<?php the_content(); ?>
			<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_content_after' ); ?>
		</article>
		<?php
		Beaver_Canvas_Hooks::fire( 'beaver_canvas_entry_after' );
	else :
		?>
		<div class="fl-canvas-container fl-canvas-container--narrow">
			<?php get_template_part( 'parts/entry' ); ?>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
		<?php
	endif;
endwhile;

get_footer();
