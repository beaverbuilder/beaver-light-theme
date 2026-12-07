<?php
/**
 * Keeps a Themer Part's saved position through a save on its edit screen.
 *
 * Themer's Position dropdown lists only registered hooks and submits a blank
 * value when the saved hook is not among them, so a Part saved against a
 * legacy fl_* alias, or any hook this theme does not register, would be
 * emptied by its next save.
 *
 * @package Beaver_Light
 */

defined( 'ABSPATH' ) || exit;

/**
 * Legacy Part position handling for Themer's edit screen.
 */
final class Beaver_Light_Themer_Legacy_Parts {

	/**
	 * Themer's post meta key for a Part's position.
	 *
	 * @var string
	 */
	const META_KEY = '_fl_theme_layout_hook';

	/**
	 * Canonical hook to show for the Part being edited, keyed by post ID.
	 *
	 * @var array
	 */
	private static $canonical = array();

	/**
	 * Saved hook with no canonical name, listed so the dropdown can keep it.
	 *
	 * @var string
	 */
	private static $unlisted = '';

	/**
	 * Wire the edit-screen hook.
	 *
	 * @since 0.2.0
	 * @return void
	 */
	public static function init(): void {
		add_action( 'add_meta_boxes_fl-theme-layout', array( __CLASS__, 'prepare_edit_screen' ) );
	}

	/**
	 * Show a saved fl_* alias as its canonical hook, or list a hook with no canonical name.
	 *
	 * @since 0.2.0
	 * @param WP_Post $post The layout being edited.
	 * @return void
	 */
	public static function prepare_edit_screen( WP_Post $post ): void {
		$saved     = (string) get_post_meta( $post->ID, self::META_KEY, true );
		$canonical = array_search( $saved, Beaver_Light_Compat_FL::MAP, true );

		if ( '' === $saved || in_array( $saved, Beaver_Light_Hooks::names(), true ) ) {
			return;
		}

		if ( false !== $canonical ) {
			// The next save stores the canonical name: same position, though its order among Parts may shift.
			self::$canonical[ $post->ID ] = $canonical;
			add_filter( 'get_post_metadata', array( __CLASS__, 'filter_saved_hook' ), 10, 3 );
			return;
		}

		self::$unlisted = $saved;
		add_filter( 'fl_theme_builder_part_hooks', array( __CLASS__, 'add_unlisted_hook' ), 20 );
	}

	/**
	 * Read the Part's position as its canonical hook.
	 *
	 * @since 0.2.0
	 * @param mixed  $value     Short-circuit value; null reads the database.
	 * @param int    $object_id Post ID.
	 * @param string $meta_key  Meta key being read.
	 * @return mixed
	 */
	public static function filter_saved_hook( $value, $object_id, $meta_key ) {
		$object_id = (int) $object_id;

		if ( self::META_KEY !== $meta_key || ! isset( self::$canonical[ $object_id ] ) ) {
			return $value;
		}

		return array( self::$canonical[ $object_id ] );
	}

	/**
	 * Add the saved hook as its own option when no registered group lists it.
	 *
	 * @since 0.2.0
	 * @param array $groups Hook groups registered so far.
	 * @return array
	 */
	public static function add_unlisted_hook( $groups ): array {
		$groups = is_array( $groups ) ? $groups : array();
		$hook   = self::$unlisted;

		// Themer prints option values unescaped, so only a plain hook name is listed; any other is still emptied by a save.
		if ( ! preg_match( '/^[A-Za-z0-9_\-.:\/]+$/D', $hook ) || self::is_listed( $groups, $hook ) ) {
			return $groups;
		}

		$groups[] = array(
			'label' => __( 'Saved position', 'beaver-light' ),
			'hooks' => array(
				/* translators: %s: a hook name, such as fl_top_bar_col1_open. */
				$hook => esc_html( sprintf( __( '%s (not a position in this theme)', 'beaver-light' ), $hook ) ),
			),
		);

		return $groups;
	}

	/**
	 * Whether any registered group already lists the hook.
	 *
	 * @since 0.2.0
	 * @param array  $groups Hook groups.
	 * @param string $hook   Hook name.
	 * @return bool
	 */
	private static function is_listed( array $groups, string $hook ): bool {
		foreach ( $groups as $group ) {
			if ( isset( $group['hooks'] ) && is_array( $group['hooks'] ) && array_key_exists( $hook, $group['hooks'] ) ) {
				return true;
			}
		}

		return false;
	}
}
