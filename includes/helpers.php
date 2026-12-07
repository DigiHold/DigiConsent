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
