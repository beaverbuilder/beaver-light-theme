<?php
/**
 * Hybrid color role matching for the design system the request renders under.
 *
 * Known token names are tried first, in CSS, by Beaver_Canvas_Styles::roles(). For each
 * color role none of them matches, this picks a token from the values and
 * returns its name, so the bridge stays a pure var() chain and scoped
 * overrides still apply. It also reports the known muted names too faint to
 * read, for the bridge to leave out. The result is cached per design system
 * revision, one entry per design system.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inferred color roles, cached.
 */
final class Beaver_Canvas_Color_Inference {

	/**
	 * Bump when the rules change, so cached results are recomputed.
	 */
	const VERSION = 2;

	/**
	 * Option holding, per design system post ID, the cache key, the inferred roles and the rejected muted names.
	 */
	const OPTION = 'beaver_canvas_color_roles';

	/**
	 * Request cache: the inferred roles and the rejected muted names.
	 *
	 * @var array|null
	 */
	private static $result = null;

	/**
	 * Token names inferred for the color roles known names leave unmatched.
	 *
	 * @since 0.1.0
	 * @return array Role => token name without the --ds- prefix; empty with no design system.
	 */
	public static function roles(): array {
		return self::result()['roles'];
	}

	/**
	 * Known muted names present in the request's design system but too faint to read, which the bridge leaves out.
	 *
	 * @since 0.1.0
	 * @return string[] Token names without the --ds- prefix; empty with no design system.
	 */
	public static function rejected(): array {
		return self::result()['rejected'];
	}

	/**
	 * The roles and rejected muted names for the request's design system, from the request cache, the stored option or a fresh pass.
	 *
	 * @since 0.1.0
	 * @return array{roles: array, rejected: string[]}
	 */
	private static function result(): array {
		if ( null !== self::$result ) {
			return self::$result;
		}

		$post = Beaver_Canvas_Design_System::request_post();

		if ( null === $post ) {
			self::$result = Beaver_Canvas_Color_Rules::NONE;
			return self::$result;
		}

		$key    = self::cache_key( $post );
		$stored = get_option( self::OPTION );

		// Only post ID entries are kept, so a value in an older shape is dropped on the next write.
		$entries = is_array( $stored ) ? array_filter( $stored, 'is_int', ARRAY_FILTER_USE_KEY ) : array();
		$entry   = $entries[ $post->ID ] ?? null;

		if ( is_array( $entry ) && ( $entry['key'] ?? '' ) === $key && is_array( $entry['roles'] ?? null ) && is_array( $entry['rejected'] ?? null ) ) {
			self::$result = array_intersect_key( $entry, Beaver_Canvas_Color_Rules::NONE );
			return self::$result;
		}

		self::$result         = self::evaluate( Beaver_Canvas_Design_Tokens::tokens( $post ) );
		$entries[ $post->ID ] = array( 'key' => $key ) + self::$result;
		update_option( self::OPTION, $entries );

		return self::$result;
	}

	/**
	 * The revision the cached roles belong to: the post, its last save, the rules and the known names.
	 *
	 * @since 0.1.0
	 * @param WP_Post $post Design system post.
	 * @return string
	 */
	public static function cache_key( WP_Post $post ): string {
		$names = substr( md5( (string) wp_json_encode( array_column( Beaver_Canvas_Styles::roles(), 0 ) ) ), 0, 8 );

		return sprintf( '%d:%s:%d:%s', $post->ID, $post->post_modified_gmt, self::VERSION, $names );
	}

	/**
	 * Infer the unmatched color roles from a token map.
	 *
	 * @since 0.1.0
	 * @param array $tokens Custom property name => stored value.
	 * @return array Role => token name, for inferred roles only.
	 */
	public static function infer( array $tokens ): array {
		return self::evaluate( $tokens )['roles'];
	}

	/**
	 * Infer the unmatched color roles and reject the faint known muted names, from a token map.
	 *
	 * @since 0.1.0
	 * @param array $tokens Custom property name => stored value.
	 * @return array{roles: array, rejected: string[]} Role => token name for inferred roles; the rejected muted names.
	 */
	public static function evaluate( array $tokens ): array {
		$colors = Beaver_Canvas_Design_Tokens::colors( $tokens );
		$names  = array_keys( $colors );
		$rules  = new Beaver_Canvas_Color_Rules( array_filter( $colors ), self::seeds( $names ) );

		return $rules->infer( array_values( array_intersect( Beaver_Canvas_Styles::roles()['muted'][0], $names ) ) );
	}

	/**
	 * The color roles a known name matches: the first listed name present, as the CSS chain resolves it.
	 *
	 * @since 0.1.0
	 * @param string[] $names Color token names present, without the --ds- prefix.
	 * @return array Role => token name.
	 */
	public static function seeds( array $names ): array {
		$seeds = array();

		foreach ( Beaver_Canvas_Styles::roles() as $role => $def ) {
			$matched = array_values( array_intersect( $def[0], $names ) );

			if ( isset( $matched[0] ) ) {
				$seeds[ $role ] = $matched[0];
			}
		}

		return $seeds;
	}
}
