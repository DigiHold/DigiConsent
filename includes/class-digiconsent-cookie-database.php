<?php
/**
 * Cookie Database Class
 *
 * Provides a database of pre-defined cookies for common services.
 * This helps users understand what cookies are set by popular third-party services.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cookie Database class containing pre-defined cookie definitions.
 */
class DigiConsent_Cookie_Database {

	/**
	 * Get all pre-defined cookies organized by category.
	 *
	 * @return array Array of cookies grouped by category.
	 */
	public static function get_all_cookies() {
		return array(
			'necessary'  => self::get_necessary_cookies(),
			'analytics'  => self::get_analytics_cookies(),
			'marketing'  => self::get_marketing_cookies(),
			'functional' => self::get_functional_cookies(),
		);
	}

	/**
	 * Get cookies for a specific category.
	 *
	 * @param string $category Category key.
	 * @return array Array of cookies for the category.
	 */
	public static function get_cookies_by_category( $category ) {
		$all_cookies = self::get_all_cookies();
		return isset( $all_cookies[ $category ] ) ? $all_cookies[ $category ] : array();
	}

	/**
	 * Get cookies that should be displayed based on enabled services.
	 *
	 * @param string $category     Category key.
	 * @param array  $category_data Category settings data.
	 * @return array Filtered array of cookies.
	 */
	public static function get_active_cookies( $category, $category_data ) {
		$cookies             = self::get_cookies_by_category( $category );
		$active_cookies      = array();
		$enabled_services    = self::get_enabled_services( $category, $category_data );
		$enabled_opt_cookies = isset( $category_data['optional_cookies'] ) ? (array) $category_data['optional_cookies'] : array();

		foreach ( $cookies as $cookie ) {
			// Skip if service is not enabled and not core.
			if ( ! in_array( $cookie['service'], $enabled_services, true ) && 'core' !== $cookie['service'] ) {
				continue;
			}

			// Check if this is an optional cookie.
			$is_optional = isset( $cookie['optional'] ) && true === $cookie['optional'];

			if ( $is_optional ) {
				// Only include optional cookies if explicitly enabled.
				// Replace * with 'wildcard' for consistent key generation.
				$safe_name  = str_replace( '*', 'wildcard', $cookie['name'] );
				$cookie_key = sanitize_key( $cookie['service'] . '_' . $safe_name );
				if ( in_array( $cookie_key, $enabled_opt_cookies, true ) ) {
					$active_cookies[] = $cookie;
				}
			} else {
				// Always include required cookies for enabled services.
				$active_cookies[] = $cookie;
			}
		}

		/**
		 * Filter active cookies for a category.
		 *
		 * @param array  $active_cookies  Active cookies to display.
		 * @param string $category        Category key.
		 * @param array  $category_data   Category settings.
		 */
		return apply_filters( 'digiconsent_active_cookies', $active_cookies, $category, $category_data );
	}

	/**
	 * Get optional cookies grouped by service for admin UI.
	 *
	 * @param string $category Category key.
	 * @return array Array of optional cookies grouped by service.
	 */
	public static function get_optional_cookies_by_service( $category ) {
		$cookies  = self::get_cookies_by_category( $category );
		$optional = array();

		foreach ( $cookies as $cookie ) {
			if ( isset( $cookie['optional'] ) && true === $cookie['optional'] ) {
				$service = $cookie['service'];
				if ( ! isset( $optional[ $service ] ) ) {
					$optional[ $service ] = array();
				}
				$optional[ $service ][] = $cookie;
			}
		}

		return $optional;
	}

