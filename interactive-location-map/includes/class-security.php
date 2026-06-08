<?php
/**
 * Security helpers.
 *
 * @package KBInteractiveLocationMap
 */

namespace KBInteractiveLocationMap\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitization helpers used by the widget and admin settings.
 */
class Security {

	/**
	 * Check latitude value.
	 *
	 * @param mixed $value Latitude.
	 * @return bool
	 */
	public static function is_valid_latitude( $value ) {
		return is_numeric( $value ) && (float) $value >= -90 && (float) $value <= 90;
	}

	/**
	 * Check longitude value.
	 *
	 * @param mixed $value Longitude.
	 * @return bool
	 */
	public static function is_valid_longitude( $value ) {
		return is_numeric( $value ) && (float) $value >= -180 && (float) $value <= 180;
	}

	/**
	 * Sanitize a numeric control value.
	 *
	 * @param mixed $value Raw value.
	 * @param float $default Default value.
	 * @return float
	 */
	public static function float_value( $value, $default = 0 ) {
		return is_numeric( $value ) ? (float) $value : (float) $default;
	}

	/**
	 * Sanitize an integer control value.
	 *
	 * @param mixed $value Raw value.
	 * @param int   $default Default value.
	 * @return int
	 */
	public static function int_value( $value, $default = 0 ) {
		return is_numeric( $value ) ? (int) $value : (int) $default;
	}

	/**
	 * Sanitize a yes/no switcher value.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function yes_no( $value ) {
		return 'yes' === $value ? 'yes' : 'no';
	}

	/**
	 * Sanitize a select value against allowed values.
	 *
	 * @param mixed  $value Raw value.
	 * @param array  $allowed Allowed values.
	 * @param string $default Default value.
	 * @return string
	 */
	public static function select( $value, $allowed, $default ) {
		$value = sanitize_key( (string) $value );
		return in_array( $value, $allowed, true ) ? $value : $default;
	}

	/**
	 * Sanitize URLs stored in Elementor controls.
	 *
	 * @param mixed $url Raw URL.
	 * @return string
	 */
	public static function url( $url ) {
		return esc_url_raw( is_string( $url ) ? $url : '' );
	}

	/**
	 * Sanitize a single location repeater item.
	 *
	 * @param array $item Raw item.
	 * @param int   $index Location index.
	 * @return array|null
	 */
	public static function sanitize_location( $item, $index ) {
		$item = is_array( $item ) ? $item : array();
		$lat  = isset( $item['latitude'] ) ? $item['latitude'] : '';
		$lng  = isset( $item['longitude'] ) ? $item['longitude'] : '';

		if ( ! self::is_valid_latitude( $lat ) || ! self::is_valid_longitude( $lng ) ) {
			return null;
		}

		$website_url = '';
		if ( isset( $item['website_url']['url'] ) ) {
			$website_url = self::url( $item['website_url']['url'] );
		} elseif ( isset( $item['website_url'] ) ) {
			$website_url = self::url( $item['website_url'] );
		}

		$button_url = '';
		if ( isset( $item['button_url']['url'] ) ) {
			$button_url = self::url( $item['button_url']['url'] );
		} elseif ( isset( $item['button_url'] ) ) {
			$button_url = self::url( $item['button_url'] );
		}

		$category = isset( $item['category'] ) ? sanitize_text_field( $item['category'] ) : '';
		$slug     = $category ? sanitize_title( $category ) : 'uncategorized';

		$marker_image = '';
		if ( isset( $item['marker_image']['url'] ) ) {
			$marker_image = self::url( $item['marker_image']['url'] );
		} elseif ( isset( $item['marker_image'] ) ) {
			$marker_image = self::url( $item['marker_image'] );
		}

		return array(
			'id'           => 'loc-' . absint( $index ),
			'index'        => absint( $index ),
			'title'        => isset( $item['location_title'] ) ? sanitize_text_field( $item['location_title'] ) : '',
			'address'      => isset( $item['address'] ) ? sanitize_textarea_field( $item['address'] ) : '',
			'lat'          => (float) $lat,
			'lng'          => (float) $lng,
			'phone'        => isset( $item['phone'] ) ? sanitize_text_field( $item['phone'] ) : '',
			'email'        => isset( $item['email'] ) ? sanitize_email( $item['email'] ) : '',
			'website_url'  => $website_url,
			'button_text'  => isset( $item['button_text'] ) ? sanitize_text_field( $item['button_text'] ) : '',
			'button_url'   => $button_url,
			'category'     => $category,
			'categorySlug' => $slug,
			'description'  => isset( $item['description'] ) ? wp_kses_post( $item['description'] ) : '',
			'marker_image' => $marker_image,
		);
	}

	/**
	 * Sanitize custom SVG markup.
	 *
	 * @param string $svg Raw SVG.
	 * @return string
	 */
	public static function sanitize_svg( $svg ) {
		if ( empty( $svg ) || ! is_string( $svg ) ) {
			return '';
		}

		$svg = preg_replace( '/<\s*(script|iframe|object|embed|foreignObject)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $svg );
		$svg = preg_replace( '/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $svg );
		$svg = preg_replace( '/\s(href|xlink:href)\s*=\s*("|\')\s*javascript:[^"\']*("|\')/i', '', $svg );

		$allowed = array(
			'svg'      => array(
				'xmlns'       => true,
				'viewBox'     => true,
				'viewbox'     => true,
				'width'       => true,
				'height'      => true,
				'fill'        => true,
				'stroke'      => true,
				'class'       => true,
				'role'        => true,
				'aria-hidden' => true,
			),
			'path'     => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'class'           => true,
			),
			'circle'   => array(
				'cx'           => true,
				'cy'           => true,
				'r'            => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
			'rect'     => array(
				'x'            => true,
				'y'            => true,
				'width'        => true,
				'height'       => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
			'line'     => array(
				'x1'           => true,
				'y1'           => true,
				'x2'           => true,
				'y2'           => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
			'polyline' => array(
				'points'       => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
			'polygon'  => array(
				'points'       => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
			'g'        => array(
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'class'        => true,
			),
		);

		return wp_kses( $svg, $allowed );
	}
}
