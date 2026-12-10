<?php
/**
 * Beaver Builder Canvas bootstrap.
 *
 * A thin loader: behavior lives in single-purpose files under inc/. The theme
 * deliberately never defines FL_THEME_VERSION — that constant is how Beaver
 * Themer and the builder recognize bb-theme, and claiming it would load
 * bb-theme's Themer shim and drop the builder's button defaults.
 *
 * @package Beaver_Canvas
 */

defined( 'ABSPATH' ) || exit;

define( 'BEAVER_CANVAS_VERSION', '0.2.0-demo' );
define( 'BEAVER_CANVAS_DIR', get_template_directory() );
define( 'BEAVER_CANVAS_URI', get_template_directory_uri() );

require BEAVER_CANVAS_DIR . '/inc/setup.php';
require BEAVER_CANVAS_DIR . '/inc/template-tags.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-hooks.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-compat-fl.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-themer.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-themer-part-positions.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-chrome.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-global-styles.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-design-system.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-color.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-design-tokens.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-design-fonts.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-color-palette.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-color-rules.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-color-inference.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-styles.php';
require BEAVER_CANVAS_DIR . '/inc/class-beaver-canvas-customizer.php';

Beaver_Canvas_Compat_FL::init();
Beaver_Canvas_Themer::init();
Beaver_Canvas_Themer_Part_Positions::init();
Beaver_Canvas_Chrome::init();
Beaver_Canvas_Design_System::init();
Beaver_Canvas_Styles::init();
Beaver_Canvas_Design_Fonts::init();
Beaver_Canvas_Customizer::init();
