<?php
/**
 * The site default design system's font families, resolved in PHP for the places its CSS does not reach.
 *
 * The design system sends its tokens to a block editor only when the editor has
 * a post, and the Style Book has none, so there --ds-font-* is undefined and the
 * bridge would fall through to the theme default.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Design system font families and the theme.json feed for the Style Book.
 */
final class Beaver_Canvas_Design_Fonts {

	/**
	 * A trimmed font family list: comma-separated names, each bare or wholly quoted, so a stored value cannot break out of a declaration; possessive, so a long value cannot backtrack.
	 */
	const FAMILY = '/^(?:"[\w .-]++"\s*+|\'[\w .-]++\'\s*+|[\w .-]++)(?:,\s*+(?:"[\w .-]++"\s*+|\'[\w .-]++\'\s*+|[\w .-]++))*+$/uD';

	/**
	 * The font roles this resolves (see Beaver_Canvas_Styles::roles()).
	 */
	const ROLES = array( 'font-body', 'font-heading' );

	/**
	 * Request cache for the resolved families.
	 *
	 * @var array|null
	 */
	private static $values = null;

	/**
	 * Wire the theme.json font feed.
	 *
	 * @since 0.1.0
	 * @return void
	 */
	public static function init(): void {
		add_filter( 'wp_theme_json_data_theme', array( __CLASS__, 'theme_json_fonts' ) );
	}

	/**
	 * The font roles' families as the site default design system defines them.
	 *
	 * @since 0.1.0
	 * @return array Role => font family list; a role is absent when its first defined token does not resolve to a family list.
	 */
	public static function values(): array {
		if ( null !== self::$values ) {
			return self::$values;
		}

		self::$values = array();
		$post         = Beaver_Canvas_Design_System::default_post();

		if ( null === $post ) {
			return self::$values;
		}

		$tokens = Beaver_Canvas_Design_Tokens::tokens( $post );
		$roles  = Beaver_Canvas_Styles::roles();

		foreach ( self::ROLES as $role ) {
			$family = self::resolve_family( $roles[ $role ][0], $tokens );

			if ( null !== $family ) {
				self::$values[ $role ] = $family;
			}
		}

		return self::$values;
	}

	/**
	 * The first listed token that resolves, as CSS skips a var() whose reference is undefined.
	 *
	 * @since 0.1.0
	 * @param string[] $names  Token names without the --ds- prefix.
	 * @param array    $tokens Custom property name => stored value.
	 * @return string|null Null when no listed token resolves or the first that does is not a family list.
	 */
	private static function resolve_family( array $names, array $tokens ): ?string {
		foreach ( $names as $name ) {
			$value = Beaver_Canvas_Design_Tokens::value( '--ds-' . $name, $tokens );

			if ( null === $value ) {
				continue;
			}

			return preg_match( self::FAMILY, trim( $value ) ) ? trim( $value ) : null;
		}

		return null;
	}

	/**
	 * Give admin and REST requests, such as the Style Book, the design system's body and heading fonts as theme.json styles.
	 *
	 * Front-end requests are left alone: core prints these styles unlayered, so
	 * there they would beat child theme CSS and reach headings in builder layouts.
	 * A role the incoming data already sets, as a child theme's theme.json may,
	 * is kept, so Global Styles shows the font the front end prints.
	 * The post editor deliberately gets the design system font here too
	 * (`fallbacks( true )`); its canvas follows the post through editor.css,
	 * which prints after core's global styles.
	 *
	 * @since 0.1.0
	 * @param WP_Theme_JSON_Data $theme_json Theme JSON data.
	 * @return WP_Theme_JSON_Data
	 */
	public static function theme_json_fonts( $theme_json ) {
		$is_front_end = ! is_admin() && ! wp_is_serving_rest_request();

		if ( $is_front_end ) {
			return $theme_json;
		}

		$styles    = $theme_json->get_data()['styles'] ?? array();
		$fallbacks = Beaver_Canvas_Styles::fallbacks( true );
		$feed      = array();

		if ( ! isset( $styles['typography']['fontFamily'] ) ) {
			$feed['typography'] = array( 'fontFamily' => $fallbacks['font-body'] );
		}

		if ( ! isset( $styles['elements']['heading']['typography']['fontFamily'] ) ) {
			$feed['elements'] = array( 'heading' => array( 'typography' => array( 'fontFamily' => $fallbacks['font-heading'] ) ) );
		}

		return $theme_json->update_with(
			array(
				'version' => 3,
				'styles'  => $feed,
			)
		);
	}
}
