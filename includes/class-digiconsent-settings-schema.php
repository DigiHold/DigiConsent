<?php
/**
 * What each setting is: its tab, its type and its limits. Saving and the import both read it.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Typed list of the settings stored in the digiconsent_settings option.
 */
class DigiConsent_Settings_Schema {

	/**
	 * Settings by tab. DigiConsent Pro adds its tabs through the filter.
	 *
	 * @return array<string, array<string, array>>
	 */
	public static function get() {
		$color = array( 'type' => 'color' );

		$schema = array(
			'general'       => array(
				'layout'                      => array(
					'type'    => 'choice',
					'options' => array( 'bottom', 'top', 'side', 'fullscreen' ),
					'default' => 'bottom',
				),
				'position'                    => array(
					'type'    => 'choice',
					'options' => array( 'left', 'right' ),
					'default' => 'left',
				),
				'consent_behavior'            => array(
					'type'    => 'choice',
					'options' => array( 'notice-only', 'opt-in', 'opt-out' ),
					'default' => 'notice-only',
				),
				'pre_heading_text'            => array( 'type' => 'text' ),
				'heading_text'                => array( 'type' => 'text' ),
				'description_text'            => array( 'type' => 'textarea' ),
				'privacy_policy_page'         => array( 'type' => 'page' ),
				'privacy_policy_text'         => array( 'type' => 'text' ),
				'consent_expiry'              => array(
					'type'    => 'int',
					'min'     => 1,
					'max'     => 3650,
					'default' => 365,
				),
				'show_accept_button'          => array( 'type' => 'bool' ),
				'accept_button_text'          => array( 'type' => 'text' ),
				'show_reject_button'          => array( 'type' => 'bool' ),
				'reject_button_text'          => array( 'type' => 'text' ),
				'show_settings_button'        => array( 'type' => 'bool' ),
				'settings_button_text'        => array( 'type' => 'text' ),
				'cookie_settings_title'       => array( 'type' => 'text' ),
				'cookie_settings_description' => array( 'type' => 'textarea' ),
				'enable_gcm'                  => array( 'type' => 'bool' ),
				'gcm_default_state'           => array(
					'type'    => 'choice',
					'options' => array( 'denied', 'granted' ),
					'default' => 'denied',
				),
				'gcm_url_passthrough'         => array( 'type' => 'bool' ),
				'gcm_ads_data_redaction'      => array( 'type' => 'bool' ),
				'gpc_enabled'                 => array( 'type' => 'bool' ),
				'gpc_scope'                   => array(
					'type'    => 'choice',
					'options' => array( 'everywhere', 'us_states' ),
					'default' => 'everywhere',
				),
				'gpc_us_states'               => array( 'type' => 'codes' ),
				'dns_footer_link'             => array( 'type' => 'bool' ),
				'dns_link_text'               => array( 'type' => 'text' ),
				'log_consent'                 => array( 'type' => 'bool' ),
				'anonymize_ip'                => array( 'type' => 'bool' ),
				'log_retention_days'          => array(
					'type'    => 'int',
					'min'     => 30,
					'max'     => 3650,
					'default' => 730,
				),
				'enable_analytics'            => array( 'type' => 'bool' ),
			),
			'design'        => array(
				'background_color'                 => $color,
				'pre_heading_color'                => $color,
				'heading_color'                    => $color,
				'text_color'                       => $color,
				'border_radius'                    => array(
					'type'    => 'css',
					'default' => '12px',
				),
				'box_shadow'                       => array( 'type' => 'bool' ),
				'overlay_opacity'                  => array(
					'type'    => 'int',
					'min'     => 0,
					'max'     => 100,
					'default' => 50,
				),
				'accept_button_color'              => $color,
				'accept_button_text_color'         => $color,
				'accept_button_hover_color'        => $color,
				'accept_button_hover_text_color'   => $color,
				'reject_button_color'              => $color,
				'reject_button_text_color'         => $color,
				'reject_button_hover_color'        => $color,
				'reject_button_hover_text_color'   => $color,
				'settings_button_color'            => $color,
				'settings_button_text_color'       => $color,
				'settings_button_hover_color'      => $color,
				'settings_button_hover_text_color' => $color,
				'animation_type'                   => array(
					'type'    => 'choice',
					'options' => array( 'slide', 'fade', 'zoom', 'none' ),
					'default' => 'slide',
				),
				'animation_speed'                  => array(
					'type'    => 'int',
					'min'     => 0,
					'max'     => 2000,
					'default' => 400,
				),
				'show_logo'                        => array( 'type' => 'bool' ),
				'logo_url'                         => array( 'type' => 'url' ),
				'logo_width'                       => array(
					'type'    => 'css',
					'default' => '100px',
				),
				'logo_height'                      => array(
					'type'    => 'css',
					'default' => '64px',
				),
			),
			'import-export' => array(
				'delete_data_on_uninstall' => array( 'type' => 'bool' ),
			),
		);

		/**
		 * Settings by tab, with their type.
		 *
		 * @since 1.1.0
		 *
		 * @param array $schema Settings by tab.
		 */
		return apply_filters( 'digiconsent_settings_schema', $schema );
	}

