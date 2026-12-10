<?php
/**
 * A display-only Customizer control: a sentence and links, no input.
 *
 * Loaded from Beaver_Canvas_Customizer::register(), because its parent class
 * exists only while the Customizer loads.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Signpost control for Beaver_Canvas_Customizer.
 */
final class Beaver_Canvas_Customize_Pointer_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'beaver_canvas_pointer';

	/**
	 * Links to show, each with a label, a URL and where it lives (see Beaver_Canvas_Customizer::links()).
	 *
	 * @var array[]
	 */
	public $links = array();

	/**
	 * Print the sentence and the links.
	 *
	 * @since 0.1.0
	 * @return void
	 */
	protected function render_content() {
		?>
		<p><?php esc_html_e( 'Beaver Builder Canvas has no color or font settings of its own. Change the look of the site here:', 'beaver-builder-canvas' ); ?></p>
		<ul>
			<?php foreach ( $this->links as $link ) : ?>
				<li>
					<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $link['label'] ); ?></a>
					<span class="description customize-control-description"><?php echo esc_html( $link['where'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
