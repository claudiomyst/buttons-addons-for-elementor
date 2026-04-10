<?php
/**
 * Plugin Name: Buttons Addons for Elementor
 * Description: Enhance Elementor with advanced button styles and icon size controls.
 * Plugin URI:  https://in9ti.com
 * Version:     1.0.0
 * Author:      in9ti.com
 * Author URI:  https://in9ti.com
 * Text Domain: buttons-addons
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'BUTTONS_ADDONS_VERSION', '1.0.0' );
define( 'BUTTONS_ADDONS_FILE', __FILE__ );
define( 'BUTTONS_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'BUTTONS_ADDONS_URL', plugin_dir_url( __FILE__ ) );


/**
 * Initialize the plugin after Elementor is loaded.
 */
function buttons_addons_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'buttons_addons_fail_load' );
		return;
	}

	require_once BUTTONS_ADDONS_PATH . 'includes/plugin.php';
	\ButtonsAddons\Plugin::instance();
}
add_action( 'plugins_loaded', 'buttons_addons_init' );


/**
 * Load plugin textdomain.
 */
function buttons_addons_load_textdomain() {
	load_plugin_textdomain( 'buttons-addons', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'buttons_addons_load_textdomain' );


/**
 * Notice requires Elementor
 * @return void
 */
function buttons_addons_fail_load() {
	$message = sprintf(
		/* translators: %s: Plugin name */
		esc_html__( '"%s" requires Elementor to be installed and activated.', 'buttons-addons' ),
		'<strong>' . esc_html__( 'Buttons Addons for Elementor', 'buttons-addons' ) . '</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', $message );
}
