<?php
/**
 * Location custom post type, taxonomy, dynamic field builder, and meta boxes.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Location CPT and manages ACF-style dynamic fields.
 */
class Location_Post_Type {

	const POST_TYPE    = 'ilm_location';
	const TAXONOMY     = 'ilm_location_category';
	const FIELD_OPTION = 'kbilm_location_fields';
	const META_PREFIX  = '_kbilm_';

	/**
	 * Singleton instance.
	 *
	 * @var Location_Post_Type|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Location_Post_Type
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
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'save_fields' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_location_meta' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
	}

	/**
	 * Register CPT and taxonomy.
	 *
	 * @return void
	 */
	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'               => esc_html__( 'Locations', 'interactive-location-map' ),
					'singular_name'      => esc_html__( 'Location', 'interactive-location-map' ),
					'menu_name'          => esc_html__( 'Map Locations', 'interactive-location-map' ),
					'add_new'            => esc_html__( 'Add New', 'interactive-location-map' ),
					'add_new_item'       => esc_html__( 'Add New Location', 'interactive-location-map' ),
					'edit_item'          => esc_html__( 'Edit Location', 'interactive-location-map' ),
					'new_item'           => esc_html__( 'New Location', 'interactive-location-map' ),
					'view_item'          => esc_html__( 'View Location', 'interactive-location-map' ),
					'search_items'       => esc_html__( 'Search Locations', 'interactive-location-map' ),
					'not_found'          => esc_html__( 'No locations found.', 'interactive-location-map' ),
					'not_found_in_trash' => esc_html__( 'No locations found in Trash.', 'interactive-location-map' ),
				),
				'public'              => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => true,
				'show_in_nav_menus'   => true,
				'menu_icon'           => 'dashicons-location-alt',
				'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields', 'page-attributes' ),
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'has_archive'         => true,
				'rewrite'             => array(
					'slug'       => 'locations',
					'with_front' => false,
				),
				'exclude_from_search' => false,
				'publicly_queryable'  => true,
				'show_in_rest'        => true,
			)
		);

		// Allow the single Location detail page to be designed with Elementor.
		add_post_type_support( self::POST_TYPE, 'elementor' );

		register_taxonomy(
			self::TAXONOMY,
			array( self::POST_TYPE ),
			array(
				'labels'            => array(
					'name'          => esc_html__( 'Location Categories', 'interactive-location-map' ),
					'singular_name' => esc_html__( 'Location Category', 'interactive-location-map' ),
					'menu_name'     => esc_html__( 'Categories', 'interactive-location-map' ),
					'edit_item'     => esc_html__( 'Edit Location Category', 'interactive-location-map' ),
					'add_new_item'  => esc_html__( 'Add New Location Category', 'interactive-location-map' ),
					'search_items'  => esc_html__( 'Search Location Categories', 'interactive-location-map' ),
				),
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'hierarchical'      => true,
				'rewrite'           => array(
					'slug'       => 'location-category',
					'with_front' => false,
				),
				'show_in_rest'      => true,
			)
		);
	}

	/**
	 * Available dynamic field types. Kept simple like the reference Team Showcase field builder.
	 *
	 * @return array
	 */
	public static function field_types() {
		return array(
			'text'     => esc_html__( 'Text', 'interactive-location-map' ),
			'email'    => esc_html__( 'Email', 'interactive-location-map' ),
			'url'      => esc_html__( 'URL', 'interactive-location-map' ),
			'number'   => esc_html__( 'Number', 'interactive-location-map' ),
			'textarea' => esc_html__( 'Textarea', 'interactive-location-map' ),
			'wysiwyg'  => esc_html__( 'WYSIWYG Editor', 'interactive-location-map' ),
			'date'     => esc_html__( 'Date', 'interactive-location-map' ),
			'image'    => esc_html__( 'Image', 'interactive-location-map' ),
		);
	}

	/**
	 * Create default fields if none exist.
	 *
	 * @return void
	 */
	public static function maybe_create_default_fields() {
		if ( get_option( self::FIELD_OPTION ) ) {
			return;
		}

		update_option(
			self::FIELD_OPTION,
			array(
				array( 'label' => 'Address', 'key' => 'address', 'type' => 'textarea' ),
				array( 'label' => 'Latitude', 'key' => 'latitude', 'type' => 'number' ),
				array( 'label' => 'Longitude', 'key' => 'longitude', 'type' => 'number' ),
				array( 'label' => 'Phone', 'key' => 'phone', 'type' => 'text' ),
				array( 'label' => 'Email', 'key' => 'email', 'type' => 'email' ),
				array( 'label' => 'Website URL', 'key' => 'website_url', 'type' => 'url' ),
				array( 'label' => 'Button Text', 'key' => 'button_text', 'type' => 'text' ),
				array( 'label' => 'Button URL', 'key' => 'button_url', 'type' => 'url' ),
				array( 'label' => 'Short Description', 'key' => 'description', 'type' => 'textarea' ),
				array( 'label' => 'Marker Image', 'key' => 'marker_image', 'type' => 'image' ),
			)
		);
	}

	/**
	 * Backward-compatible default field list.
	 *
	 * @return array
	 */
	public static function default_fields() {
		self::maybe_create_default_fields();
		return self::get_fields();
	}

	/**
	 * Get normalized field definitions.
	 *
	 * @return array
	 */
	public static function get_fields() {
		self::maybe_create_default_fields();

		$fields = get_option( self::FIELD_OPTION, array() );
		$fields = is_array( $fields ) ? $fields : array();
		$types  = array_keys( self::field_types() );
		$out    = array();

		foreach ( $fields as $field ) {
			$field = is_array( $field ) ? $field : array();
			$label = isset( $field['label'] ) ? sanitize_text_field( $field['label'] ) : '';
			$key   = isset( $field['key'] ) ? sanitize_key( $field['key'] ) : '';
			$type  = isset( $field['type'] ) ? sanitize_key( $field['type'] ) : 'text';

			if ( ! $label || ! $key ) {
				continue;
			}

			if ( ! in_array( $type, $types, true ) ) {
				$type = 'text';
			}

			$out[] = array(
				'label' => $label,
				'key'   => $key,
				'type'  => $type,
			);
		}

		return $out;
	}

	/**
	 * Add field builder submenu.
	 *
	 * @return void
	 */
	public static function admin_menu() {
		add_submenu_page(
			'edit.php?post_type=' . self::POST_TYPE,
			esc_html__( 'Location Field Builder', 'interactive-location-map' ),
			esc_html__( 'Field Builder', 'interactive-location-map' ),
			'manage_options',
			'kbilm-location-fields',
			array( __CLASS__, 'render_admin_page' )
		);
	}

	/**
	 * Save field builder fields.
	 *
	 * @return void
	 */
	public static function save_fields() {
		if ( empty( $_POST['kbilm_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kbilm_fields_nonce'] ) ), 'kbilm_save_fields' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$labels = isset( $_POST['field_label'] ) && is_array( $_POST['field_label'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['field_label'] ) ) : array();
		$keys   = isset( $_POST['field_key'] ) && is_array( $_POST['field_key'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['field_key'] ) ) : array();
		$types  = isset( $_POST['field_type'] ) && is_array( $_POST['field_type'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['field_type'] ) ) : array();
		$allow  = array_keys( self::field_types() );
		$fields = array();

		foreach ( $labels as $i => $label ) {
			$key  = ! empty( $keys[ $i ] ) ? $keys[ $i ] : sanitize_key( $label );
			$type = isset( $types[ $i ] ) && in_array( $types[ $i ], $allow, true ) ? $types[ $i ] : 'text';

			if ( $label && $key ) {
				$fields[] = array(
					'label' => $label,
					'key'   => $key,
					'type'  => $type,
				);
			}
		}

		update_option( self::FIELD_OPTION, $fields );

		add_action(
			'admin_notices',
			static function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Location fields saved.', 'interactive-location-map' ) . '</p></div>';
			}
		);
	}

	/**
	 * Render field builder page.
	 *
	 * @return void
	 */
	public static function render_admin_page() {
		$fields = self::get_fields();
		$types  = self::field_types();
		?>
		<div class="wrap kbilm-fields-page">
			<h1><?php esc_html_e( 'Location Field Builder', 'interactive-location-map' ); ?></h1>
			<p><?php esc_html_e( 'Create ACF-style custom fields. These fields automatically appear in every Map Location edit screen. Use the WordPress title field as the Location Name, and assign categories from the Location Categories box.', 'interactive-location-map' ); ?></p>
			<p class="description"><?php esc_html_e( 'Important: Latitude and Longitude are needed for a location marker to appear on the map. You can rename or remove fields, but locations without latitude/longitude will be skipped by the map.', 'interactive-location-map' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'kbilm_save_fields', 'kbilm_fields_nonce' ); ?>
				<table class="widefat striped" id="kbilm-fields-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Label', 'interactive-location-map' ); ?></th>
							<th><?php esc_html_e( 'Key', 'interactive-location-map' ); ?></th>
							<th><?php esc_html_e( 'Type', 'interactive-location-map' ); ?></th>
							<th><?php esc_html_e( 'Action', 'interactive-location-map' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ( $fields as $field ) : ?>
						<tr>
							<td><input class="regular-text kbilm-field-label" name="field_label[]" value="<?php echo esc_attr( $field['label'] ); ?>" /></td>
							<td><input class="regular-text kbilm-field-key" name="field_key[]" value="<?php echo esc_attr( $field['key'] ); ?>" /></td>
							<td>
								<select name="field_type[]">
									<?php foreach ( $types as $key => $label ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $field['type'], $key ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
							<td><button type="button" class="button kbilm-remove-row"><?php esc_html_e( 'Remove', 'interactive-location-map' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<p>
					<button type="button" class="button" id="kbilm-add-field"><?php esc_html_e( 'Add Field', 'interactive-location-map' ); ?></button>
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Fields', 'interactive-location-map' ); ?></button>
				</p>
			</form>
		</div>
		<script>
		(function($){
			function fieldKey(value){ return String(value || '').toLowerCase().replace(/[^a-z0-9]+/g,'_').replace(/^_+|_+$/g,''); }
			var options = <?php echo wp_json_encode( $types ); ?>;
			function typeOptions(){ var html=''; $.each(options,function(k,v){ html += '<option value="'+k+'">'+v+'</option>'; }); return html; }
			$('#kbilm-add-field').on('click', function(){
				$('#kbilm-fields-table tbody').append('<tr><td><input class="regular-text kbilm-field-label" name="field_label[]" /></td><td><input class="regular-text kbilm-field-key" name="field_key[]" /></td><td><select name="field_type[]">'+typeOptions()+'</select></td><td><button type="button" class="button kbilm-remove-row"><?php echo esc_js( __( 'Remove', 'interactive-location-map' ) ); ?></button></td></tr>');
			});
			$(document).on('click','.kbilm-remove-row', function(){ $(this).closest('tr').remove(); });
			$(document).on('blur','.kbilm-field-label', function(){ var row=$(this).closest('tr'); var key=row.find('.kbilm-field-key'); if(!key.val()){ key.val(fieldKey($(this).val())); } });
			$(document).on('input','.kbilm-field-key', function(){ $(this).val(fieldKey($(this).val())); });
		})(jQuery);
		</script>
		<?php
	}

	/**
	 * Add location dynamic fields meta box.
	 *
	 * @return void
	 */
	public static function add_meta_boxes() {
		add_meta_box(
			'kbilm_location_details',
			esc_html__( 'Location Dynamic Fields', 'interactive-location-map' ),
			array( __CLASS__, 'render_meta_box' ),
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render location dynamic fields.
	 *
	 * @param \WP_Post $post Post object.
	 * @return void
	 */
	public static function render_meta_box( $post ) {
		wp_nonce_field( 'kbilm_save_location_meta', 'kbilm_location_meta_nonce' );
		$fields = self::get_fields();
		?>
		<p class="description">
			<?php esc_html_e( 'Use the main WordPress title field as the Location Name. Add normal location page content in the editor or edit the Location with Elementor. Assign categories from the Location Categories box.', 'interactive-location-map' ); ?>
		</p>
		<p><a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . self::POST_TYPE . '&page=kbilm-location-fields' ) ); ?>"><?php esc_html_e( 'Manage Location Fields', 'interactive-location-map' ); ?></a></p>
		<?php if ( empty( $fields ) ) : ?>
			<p><?php esc_html_e( 'No custom location fields found. Please add fields from Map Locations → Field Builder.', 'interactive-location-map' ); ?></p>
			<?php return; ?>
		<?php endif; ?>
		<div class="kbilm-location-fields-wrap">
			<?php foreach ( $fields as $field ) : ?>
				<?php
				$key   = $field['key'];
				$value = get_post_meta( $post->ID, self::META_PREFIX . $key, true );
				?>
				<p class="kbilm-location-field kbilm-location-field-<?php echo esc_attr( sanitize_html_class( $key ) ); ?>">
					<label for="kbilm_field_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $field['label'] ); ?></strong></label><br />
					<?php self::render_meta_input( $field, $value ); ?>
				</p>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render a meta input by type.
	 *
	 * @param array  $field Field definition.
	 * @param string $value Saved value.
	 * @return void
	 */
	private static function render_meta_input( $field, $value ) {
		$key  = isset( $field['key'] ) ? sanitize_key( $field['key'] ) : '';
		$type = isset( $field['type'] ) ? sanitize_key( $field['type'] ) : 'text';
		$name = 'kbilm_location_meta[' . $key . ']';
		$id   = 'kbilm_field_' . $key;

		if ( 'textarea' === $type ) {
			printf(
				'<textarea id="%1$s" name="%2$s" style="width:100%%;min-height:80px">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
			return;
		}

		if ( 'wysiwyg' === $type ) {
			wp_editor(
				$value,
				'kbilm_editor_' . $key,
				array(
					'textarea_name' => $name,
					'textarea_rows' => 6,
					'media_buttons' => true,
				)
			);
			return;
		}

		if ( 'image' === $type ) {
			printf(
				'<span class="kbilm-image-field"><input type="url" id="%1$s" name="%2$s" class="regular-text kbilm-image-url" value="%3$s" placeholder="https://example.com/image.png" /> <button type="button" class="button kbilm-upload-image">%4$s</button></span>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_url( $value ),
				esc_html__( 'Choose Image', 'interactive-location-map' )
			);
			return;
		}

		$html_type = in_array( $type, array( 'email', 'url', 'number', 'date' ), true ) ? $type : 'text';
		printf(
			'<input id="%1$s" name="%2$s" type="%3$s" style="width:100%%" value="%4$s" />',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( $html_type ),
			esc_attr( $value )
		);
	}

	/**
	 * Save location meta values.
	 *
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post Post object.
	 * @return void
	 */
	public static function save_location_meta( $post_id, $post ) {
		if ( empty( $_POST['kbilm_location_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kbilm_location_meta_nonce'] ) ), 'kbilm_save_location_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! $post || self::POST_TYPE !== $post->post_type || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$meta = isset( $_POST['kbilm_location_meta'] ) && is_array( $_POST['kbilm_location_meta'] ) ? wp_unslash( $_POST['kbilm_location_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		foreach ( self::get_fields() as $field ) {
			$key   = $field['key'];
			$raw   = isset( $meta[ $key ] ) ? $meta[ $key ] : '';
			$value = self::sanitize_meta_value( $raw, $field['type'] );

			if ( '' === $value ) {
				delete_post_meta( $post_id, self::META_PREFIX . $key );
			} else {
				update_post_meta( $post_id, self::META_PREFIX . $key, $value );
			}
		}
	}

	/**
	 * Sanitize a field value.
	 *
	 * @param mixed  $value Raw value.
	 * @param string $type Field type.
	 * @return string
	 */
	private static function sanitize_meta_value( $value, $type ) {
		$value = is_scalar( $value ) ? (string) $value : '';

		switch ( $type ) {
			case 'email':
				return sanitize_email( $value );
			case 'url':
			case 'image':
				return esc_url_raw( $value );
			case 'number':
				return is_numeric( $value ) ? (string) (float) $value : '';
			case 'textarea':
			case 'wysiwyg':
				return wp_kses_post( $value );
			case 'date':
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Admin assets for location edit screens and field builder.
	 *
	 * @param string $hook Hook suffix.
	 * @return void
	 */
	public static function admin_assets( $hook ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || self::POST_TYPE !== $screen->post_type ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( 'jquery' );
		wp_add_inline_script(
			'jquery',
			"jQuery(function($){\n" .
			"  $(document).on('click','.kbilm-upload-image',function(e){ e.preventDefault(); var input=$(this).siblings('.kbilm-image-url'); var frame=wp.media({title:'Select image', multiple:false, library:{type:'image'}}); frame.on('select',function(){ var attachment=frame.state().get('selection').first().toJSON(); input.val(attachment.url); }); frame.open(); });\n" .
			"});"
		);
		add_action( 'admin_head', array( __CLASS__, 'admin_inline_css' ) );
	}

	/**
	 * Admin inline CSS.
	 *
	 * @return void
	 */
	public static function admin_inline_css() {
		echo '<style>.kbilm-fields-page .regular-text{max-width:260px}.kbilm-location-fields-wrap p{margin:0 0 18px}.kbilm-image-field{display:flex;gap:8px;align-items:center;max-width:760px}.kbilm-location-fields-wrap input.regular-text,.kbilm-location-fields-wrap input[type=text],.kbilm-location-fields-wrap input[type=email],.kbilm-location-fields-wrap input[type=url],.kbilm-location-fields-wrap input[type=number],.kbilm-location-fields-wrap input[type=date]{max-width:760px}.kbilm-fields-page .description{color:#646970}</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
