<?php
/**
 * Selection over a design system's measurable colors, for Beaver_Canvas_Color_Rules.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Measurable colors by token name, with the picks the rules make from them.
 */
final class Beaver_Canvas_Color_Palette {

	/**
	 * Measurable colors, name => RGB channels, in token map order.
	 *
	 * @var array
	 */
	private $colors;

	/**
	 * Hold the measurable colors.
	 *
	 * @since 0.1.0
	 * @param array $colors Name => RGB channels.
	 */
	public function __construct( array $colors ) {
		$this->colors = $colors;
	}

	/**
	 * A token's RGB channels.
	 *
	 * @since 0.1.0
	 * @param string $name Token name.
	 * @return array|null Null when the token cannot be measured.
	 */
	public function rgb( string $name ): ?array {
		return $this->colors[ $name ] ?? null;
	}

	/**
	 * The highest-scoring color that passes the filter; ties go to the earlier token.
	 *
	 * @since 0.1.0
	 * @param callable|null $filter Receives RGB channels and name; null accepts all.
	 * @param callable      $score  Receives RGB channels.
	 * @return string|null Token name.
	 */
	public function best( ?callable $filter, callable $score ): ?string {
		$best  = null;
		$floor = -INF;

		foreach ( $this->colors as $name => $rgb ) {
			$value = (float) call_user_func( $score, $rgb );

			if ( $value > $floor && ( null === $filter || call_user_func( $filter, $rgb, (string) $name ) ) ) {
				$best  = (string) $name;
				$floor = $value;
			}
		}

		return $best;
	}

	/**
	 * Surface and text picks: the lightest and the darkest color, swapped when the anchor only works as a fill on the darkest, as a named primary does on a dark ground, and the surface variants cluster there.
	 *
	 * @since 0.1.0
	 * @param string|null $anchor Token name of a named primary, or null to keep the light ground.
	 * @param float       $min    Contrast the anchor needs as a fill.
	 * @return array{0: string|null, 1: string|null} Surface, then text.
	 */
	public function ground( ?string $anchor, float $min ): array {
		$light = $this->best( null, array( 'Beaver_Canvas_Color', 'luminance' ) );
		$dark  = $this->best(
			null,
			static function ( array $rgb ): float {
				return -Beaver_Canvas_Color::luminance( $rgb );
			}
		);

		$on_dark = null !== $anchor && null !== $light && $this->ratio( $anchor, $light ) < $min && $this->ratio( $anchor, (string) $dark ) >= $min;

		// A bright brand fails on white too, so the variants (raised, sunken) decide which end the ground is.
		$on_dark = $on_dark && $this->variants( (string) $dark ) > $this->variants( (string) $light );

		return $on_dark ? array( $dark, $light ) : array( $light, $dark );
	}

	/**
	 * How many other neutrals sit too close to a color to tell apart as a line, the way a ground's variants do.
	 *
	 * @since 0.1.0
	 * @param string $name Token name.
	 * @return int
	 */
	private function variants( string $name ): int {
		$count = 0;

		foreach ( $this->colors as $other => $rgb ) {
			$neutral = Beaver_Canvas_Color::saturation( $rgb ) <= Beaver_Canvas_Color_Rules::NEUTRAL_MAX_SATURATION;
			$count  += (int) ( (string) $other !== $name && $neutral && $this->ratio( (string) $other, $name ) < Beaver_Canvas_Color_Rules::LINE_MIN_CONTRAST );
		}

		return $count;
	}

	/**
	 * The names measured below a contrast on a ground; an unmeasurable name or ground cannot be checked, so it is never faint.
	 *
	 * @since 0.1.0
	 * @param string[] $names  Token names.
	 * @param string   $ground Token name of the ground.
	 * @param float    $min    Minimum contrast.
	 * @return string[]
	 */
	public function faint( array $names, string $ground, float $min ): array {
		$faint = array();

		if ( ! isset( $this->colors[ $ground ] ) ) {
			return $faint;
		}

		foreach ( $names as $name ) {
			if ( isset( $this->colors[ $name ] ) && $this->ratio( $name, $ground ) < $min ) {
				$faint[] = $name;
			}
		}

		return $faint;
	}

	/**
	 * Contrast between two tokens, 0 when either cannot be measured.
	 *
	 * @since 0.1.0
	 * @param string $a Token name.
	 * @param string $b Token name.
	 * @return float
	 */
	public function ratio( string $a, string $b ): float {
		$known = isset( $this->colors[ $a ], $this->colors[ $b ] );

		return $known ? Beaver_Canvas_Color::contrast( $this->colors[ $a ], $this->colors[ $b ] ) : 0.0;
	}
}
