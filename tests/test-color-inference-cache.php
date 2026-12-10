<?php
/**
 * The per-revision cache of inferred color roles: Beaver_Canvas_Color_Inference::roles().
 *
 * @package Beaver_Canvas
 */

use FL\DesignSystem\DesignSystem\DesignSystemPostType;
use FL\DesignSystem\DesignSystem\DesignSystemRequestCache;

/**
 * Roles are computed once per design system revision and stored in an option, one entry per design system.
 */
class Test_Color_Inference_Cache extends Beaver_Canvas_Test_Case {

	/**
	 * A malformed cache is recomputed rather than trusted.
	 *
	 * @return array
	 */
	public function data_malformed_cache() {
		return array(
			'not an array'    => array( 'garbage' ),
			'older shape'     => array( array( 'key' => null, 'roles' => array(), 'rejected' => array() ), false ),
			'no key'          => array( array( 'roles' => array() ) ),
			'roles not array' => array( array( 'key' => null, 'roles' => 'x', 'rejected' => array() ) ),
			'no rejected'     => array( array( 'key' => null, 'roles' => array() ) ),
		);
	}

	/**
	 * A malformed stored option is replaced with fresh roles.
	 *
	 * @dataProvider data_malformed_cache
	 *
	 * @param mixed $stored   Stored value; a null key is replaced with the current key.
	 * @param bool  $as_entry Whether the value is stored as this design system's entry rather than as the whole option.
	 */
	public function test_malformed_cache_recomputes( $stored, bool $as_entry = true ) {
		$post = self::factory()->post->create_and_get();
		self::set_default_design_system( $post );
		DesignSystemPostType::$tokens = self::fixture( 'agent-plain' );
		if ( is_array( $stored ) && array_key_exists( 'key', $stored ) ) {
			$stored['key'] = Beaver_Canvas_Color_Inference::cache_key( $post );
		}
		update_option( 'beaver_canvas_color_roles', $as_entry && is_array( $stored ) ? array( $post->ID => $stored ) : $stored );

		$this->assertSame( 'color-canvas', Beaver_Canvas_Color_Inference::roles()['surface'] );
		$this->assertSame( array( $post->ID ), array_keys( get_option( 'beaver_canvas_color_roles' ) ) );
	}

	/**
	 * Roles are cached per revision: the same key reuses them, a newer modified time recomputes.
	 */
	public function test_cache_follows_revision() {
		$post = self::factory()->post->create_and_get();
		self::set_default_design_system( $post );
		DesignSystemPostType::$tokens = self::fixture( 'agent-plain' );

		$first = Beaver_Canvas_Color_Inference::roles();
		$this->assertSame( 'color-canvas', $first['surface'] );

		DesignSystemPostType::$tokens = self::fixture( 'agent-references' );
		self::clear_request_cache( 'Beaver_Canvas_Color_Inference', 'result' );
		$this->assertSame( $first, Beaver_Canvas_Color_Inference::roles() );

		$post->post_modified_gmt = '2030-01-01 00:00:00';
		self::clear_request_cache( 'Beaver_Canvas_Color_Inference', 'result' );
		$this->assertSame( 'color-gray-0', Beaver_Canvas_Color_Inference::roles()['surface'] );
		$this->assertSame( Beaver_Canvas_Color_Inference::roles(), get_option( 'beaver_canvas_color_roles' )[ $post->ID ]['roles'] );
		$this->assertSame( Beaver_Canvas_Color_Inference::rejected(), get_option( 'beaver_canvas_color_roles' )[ $post->ID ]['rejected'] );
	}

	/**
	 * Each design system keeps its own entry, so alternating between a page's design system and the site default reuses both.
	 */
	public function test_cache_entry_per_design_system() {
		$default = self::factory()->post->create_and_get();
		$page    = self::factory()->post->create_and_get();
		self::set_default_design_system( $default );
		DesignSystemPostType::$post_tokens = array(
			$default->ID => self::fixture( 'agent-plain' ),
			$page->ID    => self::fixture( 'agent-references' ),
		);

		$this->assertSame( 'color-canvas', Beaver_Canvas_Color_Inference::roles()['surface'] );

		DesignSystemRequestCache::$current = $page;
		self::clear_request_cache( 'Beaver_Canvas_Color_Inference', 'result' );
		$this->assertSame( 'color-gray-0', Beaver_Canvas_Color_Inference::roles()['surface'] );

		// Both entries are served from the option now, not from the tokens.
		DesignSystemPostType::$post_tokens = array();
		DesignSystemRequestCache::$current = null;
		self::clear_request_cache( 'Beaver_Canvas_Color_Inference', 'result' );
		$this->assertSame( 'color-canvas', Beaver_Canvas_Color_Inference::roles()['surface'] );
		$this->assertSame( array( $default->ID, $page->ID ), array_keys( get_option( 'beaver_canvas_color_roles' ) ) );
	}

	/**
	 * With no site default nothing is inferred and nothing is written.
	 */
	public function test_no_default_writes_nothing() {
		$this->assertSame( array(), Beaver_Canvas_Color_Inference::roles() );
		$this->assertSame( array(), Beaver_Canvas_Color_Inference::rejected() );
		$this->assertFalse( get_option( 'beaver_canvas_color_roles' ) );
	}
}