	/**
	 * Determine which services are enabled based on category settings.
	 *
	 * @param string $category      Category key.
	 * @param array  $category_data Category settings data.
	 * @return array Array of enabled service identifiers.
	 */
	private static function get_enabled_services( $category, $category_data ) {
		$services = array( 'core' ); // Core is always enabled.

		switch ( $category ) {
			case 'necessary':
				if ( ! empty( $category_data['google_maps_api_key'] ) ) {
					$services[] = 'google_maps';
				}
				if ( ! empty( $category_data['recaptcha_site_key'] ) ) {
					$services[] = 'recaptcha';
				}
				// WordPress core cookies are always active.
				$services[] = 'wordpress'; // phpcs:ignore WordPress.WP.CapitalPDangit.MisspelledInText -- Service key, matches the 'service' of each core cookie below.
				break;

			case 'analytics':
				if ( ! empty( $category_data['gtm_id'] ) ) {
					$services[] = 'gtm';
				}
				if ( ! empty( $category_data['ga4_id'] ) ) {
					$services[] = 'ga4';
				}
				if ( ! empty( $category_data['hotjar_id'] ) ) {
					$services[] = 'hotjar';
				}
				break;

			case 'marketing':
				if ( ! empty( $category_data['facebook_pixel_id'] ) ) {
					$services[] = 'facebook';
				}
				if ( ! empty( $category_data['tiktok_pixel_id'] ) ) {
					$services[] = 'tiktok';
				}
				if ( ! empty( $category_data['linkedin_partner_id'] ) ) {
					$services[] = 'linkedin';
				}
				break;

			case 'functional':
				if ( ! empty( $category_data['intercom_app_id'] ) ) {
					$services[] = 'intercom';
				}
				if ( ! empty( $category_data['zendesk_key'] ) ) {
					$services[] = 'zendesk';
				}
				break;
		}

		return $services;
	}

	/**
	 * Get the cookies the banner itself sets, as front.js names them.
	 *
	 * @return array Array of cookie definitions.
	 */
	private static function get_own_cookies() {
		$settings = digiconsent_get_settings();
		$days     = empty( $settings['consent_expiry'] ) ? 365 : (int) $settings['consent_expiry'];
		$cookies  = array(
			array(
				'name'     => 'digiconsent_consent',
				'provider' => __( 'This website', 'digiconsent' ),
				'purpose'  => __( 'Stores your cookie consent preferences.', 'digiconsent' ),
				'expiry'   => 365 === $days
					? __( '1 year', 'digiconsent' )
					/* translators: %s: number of days. */
					: sprintf( _n( '%s day', '%s days', $days, 'digiconsent' ), number_format_i18n( $days ) ),
				'service'  => 'core',
			),
		);

		// The banner script creates the visitor id only for the consent log and the banner analytics, both on by default.
		$logs   = ! isset( $settings['log_consent'] ) || ! empty( $settings['log_consent'] );
		$counts = ! isset( $settings['enable_analytics'] ) || ! empty( $settings['enable_analytics'] );

		if ( $logs || $counts ) {
			$cookies[] = array(
				'name'     => 'digiconsent_id',
				'provider' => __( 'This website', 'digiconsent' ),
				'purpose'  => __( 'Holds a random ID used to record your cookie choices and to count the answers to the banner.', 'digiconsent' ),
				'expiry'   => __( '1 year', 'digiconsent' ),
				'service'  => 'core',
			);
		}

		return $cookies;
	}

	/**
	 * Get necessary cookies definitions.
	 *
	 * @return array Array of necessary cookie definitions.
	 */
	private static function get_necessary_cookies() {
		return array_merge(
			self::get_own_cookies(),
			array(
				// WordPress core cookies.
				array(
					'name'     => 'wordpress_logged_in_*',
					'provider' => 'WordPress',
					'purpose'  => __( 'Identifies logged-in users and their authentication details.', 'digiconsent' ),
					'expiry'   => __( '14 days / Session', 'digiconsent' ),
					'service'  => 'wordpress',
				),
				array(
					'name'     => 'wordpress_sec_*',
					'provider' => 'WordPress',
					'purpose'  => __( 'Stores authentication details for secure areas.', 'digiconsent' ),
					'expiry'   => __( '14 days / Session', 'digiconsent' ),
					'service'  => 'wordpress',
				),
				array(
					'name'     => 'wp-settings-*',
					'provider' => 'WordPress',
					'purpose'  => __( 'Stores user interface customization preferences.', 'digiconsent' ),
					'expiry'   => __( '1 year', 'digiconsent' ),
					'service'  => 'wordpress',
				),
				array(
					'name'     => 'wp-settings-time-*',
					'provider' => 'WordPress',
					'purpose'  => __( 'Stores the time when wp-settings cookie was set.', 'digiconsent' ),
					'expiry'   => __( '1 year', 'digiconsent' ),
					'service'  => 'wordpress',
				),
				// Google Maps.
				array(
					'name'     => 'NID',
					'provider' => 'Google',
					'purpose'  => __( 'Stores preferences and information for Google Maps.', 'digiconsent' ),
					'expiry'   => __( '6 months', 'digiconsent' ),
					'service'  => 'google_maps',
				),
				// reCAPTCHA.
				array(
					'name'     => '_GRECAPTCHA',
					'provider' => 'Google',
					'purpose'  => __( 'Used by reCAPTCHA to provide spam and bot protection.', 'digiconsent' ),
					'expiry'   => __( '6 months', 'digiconsent' ),
					'service'  => 'recaptcha',
				),
			)
		);
	}

