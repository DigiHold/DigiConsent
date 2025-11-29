<?php
/**
 * DigiConsent Admin Interface
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages admin interface and settings pages.
 */
class DigiConsent_Admin {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent_Admin|null
	 */
	private static $instance;

	/**
	 * Get singleton instance of the DigiConsent_Admin class.
	 *
	 * @return DigiConsent_Admin Singleton instance.
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize admin hooks.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_init', array( $this, 'redirect_after_settings_save' ) );
		add_action( 'wp_ajax_digiconsent_save_settings', array( $this, 'ajax_save_settings' ) );
		add_action( 'wp_ajax_digiconsent_export_settings', array( $this, 'ajax_export_settings' ) );
		add_action( 'wp_ajax_digiconsent_import_settings', array( $this, 'ajax_import_settings' ) );
		add_action( 'admin_post_digiconsent_save_category_settings', array( $this, 'save_category_settings' ) );
	}

	/**
	 * Add admin menu pages.
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'DigiConsent', 'digiconsent' ),
			__( 'DigiConsent', 'digiconsent' ),
			'manage_options',
			'digiconsent',
			array( $this, 'render_dashboard_page' ),
			'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor"><path d="M257.5 27.6c-.8-5.4-4.9-9.8-10.3-10.6-22.1-3.1-44.6 .9-64.4 11.4l-74 39.5C89.1 78.4 73.2 94.9 63.4 115L26.7 190.6c-9.8 20.1-13 42.9-9.1 64.9l14.5 82.8c3.9 22.1 14.6 42.3 30.7 57.9l60.3 58.4c16.1 15.6 36.6 25.6 58.7 28.7l83 11.7c22.1 3.1 44.6-.9 64.4-11.4l74-39.5c19.7-10.5 35.6-27 45.4-47.2l36.7-75.5c9.8-20.1 13-42.9 9.1-64.9-.9-5.3-5.3-9.3-10.6-10.1-51.5-8.2-92.8-47.1-104.5-97.4-1.8-7.6-8-13.4-15.7-14.6-54.6-8.7-97.7-52-106.2-106.8zM208 144a32 32 0 1 1 0 64 32 32 0 1 1 0-64zM144 336a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm224-64a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg>' ),
			30
		);

		add_submenu_page(
			'digiconsent',
			__( 'Dashboard', 'digiconsent' ),
			__( 'Dashboard', 'digiconsent' ),
			'manage_options',
			'digiconsent',
			array( $this, 'render_dashboard_page' )
		);

		add_submenu_page(
			'digiconsent',
			__( 'Settings', 'digiconsent' ),
			__( 'Settings', 'digiconsent' ),
			'manage_options',
			'digiconsent-settings',
			array( $this, 'render_settings_page' )
		);

		add_submenu_page(
			'digiconsent',
			__( 'Consent Logs', 'digiconsent' ),
			__( 'Consent Logs', 'digiconsent' ),
			'manage_options',
			'digiconsent-logs',
			array( $this, 'render_logs_page' )
		);

		add_submenu_page(
			'digiconsent',
			__( 'Analytics', 'digiconsent' ),
			__( 'Analytics', 'digiconsent' ),
			'manage_options',
			'digiconsent-analytics',
			array( $this, 'render_analytics_page' )
		);
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( strpos( $hook, 'digiconsent' ) === false ) {
			return;
		}

		// Only load admin.js on settings pages (not license page)
		$is_settings_page = strpos( $hook, 'digiconsent' ) !== false && strpos( $hook, 'digiconsent-pro-license' ) === false;

		if ( $is_settings_page ) {
			wp_enqueue_code_editor( array( 'type' => 'text/html' ) );
			wp_enqueue_media();
		}

		wp_enqueue_style(
			'digiconsent-admin',
			DIGICONSENT_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			DIGICONSENT_VERSION
		);

		if ( $is_settings_page ) {
			// Enqueue Coloris color picker
			wp_enqueue_style(
				'digiconsent-coloris',
				DIGICONSENT_PLUGIN_URL . 'assets/css/coloris.min.css',
				array(),
				DIGICONSENT_VERSION
			);

			wp_enqueue_script(
				'digiconsent-coloris',
				DIGICONSENT_PLUGIN_URL . 'assets/js/coloris.min.js',
				array(),
				DIGICONSENT_VERSION,
				false
			);

			wp_enqueue_script(
				'digiconsent-admin',
				DIGICONSENT_PLUGIN_URL . 'assets/js/admin.js',
				array( 'jquery', 'digiconsent-coloris', 'code-editor', 'csslint', 'jshint', 'htmlhint' ),
				DIGICONSENT_VERSION,
				false
			);
		}

		if ( strpos( $hook, 'digiconsent_page_digiconsent-analytics' ) !== false ) {
			wp_enqueue_script(
				'digiconsent-chart',
				DIGICONSENT_PLUGIN_URL . 'assets/js/chart.min.js',
				array(),
				DIGICONSENT_VERSION,
				false
			);
		}

		wp_localize_script(
			'digiconsent-admin',
			'digiconsentAdmin',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'digiconsent-nonce' ),
				'pluginUrl' => DIGICONSENT_PLUGIN_URL,
			)
		);
	}

	/**
	 * Register plugin settings.
	 */
	public function register_settings() {
		register_setting(
			'digiconsent_settings',
			'digiconsent_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Redirect after settings save to add updated query parameter.
	 */
	public function redirect_after_settings_save() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Checking GET params for display/redirect only
		if ( ! isset( $_GET['settings-updated'] ) ) {
			return;
		}

		if ( ! isset( $_GET['page'] ) || ! in_array( $_GET['page'], array( 'digiconsent', 'digiconsent-settings' ), true ) ) {
			return;
		}

		$page = sanitize_text_field( wp_unslash( $_GET['page'] ) );
		$tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => $page,
					'tab'     => $tab,
					'updated' => 'true',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Sanitize plugin settings.
	 *
	 * @param array $input Input settings to sanitize.
	 * @return array Sanitized settings.
	 */
	public function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$existing_settings = get_option( 'digiconsent_settings', array() );

		if ( ! is_array( $existing_settings ) ) {
			$existing_settings = array();
		}

		// Free version checkboxes.
		$tab_checkboxes = array(
			'general' => array( 'show_accept_button', 'show_reject_button', 'show_settings_button', 'enable_gcm' ),
			'design'  => array( 'box_shadow', 'show_logo' ),
		);

		$tab_indicators = array(
			'general'  => array( 'layout', 'pre_heading_text', 'heading_text', 'description_text', 'accept_button_text', 'reject_button_text', 'settings_button_text', 'gcm_default_state' ),
			'design'   => array( 'background_color', 'border_radius', 'animation_type' ),
		);

		// Allow Pro plugin to add its own checkboxes and indicators.
		$tab_checkboxes = apply_filters( 'digiconsent_sanitize_tab_checkboxes', $tab_checkboxes );
		$tab_indicators = apply_filters( 'digiconsent_sanitize_tab_indicators', $tab_indicators );

		$sanitized = array();

		foreach ( $input as $key => $value ) {
			// Handle cookie categories (sanitize nested structure).
			if ( 'cookie_categories' === $key && is_array( $value ) ) {
				$sanitized[ $key ] = $this->sanitize_cookie_categories( $value );
			}
			// Handle location rules (Pro feature - sanitize nested structure).
			elseif ( 'location_rules' === $key && is_array( $value ) ) {
				$sanitized[ $key ] = $this->sanitize_location_rules( $value );
			}
			// Handle textareas that allow HTML/scripts (admin capability already verified).
			elseif ( in_array( $key, array( 'head_scripts', 'body_scripts', 'footer_scripts', 'description' ), true ) ) {
				// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$sanitized[ $key ] = is_string( $value ) ? $value : '';
			}
			// Handle arrays (but don't use array_map for nested arrays).
			elseif ( is_array( $value ) ) {
				$sanitized[ $key ] = array_map( 'sanitize_text_field', $value );
			}
			// Handle regular text fields.
			else {
				$sanitized[ $key ] = sanitize_text_field( $value );
			}
		}

		foreach ( $tab_checkboxes as $tab => $checkboxes ) {
			$tab_is_active = false;

			// Check if any indicator field is present (text fields, selects, etc.).
			foreach ( $tab_indicators[ $tab ] as $indicator ) {
				if ( isset( $sanitized[ $indicator ] ) ) {
					$tab_is_active = true;
					break;
				}
			}

			// Also check if any checkbox from this tab was submitted (even if checked).
			if ( ! $tab_is_active ) {
				foreach ( $checkboxes as $checkbox_field ) {
					if ( isset( $sanitized[ $checkbox_field ] ) ) {
						$tab_is_active = true;
						break;
					}
				}
			}

			// If tab is active, ensure all checkboxes have a value (false if not submitted).
			if ( $tab_is_active ) {
				foreach ( $checkboxes as $checkbox_field ) {
					if ( ! isset( $sanitized[ $checkbox_field ] ) ) {
						$sanitized[ $checkbox_field ] = false;
					}
				}
			}
		}

		$merged = array_merge( $existing_settings, $sanitized );

		// Allow Pro plugin to filter settings before saving.
		return apply_filters( 'digiconsent_sanitize_settings', $merged, $input, $existing_settings );
	}

	/**
	 * Sanitize cookie categories array.
	 *
	 * @param array $categories Cookie categories array.
	 * @return array Sanitized cookie categories.
	 */
	private function sanitize_cookie_categories( $categories ) {
		if ( ! is_array( $categories ) ) {
			return array();
		}

		$sanitized = array();
		$allowed_categories = array( 'necessary', 'analytics', 'marketing', 'functional' );

		foreach ( $categories as $category_key => $category_data ) {
			// Only allow valid category keys.
			if ( ! in_array( $category_key, $allowed_categories, true ) || ! is_array( $category_data ) ) {
				continue;
			}

			// Scripts are intentionally not sanitized as they need to contain custom JavaScript/HTML.
			// Only admins with manage_options capability can save these settings.
			// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$head_scripts   = isset( $category_data['head_scripts'] ) && is_string( $category_data['head_scripts'] ) ? $category_data['head_scripts'] : '';
			$body_scripts   = isset( $category_data['body_scripts'] ) && is_string( $category_data['body_scripts'] ) ? $category_data['body_scripts'] : '';
			$footer_scripts = isset( $category_data['footer_scripts'] ) && is_string( $category_data['footer_scripts'] ) ? $category_data['footer_scripts'] : '';
			// phpcs:enable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

			$sanitized[ $category_key ] = array(
				'enabled'                => ! empty( $category_data['enabled'] ),
				'default_state'          => ! empty( $category_data['default_state'] ),
				'name'                   => isset( $category_data['name'] ) ? sanitize_text_field( $category_data['name'] ) : '',
				'description'            => isset( $category_data['description'] ) ? wp_kses_post( $category_data['description'] ) : '',
				'head_scripts'           => $head_scripts,
				'body_scripts'           => $body_scripts,
				'footer_scripts'         => $footer_scripts,
				'gtm_id'                 => isset( $category_data['gtm_id'] ) ? sanitize_text_field( $category_data['gtm_id'] ) : '',
				'ga4_id'                 => isset( $category_data['ga4_id'] ) ? sanitize_text_field( $category_data['ga4_id'] ) : '',
				'hotjar_id'              => isset( $category_data['hotjar_id'] ) ? sanitize_text_field( $category_data['hotjar_id'] ) : '',
				'facebook_pixel_id'      => isset( $category_data['facebook_pixel_id'] ) ? sanitize_text_field( $category_data['facebook_pixel_id'] ) : '',
				'tiktok_pixel_id'        => isset( $category_data['tiktok_pixel_id'] ) ? sanitize_text_field( $category_data['tiktok_pixel_id'] ) : '',
				'linkedin_partner_id'    => isset( $category_data['linkedin_partner_id'] ) ? sanitize_text_field( $category_data['linkedin_partner_id'] ) : '',
				'google_maps_api_key'    => isset( $category_data['google_maps_api_key'] ) ? sanitize_text_field( $category_data['google_maps_api_key'] ) : '',
				'recaptcha_site_key'     => isset( $category_data['recaptcha_site_key'] ) ? sanitize_text_field( $category_data['recaptcha_site_key'] ) : '',
				'intercom_app_id'        => isset( $category_data['intercom_app_id'] ) ? sanitize_text_field( $category_data['intercom_app_id'] ) : '',
				'zendesk_key'            => isset( $category_data['zendesk_key'] ) ? sanitize_text_field( $category_data['zendesk_key'] ) : '',
			);
		}

		return $sanitized;
	}

	/**
	 * Sanitize location rules array.
	 *
	 * @param array $rules Location rules array.
	 * @return array Sanitized location rules.
	 */
	private function sanitize_location_rules( $rules ) {
		if ( ! is_array( $rules ) ) {
			return array();
		}

		// Allow Pro plugin to sanitize location rules (Pro feature).
		return apply_filters( 'digiconsent_sanitize_location_rules', $rules );
	}

	/**
	 * Render dashboard page.
	 */
	public function render_dashboard_page() {
		$summary = DigiConsent_Analytics::get_summary();
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		$settings = get_option( 'digiconsent_settings', array() );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- GET param used for tab navigation only
		$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/settings.php';
	}

	/**
	 * Render consent logs page.
	 */
	public function render_logs_page() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- GET param used for pagination only
		$page = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
		$per_page = 50;
		$offset = ( $page - 1 ) * $per_page;

		$logs = DigiConsent_Database::get_consent_logs(
			array(
				'limit'  => $per_page,
				'offset' => $offset,
			)
		);

		$total_logs = DigiConsent_Database::get_total_consent_logs();
		$total_pages = ceil( $total_logs / $per_page );

		require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/logs.php';
	}

