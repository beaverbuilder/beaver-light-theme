<?php
/**
 * Legacy fl_* hook aliases, so Themer Parts saved against bb-theme keep rendering.
 *
 * The set is frozen at the names Themer's bb-theme shim registers; new
 * positions get canonical beaver_canvas_* names only.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Legacy fl_* alias layer.
 */
final class Beaver_Canvas_Compat_FL {

	/**
	 * Frozen alias map: canonical beaver_canvas_* hook => legacy fl_* alias.
	 *
	 * @var array
	 */
	const MAP = array(
		'beaver_canvas_page_open'            => 'fl_page_open',
		'beaver_canvas_page_close'           => 'fl_page_close',
		'beaver_canvas_header_before'        => 'fl_before_header',
		'beaver_canvas_header_after'         => 'fl_after_header',
		'beaver_canvas_content_before'       => 'fl_before_content',
		'beaver_canvas_content_open'         => 'fl_content_open',
		'beaver_canvas_content_close'        => 'fl_content_close',
		'beaver_canvas_content_after'        => 'fl_after_content',
		'beaver_canvas_footer_before'        => 'fl_before_footer',
		'beaver_canvas_footer_open'          => 'fl_before_footer_widgets',
		'beaver_canvas_footer_close'         => 'fl_after_footer_widgets',
		'beaver_canvas_footer_after'         => 'fl_after_footer',
		'beaver_canvas_entry_before'         => 'fl_before_post',
		'beaver_canvas_entry_after'          => 'fl_after_post',
		'beaver_canvas_entry_content_before' => 'fl_before_post_content',
		'beaver_canvas_entry_content_after'  => 'fl_after_post_content',
		'beaver_canvas_entry_meta_open'      => 'fl_post_top_meta_open',
		'beaver_canvas_entry_meta_close'     => 'fl_post_top_meta_close',
		'beaver_canvas_entry_footer_open'    => 'fl_post_bottom_meta_open',
		'beaver_canvas_entry_footer_close'   => 'fl_post_bottom_meta_close',
		'beaver_canvas_comments_open'        => 'fl_comments_open',
		'beaver_canvas_comments_close'       => 'fl_comments_close',
	);

	/**
	 * Fire each alias when its canonical position fires.
	 *
	 * @since 0.1.0
	 * @return void
	 */
	public static function init(): void {
		foreach ( self::MAP as $canonical => $alias ) {
			add_action(
				$canonical,
				static function () use ( $alias ) {
					do_action( $alias ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
				}
			);
		}
	}
}
