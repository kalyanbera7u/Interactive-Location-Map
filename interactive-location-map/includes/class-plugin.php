<?php
/**
 * Main plugin loader.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Plugin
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
		$this->load_dependencies();
		$this->hooks();
	}

	/**
	 * Include plugin files that do not require Elementor widget classes.
	 *
	 * @return void
	 */
	private function load_dependencies() {
		require_once KBILM_PATH . 'includes/class-security.php';
		require_once KBILM_PATH . 'includes/class-assets.php';
		require_once KBILM_PATH . 'includes/class-admin-settings.php';
		require_once KBILM_PATH . 'includes/class-location-post-type.php';
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	private function hooks() {
		Location_Post_Type::instance();
		Assets::instance();
		Admin_Settings::instance();
		$this->maybe_upgrade();

		if ( did_action( 'elementor/loaded' ) && class_exists( '\\Elementor\\Plugin' ) ) {
			add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_category' ) );

			// Elementor 3.5+.
			add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );

			// Backward compatibility for older Elementor versions.
			add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_widgets' ) );
		}
	}

	/**
	 * Run lightweight version upgrade tasks.
	 *
	 * @return void
	 */
	private function maybe_upgrade() {
		$stored_version = get_option( 'kbilm_version' );
		$current        = defined( 'KBILM_VERSION' ) ? KBILM_VERSION : '1.0.10';

		if ( $stored_version === $current ) {
			return;
		}

		Location_Post_Type::maybe_create_default_fields();
		update_option( 'kbilm_version', $current );
		flush_rewrite_rules( false );
	}

	/**
	 * Add custom Elementor category.
	 *
	 * @param object $elements_manager Elementor elements manager.
	 * @return void
	 */
	public function register_widget_category( $elements_manager ) {
		if ( ! is_object( $elements_manager ) || ! method_exists( $elements_manager, 'add_category' ) ) {
			return;
		}

		$elements_manager->add_category(
			'interactive-location-map-category',
			array(
				'title' => esc_html__( 'Custom Map Widgets', 'interactive-location-map' ),
				'icon'  => 'fa fa-map-marker',
			),
			1
		);
	}

	/**
	 * Register Elementor widgets.
	 *
	 * @param object|null $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager = null ) {
		if ( ! class_exists( '\\Elementor\\Widget_Base' ) ) {
			return;
		}

		require_once KBILM_PATH . 'widgets/class-location-map-widget.php';

		if ( null === $widgets_manager && class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->widgets_manager ) ) {
			$widgets_manager = \Elementor\Plugin::$instance->widgets_manager;
		}

		if ( ! is_object( $widgets_manager ) ) {
			return;
		}

		$widget = new \KBInteractiveLocationMap\Widgets\Location_Map_Widget();

		if ( method_exists( $widgets_manager, 'register' ) ) {
			$widgets_manager->register( $widget );
			return;
		}

		if ( method_exists( $widgets_manager, 'register_widget_type' ) ) {
			$widgets_manager->register_widget_type( $widget );
		}
	}
}
