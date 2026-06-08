<?php
/**
 * Asset registration.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers frontend assets without globally enqueueing them.
 */
class Assets {

	/**
	 * Singleton instance.
	 *
	 * @var Assets|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Assets
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Register assets. Elementor enqueues these only when the widget is used.
	 *
	 * @return void
	 */
	public function register_assets() {
		$version = defined( 'KBILM_VERSION' ) ? KBILM_VERSION : '1.0.0';

		wp_register_style(
			'leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			array(),
			'1.9.4'
		);

		wp_register_script(
			'leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			array(),
			'1.9.4',
			true
		);

		wp_register_style(
			'kbilm-location-map',
			KBILM_URL . 'assets/css/location-map.css',
			array( 'leaflet' ),
			$version
		);

		wp_register_script(
			'kbilm-location-map',
			KBILM_URL . 'assets/js/location-map.js',
			array( 'jquery', 'leaflet' ),
			$version,
			true
		);
	}
}
