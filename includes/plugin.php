<?php
namespace ButtonsAddons;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Plugin class.
 */
class Plugin {

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	private function __construct() {
		// Register Widget Styles
		add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'frontend_styles' ] );

		// Register New Widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        
        // Register Editor styles (for rendering correctly in Editor)
        add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'frontend_styles' ] );
	}

	/**
	 * Enqueue Styles
	 */
	public function frontend_styles() {
		wp_enqueue_style( 'advanced-button-style', BUTTONS_ADDONS_URL . 'assets/css/advanced-button.min.css', [], BUTTONS_ADDONS_VERSION );
	}

	/**
	 * Register Widgets
	 *
	 * Load widgets files and register new Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		// Include Widget files
		require_once BUTTONS_ADDONS_PATH . 'includes/widgets/advanced-button.php';

		// Register widget
		$widgets_manager->register( new \ButtonsAddons\Widgets\Advanced_Button() );
	}
}
