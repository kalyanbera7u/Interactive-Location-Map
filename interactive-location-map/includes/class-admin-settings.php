<?php
/**
 * Admin settings page.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight plugin settings.
 */
class Admin_Settings {

	/**
	 * Singleton instance.
	 *
	 * @var Admin_Settings|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Admin_Settings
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
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Add settings page.
	 *
	 * @return void
	 */
	public function add_settings_page() {
		add_options_page(
			esc_html__( 'Interactive Location Map', 'interactive-location-map' ),
			esc_html__( 'Interactive Location Map', 'interactive-location-map' ),
			'manage_options',
			'interactive-location-map',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register settings.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'kbilm_settings_group',
			'kbilm_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(
					'delete_data_on_uninstall' => 'no',
				),
			)
		);

		add_settings_section(
			'kbilm_general_section',
			esc_html__( 'General Settings', 'interactive-location-map' ),
			'__return_false',
			'interactive-location-map'
		);

		add_settings_field(
			'delete_data_on_uninstall',
			esc_html__( 'Remove plugin options on uninstall', 'interactive-location-map' ),
			array( $this, 'render_delete_option_field' ),
			'interactive-location-map',
			'kbilm_general_section'
		);
	}

	/**
	 * Sanitize settings.
	 *
	 * @param array $input Raw settings.
	 * @return array
	 */
	public function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();

		return array(
			'delete_data_on_uninstall' => isset( $input['delete_data_on_uninstall'] ) && 'yes' === $input['delete_data_on_uninstall'] ? 'yes' : 'no',
		);
	}

	/**
	 * Render checkbox field.
	 *
	 * @return void
	 */
	public function render_delete_option_field() {
		$options = get_option( 'kbilm_settings', array( 'delete_data_on_uninstall' => 'no' ) );
		$value   = isset( $options['delete_data_on_uninstall'] ) ? $options['delete_data_on_uninstall'] : 'no';
		?>
		<label>
			<input type="checkbox" name="kbilm_settings[delete_data_on_uninstall]" value="yes" <?php checked( $value, 'yes' ); ?> />
			<?php esc_html_e( 'Delete plugin options and field settings when the plugin is uninstalled. Location posts are never deleted by this plugin.', 'interactive-location-map' ); ?>
		</label>
		<?php
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Interactive Location Map for Elementor', 'interactive-location-map' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'kbilm_settings_group' );
				do_settings_sections( 'interactive-location-map' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
