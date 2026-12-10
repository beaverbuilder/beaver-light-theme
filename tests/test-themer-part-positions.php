<?php
/**
 * Saved Part positions on Themer's edit screen: Beaver_Canvas_Themer_Part_Positions.
 *
 * @package Beaver_Canvas
 */

/**
 * A Part's saved position survives a save on its edit screen.
 */
class Test_Themer_Part_Positions extends Beaver_Canvas_Test_Case {

	/**
	 * Clear the class's edit-screen state, which lives for one request.
	 *
	 * @return void
	 */
	public function set_up() {
		parent::set_up();

		$state = new ReflectionProperty( 'Beaver_Canvas_Themer_Part_Positions', 'unlisted' );
		if ( PHP_VERSION_ID < 80100 ) {
			$state->setAccessible( true );
		}
		$state->setValue( null, '' );
	}

	/**
	 * The preparation runs when Themer's edit screen registers its meta boxes.
	 */
	public function test_prepare_is_hooked_on_the_layout_edit_screen() {
		$this->assertSame( 10, has_action( 'add_meta_boxes_fl-theme-layout', array( 'Beaver_Canvas_Themer_Part_Positions', 'prepare_edit_screen' ) ) );
	}

	/**
	 * A classic fl_* alias is listed as its own option and stays stored as it is.
	 */
	public function test_alias_is_listed_as_saved_position() {
		$post = $this->part( 'fl_after_header' );

		do_action( 'add_meta_boxes_fl-theme-layout', $post );
		$last = $this->last_group();

		$this->assertSame( 'fl_after_header', get_post_meta( $post->ID, '_fl_theme_layout_hook', true ) );
		$this->assertSame( 'Saved position', $last['label'] );
		$this->assertSame( array( 'fl_after_header' => 'fl_after_header' ), $last['hooks'] );
	}

	/**
	 * A hook this theme has no position for is listed the same way.
	 */
	public function test_unknown_hook_is_listed_as_saved_position() {
		do_action( 'add_meta_boxes_fl-theme-layout', $this->part( 'fl_top_bar_col1_open' ) );

		$this->assertSame( array( 'fl_top_bar_col1_open' ), array_keys( $this->last_group()['hooks'] ) );
	}

	/**
	 * A listed or empty position needs nothing, so no group is added.
	 */
	public function test_listed_and_empty_positions_are_left_alone() {
		$listed = Beaver_Canvas_Hooks::names()[0];

		foreach ( array( $listed, '' ) as $hook ) {
			do_action( 'add_meta_boxes_fl-theme-layout', $this->part( $hook ) );
		}

		$this->assertFalse( has_filter( 'fl_theme_builder_part_hooks', array( 'Beaver_Canvas_Themer_Part_Positions', 'add_unlisted_hook' ) ) );
	}

	/**
	 * A position another group already lists is not listed twice.
	 */
	public function test_hook_listed_elsewhere_is_not_repeated() {
		do_action( 'add_meta_boxes_fl-theme-layout', $this->part( 'plugin_position' ) );

		$groups = Beaver_Canvas_Themer_Part_Positions::add_unlisted_hook(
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

			$this->assertSame( array(), Beaver_Canvas_Themer_Part_Positions::add_unlisted_hook( array() ), $hook );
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
	 * The last hook group the dropdown would show.
	 *
	 * @return array
	 */
	private function last_group(): array {
		$groups = apply_filters( 'fl_theme_builder_part_hooks', array() );

		return end( $groups );
	}
}
