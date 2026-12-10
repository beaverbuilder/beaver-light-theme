<?php
/**
 * Hybrid color role matching: Beaver_Canvas_Color_Inference and Beaver_Canvas_Color_Rules.
 *
 * The fixtures are synthetic palettes shaped like the design kits (role names,
 * hue names, status colors, translucent tints) and like agent-written systems
 * with unfamiliar names, var() references and a dark ground.
 *
 * @package Beaver_Canvas
 */

/**
 * A role is matched by name, inferred with passing contrast, or left to fall through.
 */
class Test_Color_Inference extends Beaver_Canvas_Test_Case {

	/**
	 * Every fixture palette.
	 *
	 * @return array
	 */
	public function data_fixtures() {
		$fixtures = array();

		foreach ( glob( __DIR__ . '/fixtures/kits/*.json' ) as $file ) {
			$fixtures[ basename( $file, '.json' ) ] = array( basename( $file, '.json' ) );
		}

		return $fixtures;
	}

	/**
	 * Every role inference commits passes its contrast check, no name-matched role is overridden, and a measurable muted name left in passes text contrast.
	 *
	 * @dataProvider data_fixtures
	 *
	 * @param string $fixture Fixture name.
	 */
	public function test_committed_roles_pass_their_checks( string $fixture ) {
		$tokens   = self::fixture( $fixture );
		$colors   = Beaver_Canvas_Design_Tokens::colors( $tokens );
		$seeds    = Beaver_Canvas_Color_Inference::seeds( array_keys( $colors ) );
		$result   = Beaver_Canvas_Color_Inference::evaluate( $tokens );
		$inferred = $result['roles'];
		$roles    = $seeds + $inferred;
		$ratio    = static function ( string $a, string $b ) use ( $roles, $colors ): float {
			return Beaver_Canvas_Color::contrast( $colors[ $roles[ $a ] ], $colors[ $roles[ $b ] ] );
		};

		$this->assertSame( array(), array_intersect_key( $inferred, $seeds ) );

		$kept = array_values( array_diff( array_intersect( Beaver_Canvas_Styles::roles()['muted'][0], array_keys( $colors ) ), $result['rejected'] ) );

		if ( isset( $kept[0], $colors[ $kept[0] ], $roles['surface'], $colors[ $roles['surface'] ] ) ) {
			$this->assertGreaterThanOrEqual( 4.5, Beaver_Canvas_Color::contrast( $colors[ $kept[0] ], $colors[ $roles['surface'] ] ) );
		}

		if ( array() === $inferred ) {
			return;
		}

		$this->assertGreaterThanOrEqual( 4.5, $ratio( 'text', 'surface' ) );

		foreach ( array( 'muted', 'link', 'link-hover' ) as $role ) {
			if ( isset( $inferred[ $role ] ) ) {
				$this->assertGreaterThanOrEqual( 4.5, $ratio( $role, 'surface' ), $role );
			}
		}

		if ( isset( $inferred['line'] ) ) {
			$this->assertGreaterThanOrEqual( 1.25, $ratio( 'line', 'surface' ) );
			$this->assertLessThanOrEqual( 3.0, $ratio( 'line', 'surface' ) );
		}

		if ( isset( $inferred['primary'] ) || isset( $inferred['on-primary'] ) ) {
			$this->assertGreaterThanOrEqual( 3.0, $ratio( 'primary', 'surface' ) );
			$this->assertGreaterThanOrEqual( 4.5, $ratio( 'on-primary', 'primary' ) );
		}

		if ( isset( $inferred['primary-hover'] ) ) {
			$this->assertGreaterThanOrEqual( 4.5, $ratio( 'on-primary', 'primary-hover' ) );
		}
	}