	/**
	 * Render analytics page.
	 */
	public function render_analytics_page() {
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/analytics.php';
	}

	/**
	 * Handle AJAX request to save settings.
	 */
	public function ajax_save_settings() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'digiconsent' ) ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Complex JSON data sanitized below
		$settings_raw = isset( $_POST['settings'] ) ? json_decode( wp_unslash( $_POST['settings'] ), true ) : array();

		if ( empty( $settings_raw ) || ! is_array( $settings_raw ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid settings data', 'digiconsent' ) ) );
		}

		// Sanitize settings using the existing sanitization method.
		$settings = $this->sanitize_settings( $settings_raw );

		update_option( 'digiconsent_settings', $settings );

		wp_send_json_success( array( 'message' => __( 'Settings saved successfully', 'digiconsent' ) ) );
	}

	/**
	 * Handle AJAX request to export settings.
	 */
	public function ajax_export_settings() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'digiconsent' ) ) );
		}

		$settings = get_option( 'digiconsent_settings', array() );

		wp_send_json_success(
			array(
				'settings' => $settings,
				'version'  => DIGICONSENT_VERSION,
				'date'     => current_time( 'mysql' ),
			)
		);
	}

	/**
	 * Handle AJAX request to import settings.
	 */
	public function ajax_import_settings() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'digiconsent' ) ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Complex JSON data sanitized after decoding
		$import_data = isset( $_POST['import_data'] ) ? json_decode( wp_unslash( $_POST['import_data'] ), true ) : array();

		// Validate import data structure and JSON decode success.
		if ( empty( $import_data ) || ! is_array( $import_data ) || ! isset( $import_data['settings'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid import data: Missing settings or malformed JSON', 'digiconsent' ) ) );
		}

		// Validate that settings is an array.
		if ( ! is_array( $import_data['settings'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid import data: Settings must be an array', 'digiconsent' ) ) );
		}

		// Optional: Check version compatibility (warn but don't block).
		$current_version = DIGICONSENT_VERSION;
		$import_version = isset( $import_data['version'] ) ? sanitize_text_field( $import_data['version'] ) : '';
		$version_mismatch = false;

		if ( ! empty( $import_version ) && version_compare( $import_version, $current_version, '!=' ) ) {
			$version_mismatch = true;
		}

		// Get current settings to merge with imported settings.
		$existing_settings = get_option( 'digiconsent_settings', array() );

		if ( ! is_array( $existing_settings ) ) {
			$existing_settings = array();
		}

		// Sanitize imported settings using the same sanitization callback.
		$sanitized_settings = $this->sanitize_settings( $import_data['settings'] );

		// Validate critical data structures.
		if ( isset( $sanitized_settings['location_rules'] ) && ! is_array( $sanitized_settings['location_rules'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid import data: Location rules must be an array', 'digiconsent' ) ) );
		}

		if ( isset( $sanitized_settings['cookie_categories'] ) && ! is_array( $sanitized_settings['cookie_categories'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid import data: Cookie categories must be an array', 'digiconsent' ) ) );
		}

		// Update the option with sanitized settings.
		$updated = update_option( 'digiconsent_settings', $sanitized_settings );

		if ( ! $updated && $sanitized_settings !== $existing_settings ) {
			wp_send_json_error( array( 'message' => __( 'Failed to update settings. Please try again.', 'digiconsent' ) ) );
		}

		// Prepare success message.
		$message = __( 'Settings imported successfully!', 'digiconsent' );

		if ( $version_mismatch ) {
			$message .= ' ' . sprintf(
				/* translators: 1: Imported version, 2: Current version */
				__( 'Note: Settings were exported from version %1$s but you are running version %2$s. Please verify your settings.', 'digiconsent' ),
				esc_html( $import_version ),
				esc_html( $current_version )
			);
		}

		wp_send_json_success( array( 'message' => $message ) );
	}

	/**
	 * Save cookie category settings.
	 */
	public function save_category_settings() {
		if ( ! isset( $_POST['digiconsent_category_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['digiconsent_category_nonce'] ) ), 'digiconsent_save_category_settings' ) ) {
			wp_die( esc_html__( 'Invalid nonce', 'digiconsent' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions', 'digiconsent' ) );
		}

		$category = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
		$redirect_page = isset( $_POST['redirect_page'] ) ? sanitize_text_field( wp_unslash( $_POST['redirect_page'] ) ) : 'digiconsent';
		$redirect_tab = isset( $_POST['redirect_tab'] ) ? sanitize_text_field( wp_unslash( $_POST['redirect_tab'] ) ) : 'general';

		if ( empty( $category ) || ! in_array( $category, array( 'necessary', 'analytics', 'marketing', 'functional' ), true ) ) {
			wp_die( esc_html__( 'Invalid category', 'digiconsent' ) );
		}

		$settings = get_option( 'digiconsent_settings', array() );

		if ( ! isset( $settings['cookie_categories'] ) ) {
			$settings['cookie_categories'] = array();
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Complex array sanitized field-by-field below
		$cookie_categories_data = isset( $_POST['cookie_categories'][ $category ] ) ? wp_unslash( $_POST['cookie_categories'][ $category ] ) : array();

		// Validate that cookie_categories_data is an array.
		if ( ! is_array( $cookie_categories_data ) ) {
			$cookie_categories_data = array();
		}

		// Scripts are intentionally not sanitized as they need to contain custom JavaScript/HTML code.
		// Only admins with manage_options capability can save these (verified above).
		// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$head_scripts   = isset( $cookie_categories_data['head_scripts'] ) && is_string( $cookie_categories_data['head_scripts'] ) ? $cookie_categories_data['head_scripts'] : '';
		$body_scripts   = isset( $cookie_categories_data['body_scripts'] ) && is_string( $cookie_categories_data['body_scripts'] ) ? $cookie_categories_data['body_scripts'] : '';
		$footer_scripts = isset( $cookie_categories_data['footer_scripts'] ) && is_string( $cookie_categories_data['footer_scripts'] ) ? $cookie_categories_data['footer_scripts'] : '';
		// phpcs:enable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$category_settings = array(
			'enabled'         => isset( $cookie_categories_data['enabled'] ) ? true : false,
			'default_state'   => isset( $cookie_categories_data['default_state'] ) ? true : false,
			'name'            => isset( $cookie_categories_data['name'] ) ? sanitize_text_field( $cookie_categories_data['name'] ) : '',
			'description'     => isset( $cookie_categories_data['description'] ) ? wp_kses_post( $cookie_categories_data['description'] ) : '',
			'head_scripts'    => $head_scripts,
			'body_scripts'    => $body_scripts,
			'footer_scripts'  => $footer_scripts,
		);

		// Save quick-add fields for analytics category
		if ( 'analytics' === $category ) {
			$category_settings['gtm_id']    = isset( $cookie_categories_data['gtm_id'] ) ? sanitize_text_field( $cookie_categories_data['gtm_id'] ) : '';
			$category_settings['ga4_id']    = isset( $cookie_categories_data['ga4_id'] ) ? sanitize_text_field( $cookie_categories_data['ga4_id'] ) : '';
			$category_settings['hotjar_id'] = isset( $cookie_categories_data['hotjar_id'] ) ? sanitize_text_field( $cookie_categories_data['hotjar_id'] ) : '';
		}

		// Save quick-add fields for marketing category
		if ( 'marketing' === $category ) {
			$category_settings['facebook_pixel_id'] = isset( $cookie_categories_data['facebook_pixel_id'] ) ? sanitize_text_field( $cookie_categories_data['facebook_pixel_id'] ) : '';
			$category_settings['tiktok_pixel_id'] = isset( $cookie_categories_data['tiktok_pixel_id'] ) ? sanitize_text_field( $cookie_categories_data['tiktok_pixel_id'] ) : '';
			$category_settings['linkedin_partner_id'] = isset( $cookie_categories_data['linkedin_partner_id'] ) ? sanitize_text_field( $cookie_categories_data['linkedin_partner_id'] ) : '';
		}

		// Save quick-add fields for necessary category
		if ( 'necessary' === $category ) {
			$category_settings['google_maps_api_key'] = isset( $cookie_categories_data['google_maps_api_key'] ) ? sanitize_text_field( $cookie_categories_data['google_maps_api_key'] ) : '';
			$category_settings['recaptcha_site_key']  = isset( $cookie_categories_data['recaptcha_site_key'] ) ? sanitize_text_field( $cookie_categories_data['recaptcha_site_key'] ) : '';
		}

		// Save quick-add fields for functional category
		if ( 'functional' === $category ) {
			$category_settings['intercom_app_id'] = isset( $cookie_categories_data['intercom_app_id'] ) ? sanitize_text_field( $cookie_categories_data['intercom_app_id'] ) : '';
			$category_settings['zendesk_key']     = isset( $cookie_categories_data['zendesk_key'] ) ? sanitize_text_field( $cookie_categories_data['zendesk_key'] ) : '';
		}

		$settings['cookie_categories'][ $category ] = $category_settings;

		if ( 'necessary' === $category ) {
			$settings['cookie_categories'][ $category ]['enabled'] = true;
			$settings['cookie_categories'][ $category ]['default_state'] = true;
		}

		update_option( 'digiconsent_settings', $settings );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => $redirect_page,
					'tab'     => $redirect_tab,
					'updated' => 'true',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
}