	/**
	 * The settings of one tab, or an empty array when the tab has none.
	 *
	 * @param string $tab Tab id.
	 * @return array
	 */
	public static function get_tab( $tab ) {
		$schema = self::get();

		return isset( $schema[ $tab ] ) ? $schema[ $tab ] : array();
	}

	/**
	 * One value, cleaned for its type. A value that does not fit keeps the stored one, then the default.
	 *
	 * @param mixed $value    Posted value.
	 * @param array $field    Field definition.
	 * @param mixed $previous Stored value.
	 * @return mixed
	 */
	public static function clean( $value, array $field, $previous = null ) {
		$fallback = null !== $previous ? $previous : ( isset( $field['default'] ) ? $field['default'] : '' );

		if ( is_array( $value ) && empty( $field['multiple'] ) ) {
			return $fallback;
		}

		switch ( $field['type'] ) {
			case 'bool':
				return ! empty( $value ) && 'false' !== $value && '0' !== $value;

			case 'int':
				if ( ! is_numeric( $value ) ) {
					return $fallback;
				}
				$number = (int) round( (float) $value );
				$min    = isset( $field['min'] ) ? $field['min'] : PHP_INT_MIN;
				$max    = isset( $field['max'] ) ? $field['max'] : PHP_INT_MAX;
				return max( $min, min( $max, $number ) );

			case 'page':
				return absint( $value );

			case 'choice':
				return in_array( (string) $value, $field['options'], true ) ? (string) $value : $fallback;

			case 'color':
				$color = self::clean_color( $value );
				return '' !== $color ? $color : $fallback;

			case 'css':
				$length = self::clean_css_length( $value );
				return '' !== $length ? $length : $fallback;

			case 'url':
				return esc_url_raw( (string) $value );

			case 'textarea':
				return sanitize_textarea_field( (string) $value );

			case 'html':
				return wp_kses_post( (string) $value );

			case 'codes':
				$codes = preg_split( '/[\s,;]+/', strtoupper( (string) $value ) );
				$codes = array_filter(
					$codes,
					static function ( $code ) {
						return (bool) preg_match( '/^[A-Z0-9]{2,3}$/', $code );
					}
				);
				return implode( ',', array_unique( $codes ) );

			case 'list':
				$items = is_array( $value ) ? $value : explode( ',', (string) $value );
				return implode( ',', array_filter( array_map( 'sanitize_text_field', array_map( 'trim', $items ) ) ) );

			default:
				return sanitize_text_field( (string) $value );
		}
	}

	/**
	 * A colour as the picker writes it: hex with or without alpha, rgb, rgba, hsl or hsla with numbers only.
	 *
	 * @param mixed $value Posted colour.
	 * @return string The colour, or an empty string.
	 */
	public static function clean_color( $value ) {
		$value = trim( (string) $value );

		if ( preg_match( '/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value ) ) {
			return $value;
		}

		if ( preg_match( '/^(rgba?|hsla?)\(\s*[0-9.]+%?\s*,\s*[0-9.]+%?\s*,\s*[0-9.]+%?\s*(,\s*[0-9.]+%?\s*)?\)$/i', $value ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * One to four CSS lengths (12px, 1.5rem, 50%, auto), as the radius and logo size fields take.
	 *
	 * @param mixed $value Posted length.
	 * @return string The length, or an empty string.
	 */
	public static function clean_css_length( $value ) {
		$value = trim( preg_replace( '/\s+/', ' ', (string) $value ) );

		if ( preg_match( '/^\d*\.?\d+$/', $value ) ) {
			return $value . 'px';
		}

		$part = '(\d*\.?\d+(px|rem|em|%|vw|vh)|0|auto)';

		return preg_match( '/^' . $part . '( ' . $part . '){0,3}$/', $value ) ? $value : '';
	}
}