	/**
	 * The exact roles picked for agent-style systems, whose names no list could anticipate.
	 *
	 * @return array
	 */
	public function data_pinned() {
		return array(
			'plain names'    => array(
				'agent-plain',
				array(
					'surface'       => 'color-canvas',
					'text'          => 'color-charcoal',
					'heading'       => 'color-charcoal',
					'muted'         => 'color-slate',
					'line'          => 'color-mist',
					'primary'       => 'color-brand',
					'on-primary'    => 'color-canvas',
					'primary-hover' => 'color-brand-strong',
					'link'          => 'color-brand',
					'link-hover'    => 'color-brand-strong',
				),
			),
			'var() aliases'  => array(
				'agent-references',
				array(
					'surface'       => 'color-gray-0',
					'text'          => 'color-gray-900',
					'heading'       => 'color-gray-900',
					'muted'         => 'color-gray-600',
					'line'          => 'color-gray-300',
					'primary'       => 'color-blue-600',
					'on-primary'    => 'color-gray-0',
					'primary-hover' => 'color-blue-800',
					'link'          => 'color-blue-600',
					'link-hover'    => 'color-blue-800',
				),
			),
			// The known limitation: a dark-ground system with no named primary is inferred as a light page.
			'dark ground'    => array(
				'agent-dark',
				array(
					'surface' => 'color-starlight',
					'text'    => 'color-night',
					'heading' => 'color-night',
					'line'    => 'color-haze',
				),
			),
			// Text is named; brick outranks pine on chroma, and pine-light has no readable on-primary.
			'hue names'      => array(
				'hue-named',
				array(
					'surface'    => 'color-white',
					'muted'      => 'color-text-light',
					'primary'    => 'color-brick',
					'on-primary' => 'color-white',
					'link'       => 'color-brick',
				),
			),
			// The near-black plums pass HSL saturation but not chroma, and brass fails as a fill on white.
			'deep hues'      => array(
				'hue-named-deep',
				array(
					'surface' => 'color-white',
					'text'    => 'color-plum',
					'heading' => 'color-plum',
				),
			),
			'no contrast'    => array( 'low-contrast', array() ),
			'all name-known' => array( 'role-named-status', array() ),
			'mostly named'   => array( 'role-named', array() ),
		);
	}

	/**
	 * Agent-style systems get these exact roles.
	 *
	 * @dataProvider data_pinned
	 *
	 * @param string $fixture  Fixture name.
	 * @param array  $expected Role => token name.
	 */
	public function test_pinned_results( string $fixture, array $expected ) {
		$this->assertSame( $expected, Beaver_Canvas_Color_Inference::infer( self::fixture( $fixture ) ) );
	}

	/**
	 * Seeds take the first listed name present, for color roles only.
	 */
	public function test_seeds_follow_listed_order() {
		$seeds = Beaver_Canvas_Color_Inference::seeds( array( 'color-ink', 'color-heading', 'color-accent' ) );

		$this->assertSame(
			array(
				'heading' => 'color-heading',
				'primary' => 'color-accent',
				'link'    => 'color-accent',
			),
			$seeds
		);
	}

	/**
	 * Inferred roles are measured against name-matched ones, so a seeded surface decides the text check.
	 */
	public function test_inference_measures_against_seeds() {
		$tokens = array(
			'--ds-color-surface' => '#222222',
			'--ds-color-white'   => '#ffffff',
			'--ds-color-black'   => '#000000',
		);

		// The darkest color fails on the seeded dark surface, so nothing is inferred.
		$this->assertSame( array(), Beaver_Canvas_Color_Inference::infer( $tokens ) );
	}

	/**
	 * A named primary that only works as a fill on the darkest color makes the ground dark.
	 */
	public function test_named_primary_on_dark_ground() {
		$roles = Beaver_Canvas_Color_Inference::infer( self::fixture( 'agent-dark' ) + array( '--ds-color-primary' => '#C6F432' ) );

		$this->assertSame( 'color-night', $roles['surface'] );
		$this->assertSame( 'color-starlight', $roles['text'] );
		$this->assertSame( 'color-haze', $roles['muted'] );
		$this->assertSame( 'color-night', $roles['on-primary'] );
	}

	/**
	 * The ground stays light for a primary that works on the lightest color, a bright primary without dark variants, a named ground or heading, or an unmeasurable primary.
	 *
	 * @return array
	 */
	public function data_light_ground_kept() {
		$volt = array( '--ds-color-primary' => '#C6F432' );

		return array(
			'primary works on light' => array( array( '--ds-color-primary' => '#1d4ed8' ) ),
			'bright brand'           => array(
				array(
					'--ds-color-cream'   => '#f8f5ef',
					'--ds-color-primary' => '#F59E0B',
				),
			),
			'no dark variant'        => array( $volt ),
			'named surface'          => array( $volt + array( '--ds-color-surface' => '#fafafa' ) ),
			'named heading'          => array( $volt + array( '--ds-color-heading' => '#111111' ) ),
			'unmeasurable primary'   => array( array( '--ds-color-primary' => 'oklch(90% 0.2 120)' ) ),
		);
	}

