<?php
/**
 * Plugin Name: Interactive Location Map for Elementor
 * Description: A custom Elementor widget for displaying interactive location maps using Leaflet and OpenStreetMap with flexible listing layouts, filters, live search, popups, carousel listings, and custom markers.
 * Version: 1.0.0
 * Author: Kalyan Bera
 * Author URI: https://github.com/kalyanbera7u
 * Text Domain: interactive-location-map
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Elementor tested up to: 3.29.0
 *
 * @package KBInteractiveLocationMap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KBILM_VERSION' ) ) {
	define( 'KBILM_VERSION', '1.0.10' );
}
if ( ! defined( 'KBILM_FILE' ) ) {
	define( 'KBILM_FILE', __FILE__ );
}
if ( ! defined( 'KBILM_PATH' ) ) {
	define( 'KBILM_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'KBILM_URL' ) ) {
	define( 'KBILM_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'KBILM_BASENAME' ) ) {
	define( 'KBILM_BASENAME', plugin_basename( __FILE__ ) );
}
if ( ! defined( 'KBILM_TEXT_DOMAIN' ) ) {
	define( 'KBILM_TEXT_DOMAIN', 'interactive-location-map' );
}
if ( ! defined( 'KBILM_MIN_PHP_VERSION' ) ) {
	define( 'KBILM_MIN_PHP_VERSION', '7.4' );
}
if ( ! defined( 'KBILM_MIN_WP_VERSION' ) ) {
	define( 'KBILM_MIN_WP_VERSION', '6.0' );
}

require_once KBILM_PATH . 'includes/class-activator.php';
require_once KBILM_PATH . 'includes/class-deactivator.php';

register_activation_hook( __FILE__, array( '\\KBInteractiveLocationMap\\Includes\\Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( '\\KBInteractiveLocationMap\\Includes\\Deactivator', 'deactivate' ) );

if ( ! function_exists( 'kbilm_load_textdomain' ) ) {
	/**
	 * Load the plugin text domain.
	 *
	 * @return void
	 */
	function kbilm_load_textdomain() {
		load_plugin_textdomain( KBILM_TEXT_DOMAIN, false, dirname( KBILM_BASENAME ) . '/languages' );
	}
}
add_action( 'plugins_loaded', 'kbilm_load_textdomain' );

if ( ! function_exists( 'kbilm_admin_notice' ) ) {
	/**
	 * Display an admin notice.
	 *
	 * @param string $message Notice message.
	 * @return void
	 */
	function kbilm_admin_notice( $message ) {
		add_action(
			'admin_notices',
			static function () use ( $message ) {
				printf(
					'<div class="notice notice-warning"><p>%s</p></div>',
					esc_html( $message )
				);
			}
		);
	}
}

if ( ! function_exists( 'kbilm_init_plugin' ) ) {
	/**
	 * Initialize plugin after WordPress and plugins are loaded.
	 *
	 * @return void
	 */
	function kbilm_init_plugin() {
		if ( version_compare( PHP_VERSION, KBILM_MIN_PHP_VERSION, '<' ) ) {
			kbilm_admin_notice( sprintf( /* translators: %s: PHP version. */ __( 'Interactive Location Map for Elementor requires PHP %s or higher.', 'interactive-location-map' ), KBILM_MIN_PHP_VERSION ) );
			return;
		}

		if ( version_compare( get_bloginfo( 'version' ), KBILM_MIN_WP_VERSION, '<' ) ) {
			kbilm_admin_notice( sprintf( /* translators: %s: WordPress version. */ __( 'Interactive Location Map for Elementor requires WordPress %s or higher.', 'interactive-location-map' ), KBILM_MIN_WP_VERSION ) );
			return;
		}

		if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
			kbilm_admin_notice( __( 'Interactive Location Map for Elementor requires Elementor to be installed and active for the Elementor widget. Location posts and settings remain available.', 'interactive-location-map' ) );
		}

		require_once KBILM_PATH . 'includes/class-plugin.php';
		\KBInteractiveLocationMap\Includes\Plugin::instance();
	}
}
add_action( 'plugins_loaded', 'kbilm_init_plugin', 20 );
