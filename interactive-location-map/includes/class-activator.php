<?php
/**
 * Activation routines.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin activator.
 */
class Activator {

	/**
	 * Run activation tasks.
	 *
	 * @return void
	 */
	public static function activate() {
		if ( ! get_option( 'kbilm_settings' ) ) {
			add_option(
				'kbilm_settings',
				array(
					'delete_data_on_uninstall' => 'no',
				)
			);
		}

		require_once KBILM_PATH . 'includes/class-location-post-type.php';
		Location_Post_Type::maybe_create_default_fields();
		Location_Post_Type::register();

		update_option( 'kbilm_version', defined( 'KBILM_VERSION' ) ? KBILM_VERSION : '1.0.10' );
		flush_rewrite_rules();
	}
}
