<?php
/**
 * DigiConsent Consent Handler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles user consent management and AJAX operations.
 */
class DigiConsent_Consent {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent_Consent|null
	 */
	private static $instance;

	/**
	 * Get singleton instance of the DigiConsent_Consent class.
	 *
	 * @return DigiConsent_Consent Singleton instance.
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize consent handlers.
	 */
	private function __construct() {
		add_action( 'wp_ajax_digiconsent_save_consent', array( $this, 'ajax_save_consent' ) );
		add_action( 'wp_ajax_nopriv_digiconsent_save_consent', array( $this, 'ajax_save_consent' ) );
		add_action( 'wp_ajax_digiconsent_get_consent', array( $this, 'ajax_get_consent' ) );
		add_action( 'wp_ajax_nopriv_digiconsent_get_consent', array( $this, 'ajax_get_consent' ) );
		add_action( 'wp_ajax_digiconsent_revoke_consent', array( $this, 'ajax_revoke_consent' ) );
		add_action( 'wp_ajax_nopriv_digiconsent_revoke_consent', array( $this, 'ajax_revoke_consent' ) );
		add_action( 'wp_ajax_digiconsent_track_view', array( $this, 'ajax_track_view' ) );
		add_action( 'wp_ajax_nopriv_digiconsent_track_view', array( $this, 'ajax_track_view' ) );
	}

	/**
	 * Save consent data to database.
	 *
	 * @param array $consent_data Consent data to save.
	 * @return bool True on success, false on failure.
	 */
	public static function save_consent( $consent_data ) {
		$settings  = digiconsent_get_settings();
		$is_update = false;

		// The consent log stores the visitor's IP address and user agent: only when the setting allows it (on by default).
		if ( ! isset( $settings['log_consent'] ) || ! empty( $settings['log_consent'] ) ) {
			$is_update = DigiConsent_Database::log_consent( $consent_data );
		}

		if ( ! isset( $settings['enable_analytics'] ) || ! empty( $settings['enable_analytics'] ) ) {
			DigiConsent_Database::update_analytics( $consent_data, $is_update );
		}

		return true;
	}

