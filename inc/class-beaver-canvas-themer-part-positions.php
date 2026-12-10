<?php
/**
 * Keeps a Themer Part's saved position through a save on its edit screen.
 *
 * Themer's Position dropdown lists only registered hooks and submits a blank
 * value when the saved hook is not among them, so a Part saved against a
 * classic fl_* alias, or any hook this theme does not list, would be emptied
 * by its next save. Listing the saved hook as its own option keeps it as stored.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Saved Part positions on Themer's edit screen.
 */
final class Beaver_Canvas_Themer_Part_Positions {

	/**
	 * Themer's post meta key for a Part's position.
	 *
	 * @var string
	 */
	const META_KEY = '_fl_theme_layout_hook';

	/**
	 * Saved hook the dropdown does not list, for the Part being edited.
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
	 * List the Part's saved position when the theme's own positions do not include it.
	 *
	 * @since 0.2.0
	 * @param WP_Post $post The layout being edited.
	 * @return void
	 */
	public static function prepare_edit_screen( WP_Post $post ): void {
		$saved = (string) get_post_meta( $post->ID, self::META_KEY, true );

		if ( '' === $saved || in_array( $saved, Beaver_Canvas_Hooks::names(), true ) ) {
			return;
		}

		self::$unlisted = $saved;
		add_filter( 'fl_theme_builder_part_hooks', array( __CLASS__, 'add_unlisted_hook' ), 20 );
	}

	/**
	 * Add the saved hook as its own option, labeled with its name, when no registered group lists it.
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
			'label' => __( 'Saved position', 'beaver-builder-canvas' ),
			'hooks' => array( $hook => $hook ),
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
