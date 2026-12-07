<?php
/**
 * Legacy Part positions on Themer's edit screen: Beaver_Light_Themer_Legacy_Parts.
 *
 * @package Beaver_Light
 */

/**
 * A Part's saved position survives a save on its edit screen.
 */
class Test_Themer_Legacy_Parts extends Beaver_Light_Test_Case {

	/**
	 * Clear the class's edit-screen state, which lives for one request.
	 *
	 * @return void
	 */
	public function set_up() {
		parent::set_up();

		foreach ( array( 'canonical' => array(), 'unlisted' => '' ) as $property => $empty ) {
			$state = new ReflectionProperty( 'Beaver_Light_Themer_Legacy_Parts', $property );
			if ( PHP_VERSION_ID < 80100 ) {
				$state->setAccessible( true );
			}
			$state->setValue( null, $empty );
		}
	}

	/**
	 * The preparation runs when Themer's edit screen registers its meta boxes.
	 */
	public function test_prepare_is_hooked_on_the_layout_edit_screen() {
		$this->assertSame( 10, has_action( 'add_meta_boxes_fl-theme-layout', array( 'Beaver_Light_Themer_Legacy_Parts', 'prepare_edit_screen' ) ) );
	}

	/**
	 * A Part saved against an fl_* alias reads as its canonical hook, so the dropdown preselects it.
	 */
	public function test_alias_reads_as_canonical_hook() {
		$post = $this->part( 'fl_after_header' );

		do_action( 'add_meta_boxes_fl-theme-layout', $post );

		$this->assertSame( 'beaver_light_header_after', get_post_meta( $post->ID, '_fl_theme_layout_hook', true ) );
		$this->assertSame( array( 'beaver_light_header_after' ), get_post_meta( $post->ID, '_fl_theme_layout_hook' ) );
		$this->assertSame( array(), $this->group_labels_beyond_canonical() );
	}

	/**
	 * Every frozen alias maps to the canonical hook it fires from.
	 */
	public function test_every_alias_maps_to_its_canonical_hook() {
		foreach ( Beaver_Light_Compat_FL::MAP as $canonical => $alias ) {
			$post = $this->part( $alias );

			do_action( 'add_meta_boxes_fl-theme-layout', $post );

			$this->assertSame( $canonical, get_post_meta( $post->ID, '_fl_theme_layout_hook', true ), $alias );
			$this->assertContains( $canonical, Beaver_Light_Hooks::names(), "{$alias} maps to a hook the dropdown lists" );
		}
	}

	/**
	 * The mapping touches only the edited Part's position, not its other meta or other posts.
	 */
	public function test_mapping_is_scoped_to_the_edited_part() {
		$post  = $this->part( 'fl_after_content' );
		$other = $this->part( 'fl_after_content' );
		update_post_meta( $post->ID, '_fl_theme_layout_order', '5' );

		do_action( 'add_meta_boxes_fl-theme-layout', $post );

		$this->assertSame( '5', get_post_meta( $post->ID, '_fl_theme_layout_order', true ) );
		$this->assertSame( 'fl_after_content', get_post_meta( $other->ID, '_fl_theme_layout_hook', true ) );
	}

	/**
	 * Nothing changes until the edit screen runs, so the front end still renders through the alias.
	 */
	public function test_alias_is_stored_unchanged_outside_the_edit_screen() {
		$post = $this->part( 'fl_after_header' );

		$this->assertSame( 'fl_after_header', get_post_meta( $post->ID, '_fl_theme_layout_hook', true ) );
		$this->assertSame( array(), $this->group_labels_beyond_canonical() );
	}

	/**
	 * A canonical or empty position needs nothing: no extra group, no read filter.
	 */
	public function test_canonical_and_empty_positions_are_left_alone() {
		foreach ( array( 'beaver_light_header_after', '' ) as $hook ) {
			do_action( 'add_meta_boxes_fl-theme-layout', $this->part( $hook ) );
		}

		$this->assertFalse( has_filter( 'get_post_metadata', array( 'Beaver_Light_Themer_Legacy_Parts', 'filter_saved_hook' ) ) );
		$this->assertFalse( has_filter( 'fl_theme_builder_part_hooks', array( 'Beaver_Light_Themer_Legacy_Parts', 'add_unlisted_hook' ) ) );
	}

	/**
	 * A position with no canonical name is listed as its own option, so a save keeps it.
	 */
	public function test_unknown_hook_is_listed_as_saved_position() {
		$post = $this->part( 'fl_top_bar_col1_open' );

		do_action( 'add_meta_boxes_fl-theme-layout', $post );
		$groups = apply_filters( 'fl_theme_builder_part_hooks', array() );
		$last   = end( $groups );

		$this->assertSame( 'fl_top_bar_col1_open', get_post_meta( $post->ID, '_fl_theme_layout_hook', true ) );
		$this->assertSame( 'Saved position', $last['label'] );
		$this->assertSame( array( 'fl_top_bar_col1_open' ), array_keys( $last['hooks'] ) );
		$this->assertStringContainsString( 'not a position in this theme', $last['hooks']['fl_top_bar_col1_open'] );
	}

	/**
	 * A position another group already lists is not listed twice.
	 */
	public function test_hook_listed_elsewhere_is_not_repeated() {
		do_action( 'add_meta_boxes_fl-theme-layout', $this->part( 'plugin_position' ) );

		$groups = Beaver_Light_Themer_Legacy_Parts::add_unlisted_hook(
			array(
				array(
					'label' => 'Plugin',
					'hooks' => array( 'plugin_position' => 'Plugin Position' ),
				),
			)
		);

		$this->assertCount( 1, $groups );
	}

	/**
	 * A saved value that is not a plain hook name is never printed into the dropdown.
	 */
	public function test_unsafe_hook_name_is_not_listed() {
		foreach ( array( 'x" onfocus="alert(1)', '<script>', 'a&b', 'two words', "trailing\n" ) as $hook ) {
			do_action( 'add_meta_boxes_fl-theme-layout', $this->part( $hook ) );

			$this->assertSame( array(), Beaver_Light_Themer_Legacy_Parts::add_unlisted_hook( array() ), $hook );
		}
	}

	/**
	 * A Themer Part with a saved position.
	 *
	 * @param string $hook Saved hook name.
	 * @return WP_Post
	 */
	private function part( string $hook ): WP_Post {
		$post = self::factory()->post->create_and_get( array( 'post_type' => 'fl-theme-layout' ) );
		update_post_meta( $post->ID, '_fl_theme_layout_type', 'part' );
		update_post_meta( $post->ID, '_fl_theme_layout_hook', $hook );

		return $post;
	}

	/**
	 * Labels of the groups registered after the theme's canonical ones.
	 *
	 * @return string[]
	 */
	private function group_labels_beyond_canonical(): array {
		$groups = apply_filters( 'fl_theme_builder_part_hooks', array() );

		return array_column( array_slice( $groups, count( Beaver_Light_Hooks::map() ) ), 'label' );
	}
}