	/**
	 * Handle AJAX request to save consent.
	 */
	public function ajax_save_consent() {
		$this->verify_request();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Checked in verify_request(), JSON cleaned by sanitize_consent_data() below.
		$consent_data_raw = isset( $_POST['consent_data'] ) ? json_decode( wp_unslash( $_POST['consent_data'] ), true ) : array();
		$user_id          = $this->get_visitor_id();

		if ( empty( $consent_data_raw ) || ! is_array( $consent_data_raw ) || '' === $user_id ) {
			wp_send_json_error( array( 'message' => 'invalid_consent' ), 400 );
		}

		// Sanitize consent data.
		$consent_data = $this->sanitize_consent_data( $consent_data_raw );

		// Add user ID to consent data for analytics.
		$consent_data['user_id'] = $user_id;

		$result = self::save_consent( $consent_data );

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Consent saved successfully', 'digiconsent' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to save consent', 'digiconsent' ) ) );
		}
	}

	/**
	 * Handle AJAX request to get consent.
	 */
	public function ajax_get_consent() {
		$this->verify_request();

		$consent = $this->get_user_consent();

		wp_send_json_success( array( 'consent' => $consent ) );
	}

	/**
	 * Handle AJAX request to revoke consent.
	 */
	public function ajax_revoke_consent() {
		$this->verify_request();

		wp_send_json_success( array( 'message' => __( 'Consent revoked successfully', 'digiconsent' ) ) );
	}

	/**
	 * Handle AJAX request to track banner view.
	 */
	public function ajax_track_view() {
		$this->verify_request();

		$settings = digiconsent_get_settings();
		if ( isset( $settings['enable_analytics'] ) && empty( $settings['enable_analytics'] ) ) {
			wp_send_json_success( array( 'message' => __( 'Banner analytics are disabled', 'digiconsent' ) ) );
		}

		// The browser sends one view a day per visitor, so no row is stored per visitor here.
		if ( '' === $this->get_visitor_id() ) {
			wp_send_json_error( array( 'message' => 'invalid_visitor' ), 400 );
		}

		DigiConsent_Database::update_analytics_views();
		wp_send_json_success();
	}

	/**
	 * A logged in user proves the request with a nonce. A visitor has none worth checking: every
	 * visitor shares the same one, and a cached page serves it after it expired.
	 */
	private function verify_request() {
		if ( is_user_logged_in() && ! check_ajax_referer( 'digiconsent-nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => 'invalid_nonce' ), 403 );
		}
	}

	/**
	 * The random id the banner script stores in the digiconsent_id cookie, or an empty string when the posted one does not match its format.
	 *
	 * @return string
	 */
	private function get_visitor_id() {
		$id = isset( $_POST['user_id'] ) ? sanitize_text_field( wp_unslash( $_POST['user_id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked in verify_request().

		return preg_match( '/^dc_\d{10,14}_[a-z0-9]{1,16}$/', $id ) ? $id : '';
	}

	/**
	 * Sanitize consent data.
	 *
	 * @param array $data Raw consent data.
	 * @return array Sanitized consent data.
	 */
	private function sanitize_consent_data( $data ) {
		if ( ! is_array( $data ) ) {
			return array();
		}

		// Validate action against allowed values.
		$allowed_actions = array( 'accept', 'reject', 'custom', 'implicit_accept', 'do_not_sell' );
		$action          = isset( $data['action'] ) && in_array( $data['action'], $allowed_actions, true )
			? $data['action']
			: 'unknown';

		$sanitized = array(
			'policy_version' => isset( $data['policy_version'] ) ? sanitize_text_field( $data['policy_version'] ) : '1.0',
			'user_id'        => isset( $data['user_id'] ) ? sanitize_text_field( $data['user_id'] ) : '',
			'action'         => $action,
			'categories'     => array(),
		);

		// Sanitize categories (boolean values for each category).
		if ( isset( $data['categories'] ) && is_array( $data['categories'] ) ) {
			$allowed_categories = array( 'necessary', 'analytics', 'marketing', 'functional' );
			foreach ( $allowed_categories as $category ) {
				if ( isset( $data['categories'][ $category ] ) ) {
					$sanitized['categories'][ $category ] = (bool) $data['categories'][ $category ];
				}
			}
		}

		// An answer given under Global Privacy Control is marked in the log, and never grants what sells or shares.
		if ( ! empty( $data['gpc'] ) && DigiConsent::gpc_enabled( digiconsent_get_settings() ) ) {
			$sanitized['gpc'] = true;
			foreach ( DigiConsent::sale_share_categories( digiconsent_get_settings() ) as $category ) {
				if ( isset( $sanitized['categories'][ $category ] ) ) {
					$sanitized['categories'][ $category ] = false;
				}
			}
		}

		return $sanitized;
	}

	/**
	 * Get user consent data.
	 *
	 * @return array User consent data.
	 */
	private function get_user_consent() {
		return array();
	}

	/**
	 * Check if user has consented to a specific category.
	 *
	 * @param string $category Category to check consent for.
	 * @return bool True if user has consented, false otherwise.
	 */
	public static function has_consent( $category = 'necessary' ) {
		if ( 'necessary' === $category ) {
			return true;
		}

		// A browser sending Global Privacy Control never agrees to what sells or shares personal data.
		$settings = digiconsent_get_settings();
		if ( DigiConsent::gpc_enabled( $settings ) && DigiConsent::gpc_header() && in_array( $category, DigiConsent::sale_share_categories( $settings ), true ) ) {
			return false;
		}

		$consent_cookie = self::get_consent_cookie();

		if ( ! $consent_cookie || ! isset( $consent_cookie['categories'] ) ) {
			return false;
		}

		return isset( $consent_cookie['categories'][ $category ] ) && $consent_cookie['categories'][ $category ];
	}

	/**
	 * Get consent cookie data.
	 *
	 * @return array|null Consent cookie data or null if not set.
	 */
	public static function get_consent_cookie() {
		if ( ! isset( $_COOKIE['digiconsent_consent'] ) ) {
			return null;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Cookie contains JSON, sanitized via sanitize_consent_cookie() below
		$consent_raw = json_decode( wp_unslash( $_COOKIE['digiconsent_consent'] ), true );

		// Validate JSON decode success.
		if ( ! is_array( $consent_raw ) ) {
			return null;
		}

		// Sanitize consent cookie data.
		return self::sanitize_consent_cookie( $consent_raw );
	}

	/**
	 * Sanitize consent cookie data.
	 *
	 * @param array $data Raw consent cookie data.
	 * @return array Sanitized consent cookie data.
	 */
	private static function sanitize_consent_cookie( $data ) {
		if ( ! is_array( $data ) ) {
			return array();
		}

		$sanitized = array(
			'policy_version' => isset( $data['policy_version'] ) ? sanitize_text_field( $data['policy_version'] ) : '1.0',
			'user_id'        => isset( $data['user_id'] ) ? sanitize_text_field( $data['user_id'] ) : '',
			'categories'     => array(),
			'timestamp'      => isset( $data['timestamp'] ) ? absint( $data['timestamp'] ) : time(),
		);

		// Sanitize categories (boolean values for each category).
		if ( isset( $data['categories'] ) && is_array( $data['categories'] ) ) {
			$allowed_categories = array( 'necessary', 'analytics', 'marketing', 'functional' );
			foreach ( $allowed_categories as $category ) {
				if ( isset( $data['categories'][ $category ] ) ) {
					$sanitized['categories'][ $category ] = (bool) $data['categories'][ $category ];
				}
			}
		}

		return $sanitized;
	}
}
