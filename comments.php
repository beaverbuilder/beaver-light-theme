<?php
/**
 * Comments list and form.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$beaver_canvas_count = get_comments_number();
?>
<section id="comments" class="fl-canvas-comments">
	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_comments_open' ); ?>

	<?php if ( have_comments() ) : ?>
		<h2 class="fl-canvas-comments__title">
			<?php
			/* translators: %s: number of comments. */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $beaver_canvas_count, 'beaver-builder-canvas' ), number_format_i18n( $beaver_canvas_count ) ) );
			?>
		</h2>
		<ol class="fl-canvas-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && $beaver_canvas_count ) : ?>
		<p class="fl-canvas-comments__closed"><?php esc_html_e( 'Comments are closed.', 'beaver-builder-canvas' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>

	<?php Beaver_Canvas_Hooks::fire( 'beaver_canvas_comments_close' ); ?>
</section>
