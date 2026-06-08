<?php
/**
 * Elementor widget.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;
use KBInteractiveLocationMap\Includes\Security;
use KBInteractiveLocationMap\Includes\Location_Post_Type;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Interactive Location Map widget.
 */
class Location_Map_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'interactive_location_map';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Interactive Location Map', 'interactive-location-map' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-google-maps';
	}

	/**
	 * Widget category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'interactive-location-map-category' );
	}

	/**
	 * Widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'map', 'leaflet', 'location', 'openstreetmap', 'listing', 'store' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'leaflet', 'kbilm-location-map' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'leaflet', 'kbilm-location-map' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->register_map_controls();
		$this->register_location_source_controls();
		$this->register_listing_controls();
		$this->register_carousel_controls();
		$this->register_search_filter_controls();
		$this->register_marker_controls();
		$this->register_popup_controls();
		$this->register_card_controls();
		$this->register_button_controls();
		$this->register_style_controls();
	}

	/**
	 * Map controls.
	 *
	 * @return void
	 */
	private function register_map_controls() {
		$this->start_controls_section(
			'section_map_settings',
			array(
				'label' => esc_html__( 'Map Settings', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'map_height',
			array(
				'label'      => esc_html__( 'Map Height', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 1200,
					),
					'vh' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'    => array(
					'size' => 520,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-widget' => '--ilm-map-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ilm-map'    => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'map_zoom',
			array(
				'label'       => esc_html__( 'Zoom', 'interactive-location-map' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array(
					'px' => array(
						'min'  => 1,
						'max'  => 20,
						'step' => 1,
					),
				),
				'default'     => array(
					'size' => 10,
				),
				'description' => esc_html__( 'Works like Elementor Google Maps zoom. Increase the value to zoom in, decrease it to zoom out.', 'interactive-location-map' ),
			)
		);

		$this->add_control(
			'auto_center_zoom_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Map center is calculated automatically from valid location markers. The Zoom option controls the starting zoom level. If Auto Fit Bounds is enabled, it may zoom out to keep all visible markers inside the map.', 'interactive-location-map' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->add_control(
			'scroll_zoom',
			array(
				'label'        => esc_html__( 'Mouse Wheel / Trackpad Zoom', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-location-map' ),
				'label_off'    => esc_html__( 'No', 'interactive-location-map' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'map_dragging',
			array(
				'label'        => esc_html__( 'Dragging', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'zoom_control',
			array(
				'label'        => esc_html__( 'Show Map Zoom Buttons', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'auto_fit_bounds',
			array(
				'label'        => esc_html__( 'Auto Fit Bounds', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tile_preset',
			array(
				'label'   => esc_html__( 'Tile Layer Preset', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default_osm',
				'options' => array(
					'default_osm'  => esc_html__( 'Default OpenStreetMap', 'interactive-location-map' ),
					'light'        => esc_html__( 'Light Map', 'interactive-location-map' ),
					'dark'         => esc_html__( 'Dark Map', 'interactive-location-map' ),
					'grayscale'    => esc_html__( 'Gray Scale Map', 'interactive-location-map' ),
					'humanitarian' => esc_html__( 'Humanitarian Map', 'interactive-location-map' ),
					'custom'       => esc_html__( 'Custom Tile URL', 'interactive-location-map' ),
				),
			)
		);

		$this->add_control(
			'tile_url',
			array(
				'label'       => esc_html__( 'Custom Tile URL', 'interactive-location-map' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
				'placeholder' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
			)
		);

		$this->add_control(
			'tile_attribution',
			array(
				'label'   => esc_html__( 'Tile Attribution', 'interactive-location-map' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '&copy; OpenStreetMap contributors',
			)
		);

		$this->add_control(
			'map_loading_text',
			array(
				'label'   => esc_html__( 'Map Loading Text', 'interactive-location-map' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Loading map...', 'interactive-location-map' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Location source controls.
	 *
	 * @return void
	 */
	private function register_location_source_controls() {
		$this->start_controls_section(
			'section_location_source',
			array(
				'label' => esc_html__( 'Location Source', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'location_source_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => wp_kses_post( __( 'Locations come from <strong>Map Locations</strong> in the WordPress dashboard. Each location is a normal public post, so you can add content, assign categories, and edit its single detail page with Elementor or your theme template. Create fields from <strong>Map Locations → Field Builder</strong>; those fields automatically appear inside each Location edit screen, similar to the attached Team Showcase plugin concept.', 'interactive-location-map' ) ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->add_control(
			'include_location_categories',
			array(
				'label'       => esc_html__( 'Include Categories', 'interactive-location-map' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->get_location_category_options(),
				'description' => esc_html__( 'Leave empty to show all published locations.', 'interactive-location-map' ),
			)
		);

		$this->add_control(
			'locations_per_page',
			array(
				'label'       => esc_html__( 'Maximum Locations', 'interactive-location-map' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 100,
				'min'         => 1,
				'max'         => 500,
				'description' => esc_html__( 'Limit how many published location posts this widget loads.', 'interactive-location-map' ),
			)
		);

		$this->add_control(
			'enable_single_location_links',
			array(
				'label'        => esc_html__( 'Use Single Location Page Links', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'When a location does not have a custom button URL, the card button can link to the Location single detail page.', 'interactive-location-map' ),
			)
		);

		$this->add_control(
			'single_location_button_text',
			array(
				'label'     => esc_html__( 'Single Page Button Text', 'interactive-location-map' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'View Details', 'interactive-location-map' ),
				'condition' => array( 'enable_single_location_links' => 'yes' ),
			)
		);

		$this->add_control(
			'link_location_title',
			array(
				'label'        => esc_html__( 'Link Location Title to Single Page', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'enable_single_location_links' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Listing controls.
	 *
	 * @return void
	 */
	private function register_listing_controls() {
		$this->start_controls_section(
			'section_listing',
			array(
				'label' => esc_html__( 'Listing Display Controls', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'listing_display_type',
			array(
				'label'   => esc_html__( 'Listing Display Type', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'outside_map',
				'options' => array(
					'inside_map'  => esc_html__( 'Inside Map', 'interactive-location-map' ),
					'outside_map' => esc_html__( 'Outside Map', 'interactive-location-map' ),
				),
			)
		);

		$this->add_responsive_control(
			'outside_listing_position',
			array(
				'label'     => esc_html__( 'Listing Position', 'interactive-location-map' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => array(
					'left'  => esc_html__( 'Left of Map', 'interactive-location-map' ),
					'right' => esc_html__( 'Right of Map', 'interactive-location-map' ),
					'above' => esc_html__( 'Above Map', 'interactive-location-map' ),
					'below' => esc_html__( 'Below Map', 'interactive-location-map' ),
				),
				'condition' => array(
					'listing_display_type' => 'outside_map',
				),
			)
		);

		$this->add_responsive_control(
			'inside_listing_position',
			array(
				'label'     => esc_html__( 'Listing Position', 'interactive-location-map' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'top_left',
				'options'   => $this->get_overlay_positions(),
				'condition' => array(
					'listing_display_type' => 'inside_map',
				),
			)
		);

		$this->add_control(
			'listing_direction',
			array(
				'label'   => esc_html__( 'Listing Direction', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'vertical',
				'options' => array(
					'vertical'   => esc_html__( 'Vertical', 'interactive-location-map' ),
					'horizontal' => esc_html__( 'Horizontal', 'interactive-location-map' ),
				),
			)
		);

		$this->add_control(
			'listing_alignment',
			array(
				'label'   => esc_html__( 'Listing Alignment', 'interactive-location-map' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => array(
					'left'    => array( 'title' => esc_html__( 'Left', 'interactive-location-map' ), 'icon' => 'eicon-text-align-left' ),
					'center'  => array( 'title' => esc_html__( 'Center', 'interactive-location-map' ), 'icon' => 'eicon-text-align-center' ),
					'right'   => array( 'title' => esc_html__( 'Right', 'interactive-location-map' ), 'icon' => 'eicon-text-align-right' ),
					'stretch' => array( 'title' => esc_html__( 'Stretch', 'interactive-location-map' ), 'icon' => 'eicon-text-align-justify' ),
				),
			)
		);

		$this->add_responsive_control(
			'listing_wrapper_width',
			array(
				'label'      => esc_html__( 'Listing Wrapper Width', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 150, 'max' => 900 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'default'    => array( 'size' => 35, 'unit' => '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-listing-wrap' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'listing_card_width',
			array(
				'label'      => esc_html__( 'Listing Card Width', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 700 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-location-card' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'listing_gap',
			array(
				'label'      => esc_html__( 'Gap Between Cards / Map', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'default'    => array( 'size' => 16, 'unit' => 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-layout'        => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ilm-listing-items' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'map_column_width',
			array(
				'label'      => esc_html__( 'Map Width / Column Ratio', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'default'    => array( 'size' => 65, 'unit' => '%' ),
				'range'      => array( '%' => array( 'min' => 20, 'max' => 90 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-map-wrap' => 'width: {{SIZE}}%;',
				),
			)
		);

		$this->add_control(
			'mobile_layout',
			array(
				'label'   => esc_html__( 'Mobile Layout', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'map_first',
				'options' => array(
					'map_first'           => esc_html__( 'Map First on Mobile', 'interactive-location-map' ),
					'listing_first'       => esc_html__( 'Listing First on Mobile', 'interactive-location-map' ),
					'stack_below_map'     => esc_html__( 'Stack Listing Below Map', 'interactive-location-map' ),
					'stack_above_map'     => esc_html__( 'Stack Listing Above Map', 'interactive-location-map' ),
					'horizontal_scroll'   => esc_html__( 'Enable Horizontal Scroll on Mobile', 'interactive-location-map' ),
					'carousel_mobile_only' => esc_html__( 'Enable Carousel on Mobile Only', 'interactive-location-map' ),
				),
			)
		);

		$this->add_control(
			'listing_view_mode',
			array(
				'label'   => esc_html__( 'Listing View Mode', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'     => esc_html__( 'Grid/List', 'interactive-location-map' ),
					'carousel' => esc_html__( 'Carousel', 'interactive-location-map' ),
				),
			)
		);

		$this->add_control(
			'overlay_scroll',
			array(
				'label'        => esc_html__( 'Scrollable Inside Overlay', 'interactive-location-map' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'listing_display_type' => 'inside_map' ),
			)
		);

		$this->add_responsive_control(
			'overlay_max_height',
			array(
				'label'      => esc_html__( 'Overlay Max Height', 'interactive-location-map' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 100, 'max' => 900 ),
					'vh' => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ilm-listing-overlay' => 'max-height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'listing_display_type' => 'inside_map' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Carousel controls.
	 *
	 * @return void
	 */
	private function register_carousel_controls() {
		$this->start_controls_section(
			'section_carousel',
			array(
				'label'     => esc_html__( 'Owl Carousel Controls', 'interactive-location-map' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => array( 'listing_view_mode' => 'carousel' ),
			)
		);

		$this->add_control( 'carousel_items_desktop', array( 'label' => esc_html__( 'Items Desktop', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 8, 'default' => 3 ) );
		$this->add_control( 'carousel_items_tablet', array( 'label' => esc_html__( 'Items Tablet', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 6, 'default' => 2 ) );
		$this->add_control( 'carousel_items_mobile', array( 'label' => esc_html__( 'Items Mobile', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 3, 'default' => 1 ) );
		$this->add_control( 'carousel_speed', array( 'label' => esc_html__( 'Slide Speed', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 100, 'max' => 5000, 'step' => 50, 'default' => 500 ) );
		$this->add_control( 'carousel_autoplay', array( 'label' => esc_html__( 'Autoplay', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ) );
		$this->add_control( 'carousel_autoplay_speed', array( 'label' => esc_html__( 'Autoplay Speed', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 500, 'max' => 10000, 'step' => 100, 'default' => 3000 ) );
		$this->add_control( 'carousel_loop', array( 'label' => esc_html__( 'Loop', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ) );
		$this->add_control( 'carousel_dots', array( 'label' => esc_html__( 'Dots', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control( 'carousel_arrows', array( 'label' => esc_html__( 'Arrows', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control( 'carousel_center', array( 'label' => esc_html__( 'Center Mode', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ) );
		$this->add_control( 'carousel_margin', array( 'label' => esc_html__( 'Margin Between Items', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 80, 'default' => 16 ) );
		$this->add_control( 'carousel_pause_hover', array( 'label' => esc_html__( 'Pause on Hover', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );

		$this->add_control(
			'arrow_heading',
			array(
				'label'     => esc_html__( 'Carousel Arrow Controls', 'interactive-location-map' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control( 'arrow_icon_type', array( 'label' => esc_html__( 'Arrow Icon Type', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'elementor_icon', 'options' => array( 'elementor_icon' => esc_html__( 'Elementor Icon', 'interactive-location-map' ), 'custom_svg' => esc_html__( 'Uploaded SVG Icon', 'interactive-location-map' ), 'custom_image' => esc_html__( 'Custom Image', 'interactive-location-map' ) ) ) );
		$this->add_control( 'prev_arrow_icon', array( 'label' => esc_html__( 'Previous Arrow Icon', 'interactive-location-map' ), 'type' => $this->icons_control_type(), 'default' => array( 'value' => 'fas fa-chevron-left', 'library' => 'fa-solid' ), 'condition' => array( 'arrow_icon_type' => 'elementor_icon' ) ) );
		$this->add_control( 'next_arrow_icon', array( 'label' => esc_html__( 'Next Arrow Icon', 'interactive-location-map' ), 'type' => $this->icons_control_type(), 'default' => array( 'value' => 'fas fa-chevron-right', 'library' => 'fa-solid' ), 'condition' => array( 'arrow_icon_type' => 'elementor_icon' ) ) );
		$this->add_control( 'prev_arrow_svg', array( 'label' => esc_html__( 'Previous Arrow SVG', 'interactive-location-map' ), 'type' => Controls_Manager::TEXTAREA, 'condition' => array( 'arrow_icon_type' => 'custom_svg' ) ) );
		$this->add_control( 'next_arrow_svg', array( 'label' => esc_html__( 'Next Arrow SVG', 'interactive-location-map' ), 'type' => Controls_Manager::TEXTAREA, 'condition' => array( 'arrow_icon_type' => 'custom_svg' ) ) );
		$this->add_control( 'prev_arrow_image', array( 'label' => esc_html__( 'Previous Arrow Image', 'interactive-location-map' ), 'type' => Controls_Manager::MEDIA, 'condition' => array( 'arrow_icon_type' => 'custom_image' ) ) );
		$this->add_control( 'next_arrow_image', array( 'label' => esc_html__( 'Next Arrow Image', 'interactive-location-map' ), 'type' => Controls_Manager::MEDIA, 'condition' => array( 'arrow_icon_type' => 'custom_image' ) ) );
		$this->add_control( 'arrow_position', array( 'label' => esc_html__( 'Arrow Position', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'inside_carousel', 'options' => array( 'inside_carousel' => esc_html__( 'Inside carousel', 'interactive-location-map' ), 'outside_carousel' => esc_html__( 'Outside carousel', 'interactive-location-map' ), 'top_left' => esc_html__( 'Top left', 'interactive-location-map' ), 'top_center' => esc_html__( 'Top center', 'interactive-location-map' ), 'top_right' => esc_html__( 'Top right', 'interactive-location-map' ), 'middle_lr' => esc_html__( 'Middle left/right', 'interactive-location-map' ), 'bottom_left' => esc_html__( 'Bottom left', 'interactive-location-map' ), 'bottom_center' => esc_html__( 'Bottom center', 'interactive-location-map' ), 'bottom_right' => esc_html__( 'Bottom right', 'interactive-location-map' ), 'custom' => esc_html__( 'Custom position', 'interactive-location-map' ) ) ) );
		$this->add_responsive_control( 'prev_arrow_custom_position', array( 'label' => esc_html__( 'Previous Arrow Top/Right/Bottom/Left', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .ilm-arrow-custom .owl-nav .owl-prev, {{WRAPPER}} .ilm-arrow-custom .ilm-prev' => 'position:absolute; top: {{TOP}}{{UNIT}}; right: {{RIGHT}}{{UNIT}}; bottom: {{BOTTOM}}{{UNIT}}; left: {{LEFT}}{{UNIT}};' ), 'condition' => array( 'arrow_position' => 'custom' ) ) );
		$this->add_responsive_control( 'next_arrow_custom_position', array( 'label' => esc_html__( 'Next Arrow Top/Right/Bottom/Left', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .ilm-arrow-custom .owl-nav .owl-next, {{WRAPPER}} .ilm-arrow-custom .ilm-next' => 'position:absolute; top: {{TOP}}{{UNIT}}; right: {{RIGHT}}{{UNIT}}; bottom: {{BOTTOM}}{{UNIT}}; left: {{LEFT}}{{UNIT}};' ), 'condition' => array( 'arrow_position' => 'custom' ) ) );

		$this->add_responsive_control( 'arrow_size', array( 'label' => esc_html__( 'Arrow Size', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 12, 'max' => 80 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-carousel-fallback-arrow' => 'font-size: {{SIZE}}{{UNIT}}; width: calc({{SIZE}}{{UNIT}} + 22px); height: calc({{SIZE}}{{UNIT}} + 22px);' ) ) );
		$this->add_control( 'arrow_color', array( 'label' => esc_html__( 'Arrow Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-widget .owl-nav button svg, {{WRAPPER}} .ilm-carousel-fallback-arrow' => 'color: {{VALUE}}; fill: {{VALUE}};' ) ) );
		$this->add_control( 'arrow_hover_color', array( 'label' => esc_html__( 'Arrow Hover Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button:hover, {{WRAPPER}} .ilm-widget .owl-nav button:hover svg, {{WRAPPER}} .ilm-carousel-fallback-arrow:hover' => 'color: {{VALUE}}; fill: {{VALUE}};' ) ) );
		$this->add_control( 'arrow_background', array( 'label' => esc_html__( 'Arrow Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-carousel-fallback-arrow' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'arrow_hover_background', array( 'label' => esc_html__( 'Arrow Hover Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button:hover, {{WRAPPER}} .ilm-carousel-fallback-arrow:hover' => 'background: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'arrow_border', 'selector' => '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-carousel-fallback-arrow' ) );
		$this->add_responsive_control( 'arrow_radius', array( 'label' => esc_html__( 'Arrow Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-carousel-fallback-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'arrow_shadow', 'selector' => '{{WRAPPER}} .ilm-widget .owl-nav button, {{WRAPPER}} .ilm-carousel-fallback-arrow' ) );
		$this->add_responsive_control( 'arrow_z_index', array( 'label' => esc_html__( 'Custom Z-index', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'selectors' => array( '{{WRAPPER}} .ilm-widget .owl-nav' => 'z-index: {{VALUE}};' ), 'condition' => array( 'arrow_position' => 'custom' ) ) );

		$this->end_controls_section();
	}

	/**
	 * Search/filter controls.
	 *
	 * @return void
	 */
	private function register_search_filter_controls() {
		$this->start_controls_section(
			'section_search_filter',
			array(
				'label' => esc_html__( 'Search and Filter Controls', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control( 'show_search', array( 'label' => esc_html__( 'Show Search Box', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control( 'search_placeholder', array( 'label' => esc_html__( 'Search Placeholder Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Search locations...', 'interactive-location-map' ), 'condition' => array( 'show_search' => 'yes' ) ) );
		$this->add_control( 'search_display_type', array( 'label' => esc_html__( 'Search Display Type', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'outside_map', 'options' => array( 'outside_map' => esc_html__( 'Outside Map', 'interactive-location-map' ), 'inside_map' => esc_html__( 'Inside Map', 'interactive-location-map' ) ), 'condition' => array( 'show_search' => 'yes' ) ) );
		$this->add_control( 'search_outside_position', array( 'label' => esc_html__( 'Outside Search Placement', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'top_left', 'options' => array( 'top_left' => esc_html__( 'Top Left', 'interactive-location-map' ), 'top_right' => esc_html__( 'Top Right', 'interactive-location-map' ) ), 'condition' => array( 'show_search' => 'yes', 'search_display_type' => 'outside_map' ) ) );
		$this->add_control( 'search_inside_position', array( 'label' => esc_html__( 'Inside Map Search Placement', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'top_left', 'options' => array( 'top_left' => esc_html__( 'Top Left', 'interactive-location-map' ), 'top_right' => esc_html__( 'Top Right', 'interactive-location-map' ), 'bottom_left' => esc_html__( 'Bottom Left', 'interactive-location-map' ), 'bottom_right' => esc_html__( 'Bottom Right', 'interactive-location-map' ) ), 'condition' => array( 'show_search' => 'yes', 'search_display_type' => 'inside_map' ) ) );
		$this->add_control( 'show_search_icon', array( 'label' => esc_html__( 'Show Search Icon', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => array( 'show_search' => 'yes' ) ) );
		$this->add_control( 'search_icon_type', array( 'label' => esc_html__( 'Search Icon Type', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'elementor_icon', 'options' => array( 'elementor_icon' => esc_html__( 'Elementor Icon', 'interactive-location-map' ), 'custom_svg' => esc_html__( 'Custom SVG', 'interactive-location-map' ) ), 'condition' => array( 'show_search' => 'yes', 'show_search_icon' => 'yes' ) ) );
		$this->add_control( 'search_icon', array( 'label' => esc_html__( 'Search Elementor Icon', 'interactive-location-map' ), 'type' => $this->icons_control_type(), 'default' => array( 'value' => 'fas fa-search', 'library' => 'fa-solid' ), 'condition' => array( 'show_search' => 'yes', 'show_search_icon' => 'yes', 'search_icon_type' => 'elementor_icon' ) ) );
		$this->add_control( 'search_icon_svg', array( 'label' => esc_html__( 'Search Custom SVG', 'interactive-location-map' ), 'type' => Controls_Manager::TEXTAREA, 'condition' => array( 'show_search' => 'yes', 'show_search_icon' => 'yes', 'search_icon_type' => 'custom_svg' ) ) );
		$this->add_control( 'no_results_text', array( 'label' => esc_html__( 'No Result Message Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'No locations found.', 'interactive-location-map' ) ) );

		$this->add_control( 'show_category_filter', array( 'label' => esc_html__( 'Show Category Filter', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'separator' => 'before' ) );
		$this->add_control( 'category_filter_layout', array( 'label' => esc_html__( 'Category Filter Layout', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'button_row', 'options' => array( 'button_row' => esc_html__( 'Button Row', 'interactive-location-map' ), 'dropdown' => esc_html__( 'Dropdown', 'interactive-location-map' ) ), 'condition' => array( 'show_category_filter' => 'yes' ) ) );
		$this->add_control( 'all_filter_label', array( 'label' => esc_html__( 'All Filter Label', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'All', 'interactive-location-map' ), 'condition' => array( 'show_category_filter' => 'yes' ) ) );
		$this->add_control( 'dropdown_placeholder', array( 'label' => esc_html__( 'Dropdown Placeholder Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'All Categories', 'interactive-location-map' ), 'condition' => array( 'show_category_filter' => 'yes', 'category_filter_layout' => 'dropdown' ) ) );
		$this->add_control( 'filter_position', array( 'label' => esc_html__( 'Filter Position', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'above_listing', 'options' => array( 'above_listing' => esc_html__( 'Above Listing', 'interactive-location-map' ), 'inside_listing' => esc_html__( 'Inside Listing', 'interactive-location-map' ), 'above_map' => esc_html__( 'Above Map', 'interactive-location-map' ), 'inside_map_overlay' => esc_html__( 'Inside Map Overlay', 'interactive-location-map' ) ), 'condition' => array( 'show_category_filter' => 'yes' ) ) );
		$this->add_control( 'mobile_scrollable_filters', array( 'label' => esc_html__( 'Mobile Scrollable Filters', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => array( 'show_category_filter' => 'yes', 'category_filter_layout' => 'button_row' ) ) );
		$this->add_control( 'filter_alignment', array( 'label' => esc_html__( 'Filter Alignment', 'interactive-location-map' ), 'type' => Controls_Manager::CHOOSE, 'default' => 'left', 'options' => array( 'left' => array( 'title' => esc_html__( 'Left', 'interactive-location-map' ), 'icon' => 'eicon-text-align-left' ), 'center' => array( 'title' => esc_html__( 'Center', 'interactive-location-map' ), 'icon' => 'eicon-text-align-center' ), 'right' => array( 'title' => esc_html__( 'Right', 'interactive-location-map' ), 'icon' => 'eicon-text-align-right' ), 'stretch' => array( 'title' => esc_html__( 'Stretch', 'interactive-location-map' ), 'icon' => 'eicon-text-align-justify' ) ), 'condition' => array( 'show_category_filter' => 'yes' ) ) );
		$this->add_responsive_control( 'filter_spacing', array( 'label' => esc_html__( 'Filter Spacing', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 60 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-controls' => 'gap: {{SIZE}}{{UNIT}}; margin-bottom: {{SIZE}}{{UNIT}};' ), 'condition' => array( 'show_category_filter' => 'yes' ) ) );

		$this->end_controls_section();
	}

	/**
	 * Marker controls.
	 *
	 * @return void
	 */
	private function register_marker_controls() {
		$this->start_controls_section(
			'section_markers',
			array(
				'label' => esc_html__( 'Marker / Pin Design Controls', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control( 'marker_type', array( 'label' => esc_html__( 'Marker Type', 'interactive-location-map' ), 'type' => Controls_Manager::SELECT, 'default' => 'default', 'options' => array( 'default' => esc_html__( 'Default Leaflet Marker', 'interactive-location-map' ), 'custom_image' => esc_html__( 'Custom Image', 'interactive-location-map' ), 'elementor_icon' => esc_html__( 'Elementor Icon', 'interactive-location-map' ), 'custom_svg' => esc_html__( 'Custom SVG', 'interactive-location-map' ) ) ) );
		$this->add_control( 'global_marker_image', array( 'label' => esc_html__( 'Marker Image Upload', 'interactive-location-map' ), 'type' => Controls_Manager::MEDIA, 'condition' => array( 'marker_type' => 'custom_image' ) ) );
		$this->add_control( 'global_marker_icon', array( 'label' => esc_html__( 'Elementor Marker Icon', 'interactive-location-map' ), 'type' => $this->icons_control_type(), 'default' => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ), 'condition' => array( 'marker_type' => 'elementor_icon' ) ) );
		$this->add_control( 'global_marker_svg', array( 'label' => esc_html__( 'Upload SVG Icon', 'interactive-location-map' ), 'type' => Controls_Manager::MEDIA, 'media_types' => array( 'image' ), 'condition' => array( 'marker_type' => 'custom_svg' ), 'description' => esc_html__( 'Upload an SVG from the Media Library. The plugin renders it as a safe image URL instead of raw SVG markup.', 'interactive-location-map' ) ) );
		$this->add_responsive_control( 'marker_width', array( 'label' => esc_html__( 'Marker Width', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'default' => array( 'size' => 34, 'unit' => 'px' ), 'range' => array( 'px' => array( 'min' => 12, 'max' => 120 ) ) ) );
		$this->add_responsive_control( 'marker_height', array( 'label' => esc_html__( 'Marker Height', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'default' => array( 'size' => 42, 'unit' => 'px' ), 'range' => array( 'px' => array( 'min' => 12, 'max' => 120 ) ) ) );
		$this->add_control( 'marker_anchor_x', array( 'label' => esc_html__( 'Marker Anchor X', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'default' => 17 ) );
		$this->add_control( 'marker_anchor_y', array( 'label' => esc_html__( 'Marker Anchor Y', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'default' => 42 ) );
		$this->add_control( 'popup_anchor_x', array( 'label' => esc_html__( 'Popup Anchor X', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'default' => 0 ) );
		$this->add_control( 'popup_anchor_y', array( 'label' => esc_html__( 'Popup Anchor Y', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'default' => -36 ) );
		$this->add_control( 'marker_color', array( 'label' => esc_html__( 'Marker Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-div-marker' => 'color: {{VALUE}}; fill: {{VALUE}};' ) ) );
		$this->add_control( 'marker_background', array( 'label' => esc_html__( 'Marker Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-div-marker-inner' => 'background: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'marker_border', 'selector' => '{{WRAPPER}} .ilm-div-marker-inner' ) );
		$this->add_responsive_control( 'marker_radius', array( 'label' => esc_html__( 'Marker Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-div-marker-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'marker_shadow', 'selector' => '{{WRAPPER}} .ilm-div-marker-inner' ) );
		$this->add_control( 'active_marker_scale', array( 'label' => esc_html__( 'Active Marker Scale', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 2, 'step' => 0.1, 'default' => 1.15 ) );

		$this->add_control( 'category_marker_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => esc_html__( 'Per-location marker images can be managed from each Map Location post using the Marker Image URL field.', 'interactive-location-map' ), 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' ) );

		$this->end_controls_section();
	}

	/**
	 * Popup controls.
	 *
	 * @return void
	 */
	private function register_popup_controls() {
		$this->start_controls_section( 'section_popup', array( 'label' => esc_html__( 'Popup Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'popup_show_title', array( 'label' => esc_html__( 'Show Title', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control(
			'popup_single_page_link',
			array(
				'label'   => esc_html__( 'Single Page Link', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => array(
					'none'         => esc_html__( 'No Single Page Link', 'interactive-location-map' ),
					'title'        => esc_html__( 'Link Title', 'interactive-location-map' ),
					'button'       => esc_html__( 'Show Button', 'interactive-location-map' ),
					'title_button' => esc_html__( 'Link Title + Show Button', 'interactive-location-map' ),
				),
			)
		);
		$this->add_control( 'popup_single_page_button_text', array( 'label' => esc_html__( 'Single Page Button Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'View Details', 'interactive-location-map' ) ) );

		$this->add_control( 'popup_fields_heading', array( 'label' => esc_html__( 'Backend Fields', 'interactive-location-map' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ) );
		$this->add_dynamic_field_visibility_controls( 'popup' );

		$this->add_control( 'popup_show_directions', array( 'label' => esc_html__( 'Show Direction Button', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'separator' => 'before' ) );
		$this->add_control( 'directions_button_text', array( 'label' => esc_html__( 'Direction Button Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Get Directions', 'interactive-location-map' ) ) );
		$this->end_controls_section();
	}


	/**
	 * Card controls.
	 *
	 * @return void
	 */
	private function register_card_controls() {
		$this->start_controls_section( 'section_card', array( 'label' => esc_html__( 'Location Card Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_CONTENT ) );

		$this->add_control( 'card_show_title', array( 'label' => esc_html__( 'Show Title', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->add_control(
			'card_single_page_link',
			array(
				'label'   => esc_html__( 'Single Page Link', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'button',
				'options' => array(
					'none'         => esc_html__( 'No Single Page Link', 'interactive-location-map' ),
					'title'        => esc_html__( 'Link Title', 'interactive-location-map' ),
					'button'       => esc_html__( 'Show Button', 'interactive-location-map' ),
					'title_button' => esc_html__( 'Link Title + Show Button', 'interactive-location-map' ),
				),
			)
		);
		$this->add_control( 'card_single_page_button_text', array( 'label' => esc_html__( 'Single Page Button Text', 'interactive-location-map' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'View Details', 'interactive-location-map' ) ) );
		$this->add_control( 'card_show_button', array( 'label' => esc_html__( 'Show Button', 'interactive-location-map' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'description' => esc_html__( 'Uses Button Text/Button URL fields if filled, otherwise uses the selected single page link button option.', 'interactive-location-map' ) ) );

		$this->add_control( 'card_fields_heading', array( 'label' => esc_html__( 'Backend Fields', 'interactive-location-map' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ) );
		$this->add_dynamic_field_visibility_controls( 'card' );

		$this->end_controls_section();
	}

	/**
	 * Global button content controls.
	 *
	 * @return void
	 */
	private function register_button_controls() {
		$this->start_controls_section(
			'section_button_controls',
			array(
				'label' => esc_html__( 'Button Controls', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'button_icon',
			array(
				'label'       => esc_html__( 'Button Icon', 'interactive-location-map' ),
				'type'        => $this->icons_control_type(),
				'label_block' => true,
				'description' => esc_html__( 'Optional icon for all card, popup, single-page, and direction buttons.', 'interactive-location-map' ),
			)
		);

		$this->add_control(
			'button_icon_position',
			array(
				'label'   => esc_html__( 'Icon Position', 'interactive-location-map' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before' => esc_html__( 'Before', 'interactive-location-map' ),
					'after'  => esc_html__( 'After', 'interactive-location-map' ),
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Dynamic field visibility controls generated from the backend field builder.
	 *
	 * @return void
	 */
	private function register_dynamic_field_controls() {
		$fields = class_exists( '\KBInteractiveLocationMap\Includes\Location_Post_Type' ) ? Location_Post_Type::get_fields() : array();
		$fields = $this->get_custom_display_fields( $fields );

		$this->start_controls_section(
			'section_dynamic_fields',
			array(
				'label' => esc_html__( 'Field Builder Fields', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'dynamic_fields_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'These controls are generated from Map Locations → Field Builder. Add fields there first, then refresh Elementor editor if a new field is not visible here.', 'interactive-location-map' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		if ( empty( $fields ) ) {
			$this->add_control(
				'no_dynamic_fields_note',
				array(
					'type' => Controls_Manager::RAW_HTML,
					'raw'  => esc_html__( 'No custom display fields found yet.', 'interactive-location-map' ),
				)
			);
			$this->end_controls_section();
			return;
		}

		foreach ( $fields as $field ) {
			$key   = sanitize_key( $field['key'] );
			$label = sanitize_text_field( $field['label'] );

			$this->add_control(
				'show_field_' . $key,
				array(
					'label'        => sprintf( esc_html__( 'Show %s', 'interactive-location-map' ), $label ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);

			$this->add_control(
				'order_field_' . $key,
				array(
					'label'   => sprintf( esc_html__( '%s Order', 'interactive-location-map' ), $label ),
					'type'    => Controls_Manager::NUMBER,
					'default' => 10,
				)
			);

			$this->add_control(
				'tag_field_' . $key,
				array(
					'label'   => sprintf( esc_html__( '%s HTML Tag', 'interactive-location-map' ), $label ),
					'type'    => Controls_Manager::SELECT,
					'default' => 'div',
					'options' => array(
						'div'  => 'DIV',
						'span' => 'SPAN',
						'p'    => 'P',
						'h4'   => 'H4',
						'h5'   => 'H5',
					),
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Add per-context visibility controls for fields created in Map Locations -> Field Builder.
	 *
	 * @param string $context card|popup.
	 * @return void
	 */
	private function add_dynamic_field_visibility_controls( $context ) {
		$context = 'popup' === $context ? 'popup' : 'card';
		$fields  = class_exists( '\\KBInteractiveLocationMap\\Includes\\Location_Post_Type' ) ? Location_Post_Type::get_fields() : array();
		$fields  = $this->get_frontend_display_fields( $fields );

		if ( empty( $fields ) ) {
			$this->add_control(
				$context . '_no_backend_fields_note',
				array(
					'type' => Controls_Manager::RAW_HTML,
					'raw'  => esc_html__( 'No display fields found. Add fields from Map Locations → Field Builder, then refresh Elementor editor.', 'interactive-location-map' ),
				)
			);
			return;
		}

		foreach ( $fields as $field ) {
			$key   = sanitize_key( isset( $field['key'] ) ? $field['key'] : '' );
			$label = sanitize_text_field( isset( $field['label'] ) ? $field['label'] : $key );
			if ( ! $key ) {
				continue;
			}

			$this->add_control(
				$context . '_show_field_' . $key,
				array(
					'label'        => sprintf( esc_html__( 'Show %s', 'interactive-location-map' ), $label ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);
		}
	}

	/**
	 * Style controls.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$this->start_controls_section( 'section_map_style', array( 'label' => esc_html__( 'Map Style / Color Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control( 'map_opacity', array( 'label' => esc_html__( 'Map Opacity', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-map .leaflet-tile-pane' => 'opacity: {{SIZE}};' ) ) );
		foreach ( array( 'brightness' => 'Brightness', 'contrast' => 'Contrast', 'saturation' => 'Saturation', 'grayscale' => 'Grayscale' ) as $key => $label ) {
			$this->add_control( 'map_filter_' . $key, array( 'label' => esc_html__( 'Map ' . $label, 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 200 ) ), 'default' => array( 'size' => 'grayscale' === $key ? 0 : 100 ) ) );
		}
		$this->add_control( 'map_filter_hue', array( 'label' => esc_html__( 'Map Hue Rotate', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'deg' => array( 'min' => 0, 'max' => 360 ) ), 'size_units' => array( 'deg' ), 'default' => array( 'size' => 0, 'unit' => 'deg' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_listing_style', array( 'label' => esc_html__( 'Listing / Overlay Style', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Background::get_type(), array( 'name' => 'overlay_background', 'selector' => '{{WRAPPER}} .ilm-listing-overlay, {{WRAPPER}} .ilm-controls-overlay' ) );
		$this->add_responsive_control( 'overlay_padding', array( 'label' => esc_html__( 'Overlay Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-listing-overlay, {{WRAPPER}} .ilm-controls-overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'overlay_radius', array( 'label' => esc_html__( 'Overlay Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-listing-overlay, {{WRAPPER}} .ilm-controls-overlay' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_search_style', array( 'label' => esc_html__( 'Search Style Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control( 'search_width', array( 'label' => esc_html__( 'Search Wrapper Width', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px', '%' ), 'range' => array( 'px' => array( 'min' => 120, 'max' => 900 ), '%' => array( 'min' => 10, 'max' => 100 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'width: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_max_width', array( 'label' => esc_html__( 'Search Wrapper Max Width', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'max-width: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_input_height', array( 'label' => esc_html__( 'Search Input Height', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 30, 'max' => 100 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-search-input' => 'height: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_input_padding', array( 'label' => esc_html__( 'Search Input Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-search-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_input_margin', array( 'label' => esc_html__( 'Search Input Margin', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'search_typography', 'selector' => '{{WRAPPER}} .ilm-search-input' ) );
		$this->add_control( 'search_text_color', array( 'label' => esc_html__( 'Search Input Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'search_placeholder_color', array( 'label' => esc_html__( 'Placeholder Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input::placeholder' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'search_background', array( 'label' => esc_html__( 'Search Input Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input' => 'background: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'search_border', 'selector' => '{{WRAPPER}} .ilm-search-input' ) );
		$this->add_responsive_control( 'search_radius', array( 'label' => esc_html__( 'Search Input Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'search_shadow', 'selector' => '{{WRAPPER}} .ilm-search-input' ) );
		$this->add_control( 'search_focus_color', array( 'label' => esc_html__( 'Search Focus Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input:focus' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'search_focus_background', array( 'label' => esc_html__( 'Search Focus Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input:focus' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'search_focus_border_color', array( 'label' => esc_html__( 'Search Focus Border Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-input:focus' => 'border-color: {{VALUE}};' ) ) );
		$this->add_control( 'search_icon_color', array( 'label' => esc_html__( 'Search Icon Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-icon' => 'color: {{VALUE}}; fill: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'search_icon_size', array( 'label' => esc_html__( 'Search Icon Size', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 10, 'max' => 60 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-search-icon' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_icon_spacing', array( 'label' => esc_html__( 'Search Icon Spacing', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-search-icon' => 'left: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_control( 'search_z_index', array( 'label' => esc_html__( 'Search Wrapper Z-index', 'interactive-location-map' ), 'type' => Controls_Manager::NUMBER, 'default' => 600, 'selectors' => array( '{{WRAPPER}} .ilm-search-overlay' => 'z-index: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'search_overlay_offset', array( 'label' => esc_html__( 'Inside Map Search Offset', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .ilm-search-overlay' => 'top: {{TOP}}{{UNIT}}; right: {{RIGHT}}{{UNIT}}; bottom: {{BOTTOM}}{{UNIT}}; left: {{LEFT}}{{UNIT}};' ) ) );
		$this->add_control( 'search_wrapper_background', array( 'label' => esc_html__( 'Search Wrapper Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'background: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'search_wrapper_padding', array( 'label' => esc_html__( 'Search Wrapper Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'search_wrapper_radius', array( 'label' => esc_html__( 'Search Wrapper Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-search-control' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->end_controls_section();

		$this->register_filter_style_controls();
		$this->register_popup_style_controls();
		$this->register_card_style_controls();
		$this->register_button_style_controls();
	}

	/**
	 * Filter style controls.
	 *
	 * @return void
	 */
	private function register_filter_style_controls() {
		$this->start_controls_section( 'section_filter_style', array( 'label' => esc_html__( 'Category Filter Style Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'filter_button_typography', 'selector' => '{{WRAPPER}} .ilm-filter-button, {{WRAPPER}} .ilm-filter-select' ) );
		$this->add_control( 'filter_button_color', array( 'label' => esc_html__( 'Button Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'filter_button_bg', array( 'label' => esc_html__( 'Button Background Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'filter_active_color', array( 'label' => esc_html__( 'Button Active Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button.is-active' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'filter_active_bg', array( 'label' => esc_html__( 'Button Active Background Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button.is-active' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'filter_hover_color', array( 'label' => esc_html__( 'Button Hover Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button:hover' => 'color: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'filter_button_padding', array( 'label' => esc_html__( 'Button Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'filter_button_border', 'selector' => '{{WRAPPER}} .ilm-filter-button, {{WRAPPER}} .ilm-filter-select' ) );
		$this->add_responsive_control( 'filter_button_radius', array( 'label' => esc_html__( 'Button Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-filter-button, {{WRAPPER}} .ilm-filter-select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'filter_button_gap', array( 'label' => esc_html__( 'Button Gap', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 50 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-filter-row' => 'gap: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'filter_button_shadow', 'selector' => '{{WRAPPER}} .ilm-filter-button, {{WRAPPER}} .ilm-filter-select' ) );
		$this->add_control( 'dropdown_color', array( 'label' => esc_html__( 'Dropdown Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-select' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'dropdown_bg', array( 'label' => esc_html__( 'Dropdown Background Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-filter-select' => 'background: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'dropdown_padding', array( 'label' => esc_html__( 'Dropdown Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-filter-select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'dropdown_width', array( 'label' => esc_html__( 'Dropdown Width', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .ilm-filter-select' => 'width: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'dropdown_height', array( 'label' => esc_html__( 'Dropdown Height', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 30, 'max' => 100 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-filter-select' => 'height: {{SIZE}}{{UNIT}};' ) ) );
		$this->end_controls_section();
	}

	/**
	 * Popup style controls.
	 *
	 * @return void
	 */
	private function register_popup_style_controls() {
		$this->start_controls_section( 'section_popup_style', array( 'label' => esc_html__( 'Popup Style Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'popup_background', array( 'label' => esc_html__( 'Popup Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .leaflet-popup-content-wrapper' => 'background: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'popup_width', array( 'label' => esc_html__( 'Popup Width', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px' ), 'selectors' => array( '{{WRAPPER}} .leaflet-popup-content' => 'width: {{SIZE}}{{UNIT}} !important;' ) ) );
		$this->add_responsive_control( 'popup_padding', array( 'label' => esc_html__( 'Popup Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .leaflet-popup-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'popup_radius', array( 'label' => esc_html__( 'Popup Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .leaflet-popup-content-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'popup_border', 'selector' => '{{WRAPPER}} .leaflet-popup-content-wrapper' ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'popup_shadow', 'selector' => '{{WRAPPER}} .leaflet-popup-content-wrapper' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'popup_title_typography', 'selector' => '{{WRAPPER}} .ilm-popup-title' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'popup_address_typography', 'selector' => '{{WRAPPER}} .ilm-popup-address' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'popup_description_typography', 'selector' => '{{WRAPPER}} .ilm-popup-description' ) );
		$this->add_control( 'popup_close_color', array( 'label' => esc_html__( 'Popup Close Button Style', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .leaflet-popup-close-button' => 'color: {{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	/**
	 * Card style controls.
	 *
	 * @return void
	 */
	private function register_card_style_controls() {
		$this->start_controls_section( 'section_card_style', array( 'label' => esc_html__( 'Location Card Style Controls', 'interactive-location-map' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'card_background', array( 'label' => esc_html__( 'Card Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-location-card' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'card_active_background', array( 'label' => esc_html__( 'Active Card Background', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-location-card.is-active' => 'background: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'card_padding', array( 'label' => esc_html__( 'Card Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-location-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'card_margin', array( 'label' => esc_html__( 'Card Margin', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-location-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'card_border', 'selector' => '{{WRAPPER}} .ilm-location-card' ) );
		$this->add_responsive_control( 'card_radius', array( 'label' => esc_html__( 'Card Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( '{{WRAPPER}} .ilm-location-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .ilm-location-card' ) );
		$this->add_control( 'card_hover_bg', array( 'label' => esc_html__( 'Card Hover Style', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-location-card:hover' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'card_active_border', array( 'label' => esc_html__( 'Card Active Style', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-location-card.is-active' => 'border-color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'card_title_typography', 'selector' => '{{WRAPPER}} .ilm-card-title' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'card_address_typography', 'selector' => '{{WRAPPER}} .ilm-card-address' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'card_description_typography', 'selector' => '{{WRAPPER}} .ilm-card-description' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'card_meta_typography', 'selector' => '{{WRAPPER}} .ilm-card-meta' ) );
		$this->end_controls_section();
	}

	/**
	 * Global button style controls for all map buttons.
	 *
	 * @return void
	 */
	private function register_button_style_controls() {
		$button_selector = '{{WRAPPER}} .ilm-map-button, {{WRAPPER}} .ilm-card-button, {{WRAPPER}} .ilm-popup-directions';

		$this->start_controls_section(
			'section_button_style',
			array(
				'label' => esc_html__( 'Button Style Controls', 'interactive-location-map' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'global_button_typography', 'selector' => $button_selector ) );
		$this->add_control( 'global_button_text_color', array( 'label' => esc_html__( 'Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( $button_selector => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'global_button_bg_color', array( 'label' => esc_html__( 'Background Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( $button_selector => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'global_button_hover_text_color', array( 'label' => esc_html__( 'Hover Text Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-map-button:hover, {{WRAPPER}} .ilm-card-button:hover, {{WRAPPER}} .ilm-popup-directions:hover' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'global_button_hover_bg_color', array( 'label' => esc_html__( 'Hover Background Color', 'interactive-location-map' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ilm-map-button:hover, {{WRAPPER}} .ilm-card-button:hover, {{WRAPPER}} .ilm-popup-directions:hover' => 'background: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'global_button_padding', array( 'label' => esc_html__( 'Padding', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( $button_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'global_button_border', 'selector' => $button_selector ) );
		$this->add_responsive_control( 'global_button_radius', array( 'label' => esc_html__( 'Border Radius', 'interactive-location-map' ), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => array( $button_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'global_button_shadow', 'selector' => $button_selector ) );
		$this->add_responsive_control( 'global_button_gap', array( 'label' => esc_html__( 'Icon Spacing', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( $button_selector => 'gap: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'global_button_icon_size', array( 'label' => esc_html__( 'Icon Size', 'interactive-location-map' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 8, 'max' => 80 ) ), 'selectors' => array( '{{WRAPPER}} .ilm-button-icon' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ) ) );

		$this->end_controls_section();
	}

	/**
	 * Overlay positions.
	 *
	 * @return array
	 */
	private function get_overlay_positions() {
		return array(
			'top_left'      => esc_html__( 'Top Left', 'interactive-location-map' ),
			'top_center'    => esc_html__( 'Top Center', 'interactive-location-map' ),
			'top_right'     => esc_html__( 'Top Right', 'interactive-location-map' ),
			'middle_left'   => esc_html__( 'Middle Left', 'interactive-location-map' ),
			'middle_right'  => esc_html__( 'Middle Right', 'interactive-location-map' ),
			'bottom_left'   => esc_html__( 'Bottom Left', 'interactive-location-map' ),
			'bottom_center' => esc_html__( 'Bottom Center', 'interactive-location-map' ),
			'bottom_right'  => esc_html__( 'Bottom Right', 'interactive-location-map' ),
		);
	}

	/**
	 * Render widget frontend.
	 *
	 * @return void
	 */
	protected function render() {
		$settings  = $this->get_settings_for_display();
		$locations = $this->get_locations( $settings );
		$uid       = 'ilm-' . esc_attr( $this->get_id() );
		$config    = $this->build_config( $settings, $locations );
		$classes   = $this->build_root_classes( $settings );
		$style     = $this->build_inline_style( $settings );
		$outside   = 'outside_map' === $config['listing']['displayType'];
		$pos       = $config['listing']['outsidePosition'];

		?>
		<div id="<?php echo esc_attr( $uid ); ?>" class="<?php echo esc_attr( $classes ); ?>" data-ilm-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<?php $this->render_outside_control_area( $settings, $locations, 'above_map' ); ?>
			<div class="ilm-layout">
				<?php
				if ( $outside && 'above' === $pos ) {
					$this->render_listing( $settings, $locations );
					$this->render_map_wrap( $settings, $locations );
				} elseif ( $outside && 'left' === $pos ) {
					$this->render_listing( $settings, $locations );
					$this->render_map_wrap( $settings, $locations );
				} elseif ( $outside && 'below' === $pos ) {
					$this->render_map_wrap( $settings, $locations );
					$this->render_listing( $settings, $locations );
				} elseif ( $outside && 'right' === $pos ) {
					$this->render_map_wrap( $settings, $locations );
					$this->render_listing( $settings, $locations );
				} else {
					$this->render_map_wrap( $settings, $locations );
				}
				?>
			</div>
			<?php $this->render_outside_control_area( $settings, $locations, 'below_map' ); ?>
		</div>
		<?php
	}

	/**
	 * Render map wrapper.
	 *
	 * @param array $settings Widget settings.
	 * @param array $locations Locations.
	 * @return void
	 */
	private function render_map_wrap( $settings, $locations ) {
		$listing_display = Security::select( isset( $settings['listing_display_type'] ) ? $settings['listing_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' );
		?>
		<div class="ilm-map-wrap">
			<?php $this->render_outside_control_area( $settings, $locations, 'left_of_map' ); ?>
			<div class="ilm-map-frame">
				<div class="ilm-map" aria-label="<?php echo esc_attr__( 'Interactive location map', 'interactive-location-map' ); ?>">
					<div class="ilm-map-loading"><?php echo esc_html( isset( $settings['map_loading_text'] ) ? sanitize_text_field( $settings['map_loading_text'] ) : __( 'Loading map...', 'interactive-location-map' ) ); ?></div>
				</div>
				<?php
				if ( 'yes' === Security::yes_no( isset( $settings['show_search'] ) ? $settings['show_search'] : 'yes' ) && 'inside_map' === Security::select( isset( $settings['search_display_type'] ) ? $settings['search_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' ) ) {
					$inside_search_position = Security::select( isset( $settings['search_inside_position'] ) ? $settings['search_inside_position'] : 'top_left', array( 'top_left', 'top_right', 'bottom_left', 'bottom_right', 'top', 'right', 'bottom', 'left' ), 'top_left' );
					$this->render_search_control( $settings, 'ilm-search-overlay ilm-controls-overlay ilm-overlay ' . $this->get_search_overlay_class( $inside_search_position ) );
				}
				if ( 'yes' === Security::yes_no( isset( $settings['show_category_filter'] ) ? $settings['show_category_filter'] : 'yes' ) && 'inside_map_overlay' === Security::select( isset( $settings['filter_position'] ) ? $settings['filter_position'] : 'above_listing', array( 'above_listing', 'inside_listing', 'above_map', 'inside_map_overlay' ), 'above_listing' ) ) {
					$this->render_filter_control( $settings, $this->get_categories_from_locations( $locations ), 'ilm-filter-overlay ilm-controls-overlay ilm-overlay ilm-overlay-top_left' );
				}
				if ( 'inside_map' === $listing_display ) {
					$this->render_listing( $settings, $locations );
				}
				?>
			</div>
			<?php $this->render_outside_control_area( $settings, $locations, 'right_of_map' ); ?>
		</div>
		<?php
	}

	/**
	 * Render location listing.
	 *
	 * @param array $settings Widget settings.
	 * @param array $locations Locations.
	 * @return void
	 */
	private function render_listing( $settings, $locations ) {
		$display_type = Security::select( isset( $settings['listing_display_type'] ) ? $settings['listing_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' );
		$view_mode    = Security::select( isset( $settings['listing_view_mode'] ) ? $settings['listing_view_mode'] : 'grid', array( 'grid', 'carousel' ), 'grid' );
		$classes      = array( 'ilm-listing-wrap' );

		if ( 'inside_map' === $display_type ) {
			$classes[] = 'ilm-listing-overlay';
			$classes[] = 'ilm-overlay';
			$classes[] = 'ilm-overlay-' . sanitize_html_class( isset( $settings['inside_listing_position'] ) ? $settings['inside_listing_position'] : 'top_left' );
		}

		if ( 'carousel' === $view_mode ) {
			$classes[] = 'ilm-listing-carousel-mode';
		}

		if ( 'yes' === Security::yes_no( isset( $settings['overlay_scroll'] ) ? $settings['overlay_scroll'] : 'yes' ) ) {
			$classes[] = 'has-overlay-scroll';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<?php $this->render_outside_control_area( $settings, $locations, 'above_listing' ); ?>
			<?php $this->render_outside_control_area( $settings, $locations, 'inside_listing' ); ?>
			<div class="ilm-listing-items <?php echo 'carousel' === $view_mode ? 'owl-carousel' : ''; ?>" role="list">
				<?php
				foreach ( $locations as $location ) {
					$this->render_location_card( $location, $settings );
				}
				?>
			</div>
			<div class="ilm-no-results" hidden><?php echo esc_html( isset( $settings['no_results_text'] ) ? sanitize_text_field( $settings['no_results_text'] ) : __( 'No locations found.', 'interactive-location-map' ) ); ?></div>
		</div>
		<?php
	}

	/**
	 * Render an outside control area.
	 *
	 * @param array  $settings Widget settings.
	 * @param array  $locations Locations.
	 * @param string $position Position key.
	 * @return void
	 */
	private function render_outside_control_area( $settings, $locations, $position ) {
		$rendered = false;
		ob_start();

		if ( 'yes' === Security::yes_no( isset( $settings['show_search'] ) ? $settings['show_search'] : 'yes' ) ) {
			$display_type = Security::select( isset( $settings['search_display_type'] ) ? $settings['search_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' );
			$search_pos   = Security::select( isset( $settings['search_outside_position'] ) ? $settings['search_outside_position'] : 'top_left', array( 'top_left', 'top_right', 'above_map', 'below_map', 'above_listing', 'inside_listing', 'left_of_map', 'right_of_map' ), 'top_left' );
			if ( 'outside_map' === $display_type && 'above_map' === $position ) {
				$search_align = in_array( $search_pos, array( 'top_right', 'right_of_map' ), true ) ? 'right' : 'left';
				$this->render_search_control( $settings, 'ilm-search-outside ilm-search-outside-' . $search_align );
				$rendered = true;
			}
		}

		if ( 'yes' === Security::yes_no( isset( $settings['show_category_filter'] ) ? $settings['show_category_filter'] : 'yes' ) ) {
			$filter_pos = Security::select( isset( $settings['filter_position'] ) ? $settings['filter_position'] : 'above_listing', array( 'above_listing', 'inside_listing', 'above_map', 'inside_map_overlay' ), 'above_listing' );
			if ( $position === $filter_pos ) {
				$this->render_filter_control( $settings, $this->get_categories_from_locations( $locations ), 'ilm-filter-outside' );
				$rendered = true;
			}
		}

		$content = ob_get_clean();
		if ( $rendered ) {
			printf( '<div class="ilm-controls ilm-controls-%1$s">%2$s</div>', esc_attr( sanitize_html_class( $position ) ), $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Render search control.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $class Extra class.
	 * @return void
	 */
	private function render_search_control( $settings, $class = '' ) {
		$placeholder = isset( $settings['search_placeholder'] ) ? sanitize_text_field( $settings['search_placeholder'] ) : __( 'Search locations...', 'interactive-location-map' );
		?>
		<div class="ilm-search-control <?php echo esc_attr( $class ); ?>">
			<label class="screen-reader-text" for="ilm-search-<?php echo esc_attr( $this->get_id() ); ?>"><?php esc_html_e( 'Search locations', 'interactive-location-map' ); ?></label>
			<?php if ( 'yes' === Security::yes_no( isset( $settings['show_search_icon'] ) ? $settings['show_search_icon'] : 'yes' ) ) : ?>
				<span class="ilm-search-icon" aria-hidden="true"><?php echo wp_kses_post( $this->get_search_icon_html( $settings ) ); ?></span>
			<?php endif; ?>
			<input id="ilm-search-<?php echo esc_attr( $this->get_id() ); ?>" class="ilm-search-input" type="search" placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php echo esc_attr__( 'Search locations', 'interactive-location-map' ); ?>" />
		</div>
		<?php
	}

	/**
	 * Render filter control.
	 *
	 * @param array  $settings Widget settings.
	 * @param array  $categories Category array.
	 * @param string $class Extra class.
	 * @return void
	 */
	private function render_filter_control( $settings, $categories, $class = '' ) {
		$layout     = Security::select( isset( $settings['category_filter_layout'] ) ? $settings['category_filter_layout'] : 'button_row', array( 'button_row', 'dropdown' ), 'button_row' );
		$all_label  = isset( $settings['all_filter_label'] ) ? sanitize_text_field( $settings['all_filter_label'] ) : __( 'All', 'interactive-location-map' );
		$alignment  = sanitize_html_class( isset( $settings['filter_alignment'] ) ? $settings['filter_alignment'] : 'left' );
		$scrollable = 'yes' === Security::yes_no( isset( $settings['mobile_scrollable_filters'] ) ? $settings['mobile_scrollable_filters'] : 'yes' ) ? ' is-mobile-scrollable' : '';
		?>
		<div class="ilm-filter-control ilm-filter-align-<?php echo esc_attr( $alignment ); ?> <?php echo esc_attr( $class . $scrollable ); ?>">
			<?php if ( 'dropdown' === $layout ) : ?>
				<label class="screen-reader-text" for="ilm-filter-<?php echo esc_attr( $this->get_id() ); ?>"><?php esc_html_e( 'Filter locations by category', 'interactive-location-map' ); ?></label>
				<select id="ilm-filter-<?php echo esc_attr( $this->get_id() ); ?>" class="ilm-filter-select" aria-label="<?php echo esc_attr__( 'Filter locations by category', 'interactive-location-map' ); ?>">
					<option value="all"><?php echo esc_html( isset( $settings['dropdown_placeholder'] ) && $settings['dropdown_placeholder'] ? sanitize_text_field( $settings['dropdown_placeholder'] ) : $all_label ); ?></option>
					<?php foreach ( $categories as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php else : ?>
				<div class="ilm-filter-row" role="group" aria-label="<?php echo esc_attr__( 'Location category filters', 'interactive-location-map' ); ?>">
					<button type="button" class="ilm-filter-button is-active" data-category="all" aria-pressed="true"><?php echo esc_html( $all_label ); ?></button>
					<?php foreach ( $categories as $slug => $label ) : ?>
						<button type="button" class="ilm-filter-button" data-category="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render card.
	 *
	 * @param array $location Sanitized location.
	 * @param array $settings Widget settings.
	 * @return void
	 */
	private function render_location_card( $location, $settings ) {
		$search_parts = array( $location['title'], $location['address'], $location['category'], $location['description'], $location['phone'], $location['email'] );
		if ( ! empty( $location['fields'] ) && is_array( $location['fields'] ) ) {
			foreach ( $location['fields'] as $field ) {
				if ( ! empty( $field['searchable'] ) && ! empty( $field['value'] ) ) {
					$search_parts[] = wp_strip_all_tags( $field['value'] );
				}
			}
		}

		$search          = strtolower( wp_strip_all_tags( implode( ' ', $search_parts ) ) );
		$category_slugs  = isset( $location['categorySlugs'] ) && is_array( $location['categorySlugs'] ) ? $location['categorySlugs'] : array( $location['categorySlug'] );
		$categories_data = implode( '|', array_map( 'sanitize_title', $category_slugs ) );
		$single_link     = Security::select( isset( $settings['card_single_page_link'] ) ? $settings['card_single_page_link'] : 'button', array( 'none', 'title', 'button', 'title_button' ), 'button' );
		$title_linked    = in_array( $single_link, array( 'title', 'title_button' ), true ) && ! empty( $location['permalink'] );
		?>
		<div class="ilm-location-card" role="button" tabindex="0" data-location-id="<?php echo esc_attr( $location['id'] ); ?>" data-category="<?php echo esc_attr( $location['categorySlug'] ); ?>" data-categories="<?php echo esc_attr( $categories_data ); ?>" data-search="<?php echo esc_attr( $search ); ?>" aria-label="<?php echo esc_attr( $location['title'] ? $location['title'] : __( 'Location item', 'interactive-location-map' ) ); ?>">
			<?php if ( 'yes' === Security::yes_no( isset( $settings['card_show_title'] ) ? $settings['card_show_title'] : 'yes' ) && $location['title'] ) : ?>
				<h3 class="ilm-card-title">
					<?php if ( $title_linked ) : ?>
						<a href="<?php echo esc_url( $location['permalink'] ); ?>"><?php echo esc_html( $location['title'] ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $location['title'] ); ?>
					<?php endif; ?>
				</h3>
			<?php endif; ?>
			<?php if ( $this->field_is_enabled( $settings, 'address', 'card' ) && $location['address'] ) : ?>
				<div class="ilm-card-address"><?php echo esc_html( $location['address'] ); ?></div>
			<?php endif; ?>
			<?php if ( $this->field_is_enabled( $settings, 'description', 'card' ) && $location['description'] ) : ?>
				<div class="ilm-card-description"><?php echo wp_kses_post( $location['description'] ); ?></div>
			<?php endif; ?>
			<div class="ilm-card-meta-wrap">
				<?php if ( $this->field_is_enabled( $settings, 'phone', 'card' ) && $location['phone'] ) : ?>
					<a class="ilm-card-meta" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $location['phone'] ) ); ?>"><?php echo esc_html( $location['phone'] ); ?></a>
				<?php endif; ?>
				<?php if ( $this->field_is_enabled( $settings, 'email', 'card' ) && $location['email'] ) : ?>
					<a class="ilm-card-meta" href="mailto:<?php echo esc_attr( $location['email'] ); ?>"><?php echo esc_html( $location['email'] ); ?></a>
				<?php endif; ?>
				<?php if ( $this->field_is_enabled( $settings, 'website_url', 'card' ) && $location['website_url'] ) : ?>
					<a class="ilm-card-meta" href="<?php echo esc_url( $location['website_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website', 'interactive-location-map' ); ?></a>
				<?php endif; ?>
			</div>
			<?php $this->render_custom_card_fields( $location, $settings ); ?>
			<?php
			$button_url  = $location['button_url'];
			$button_text = $location['button_text'];
			$new_tab     = true;
			if ( ( ! $button_url || ! $button_text ) && in_array( $single_link, array( 'button', 'title_button' ), true ) && ! empty( $location['permalink'] ) ) {
				$button_url  = $location['permalink'];
				$button_text = isset( $settings['card_single_page_button_text'] ) && $settings['card_single_page_button_text'] ? sanitize_text_field( $settings['card_single_page_button_text'] ) : __( 'View Details', 'interactive-location-map' );
				$new_tab     = false;
			}
			?>
			<?php if ( 'yes' === Security::yes_no( isset( $settings['card_show_button'] ) ? $settings['card_show_button'] : 'yes' ) && $button_text && $button_url ) : ?>
				<a class="ilm-card-button ilm-map-button" href="<?php echo esc_url( $button_url ); ?>" <?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $this->get_button_content_html( $settings, $button_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
		<?php
	}


	/**
	 * Render backend-managed custom card fields.
	 *
	 * @param array $location Location data.
	 * @return void
	 */
	private function render_custom_card_fields( $location, $settings ) {
		if ( empty( $location['fields'] ) || ! is_array( $location['fields'] ) ) {
			return;
		}

		$excluded = array( 'title', 'address', 'latitude', 'longitude', 'phone', 'email', 'website_url', 'button_text', 'button_url', 'description', 'marker_image' );
		$fields = array_values( $location['fields'] );
		usort( $fields, function( $a, $b ) use ( $settings ) {
			return $this->field_order( $settings, isset( $a['key'] ) ? $a['key'] : '' ) <=> $this->field_order( $settings, isset( $b['key'] ) ? $b['key'] : '' );
		} );

		foreach ( $fields as $field ) {
			$key = isset( $field['key'] ) ? sanitize_key( $field['key'] ) : '';
			if ( ! $key || in_array( $key, $excluded, true ) || ! $this->field_is_enabled( $settings, $key, 'card' ) || '' === (string) $field['value'] ) {
				continue;
			}
			$this->render_custom_field_html( $field, 'card', $this->field_tag( $settings, $key ) );
		}
	}

	/**
	 * Render a custom field value.
	 *
	 * @param array  $field Field data.
	 * @param string $context card|popup.
	 * @return void
	 */
	private function render_custom_field_html( $field, $context = 'card', $tag = 'div' ) {
		$key   = sanitize_html_class( isset( $field['key'] ) ? $field['key'] : '' );
		$label = isset( $field['label'] ) ? sanitize_text_field( $field['label'] ) : '';
		$type  = isset( $field['type'] ) ? sanitize_key( $field['type'] ) : 'text';
		$value = isset( $field['value'] ) ? (string) $field['value'] : '';
		$class = 'popup' === $context ? 'ilm-popup-field' : 'ilm-card-field';
		$tag   = tag_escape( in_array( $tag, array( 'div', 'span', 'p', 'h4', 'h5' ), true ) ? $tag : 'div' );

		if ( '' === $value ) {
			return;
		}
		?>
		<<?php echo esc_html( $tag ); ?> class="<?php echo esc_attr( $class . ' ' . $class . '-' . $key ); ?>">
			<span class="<?php echo esc_attr( $class ); ?>-label"><?php echo esc_html( $label ); ?>:</span>
			<?php if ( 'url' === $type ) : ?>
				<a href="<?php echo esc_url( $value ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $value ); ?></a>
			<?php elseif ( 'email' === $type ) : ?>
				<a href="mailto:<?php echo esc_attr( sanitize_email( $value ) ); ?>"><?php echo esc_html( $value ); ?></a>
			<?php elseif ( 'image' === $type ) : ?>
				<img src="<?php echo esc_url( $value ); ?>" alt="<?php echo esc_attr( $label ); ?>" loading="lazy" />
			<?php elseif ( in_array( $type, array( 'textarea', 'wysiwyg' ), true ) ) : ?>
				<span><?php echo wp_kses_post( $value ); ?></span>
			<?php else : ?>
				<span><?php echo esc_html( $value ); ?></span>
			<?php endif; ?>
		</<?php echo esc_html( $tag ); ?>>
		<?php
	}

	/**
	 * Get custom non-core display fields from field builder definitions.
	 *
	 * @param array $fields Field definitions.
	 * @return array
	 */
	private function get_frontend_display_fields( $fields ) {
		$excluded = array( 'latitude', 'longitude', 'button_text', 'button_url', 'marker_image' );
		$out      = array();
		foreach ( $fields as $field ) {
			$key = isset( $field['key'] ) ? sanitize_key( $field['key'] ) : '';
			if ( $key && ! in_array( $key, $excluded, true ) ) {
				$out[] = $field;
			}
		}
		return $out;
	}

	/**
	 * Check if a field is enabled for a given frontend context.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $key Field key.
	 * @param string $context card|popup.
	 * @return bool
	 */
	private function field_is_enabled( $settings, $key, $context = 'card' ) {
		$key     = sanitize_key( $key );
		$context = 'popup' === $context ? 'popup' : 'card';
		if ( ! $key ) {
			return false;
		}

		$setting = $context . '_show_field_' . $key;
		if ( isset( $settings[ $setting ] ) ) {
			return 'yes' === Security::yes_no( $settings[ $setting ] );
		}

		// Backward compatibility with the removed Field Builder Fields widget section.
		$legacy = 'show_field_' . $key;
		return ! isset( $settings[ $legacy ] ) || 'yes' === Security::yes_no( $settings[ $legacy ] );
	}
	/**
	 * Get dynamic field order.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $key Field key.
	 * @return int
	 */
	private function field_order( $settings, $key ) {
		$key = sanitize_key( $key );
		return isset( $settings[ 'order_field_' . $key ] ) ? (int) $settings[ 'order_field_' . $key ] : 10;
	}

	/**
	 * Get dynamic field HTML tag.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $key Field key.
	 * @return string
	 */
	private function field_tag( $settings, $key ) {
		$key = sanitize_key( $key );
		$tag = isset( $settings[ 'tag_field_' . $key ] ) ? $settings[ 'tag_field_' . $key ] : 'div';
		return in_array( $tag, array( 'div', 'span', 'p', 'h4', 'h5' ), true ) ? $tag : 'div';
	}

	/**
	 * Build frontend config.
	 *
	 * @param array $settings Widget settings.
	 * @param array $locations Locations.
	 * @return array
	 */
	private function build_config( $settings, $locations ) {
		$tile = $this->get_tile_config( $settings );

		$initial_lat = 0;
		$initial_lng = 0;
		if ( ! empty( $locations ) && isset( $locations[0]['lat'], $locations[0]['lng'] ) ) {
			$initial_lat = (float) $locations[0]['lat'];
			$initial_lng = (float) $locations[0]['lng'];
		}

		$map_zoom = 10;
		if ( isset( $settings['map_zoom']['size'] ) && is_numeric( $settings['map_zoom']['size'] ) ) {
			$map_zoom = max( 1, min( 20, (int) $settings['map_zoom']['size'] ) );
		}

		return array(
			'id'       => $this->get_id(),
			'isAdmin'  => current_user_can( 'manage_options' ),
			'map'      => array(
				'lat'              => $initial_lat,
				'lng'              => $initial_lng,
				'initialZoom'      => $map_zoom,
				'singleMarkerZoom' => $map_zoom,
				'scrollWheelZoom'  => 'yes' === Security::yes_no( isset( $settings['scroll_zoom'] ) ? $settings['scroll_zoom'] : 'yes' ),
				'dragging'         => 'yes' === Security::yes_no( isset( $settings['map_dragging'] ) ? $settings['map_dragging'] : 'yes' ),
				'zoomControl'      => 'yes' === Security::yes_no( isset( $settings['zoom_control'] ) ? $settings['zoom_control'] : 'yes' ),
				'autoFit'          => 'yes' === Security::yes_no( isset( $settings['auto_fit_bounds'] ) ? $settings['auto_fit_bounds'] : 'yes' ),
				'tileUrl'          => $tile['url'],
				'attribution'      => $tile['attribution'],
			),
			'listing'  => array(
				'displayType'     => Security::select( isset( $settings['listing_display_type'] ) ? $settings['listing_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' ),
				'outsidePosition' => Security::select( isset( $settings['outside_listing_position'] ) ? $settings['outside_listing_position'] : 'right', array( 'left', 'right', 'above', 'below' ), 'right' ),
				'viewMode'        => Security::select( isset( $settings['listing_view_mode'] ) ? $settings['listing_view_mode'] : 'grid', array( 'grid', 'carousel' ), 'grid' ),
				'mobileLayout'    => Security::select( isset( $settings['mobile_layout'] ) ? $settings['mobile_layout'] : 'map_first', array( 'map_first', 'listing_first', 'stack_below_map', 'stack_above_map', 'horizontal_scroll', 'carousel_mobile_only' ), 'map_first' ),
			),
			'carousel' => array(
				'itemsDesktop' => max( 1, Security::int_value( isset( $settings['carousel_items_desktop'] ) ? $settings['carousel_items_desktop'] : 3, 3 ) ),
				'itemsTablet'  => max( 1, Security::int_value( isset( $settings['carousel_items_tablet'] ) ? $settings['carousel_items_tablet'] : 2, 2 ) ),
				'itemsMobile'  => max( 1, Security::int_value( isset( $settings['carousel_items_mobile'] ) ? $settings['carousel_items_mobile'] : 1, 1 ) ),
				'speed'        => Security::int_value( isset( $settings['carousel_speed'] ) ? $settings['carousel_speed'] : 500, 500 ),
				'autoplay'     => 'yes' === Security::yes_no( isset( $settings['carousel_autoplay'] ) ? $settings['carousel_autoplay'] : '' ),
				'autoplaySpeed'=> Security::int_value( isset( $settings['carousel_autoplay_speed'] ) ? $settings['carousel_autoplay_speed'] : 3000, 3000 ),
				'loop'         => 'yes' === Security::yes_no( isset( $settings['carousel_loop'] ) ? $settings['carousel_loop'] : '' ),
				'dots'         => 'yes' === Security::yes_no( isset( $settings['carousel_dots'] ) ? $settings['carousel_dots'] : 'yes' ),
				'arrows'       => 'yes' === Security::yes_no( isset( $settings['carousel_arrows'] ) ? $settings['carousel_arrows'] : 'yes' ),
				'center'       => 'yes' === Security::yes_no( isset( $settings['carousel_center'] ) ? $settings['carousel_center'] : '' ),
				'margin'       => Security::int_value( isset( $settings['carousel_margin'] ) ? $settings['carousel_margin'] : 16, 16 ),
				'pauseHover'   => 'yes' === Security::yes_no( isset( $settings['carousel_pause_hover'] ) ? $settings['carousel_pause_hover'] : 'yes' ),
				'prevHtml'     => $this->get_arrow_html( $settings, 'prev' ),
				'nextHtml'     => $this->get_arrow_html( $settings, 'next' ),
				'arrowPosition'=> sanitize_key( isset( $settings['arrow_position'] ) ? $settings['arrow_position'] : 'inside_carousel' ),
			),
			'marker'   => array(
				'type'        => Security::select( isset( $settings['marker_type'] ) ? $settings['marker_type'] : 'default', array( 'default', 'custom_image', 'elementor_icon', 'custom_svg' ), 'default' ),
				'width'       => $this->responsive_size( $settings, 'marker_width', 34 ),
				'height'      => $this->responsive_size( $settings, 'marker_height', 42 ),
				'anchor'      => array( Security::int_value( isset( $settings['marker_anchor_x'] ) ? $settings['marker_anchor_x'] : 17, 17 ), Security::int_value( isset( $settings['marker_anchor_y'] ) ? $settings['marker_anchor_y'] : 42, 42 ) ),
				'popupAnchor' => array( Security::int_value( isset( $settings['popup_anchor_x'] ) ? $settings['popup_anchor_x'] : 0, 0 ), Security::int_value( isset( $settings['popup_anchor_y'] ) ? $settings['popup_anchor_y'] : -36, -36 ) ),
				'html'        => $this->get_marker_icon_html( $settings ),
				'image'       => isset( $settings['global_marker_image']['url'] ) ? esc_url_raw( $settings['global_marker_image']['url'] ) : '',
				'activeScale' => Security::float_value( isset( $settings['active_marker_scale'] ) ? $settings['active_marker_scale'] : 1.15, 1.15 ),
			),
			'popup'   => array(
				'showTitle'       => 'yes' === Security::yes_no( isset( $settings['popup_show_title'] ) ? $settings['popup_show_title'] : 'yes' ),
				'showAddress'     => $this->field_is_enabled( $settings, 'address', 'popup' ),
				'showPhone'       => $this->field_is_enabled( $settings, 'phone', 'popup' ),
				'showEmail'       => $this->field_is_enabled( $settings, 'email', 'popup' ),
				'showWebsite'     => $this->field_is_enabled( $settings, 'website_url', 'popup' ),
				'showDescription' => $this->field_is_enabled( $settings, 'description', 'popup' ),
				'showDirections'  => 'yes' === Security::yes_no( isset( $settings['popup_show_directions'] ) ? $settings['popup_show_directions'] : 'yes' ),
				'directionsText'  => isset( $settings['directions_button_text'] ) ? sanitize_text_field( $settings['directions_button_text'] ) : __( 'Get Directions', 'interactive-location-map' ),
				'singlePageLink' => Security::select( isset( $settings['popup_single_page_link'] ) ? $settings['popup_single_page_link'] : 'none', array( 'none', 'title', 'button', 'title_button' ), 'none' ),
				'singlePageText' => isset( $settings['popup_single_page_button_text'] ) ? sanitize_text_field( $settings['popup_single_page_button_text'] ) : __( 'View Details', 'interactive-location-map' ),
			),
			'button'  => array(
				'iconHtml'     => $this->get_button_icon_html( $settings ),
				'iconPosition' => Security::select( isset( $settings['button_icon_position'] ) ? $settings['button_icon_position'] : 'before', array( 'before', 'after' ), 'before' ),
			),
			'locations'=> $this->build_js_locations( $settings, $locations ),
		);
	}

	/**
	 * Get responsive slider size.
	 *
	 * @param array  $settings Settings.
	 * @param string $key Key.
	 * @param int    $default Default.
	 * @return int
	 */
	private function responsive_size( $settings, $key, $default ) {
		if ( isset( $settings[ $key ]['size'] ) && is_numeric( $settings[ $key ]['size'] ) ) {
			return (int) $settings[ $key ]['size'];
		}
		return (int) $default;
	}


	/**
	 * Convert the simplified inside-search position option to an overlay class.
	 * Legacy position values are also mapped safely for old widgets.
	 *
	 * @param string $position Selected position.
	 * @return string
	 */
	private function get_search_overlay_class( $position ) {
		$map = array(
			'top'           => 'ilm-overlay-top_left',
			'right'         => 'ilm-overlay-top_right',
			'bottom'        => 'ilm-overlay-bottom_left',
			'left'          => 'ilm-overlay-bottom_right',
			'top_left'      => 'ilm-overlay-top_left',
			'top_center'    => 'ilm-overlay-search-top',
			'top_right'     => 'ilm-overlay-top_right',
			'middle_left'   => 'ilm-overlay-search-left',
			'middle_right'  => 'ilm-overlay-search-right',
			'bottom_left'   => 'ilm-overlay-bottom_left',
			'bottom_center' => 'ilm-overlay-search-bottom',
			'bottom_right'  => 'ilm-overlay-bottom_right',
		);

		return isset( $map[ $position ] ) ? $map[ $position ] : 'ilm-overlay-top_left';
	}

	/**
	 * Build location data for JS.
	 *
	 * @param array $settings Widget settings.
	 * @param array $locations Locations.
	 * @return array
	 */
	private function build_js_locations( $settings, $locations ) {
		$category_markers = $this->get_category_markers( $settings );
		foreach ( $locations as &$location ) {
			$location['marker'] = $this->get_location_marker_data( $settings, $location, $category_markers );
			if ( ! empty( $location['fields'] ) && is_array( $location['fields'] ) ) {
				foreach ( $location['fields'] as $key => &$field ) {
					$field_key = isset( $field['key'] ) ? sanitize_key( $field['key'] ) : sanitize_key( $key );
					$field['showCard'] = $this->field_is_enabled( $settings, $field_key, 'card' );
					$field['showPopup'] = $this->field_is_enabled( $settings, $field_key, 'popup' );
					$field['searchable'] = true;
					$field['order'] = $this->field_order( $settings, $field_key );
				}
				unset( $field );
				uasort( $location['fields'], function( $a, $b ) {
					return ( isset( $a['order'] ) ? (int) $a['order'] : 10 ) <=> ( isset( $b['order'] ) ? (int) $b['order'] : 10 );
				} );
			}
		}
		unset( $location );
		return $locations;
	}

	/**
	 * Build root classes.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function build_root_classes( $settings ) {
		$display   = Security::select( isset( $settings['listing_display_type'] ) ? $settings['listing_display_type'] : 'outside_map', array( 'inside_map', 'outside_map' ), 'outside_map' );
		$outside   = Security::select( isset( $settings['outside_listing_position'] ) ? $settings['outside_listing_position'] : 'right', array( 'left', 'right', 'above', 'below' ), 'right' );
		$direction = Security::select( isset( $settings['listing_direction'] ) ? $settings['listing_direction'] : 'vertical', array( 'vertical', 'horizontal' ), 'vertical' );
		$align     = sanitize_html_class( isset( $settings['listing_alignment'] ) ? $settings['listing_alignment'] : 'left' );
		$view      = Security::select( isset( $settings['listing_view_mode'] ) ? $settings['listing_view_mode'] : 'grid', array( 'grid', 'carousel' ), 'grid' );
		$mobile    = sanitize_html_class( isset( $settings['mobile_layout'] ) ? $settings['mobile_layout'] : 'map_first' );
		$filter    = sanitize_html_class( isset( $settings['category_filter_layout'] ) ? $settings['category_filter_layout'] : 'button_row' );

		return implode(
			' ',
			array(
				'ilm-widget',
				'ilm-display-' . $display,
				'ilm-outside-' . $outside,
				'ilm-direction-' . $direction,
				'ilm-align-' . $align,
				'ilm-view-' . $view,
				'ilm-mobile-' . $mobile,
				'ilm-filter-layout-' . $filter,
			)
		);
	}

	/**
	 * Build inline CSS variables.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	private function build_inline_style( $settings ) {
		$brightness = isset( $settings['map_filter_brightness']['size'] ) ? (float) $settings['map_filter_brightness']['size'] : 100;
		$contrast   = isset( $settings['map_filter_contrast']['size'] ) ? (float) $settings['map_filter_contrast']['size'] : 100;
		$saturation = isset( $settings['map_filter_saturation']['size'] ) ? (float) $settings['map_filter_saturation']['size'] : 100;
		$grayscale  = isset( $settings['map_filter_grayscale']['size'] ) ? (float) $settings['map_filter_grayscale']['size'] : 0;
		$hue        = isset( $settings['map_filter_hue']['size'] ) ? (float) $settings['map_filter_hue']['size'] : 0;

		return sprintf(
			'--ilm-map-filter: brightness(%1$s%%) contrast(%2$s%%) saturate(%3$s%%) grayscale(%4$s%%) hue-rotate(%5$sdeg);',
			esc_attr( $brightness ),
			esc_attr( $contrast ),
			esc_attr( $saturation ),
			esc_attr( $grayscale ),
			esc_attr( $hue )
		);
	}

	/**
	 * Get tile URL and attribution.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function get_tile_config( $settings ) {
		$preset = Security::select( isset( $settings['tile_preset'] ) ? $settings['tile_preset'] : 'default_osm', array( 'default_osm', 'light', 'dark', 'grayscale', 'humanitarian', 'custom' ), 'default_osm' );
		$tiles  = array(
			'default_osm'  => array( 'url' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', 'attribution' => '&copy; OpenStreetMap contributors' ),
			'light'        => array( 'url' => 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', 'attribution' => '&copy; OpenStreetMap contributors &copy; CARTO' ),
			'dark'         => array( 'url' => 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', 'attribution' => '&copy; OpenStreetMap contributors &copy; CARTO' ),
			'grayscale'    => array( 'url' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', 'attribution' => '&copy; OpenStreetMap contributors' ),
			'humanitarian' => array( 'url' => 'https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', 'attribution' => '&copy; OpenStreetMap contributors, Tiles style by Humanitarian OpenStreetMap Team' ),
		);

		if ( 'custom' === $preset ) {
			return array(
				'url'         => isset( $settings['tile_url'] ) ? esc_url_raw( $settings['tile_url'] ) : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
				'attribution' => isset( $settings['tile_attribution'] ) ? wp_kses_post( $settings['tile_attribution'] ) : '&copy; OpenStreetMap contributors',
			);
		}

		return $tiles[ $preset ];
	}

	/**
	 * Get sanitized locations from the plugin custom post type.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	private function get_locations( $settings ) {
		$locations = array();
		$fields    = class_exists( '\\KBInteractiveLocationMap\\Includes\\Location_Post_Type' ) ? Location_Post_Type::get_fields() : array();
		$limit     = isset( $settings['locations_per_page'] ) ? absint( $settings['locations_per_page'] ) : 100;
		$limit     = $limit > 0 ? min( $limit, 500 ) : 100;
		$include   = isset( $settings['include_location_categories'] ) && is_array( $settings['include_location_categories'] ) ? array_map( 'sanitize_title', $settings['include_location_categories'] ) : array();

		$args = array(
			'post_type'              => Location_Post_Type::POST_TYPE,
			'post_status'            => 'publish',
			'posts_per_page'         => $limit,
			'orderby'                => 'menu_order title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => true,
		);

		if ( ! empty( $include ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => Location_Post_Type::TAXONOMY,
					'field'    => 'slug',
					'terms'    => $include,
				),
			);
		}

		$query = new \WP_Query( $args );
		$index = 0;

		foreach ( $query->posts as $post ) {
			$terms = get_the_terms( $post, Location_Post_Type::TAXONOMY );
			$terms = is_array( $terms ) ? $terms : array();

			$category_names = array();
			$category_slugs = array();
			foreach ( $terms as $term ) {
				$category_names[] = sanitize_text_field( $term->name );
				$category_slugs[] = sanitize_title( $term->slug );
			}

			$lat = get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'latitude', true );
			$lng = get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'longitude', true );

			$marker_image = get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'marker_image', true );
			if ( ! $marker_image && has_post_thumbnail( $post ) ) {
				$marker_image = get_the_post_thumbnail_url( $post, 'thumbnail' );
			}

			$item = array(
				'location_title' => get_the_title( $post ),
				'address'        => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'address', true ),
				'latitude'       => $lat,
				'longitude'      => $lng,
				'phone'          => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'phone', true ),
				'email'          => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'email', true ),
				'website_url'    => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'website_url', true ),
				'button_text'    => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'button_text', true ),
				'button_url'     => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'button_url', true ),
				'category'       => ! empty( $category_names ) ? $category_names[0] : '',
				'description'    => get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . 'description', true ),
				'marker_image'   => $marker_image,
			);

			$location = Security::sanitize_location( $item, $index );
			if ( $location ) {
				$location['id']            = 'loc-' . absint( $post->ID );
				$location['postId']        = absint( $post->ID );
				$location['permalink']     = get_permalink( $post );
				$location['category']      = implode( ', ', $category_names );
				$location['categorySlug']  = ! empty( $category_slugs ) ? $category_slugs[0] : 'uncategorized';
				$location['categorySlugs'] = ! empty( $category_slugs ) ? $category_slugs : array( 'uncategorized' );
				$location['fields']        = $this->build_location_fields( $post, $fields );
				$locations[] = $location;
			}

			$index++;
		}

		wp_reset_postdata();

		return $locations;
	}

	/**
	 * Get categories from locations.
	 *
	 * @param array $locations Locations.
	 * @return array
	 */
	private function get_categories_from_locations( $locations ) {
		$categories = array();
		foreach ( $locations as $location ) {
			$slugs = isset( $location['categorySlugs'] ) && is_array( $location['categorySlugs'] ) ? $location['categorySlugs'] : array( isset( $location['categorySlug'] ) ? $location['categorySlug'] : '' );
			$names = ! empty( $location['category'] ) ? array_map( 'trim', explode( ',', $location['category'] ) ) : array();
			foreach ( $slugs as $i => $slug ) {
				$slug = sanitize_title( $slug );
				if ( ! $slug || isset( $categories[ $slug ] ) ) {
					continue;
				}
				$categories[ $slug ] = isset( $names[ $i ] ) && $names[ $i ] ? sanitize_text_field( $names[ $i ] ) : ucwords( str_replace( '-', ' ', $slug ) );
			}
		}
		asort( $categories );
		return $categories;
	}



	/**
	 * Build field values for a location post.
	 *
	 * @param \WP_Post $post Location post.
	 * @param array    $fields Field definitions.
	 * @return array
	 */
	private function build_location_fields( $post, $fields ) {
		$output = array();
		foreach ( $fields as $field ) {
			$key = isset( $field['key'] ) ? $field['key'] : '';
			if ( ! $key ) {
				continue;
			}

			if ( 'title' === $key ) {
				$value = get_the_title( $post );
			} else {
				$value = get_post_meta( $post->ID, Location_Post_Type::META_PREFIX . $key, true );
			}

			$value = is_scalar( $value ) ? (string) $value : '';
			$output[ $key ] = array(
				'key'        => sanitize_key( $key ),
				'label'      => isset( $field['label'] ) ? sanitize_text_field( $field['label'] ) : ucwords( str_replace( '_', ' ', $key ) ),
				'type'       => isset( $field['type'] ) ? sanitize_key( $field['type'] ) : 'text',
				'value'      => in_array( ( isset( $field['type'] ) ? $field['type'] : '' ), array( 'textarea', 'wysiwyg' ), true ) ? wp_kses_post( $value ) : sanitize_text_field( $value ),
				'showCard'   => true,
				'showPopup'  => true,
				'searchable' => true,
			);
		}

		return $output;
	}

	/**
	 * Check whether a backend-managed field is visible in a context.
	 *
	 * @param array  $location Location data.
	 * @param string $key Field key.
	 * @param string $context card|popup.
	 * @return bool
	 */
	private function location_field_visible( $location, $key, $context ) {
		if ( ! isset( $location['fields'][ $key ] ) ) {
			return true;
		}

		$flag = 'popup' === $context ? 'showPopup' : 'showCard';
		return ! empty( $location['fields'][ $key ][ $flag ] );
	}

	/**
	 * Get a display value from a location field.
	 *
	 * @param array  $location Location data.
	 * @param string $key Field key.
	 * @return string
	 */
	private function location_field_value( $location, $key ) {
		if ( isset( $location['fields'][ $key ]['value'] ) ) {
			return (string) $location['fields'][ $key ]['value'];
		}

		return isset( $location[ $key ] ) ? (string) $location[ $key ] : '';
	}

	/**
	 * Category options for the Elementor include-categories control.
	 *
	 * @return array
	 */
	private function get_location_category_options() {
		$options = array();
		if ( ! taxonomy_exists( Location_Post_Type::TAXONOMY ) ) {
			return $options;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => Location_Post_Type::TAXONOMY,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}

		return $options;
	}

	/**
	 * Return the safest Elementor icon control type for the installed Elementor version.
	 *
	 * @return string
	 */
	private function icons_control_type() {
		if ( defined( 'Elementor\\Controls_Manager::ICONS' ) ) {
			return Controls_Manager::ICONS;
		}

		if ( defined( 'Elementor\\Controls_Manager::ICON' ) ) {
			return Controls_Manager::ICON;
		}

		return 'icons';
	}

	/**
	 * Safely render an Elementor icon with a fallback for older Elementor versions.
	 *
	 * @param array|string $icon Icon setting.
	 * @param string       $fallback Fallback markup/text.
	 * @return string
	 */
	private function render_icon_html( $icon, $fallback = '' ) {
		if ( class_exists( '\\Elementor\\Icons_Manager' ) && method_exists( '\\Elementor\\Icons_Manager', 'render_icon' ) ) {
			$rendered = \Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ), false );
			if ( ! empty( $rendered ) ) {
				return $this->sanitize_icon_markup( $rendered );
			}
		}

		$value = '';
		if ( is_array( $icon ) && ! empty( $icon['value'] ) && is_string( $icon['value'] ) ) {
			$value = $this->sanitize_icon_class_list( $icon['value'] );
		} elseif ( is_string( $icon ) ) {
			$value = $this->sanitize_icon_class_list( $icon );
		}

		if ( $value ) {
			return '<i class="' . esc_attr( $value ) . '" aria-hidden="true"></i>';
		}

		return esc_html( $fallback );
	}


	/**
	 * Sanitize icon markup from Elementor icon controls.
	 *
	 * @param string $html Raw HTML.
	 * @return string
	 */
	private function sanitize_icon_markup( $html ) {
		if ( empty( $html ) || ! is_string( $html ) ) {
			return '';
		}

		if ( false !== stripos( $html, '<svg' ) ) {
			return Security::sanitize_svg( $html );
		}

		$allowed = array(
			'i'    => array(
				'class'       => true,
				'aria-hidden' => true,
			),
			'span' => array(
				'class'       => true,
				'aria-hidden' => true,
			),
		);

		return wp_kses( $html, $allowed );
	}

	/**
	 * Sanitize a Font Awesome class list while preserving spaces.
	 *
	 * @param string $class_string Class string.
	 * @return string
	 */
	private function sanitize_icon_class_list( $class_string ) {
		$classes = preg_split( '/\s+/', (string) $class_string );
		$classes = array_filter( array_map( 'sanitize_html_class', $classes ) );
		return implode( ' ', $classes );
	}

	/**
	 * Get global button icon HTML.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	private function get_button_icon_html( $settings ) {
		if ( empty( $settings['button_icon'] ) ) {
			return '';
		}

		return $this->sanitize_icon_markup( $this->render_icon_html( $settings['button_icon'], '' ) );
	}

	/**
	 * Render button content with optional icon.
	 *
	 * @param array  $settings Settings.
	 * @param string $text Button text.
	 * @return string
	 */
	private function get_button_content_html( $settings, $text ) {
		$text_html = '<span class="ilm-button-text">' . esc_html( $text ) . '</span>';
		$icon      = $this->get_button_icon_html( $settings );

		if ( ! $icon ) {
			return $text_html;
		}

		$position  = Security::select( isset( $settings['button_icon_position'] ) ? $settings['button_icon_position'] : 'before', array( 'before', 'after' ), 'before' );
		$icon_html = '<span class="ilm-button-icon ilm-button-icon-' . esc_attr( $position ) . '" aria-hidden="true">' . $icon . '</span>';

		return 'after' === $position ? $text_html . $icon_html : $icon_html . $text_html;
	}

	/**
	 * Get search icon markup.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	private function get_search_icon_html( $settings ) {
		$type = Security::select( isset( $settings['search_icon_type'] ) ? $settings['search_icon_type'] : 'elementor_icon', array( 'elementor_icon', 'custom_svg' ), 'elementor_icon' );
		if ( 'custom_svg' === $type ) {
			return Security::sanitize_svg( isset( $settings['search_icon_svg'] ) ? $settings['search_icon_svg'] : '' );
		}
		return isset( $settings['search_icon'] ) ? $this->render_icon_html( $settings['search_icon'], '🔎' ) : '<span aria-hidden="true">🔎</span>';
	}

	/**
	 * Get arrow markup.
	 *
	 * @param array  $settings Settings.
	 * @param string $direction prev|next.
	 * @return string
	 */
	private function get_arrow_html( $settings, $direction ) {
		$type = Security::select( isset( $settings['arrow_icon_type'] ) ? $settings['arrow_icon_type'] : 'elementor_icon', array( 'elementor_icon', 'custom_svg', 'custom_image' ), 'elementor_icon' );
		$key  = 'prev' === $direction ? 'prev_arrow' : 'next_arrow';

		if ( 'custom_svg' === $type ) {
			return Security::sanitize_svg( isset( $settings[ $key . '_svg' ] ) ? $settings[ $key . '_svg' ] : '' );
		}

		if ( 'custom_image' === $type ) {
			$url = isset( $settings[ $key . '_image' ]['url'] ) ? esc_url_raw( $settings[ $key . '_image' ]['url'] ) : '';
			return $url ? '<img src="' . esc_url( $url ) . '" alt="" />' : esc_html( 'prev' === $direction ? '‹' : '›' );
		}

		$icon_key = 'prev' === $direction ? 'prev_arrow_icon' : 'next_arrow_icon';
		return isset( $settings[ $icon_key ] ) ? $this->render_icon_html( $settings[ $icon_key ], 'prev' === $direction ? '‹' : '›' ) : esc_html( 'prev' === $direction ? '‹' : '›' );
	}

	/**
	 * Get global marker icon HTML.
	 *
	 * @param array $settings Settings.
	 * @return string
	 */
	private function get_marker_icon_html( $settings ) {
		$type = Security::select( isset( $settings['marker_type'] ) ? $settings['marker_type'] : 'default', array( 'default', 'custom_image', 'elementor_icon', 'custom_svg' ), 'default' );
		if ( 'custom_svg' === $type ) {
			$url = isset( $settings['global_marker_svg']['url'] ) ? esc_url_raw( $settings['global_marker_svg']['url'] ) : '';
			return $url ? '<img class="ilm-uploaded-svg-marker" src="' . esc_url( $url ) . '" alt="" />' : '';
		}
		if ( 'elementor_icon' === $type && isset( $settings['global_marker_icon'] ) ) {
			return '<span class="ilm-marker-elementor-icon">' . $this->sanitize_icon_markup( $this->render_icon_html( $settings['global_marker_icon'], '' ) ) . '</span>';
		}
		return '';
	}


	/**
	 * Category marker map.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	private function get_category_markers( $settings ) {
		$markers = array();
		$items   = isset( $settings['category_markers'] ) && is_array( $settings['category_markers'] ) ? $settings['category_markers'] : array();
		foreach ( $items as $item ) {
			$category = isset( $item['category_name'] ) ? sanitize_text_field( $item['category_name'] ) : '';
			if ( ! $category ) {
				continue;
			}
			$slug = sanitize_title( $category );
			$markers[ $slug ] = array(
				'image' => isset( $item['category_marker_image']['url'] ) ? esc_url_raw( $item['category_marker_image']['url'] ) : '',
				'svg'   => isset( $item['category_marker_svg'] ) ? Security::sanitize_svg( $item['category_marker_svg'] ) : '',
			);
		}
		return $markers;
	}

	/**
	 * Per-location marker data.
	 *
	 * @param array $settings Settings.
	 * @param array $location Location.
	 * @param array $category_markers Category marker map.
	 * @return array
	 */
	private function get_location_marker_data( $settings, $location, $category_markers ) {
		$type   = Security::select( isset( $settings['marker_type'] ) ? $settings['marker_type'] : 'default', array( 'default', 'custom_image', 'elementor_icon', 'custom_svg' ), 'default' );
		$image  = isset( $settings['global_marker_image']['url'] ) ? esc_url_raw( $settings['global_marker_image']['url'] ) : '';
		$html   = $this->get_marker_icon_html( $settings );
		$cat    = isset( $category_markers[ $location['categorySlug'] ] ) ? $category_markers[ $location['categorySlug'] ] : array();

		if ( ! empty( $location['marker_image'] ) ) {
			$type  = 'custom_image';
			$image = $location['marker_image'];
		}

		if ( ! empty( $cat['image'] ) ) {
			$type  = 'custom_image';
			$image = $cat['image'];
		}

		if ( ! empty( $cat['svg'] ) ) {
			$type = 'custom_svg';
			$html = $cat['svg'];
		}

		return array(
			'type'  => $type,
			'image' => $image,
			'html'  => $html,
		);
	}
}
