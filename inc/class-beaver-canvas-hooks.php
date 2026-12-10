<?php
/**
 * The canonical theme hook map, the single source of truth.
 *
 * Templates fire these positions, Beaver_Canvas_Themer registers them with Beaver
 * Themer's Parts UI, and Beaver_Canvas_Compat_FL maps the legacy fl_* aliases onto them.
 * The names become public API at the first beta.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical hook registry.
 */
final class Beaver_Canvas_Hooks {

	/**
	 * The hook map: group label => [ hook name => human label ].
	 *
	 * @since 0.1.0
	 * @return array
	 */
	public static function map(): array {
		return array(
			__( 'Page', 'beaver-builder-canvas' )     => array(
				'beaver_canvas_page_open'  => __( 'Page Open', 'beaver-builder-canvas' ),
				'beaver_canvas_page_close' => __( 'Page Close', 'beaver-builder-canvas' ),
			),
			__( 'Header', 'beaver-builder-canvas' )   => array(
				'beaver_canvas_header_before' => __( 'Before Header', 'beaver-builder-canvas' ),
				'beaver_canvas_header_after'  => __( 'After Header', 'beaver-builder-canvas' ),
			),
			__( 'Content', 'beaver-builder-canvas' )  => array(
				'beaver_canvas_content_before' => __( 'Before Content', 'beaver-builder-canvas' ),
				'beaver_canvas_content_open'   => __( 'Content Open', 'beaver-builder-canvas' ),
				'beaver_canvas_content_close'  => __( 'Content Close', 'beaver-builder-canvas' ),
				'beaver_canvas_content_after'  => __( 'After Content', 'beaver-builder-canvas' ),
			),
			__( 'Loop', 'beaver-builder-canvas' )     => array(
				'beaver_canvas_loop_before' => __( 'Before Loop', 'beaver-builder-canvas' ),
				'beaver_canvas_loop_after'  => __( 'After Loop', 'beaver-builder-canvas' ),
			),
			__( 'Entry', 'beaver-builder-canvas' )    => array(
				'beaver_canvas_entry_before'         => __( 'Before Entry', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_meta_open'      => __( 'Entry Meta Open', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_meta_close'     => __( 'Entry Meta Close', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_content_before' => __( 'Before Entry Content', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_content_after'  => __( 'After Entry Content', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_footer_open'    => __( 'Entry Footer Open', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_footer_close'   => __( 'Entry Footer Close', 'beaver-builder-canvas' ),
				'beaver_canvas_entry_after'          => __( 'After Entry', 'beaver-builder-canvas' ),
			),
			__( 'Footer', 'beaver-builder-canvas' )   => array(
				'beaver_canvas_footer_before' => __( 'Before Footer', 'beaver-builder-canvas' ),
				'beaver_canvas_footer_open'   => __( 'Footer Open', 'beaver-builder-canvas' ),
				'beaver_canvas_footer_close'  => __( 'Footer Close', 'beaver-builder-canvas' ),
				'beaver_canvas_footer_after'  => __( 'After Footer', 'beaver-builder-canvas' ),
			),
			__( 'Comments', 'beaver-builder-canvas' ) => array(
				'beaver_canvas_comments_open'  => __( 'Comments Open', 'beaver-builder-canvas' ),
				'beaver_canvas_comments_close' => __( 'Comments Close', 'beaver-builder-canvas' ),
			),
		);
	}

	/**
	 * Flat list of every canonical hook name.
	 *
	 * @since 0.1.0
	 * @return string[]
	 */
	public static function names(): array {
		$names = array();

		foreach ( self::map() as $hooks ) {
			$names = array_merge( $names, array_keys( $hooks ) );
		}

		return $names;
	}

	/**
	 * Fire a canonical hook; an unknown name in debug means a template drifted from the map.
	 *
	 * @since 0.1.0
	 * @param string $name Canonical hook name.
	 * @return void
	 */
	public static function fire( string $name ): void {
		if ( WP_DEBUG && ! in_array( $name, self::names(), true ) ) {
			_doing_it_wrong( __METHOD__, esc_html( "Unknown theme hook: {$name}" ), '0.1.0' );
		}

		do_action( $name ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
	}
}