	/**
	 * The ground flips only when a named primary fails on the lightest color, nothing names the ground, and the variants sit at the dark end.
	 *
	 * @dataProvider data_light_ground_kept
	 *
	 * @param array $extra Tokens added to a light and a dark color.
	 */
	public function test_light_ground_kept( array $extra ) {
		$tokens = array(
			'--ds-color-paper' => '#ffffff',
			'--ds-color-coal'  => '#111111',
		) + $extra;

		$this->assertSame( 'color-coal', Beaver_Canvas_Color_Inference::infer( $tokens )['text'] );
	}

	/**
	 * A named text decides the ground, so a primary that fails on the lightest color flips nothing.
	 */
	public function test_named_text_keeps_light_ground() {
		$roles = Beaver_Canvas_Color_Inference::infer(
			array(
				'--ds-color-paper'   => '#ffffff',
				'--ds-color-text'    => '#111111',
				'--ds-color-primary' => '#C6F432',
			)
		);

		$this->assertSame( 'color-paper', $roles['surface'] );
	}

	/**
	 * A role whose check fails is absent while the rest commit.
	 */
	public function test_failed_role_is_absent() {
		$roles = Beaver_Canvas_Color_Inference::infer(
			array(
				'--ds-color-paper' => '#ffffff',
				'--ds-color-ink'   => '#111111',
				'--ds-color-lemon' => '#fff44f',
			)
		);

		$this->assertSame( 'color-paper', $roles['surface'] );
		$this->assertArrayNotHasKey( 'primary', $roles );
		$this->assertArrayNotHasKey( 'link', $roles );
	}

	/**
	 * A seeded surface that cannot be measured switches inference off rather than guessing around it.
	 */
	public function test_unmeasurable_seed_stops_inference() {
		$tokens = self::fixture( 'agent-plain' ) + array( '--ds-color-surface' => 'oklch(98% 0 0)' );

		$this->assertSame( array(), Beaver_Canvas_Color_Inference::infer( $tokens ) );
	}

	/**
	 * A gray primary gets no hover shade, even when a color shares its nominal hue.
	 */
	public function test_gray_primary_gets_no_hover() {
		$roles = Beaver_Canvas_Color_Inference::infer(
			array(
				'--ds-color-paper'   => '#ffffff',
				'--ds-color-ink'     => '#111111',
				'--ds-color-primary' => '#6b7280',
				'--ds-color-navy'    => '#1e3a8a',
			)
		);

		$this->assertArrayNotHasKey( 'primary-hover', $roles );
		$this->assertArrayNotHasKey( 'link-hover', $roles );
	}

	/**
	 * Link-hover never commits without a link, so a link cannot change color only on hover.
	 */
	public function test_link_hover_needs_link() {
		$roles = Beaver_Canvas_Color_Inference::infer(
			array(
				'--ds-color-surface' => '#ede6d6',
				'--ds-color-white'   => '#ffffff',
				'--ds-color-ink'     => '#111111',
				'--ds-color-brand'   => '#2f7a5a',
				'--ds-color-brand-2' => '#1f5a41',
			)
		);

		$this->assertSame( 'color-brand', $roles['primary'] );
		$this->assertSame( 'color-brand-2', $roles['primary-hover'] );
		$this->assertArrayNotHasKey( 'link', $roles );
		$this->assertArrayNotHasKey( 'link-hover', $roles );
	}

	/**
	 * A seeded on-primary that is unreadable on every fill keeps primary open.
	 */
	public function test_seeded_on_primary_must_be_readable() {
		$roles = Beaver_Canvas_Color_Inference::infer( self::fixture( 'agent-plain' ) + array( '--ds-color-on-primary' => '#0b6e4f' ) );

		$this->assertArrayNotHasKey( 'primary', $roles );
		$this->assertArrayNotHasKey( 'primary-hover', $roles );
		$this->assertSame( 'color-charcoal', $roles['text'] );
	}
}
