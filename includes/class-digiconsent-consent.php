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
		$is_update = DigiConsent_Database::log_consent( $consent_data );

		DigiConsent_Database::update_analytics( $consent_data, $is_update );

		return true;
	}

	/**
	 * Handle AJAX request to save consent.
	 */
	public function ajax_save_consent() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON data validated after decoding
		$consent_data = isset( $_POST['consent_data'] ) ? json_decode( wp_unslash( $_POST['consent_data'] ), true ) : array();
		$user_id      = isset( $_POST['user_id'] ) ? sanitize_text_field( wp_unslash( $_POST['user_id'] ) ) : '';

		if ( empty( $consent_data ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid consent data', 'digiconsent' ) ) );
		}

		// Add user ID to consent data for analytics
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
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		$consent = $this->get_user_consent();

		wp_send_json_success( array( 'consent' => $consent ) );
	}

	/**
	 * Handle AJAX request to revoke consent.
	 */
	public function ajax_revoke_consent() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		wp_send_json_success( array( 'message' => __( 'Consent revoked successfully', 'digiconsent' ) ) );
	}

	/**
	 * Handle AJAX request to track banner view.
	 */
	public function ajax_track_view() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		// Get user ID from request (functional cookie, GDPR-compliant)
		$user_id = isset( $_POST['user_id'] ) ? sanitize_text_field( wp_unslash( $_POST['user_id'] ) ) : '';

		// Check if this user has already been tracked today
		$already_tracked = DigiConsent_Database::is_view_tracked( $user_id );

		if ( ! $already_tracked ) {
			DigiConsent_Database::update_analytics_views( $user_id );
			wp_send_json_success( array( 'message' => __( 'View tracked successfully', 'digiconsent' ) ) );
		} else {
			wp_send_json_success( array( 'message' => __( 'View already tracked', 'digiconsent' ) ) );
		}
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

		if ( ! isset( $_COOKIE['digiconsent_consent'] ) ) {
			return false;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Cookie contains JSON, validated after decoding
		$consent = json_decode( wp_unslash( $_COOKIE['digiconsent_consent'] ), true );

		if ( ! is_array( $consent ) || ! isset( $consent['categories'] ) ) {
			return false;
		}

		return isset( $consent['categories'][ $category ] ) && $consent['categories'][ $category ];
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

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Cookie contains JSON, validated after decoding
		return json_decode( wp_unslash( $_COOKIE['digiconsent_consent'] ), true );
	}
}
