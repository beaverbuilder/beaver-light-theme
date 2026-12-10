<?php
/**
 * Stand-in for the design system plugin's public token read.
 *
 * Answers from public static state a test sets, so the suite runs without the
 * plugin. Only the methods the theme calls exist.
 *
 * @package Beaver_Canvas
 */

namespace FL\DesignSystem\DesignSystem;

/**
 * Design system post type stand-in.
 */
class DesignSystemPostType {

	/**
	 * Design system posts by the id the fl_ds_site_default option stores.
	 *
	 * @var \WP_Post[]
	 */
	public static $posts = array();

	/**
	 * What get_structured_data() returns as its tokens.
	 *
	 * @var array
	 */
	public static $tokens = array();

	/**
	 * Tokens by design system post ID, for a test with more than one design system; others get $tokens.
	 *
	 * @var array
	 */
	public static $post_tokens = array();

	/**
	 * The site default design system post: the option resolved to a post, null when the option is unset or its post is gone.
	 *
	 * @return \WP_Post|null
	 */
	public static function get_default(): ?\WP_Post {
		$id = get_option( 'fl_ds_site_default' );

		return is_string( $id ) ? ( self::$posts[ $id ] ?? null ) : null;
	}

	/**
	 * A design system's stored data; only the tokens are modeled.
	 *
	 * @param \WP_Post $post Design system post.
	 * @return array
	 */
	public static function get_structured_data( \WP_Post $post ): array {
		return array( 'tokens' => self::$post_tokens[ $post->ID ] ?? self::$tokens );
	}
}

/**
 * Request cache stand-in.
 */
class DesignSystemRequestCache {

	/**
	 * What for_current_request() returns.
	 *
	 * @var \WP_Post|null
	 */
	public static $current = null;

	/**
	 * The design system the current request renders under.
	 *
	 * @return \WP_Post|null
	 */
	public static function for_current_request(): ?\WP_Post {
		return self::$current;
	}
}

namespace FL\DesignSystem\Admin;

/**
 * Design Systems admin page locator stand-in.
 */
class AdminPageLocator {

	/**
	 * The admin URL of the Design Systems page, in the form the plugin uses when Beaver Builder is active.
	 *
	 * @param string $hash Hash fragment.
	 * @return string
	 */
	public static function page_url( string $hash = '' ): string {
		return admin_url( 'edit.php?post_type=fl-builder-template&page=fl-design-systems' . $hash );
	}
}
