<?php
/**
 * The native footer: Beaver_Canvas_Chrome::render_footer() and parts/footer.php.
 *
 * @package Beaver_Canvas
 */

/**
 * The footer positions fire inside the native footer, outside its inner container.
 */
class Test_Native_Footer extends Beaver_Canvas_Test_Case {

	/**
	 * Footer open and close, and their fl_* aliases, are the first and last children of the footer.
	 */
	public function test_footer_positions_fire_inside_native_footer() {
		// Priority 5 runs before the alias layer's priority-10 callback.
		$this->echo_on( 'beaver_canvas_footer_open', '[open]', 5 );
		$this->echo_on( 'fl_before_footer_widgets', '[fl-open]' );
		$this->echo_on( 'beaver_canvas_footer_close', '[close]', 5 );
		$this->echo_on( 'fl_after_footer_widgets', '[fl-close]' );

		$output = trim( preg_replace( '/([>\]])\s+/', '$1', get_echo( array( 'Beaver_Canvas_Chrome', 'render_footer' ) ) ) );

		$this->assertStringStartsWith( '<footer class="fl-canvas-footer">[open][fl-open]<div class="fl-canvas-container fl-canvas-footer__inner">', $output );
		$this->assertStringEndsWith( '</div>[close][fl-close]</footer>', $output );
	}

	/**
	 * Print a marker when a hook fires.
	 *
	 * @param string $hook     Hook name.
	 * @param string $marker   Text to print.
	 * @param int    $priority Hook priority.
	 * @return void
	 */
	private function echo_on( string $hook, string $marker, int $priority = 10 ): void {
		add_action(
			$hook,
			static function () use ( $marker ) {
				echo $marker;
			},
			$priority
		);
	}
}
