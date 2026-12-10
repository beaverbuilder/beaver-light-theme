<?php
/**
 * The design system the request renders under: Beaver_Canvas_Design_System::request_post() and the color roles it feeds.
 *
 * @package Beaver_Canvas
 */

use FL\DesignSystem\DesignSystem\DesignSystemPostType;
use FL\DesignSystem\DesignSystem\DesignSystemRequestCache;

/**
 * A page with its own design system has its colors worked out from that design system, not the site default.
 */
class Test_Design_System_Request extends Beaver_Canvas_Test_Case {

	/**
	 * A white surface and dark text, with the given muted color.
	 *
	 * @param string $muted Muted color.
	 * @return array
	 */
	private static function tokens( string $muted ): array {
		return array(
			'--ds-color-surface' => '#ffffff',
			'--ds-color-text'    => '#1f2328',
			'--ds-color-muted'   => $muted,
		);
	}

	/**
	 * Make a site default and a page design system with these tokens, with the page's as the request's.
	 *
	 * @param array $default_tokens Site default tokens.
	 * @param array $page_tokens    Page design system tokens.
	 * @return void
	 */
	private function render_page_design_system( array $default_tokens, array $page_tokens ): void {
		$default = self::factory()->post->create_and_get();
		$page    = self::factory()->post->create_and_get();
		self::set_default_design_system( $default );
		DesignSystemPostType::$post_tokens = array(
			$default->ID => $default_tokens,
			$page->ID    => $page_tokens,
		);
		DesignSystemRequestCache::$current = $page;
	}

	/**
	 * The request's design system wins over the site default, and the site default answers when the request has none.
	 */
	public function test_request_post_falls_back_to_default() {
		$default = self::factory()->post->create_and_get();
		$page    = self::factory()->post->create_and_get();
		self::set_default_design_system( $default );

		$this->assertSame( $default, Beaver_Canvas_Design_System::request_post() );

		DesignSystemRequestCache::$current = $page;
		$this->assertSame( $page, Beaver_Canvas_Design_System::request_post() );
	}

	/**
	 * With neither a request design system nor a site default, there is none.
	 */
	public function test_request_post_none() {
		$this->assertNull( Beaver_Canvas_Design_System::request_post() );
	}

	/**
	 * A faint muted color in the page's design system is left out, though the site default's is readable.
	 */
	public function test_page_faint_muted_is_rejected() {
		$this->render_page_design_system( self::tokens( '#59606b' ), self::tokens( '#f0f0f0' ) );

		$this->assertSame( array( 'color-muted' ), Beaver_Canvas_Color_Inference::rejected() );
		$this->assertStringContainsString( '--fl-canvas-muted: var(--ds-color-text-muted, #59606b);', Beaver_Canvas_Styles::bridge_css() );
	}

	/**
	 * A readable muted color in the page's design system is kept, though the site default's is faint.
	 */
	public function test_page_readable_muted_is_kept() {
		$this->render_page_design_system( self::tokens( '#f0f0f0' ), self::tokens( '#59606b' ) );

		$this->assertSame( array(), Beaver_Canvas_Color_Inference::rejected() );
		$this->assertStringContainsString( '--fl-canvas-muted: var(--ds-color-text-muted, var(--ds-color-muted, #59606b));', Beaver_Canvas_Styles::bridge_css() );
	}

	/**
	 * A page design system is inferred on a site with no default, and the block editor's bridge gets the same roles.
	 */
	public function test_page_without_site_default() {
		$page = self::factory()->post->create_and_get();
		DesignSystemPostType::$post_tokens = array( $page->ID => self::fixture( 'agent-plain' ) );
		DesignSystemRequestCache::$current = $page;

		$editor = Beaver_Canvas_Styles::editor_settings( array() )['styles'][0]['css'];

		$this->assertStringContainsString( '--fl-canvas-surface: var(--ds-color-surface, var(--ds-color-ground, var(--ds-color-canvas, #ffffff)));', $editor );
	}

	/**
	 * A dark page design system with unfamiliar ground names and a named primary gets a dark surface and light text.
	 */
	public function test_dark_page_with_named_primary() {
		$dark = self::fixture( 'agent-dark' ) + array( '--ds-color-primary' => '#C6F432' );
		$this->render_page_design_system( self::fixture( 'agent-plain' ), $dark );

		$css = Beaver_Canvas_Styles::bridge_css();

		$this->assertStringContainsString( '--fl-canvas-surface: var(--ds-color-surface, var(--ds-color-ground, var(--ds-color-night, #ffffff)));', $css );
		$this->assertStringContainsString( '--fl-canvas-text: var(--ds-color-text, var(--ds-color-starlight, #1f2328));', $css );
	}
}