	/**
	 * Get analytics cookies definitions.
	 *
	 * Includes required cookies (always shown) and optional cookies (user-enabled).
	 *
	 * @return array Array of analytics cookie definitions.
	 */
	private static function get_analytics_cookies() {
		return array(
			// Google Analytics 4 - Required cookies (always set).
			array(
				'name'     => '_ga',
				'provider' => 'Google',
				'purpose'  => __( 'Registers a unique ID to generate statistical data on website usage.', 'digiconsent' ),
				'expiry'   => __( '2 years', 'digiconsent' ),
				'service'  => 'ga4',
			),
			array(
				'name'     => '_ga_*',
				'provider' => 'Google',
				'purpose'  => __( 'Used by Google Analytics to store and count pageviews.', 'digiconsent' ),
				'expiry'   => __( '2 years', 'digiconsent' ),
				'service'  => 'ga4',
			),
			// Google Analytics 4 - Optional cookies.
			array(
				'name'        => '_gid',
				'provider'    => 'Google',
				'purpose'     => __( 'Registers a unique ID for 24-hour visitor tracking.', 'digiconsent' ),
				'expiry'      => __( '24 hours', 'digiconsent' ),
				'service'     => 'ga4',
				'optional'    => true,
				'label'       => __( 'Daily visitor tracking (_gid)', 'digiconsent' ),
				'description' => __( 'Enable if you use enhanced analytics features.', 'digiconsent' ),
			),
			// Google Tag Manager / Google Ads - Required cookie.
			array(
				'name'     => '_gcl_au',
				'provider' => 'Google',
				'purpose'  => __( 'Used by Google AdSense for experimenting with advertisement efficiency.', 'digiconsent' ),
				'expiry'   => __( '3 months', 'digiconsent' ),
				'service'  => 'gtm',
			),
			// Google Ads - Optional cookies.
			array(
				'name'        => '_gac_*',
				'provider'    => 'Google',
				'purpose'     => __( 'Contains campaign related information for Google Ads.', 'digiconsent' ),
				'expiry'      => __( '90 days', 'digiconsent' ),
				'service'     => 'gtm',
				'optional'    => true,
				'label'       => __( 'Google Ads campaigns (_gac_*)', 'digiconsent' ),
				'description' => __( 'Enable if you run Google Ads campaigns.', 'digiconsent' ),
			),
			// Hotjar - Required cookies.
			array(
				'name'     => '_hjSessionUser_*',
				'provider' => 'Hotjar',
				'purpose'  => __( 'Persists the Hotjar User ID across sessions.', 'digiconsent' ),
				'expiry'   => __( '1 year', 'digiconsent' ),
				'service'  => 'hotjar',
			),
			array(
				'name'     => '_hjSession_*',
				'provider' => 'Hotjar',
				'purpose'  => __( 'Holds current session data for analytics.', 'digiconsent' ),
				'expiry'   => __( '30 minutes', 'digiconsent' ),
				'service'  => 'hotjar',
			),
		);
	}

