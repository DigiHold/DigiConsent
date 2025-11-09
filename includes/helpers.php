<?php
/**
 * DigiConsent Helper Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if user has consented to a specific category.
 *
 * @param string $category Category to check consent for.
 * @return bool True if user has consented, false otherwise.
 */
function digiconsent_has_consent( $category = 'necessary' ) {
	return DigiConsent_Consent::has_consent( $category );
}

/**
 * Get user consent data from cookie.
 *
 * @return array|null Consent cookie data or null if not set.
 */
function digiconsent_get_consent() {
	return DigiConsent_Consent::get_consent_cookie();
}

/**
 * Get plugin settings.
 *
 * @return array Plugin settings.
 */
function digiconsent_get_settings() {
	return DigiConsent::get_cached_settings();
}

/**
 * Update plugin settings.
 *
 * @param array $settings Settings to update.
 * @return bool True on success, false on failure.
 */
function digiconsent_update_settings( $settings ) {
	return update_option( 'digiconsent_settings', $settings );
}

if ( ! function_exists( 'digiconsent_pro_has_access' ) ) {
	/**
	 * Check if Pro features should be accessible.
	 *
	 * @return bool True if Pro features are accessible.
	 */
	function digiconsent_pro_has_access() {
		if ( digiconsent_pro_is_local_environment() ) {
			return true;
		}

		$license_details = get_transient( 'digiconsent_pro_license_details' );

		if ( ! $license_details || ! isset( $license_details['status'] ) ) {
			return false;
		}

		return in_array( $license_details['status'], array( 'active', 'expired' ), true );
	}
}

if ( ! function_exists( 'digiconsent_pro_is_local_environment' ) ) {
	/**
	 * Check if the current environment is local/development.
	 *
	 * @return bool True if local environment.
	 */
	function digiconsent_pro_is_local_environment() {
		if ( function_exists( 'wp_get_environment_type' ) && in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) {
			return true;
		}

		$server_name = isset( $_SERVER['SERVER_NAME'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_NAME'] ) ) : '';
		$http_host   = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';

		$local_domains = array(
			'.local',
			'.test',
			'.dev',
			'localhost',
			'127.0.0.1',
			'::1',
		);

		foreach ( $local_domains as $domain ) {
			if ( false !== strpos( $server_name, $domain ) || false !== strpos( $http_host, $domain ) ) {
				return true;
			}
		}

		if ( preg_match( '/^192\.168\.\d{1,3}\.\d{1,3}$/', $server_name ) || preg_match( '/^192\.168\.\d{1,3}\.\d{1,3}$/', $http_host ) ) {
			return true;
		}

		if ( preg_match( '/^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $server_name ) || preg_match( '/^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $http_host ) ) {
			return true;
		}

		if ( preg_match( '/^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/', $server_name ) || preg_match( '/^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/', $http_host ) ) {
			return true;
		}

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			return true;
		}

		if ( defined( 'WP_LOCAL_DEV' ) && WP_LOCAL_DEV ) {
			return true;
		}

		return false;
	}
}