	/**
	 * Get marketing cookies definitions.
	 *
	 * Includes required cookies (always shown) and optional cookies (user-enabled).
	 *
	 * @return array Array of marketing cookie definitions.
	 */
	private static function get_marketing_cookies() {
		return array(
			// Facebook/Meta Pixel - Required cookie.
			array(
				'name'     => '_fbp',
				'provider' => 'Meta (Facebook)',
				'purpose'  => __( 'Used by Facebook to deliver advertisement products such as real-time bidding.', 'digiconsent' ),
				'expiry'   => __( '3 months', 'digiconsent' ),
				'service'  => 'facebook',
			),
			// Facebook - Optional cookies.
			array(
				'name'        => '_fbc',
				'provider'    => 'Meta (Facebook)',
				'purpose'     => __( 'Stores last visit timestamp and Facebook click identifier from ads.', 'digiconsent' ),
				'expiry'      => __( '2 years', 'digiconsent' ),
				'service'     => 'facebook',
				'optional'    => true,
				'label'       => __( 'Facebook Ads click tracking (_fbc)', 'digiconsent' ),
				'description' => __( 'Enable if you run Facebook Ads and need click attribution.', 'digiconsent' ),
			),
			// TikTok Pixel - Required cookie.
			array(
				'name'     => '_ttp',
				'provider' => 'TikTok',
				'purpose'  => __( 'Used by TikTok to track visitors and measure ad conversions.', 'digiconsent' ),
				'expiry'   => __( '13 months', 'digiconsent' ),
				'service'  => 'tiktok',
			),
			// LinkedIn Insight Tag - Required cookie.
			array(
				'name'     => 'li_gc',
				'provider' => 'LinkedIn',
				'purpose'  => __( 'Used by LinkedIn for tracking and analytics.', 'digiconsent' ),
				'expiry'   => __( '6 months', 'digiconsent' ),
				'service'  => 'linkedin',
			),
			// LinkedIn - Optional cookies.
			array(
				'name'        => 'AnalyticsSyncHistory',
				'provider'    => 'LinkedIn',
				'purpose'     => __( 'Used to store information about the time a sync took place for LinkedIn analytics.', 'digiconsent' ),
				'expiry'      => __( '30 days', 'digiconsent' ),
				'service'     => 'linkedin',
				'optional'    => true,
				'label'       => __( 'LinkedIn Analytics sync', 'digiconsent' ),
				'description' => __( 'Enable if you use LinkedIn conversion tracking.', 'digiconsent' ),
			),
			array(
				'name'        => 'UserMatchHistory',
				'provider'    => 'LinkedIn',
				'purpose'     => __( 'Used for LinkedIn Ads ID syncing.', 'digiconsent' ),
				'expiry'      => __( '30 days', 'digiconsent' ),
				'service'     => 'linkedin',
				'optional'    => true,
				'label'       => __( 'LinkedIn Ads matching', 'digiconsent' ),
				'description' => __( 'Enable if you run LinkedIn Ads campaigns.', 'digiconsent' ),
			),
		);
	}

	/**
	 * Get functional cookies definitions.
	 *
	 * Only includes the primary cookies that are actually set.
	 *
	 * @return array Array of functional cookie definitions.
	 */
	private static function get_functional_cookies() {
		return array(
			// Intercom - Required cookie.
			array(
				'name'     => 'intercom-id-*',
				'provider' => 'Intercom',
				'purpose'  => __( 'Visitor identifier for Intercom Messenger.', 'digiconsent' ),
				'expiry'   => __( '9 months', 'digiconsent' ),
				'service'  => 'intercom',
			),
			// Intercom - Optional cookies.
			array(
				'name'        => 'intercom-session-*',
				'provider'    => 'Intercom',
				'purpose'     => __( 'Session identifier for current Intercom session.', 'digiconsent' ),
				'expiry'      => __( '1 week', 'digiconsent' ),
				'service'     => 'intercom',
				'optional'    => true,
				'label'       => __( 'Intercom session tracking', 'digiconsent' ),
				'description' => __( 'Enable for persistent chat sessions.', 'digiconsent' ),
			),
			// Zendesk - Required cookie.
			array(
				'name'     => '__zlcmid',
				'provider' => 'Zendesk',
				'purpose'  => __( 'Used to identify a device across visits for the Zendesk Chat widget.', 'digiconsent' ),
				'expiry'   => __( '1 year', 'digiconsent' ),
				'service'  => 'zendesk',
			),
		);
	}

	/**
	 * Get cookie count for a category.
	 *
	 * @param string $category      Category key.
	 * @param array  $category_data Category settings data.
	 * @return int Number of active cookies.
	 */
	public static function get_cookie_count( $category, $category_data ) {
		$cookies = self::get_active_cookies( $category, $category_data );
		return count( $cookies );
	}
}
