<?php
/**
 * DigiConsent admin: menu, screens, assets and the saving of the settings.
 *
 * @package DigiConsent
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
	 * Hook suffix of each screen, by page slug.
	 *
	 * @var array<string, string>
	 */
	private $screens = array();

	/**
	 * The four cookie categories, in the order they are shown.
	 *
	 * @var string[]
	 */
	const CATEGORIES = array( 'necessary', 'analytics', 'marketing', 'functional' );

	/**
	 * Option that holds where the email offer stands: first, second or done.
	 *
	 * @var string
	 */
	const OPTIN_OPTION = 'digiconsent_optin';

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
		add_action( 'wp_ajax_digiconsent_export_settings', array( $this, 'ajax_export_settings' ) );
		add_action( 'wp_ajax_digiconsent_import_settings', array( $this, 'ajax_import_settings' ) );
		add_action( 'admin_post_digiconsent_save_category_settings', array( $this, 'save_category_settings' ) );
		add_action( 'admin_post_digiconsent_banner_preview', array( $this, 'banner_preview' ) );
		add_action( 'admin_post_digiconsent_hide_upgrade', array( $this, 'hide_upgrade' ) );
		add_action( 'update_option_digiconsent_settings', array( $this, 'optin_after_publish' ) );
		add_action( 'wp_ajax_digiconsent_optin', array( $this, 'ajax_optin' ) );
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ) );
	}

	/**
	 * Add admin menu pages.
	 */
	public function add_admin_menu() {
		$this->screens['digiconsent'] = add_menu_page(
			__( 'DigiConsent', 'digiconsent' ),
			__( 'DigiConsent', 'digiconsent' ),
			'manage_options',
			'digiconsent',
			array( $this, 'render_dashboard_page' ),
			'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor"><path d="M257.5 27.6c-.8-5.4-4.9-9.8-10.3-10.6-22.1-3.1-44.6 .9-64.4 11.4l-74 39.5C89.1 78.4 73.2 94.9 63.4 115L26.7 190.6c-9.8 20.1-13 42.9-9.1 64.9l14.5 82.8c3.9 22.1 14.6 42.3 30.7 57.9l60.3 58.4c16.1 15.6 36.6 25.6 58.7 28.7l83 11.7c22.1 3.1 44.6-.9 64.4-11.4l74-39.5c19.7-10.5 35.6-27 45.4-47.2l36.7-75.5c9.8-20.1 13-42.9 9.1-64.9-.9-5.3-5.3-9.3-10.6-10.1-51.5-8.2-92.8-47.1-104.5-97.4-1.8-7.6-8-13.4-15.7-14.6-54.6-8.7-97.7-52-106.2-106.8zM208 144a32 32 0 1 1 0 64 32 32 0 1 1 0-64zM144 336a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm224-64a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg>' ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Menu icon as a data URI, as WordPress documents it.
			30
		);

		$pages = array(
			'digiconsent'           => array( __( 'Dashboard', 'digiconsent' ), 'render_dashboard_page' ),
			'digiconsent-settings'  => array( __( 'Settings', 'digiconsent' ), 'render_settings_page' ),
			'digiconsent-logs'      => array( __( 'Consent logs', 'digiconsent' ), 'render_logs_page' ),
			'digiconsent-analytics' => array( __( 'Statistics', 'digiconsent' ), 'render_analytics_page' ),
		);

		foreach ( $pages as $slug => $page ) {
			$this->screens[ $slug ] = add_submenu_page( 'digiconsent', $page[0], $page[0], 'manage_options', $slug, array( $this, $page[1] ) );
		}
	}

	/**
	 * Whether DigiConsent Pro is active and licensed, so its tabs and screens show.
	 *
	 * @return bool
	 */
	public static function pro_is_active() {
		return defined( 'DIGICONSENT_PRO_VERSION' ) && function_exists( 'digiconsent_pro_has_access' ) && digiconsent_pro_has_access();
	}

	/**
	 * Tabs of the settings screen, by group.
	 *
	 * @return array<string, array{title: string, tabs: array<string, string>}>
	 */
	public function get_settings_tabs() {
		$banner = array(
			'general' => __( 'General', 'digiconsent' ),
			'design'  => __( 'Design', 'digiconsent' ),
		);

		if ( self::pro_is_active() ) {
			$banner['behavior'] = __( 'Behavior', 'digiconsent' );
			$banner['advanced'] = __( 'Advanced', 'digiconsent' );
		}

		$groups = array(
			'banner'     => array(
				'title' => __( 'Banner', 'digiconsent' ),
				'tabs'  => $banner,
			),
			'categories' => array(
				'title' => __( 'Cookie categories', 'digiconsent' ),
				'tabs'  => array(
					'necessary'  => __( 'Necessary', 'digiconsent' ),
					'analytics'  => __( 'Analytics', 'digiconsent' ),
					'marketing'  => __( 'Marketing', 'digiconsent' ),
					'functional' => __( 'Functional', 'digiconsent' ),
				),
			),
			'tools'      => array(
				'title' => __( 'Tools', 'digiconsent' ),
				'tabs'  => array(
					'import-export' => __( 'Import and export', 'digiconsent' ),
				),
			),
		);

		/**
		 * Tabs of the settings screen, by group.
		 *
		 * @since 1.1.0
		 *
		 * @param array $groups Groups, each with a title and its tabs (id => label).
		 */
		return apply_filters( 'digiconsent_settings_tab_groups', $groups );
	}

	/**
	 * The tab asked for, or General when the name is not a known tab.
	 *
	 * @param string $tab Tab id, read from the address when empty.
	 * @return string
	 */
	public function get_active_tab( $tab = '' ) {
		if ( '' === $tab ) {
			$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks the tab to show.
		}

		foreach ( $this->get_settings_tabs() as $group ) {
			if ( isset( $group['tabs'][ $tab ] ) ) {
				return $tab;
			}
		}

		return 'general';
	}

	/**
	 * Path of the view of a tab. The tab must come from get_active_tab().
	 *
	 * @param string $tab Known tab id.
	 * @return string
	 */
	public function get_tab_file( $tab ) {
		if ( in_array( $tab, self::CATEGORIES, true ) ) {
			return DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/cookie-category.php';
		}

		$file = DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/' . $tab . '.php';

		/**
		 * Path of the view of a settings tab, for the tabs another plugin adds.
		 *
		 * @param string $file Default path.
		 * @param string $tab  Tab id.
		 */
		$file = apply_filters( 'digiconsent_settings_tab_file_path', $file, $tab );

		return file_exists( $file ) ? $file : DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/general.php';
	}

	/**
	 * Enqueue admin assets, each only on the screens that use it.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		$screen = array_search( $hook, $this->screens, true );

		if ( false === $screen && false === strpos( $hook, 'digiconsent' ) ) {
			return;
		}

		wp_enqueue_style( 'digiconsent-admin', DIGICONSENT_PLUGIN_URL . 'assets/css/admin.css', array(), DIGICONSENT_VERSION );

		if ( ! in_array( $screen, array( 'digiconsent-settings', 'digiconsent-analytics' ), true ) ) {
			// Registered only, for DigiConsent Pro 1.0 that lists it as a dependency on every screen.
			wp_register_script( 'digiconsent-admin', DIGICONSENT_PLUGIN_URL . 'assets/js/admin.js', array(), DIGICONSENT_VERSION, true );
			return;
		}

		$deps = array();

		if ( 'digiconsent-analytics' === $screen ) {
			wp_enqueue_script( 'digiconsent-chart', DIGICONSENT_PLUGIN_URL . 'assets/js/chart.min.js', array(), DIGICONSENT_VERSION, true );
			$deps[] = 'digiconsent-chart';
		} else {
			$tab = $this->get_active_tab();

			if ( 'design' === $tab ) {
				wp_enqueue_style( 'digiconsent-coloris', DIGICONSENT_PLUGIN_URL . 'assets/css/coloris.min.css', array(), DIGICONSENT_VERSION );
				wp_enqueue_script( 'digiconsent-coloris', DIGICONSENT_PLUGIN_URL . 'assets/js/coloris.min.js', array(), DIGICONSENT_VERSION, true );
				$deps[] = 'digiconsent-coloris';
			}

			if ( in_array( $tab, array( 'design', 'behavior', 'advanced' ), true ) ) {
				wp_enqueue_media();
			}

			if ( in_array( $tab, self::CATEGORIES, true ) && wp_enqueue_code_editor( array( 'type' => 'text/html' ) ) ) {
				$deps[] = 'code-editor';
			}
		}

		wp_enqueue_script( 'digiconsent-admin', DIGICONSENT_PLUGIN_URL . 'assets/js/admin.js', $deps, DIGICONSENT_VERSION, true );

		wp_localize_script(
			'digiconsent-admin',
			'digiconsentAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'digiconsent-nonce' ),
				'i18n'    => array(
					'changes'        => __( 'You have changes to save', 'digiconsent' ),
					'saved'          => __( 'All changes are saved', 'digiconsent' ),
					'copy'           => __( 'Copy', 'digiconsent' ),
					'copied'         => __( 'Copied', 'digiconsent' ),
					'show'           => __( 'Show', 'digiconsent' ),
					'hide'           => __( 'Hide', 'digiconsent' ),
					'chooseImage'    => __( 'Choose an image', 'digiconsent' ),
					'useImage'       => __( 'Use this image', 'digiconsent' ),
					'exported'       => __( 'The settings file is downloaded.', 'digiconsent' ),
					'exportFailed'   => __( 'The settings could not be exported.', 'digiconsent' ),
					'importFailed'   => __( 'The settings could not be imported.', 'digiconsent' ),
					'badFile'        => __( 'This file is not a DigiConsent settings file.', 'digiconsent' ),
					'views'          => __( 'Views', 'digiconsent' ),
					'accepted'       => __( 'Accepted', 'digiconsent' ),
					'rejected'       => __( 'Rejected', 'digiconsent' ),
					'acceptanceRate' => __( 'Acceptance Rate', 'digiconsent' ),
					'rejectionRate'  => __( 'Rejection Rate', 'digiconsent' ),
					'answers'        => __( 'Answers', 'digiconsent' ),
					'analytics'      => __( 'Analytics', 'digiconsent' ),
					'marketing'      => __( 'Marketing', 'digiconsent' ),
					'functional'     => __( 'Functional', 'digiconsent' ),
					'desktop'        => __( 'Desktop', 'digiconsent' ),
					'mobile'         => __( 'Mobile', 'digiconsent' ),
					'tablet'         => __( 'Tablet', 'digiconsent' ),
					'unknown'        => __( 'Unknown', 'digiconsent' ),
					'optinFailed'    => __( 'The email couldn\'t be sent, so please try again in a minute.', 'digiconsent' ),
				),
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
	 * After options.php saved, go back to the same tab with a notice.
	 */
	public function redirect_after_settings_save() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Only reads where to go back after a save WordPress already checked.
		if ( ! isset( $_GET['settings-updated'], $_GET['page'] ) || 'digiconsent-settings' !== $_GET['page'] ) {
			return;
		}

		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => 'digiconsent-settings',
					'tab'     => $this->get_active_tab( $tab ),
					'updated' => 'true',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Clean the settings before WordPress stores them.
	 *
	 * A form of the settings screen posts one tab with its id in "_tab": each setting of that tab is
	 * cleaned for its type and the other settings stay as they are. Any other write (import, code that
	 * calls update_option) cleans every known setting it holds.
	 *
	 * @param mixed $input Settings to store.
	 * @return array
	 */
	public function sanitize_settings( $input ) {
		$existing = get_option( 'digiconsent_settings', array() );
		$existing = is_array( $existing ) ? $existing : array();

		if ( ! is_array( $input ) ) {
			return $existing;
		}

		$tab = isset( $input['_tab'] ) ? sanitize_key( $input['_tab'] ) : '';
		unset( $input['_tab'] );

		$schema    = DigiConsent_Settings_Schema::get();
		$known     = $tab && isset( $schema[ $tab ] ) ? $schema[ $tab ] : array_merge( ...array_values( $schema ) );
		$sanitized = array();

		foreach ( $known as $key => $field ) {
			if ( array_key_exists( $key, $input ) ) {
				$sanitized[ $key ] = DigiConsent_Settings_Schema::clean( $input[ $key ], $field, isset( $existing[ $key ] ) ? $existing[ $key ] : null );
			}
			unset( $input[ $key ] );
		}

		if ( isset( $input['cookie_categories'] ) ) {
			$sanitized['cookie_categories'] = $this->sanitize_cookie_categories( $input['cookie_categories'] );
			unset( $input['cookie_categories'] );
		}

		if ( isset( $input['location_rules'] ) ) {
			$sanitized['location_rules'] = is_array( $input['location_rules'] ) ? apply_filters( 'digiconsent_sanitize_location_rules', $input['location_rules'] ) : array();
			unset( $input['location_rules'] );
		}

		// Settings no schema describes (a Pro version older than 1.1.0) keep their former cleaning.
		foreach ( $input as $key => $value ) {
			$key = sanitize_key( $key );
			if ( is_array( $value ) ) {
				$sanitized[ $key ] = map_deep( $value, 'sanitize_text_field' );
			} elseif ( is_bool( $value ) ) {
				$sanitized[ $key ] = $value;
			} else {
				$sanitized[ $key ] = sanitize_text_field( $value );
			}
		}

		if ( $tab && ! isset( $schema[ $tab ] ) ) {
			$sanitized = $this->legacy_checkboxes( $tab, $sanitized );
		}

		$merged = array_merge( $existing, $sanitized );

		/**
		 * Settings about to be stored.
		 *
		 * @param array $merged   Cleaned settings merged over the stored ones.
		 * @param array $input    What was posted and no schema described.
		 * @param array $existing Stored settings.
		 */
		return DigiConsent::restore_default_texts( apply_filters( 'digiconsent_sanitize_settings', $merged, $input, $existing ) );
	}

	/**
	 * Switches of a tab no schema describes: an unchecked box is not posted, so it is set to false.
	 *
	 * @param string $tab       Tab id.
	 * @param array  $sanitized Cleaned settings of that tab.
	 * @return array
	 */
	private function legacy_checkboxes( $tab, array $sanitized ) {
		$checkboxes = apply_filters( 'digiconsent_sanitize_tab_checkboxes', array() );

		if ( empty( $checkboxes[ $tab ] ) ) {
			return $sanitized;
		}

		// Pro 1.0 lists these under Advanced without showing them: setting them to false stopped the log and the statistics.
		$not_shown = array( 'enable_analytics', 'log_consent', 'cache_compatibility', 'minify_assets' );

		foreach ( array_diff( $checkboxes[ $tab ], $not_shown ) as $checkbox ) {
			if ( ! isset( $sanitized[ $checkbox ] ) ) {
				$sanitized[ $checkbox ] = false;
			}
		}

		return $sanitized;
	}

	/**
	 * Sanitize cookie categories array.
	 *
	 * @param mixed $categories Cookie categories array.
	 * @return array Sanitized cookie categories.
	 */
	private function sanitize_cookie_categories( $categories ) {
		if ( ! is_array( $categories ) ) {
			return array();
		}

		$sanitized = array();

		foreach ( $categories as $category_key => $category_data ) {
			if ( ! in_array( $category_key, self::CATEGORIES, true ) || ! is_array( $category_data ) ) {
				continue;
			}

			$sanitized[ $category_key ] = $this->clean_category( $category_key, $category_data );
		}

		return $sanitized;
	}

	/**
	 * One cookie category, cleaned field by field.
	 *
	 * @param string $category Category key.
	 * @param array  $data     Raw category data.
	 * @return array
	 */
	private function clean_category( $category, array $data ) {
		$clean = array(
			'enabled'          => 'necessary' === $category || ( ! empty( $data['enabled'] ) && 'false' !== $data['enabled'] ),
			'default_state'    => 'necessary' === $category || ( ! empty( $data['default_state'] ) && 'false' !== $data['default_state'] ),
			'sale_share'       => 'necessary' !== $category && ( isset( $data['sale_share'] ) ? ! empty( $data['sale_share'] ) && 'false' !== $data['sale_share'] : 'marketing' === $category ),
			'name'             => isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '',
			'description'      => isset( $data['description'] ) ? wp_kses_post( $data['description'] ) : '',
			'optional_cookies' => isset( $data['optional_cookies'] ) && is_array( $data['optional_cookies'] ) ? array_values( array_filter( array_map( 'sanitize_key', $data['optional_cookies'] ) ) ) : array(),
		);

		foreach ( self::get_service_fields( $category ) as $field => $label ) {
			$clean[ $field ] = isset( $data[ $field ] ) ? sanitize_text_field( $data[ $field ] ) : '';
		}

		/**
		 * One cookie category, cleaned. Pro adds its script fields here.
		 *
		 * @param array  $clean    Cleaned category.
		 * @param array  $data     Raw category data.
		 * @param string $category Category key.
		 */
		return apply_filters( 'digiconsent_sanitize_category', $clean, $data, $category );
	}

	/**
	 * The ids a category takes for the services it sets up on its own.
	 *
	 * @param string $category Category key.
	 * @return array<string, string> Field => service name.
	 */
	public static function get_service_fields( $category ) {
		$fields = array(
			'necessary'  => array(
				'google_maps_api_key' => 'Google Maps',
				'recaptcha_site_key'  => 'Google reCAPTCHA',
			),
			'analytics'  => array(
				'gtm_id'    => 'Google Tag Manager',
				'ga4_id'    => 'Google Analytics 4',
				'hotjar_id' => 'Hotjar',
			),
			'marketing'  => array(
				'facebook_pixel_id'   => 'Meta Pixel',
				'tiktok_pixel_id'     => 'TikTok Pixel',
				'linkedin_partner_id' => 'LinkedIn Insight Tag',
			),
			'functional' => array(
				'intercom_app_id' => 'Intercom',
				'zendesk_key'     => 'Zendesk Chat',
			),
		);

		return isset( $fields[ $category ] ) ? $fields[ $category ] : array();
	}

	/**
	 * Render dashboard page.
	 */
	public function render_dashboard_page() {
		$summary  = DigiConsent_Analytics::get_summary();
		$settings = get_option( 'digiconsent_settings', array() );
		require DIGICONSENT_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * Hides the DigiConsent Pro box of the settings screen for this user, for good.
	 */
	public function hide_upgrade() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to change these settings.', 'digiconsent' ), 403 );
		}
		check_admin_referer( 'digiconsent_hide_upgrade' );
		update_user_meta( get_current_user_id(), 'digiconsent_hide_upgrade', 1 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=digiconsent-settings' ) );
		exit;
	}

	/**
	 * Opens the email offer the first time an owner saves the settings, which publishes their banner.
	 * Activation stores the defaults with add_option(), so the offer never comes from it.
	 */
	public function optin_after_publish() {
		if ( current_user_can( 'manage_options' ) && ! get_option( self::OPTIN_OPTION ) ) {
			update_option( self::OPTIN_OPTION, 'first', false );
		}
	}

	/**
	 * Card of the email offer this user sees on the settings screen: first, second, or none.
	 * Never while DigiConsent Pro runs, which defines DIGICONSENT_PRO_VERSION.
	 *
	 * @return string first, second, or an empty string.
	 */
	public static function optin_step() {
		if ( defined( 'DIGICONSENT_PRO_VERSION' ) || ! current_user_can( 'manage_options' ) ) {
			return '';
		}

		$step = get_option( self::OPTIN_OPTION );

		return in_array( $step, array( 'first', 'second' ), true ) ? $step : '';
	}

	/**
	 * Answer to the email offer: "No thanks", or the address that digihold.me adds to the cookie law alerts.
	 */
	public function ajax_optin() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		$step = self::optin_step();

		if ( ! $step ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'digiconsent' ) ), 403 );
		}

		if ( ! empty( $_POST['decline'] ) ) {
			update_option( self::OPTIN_OPTION, 'first' === $step ? 'second' : 'done', false );
			wp_send_json_success();
		}

		$email = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';

		if ( ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => __( 'Please check the email address and try again.', 'digiconsent' ) ) );
		}

		// The default user agent of WordPress holds the address of the site, so it is replaced.
		$response = wp_remote_post(
			'https://digihold.me/wp-json/digihold/v1/guide',
			array(
				'timeout'    => 10,
				'user-agent' => 'DigiConsent/' . DIGICONSENT_VERSION,
				'headers'    => array( 'Content-Type' => 'application/json' ),
				'body'       => wp_json_encode(
					array(
						'email'  => $email,
						'guide'  => 'cookie-law-alerts',
						'source' => 'digiconsent',
					)
				),
			)
		);
		$body     = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( 200 === (int) wp_remote_retrieve_response_code( $response ) && ! empty( $body['ok'] ) ) {
			update_option( self::OPTIN_OPTION, 'done', false );
			wp_send_json_success( array( 'message' => __( 'Done, a short email confirms it, so check your inbox in a few minutes.', 'digiconsent' ) ) );
		}

		wp_send_json_error(
			array(
				'message' => ! empty( $body['message'] ) && is_string( $body['message'] ) ? sanitize_text_field( $body['message'] ) : __( 'The email couldn\'t be sent, so please try again in a minute.', 'digiconsent' ),
			)
		);
	}

	/**
	 * Page of the banner preview: the stored settings, or the values of the form before a save,
	 * cleaned as a save would clean them. Nothing is stored.
	 */
	public function banner_preview() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to see this page.', 'digiconsent' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'digiconsent_banner_preview', 'digiconsent_preview_nonce' );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned by sanitize_settings() below.
		$posted   = isset( $_POST['digiconsent_settings'] ) ? wp_unslash( $_POST['digiconsent_settings'] ) : null;
		$settings = is_array( $posted ) ? $this->sanitize_settings( $posted ) : get_option( 'digiconsent_settings', array() );

		nocache_headers();
		DigiConsent::get_instance()->render_banner_preview( is_array( $settings ) ? $settings : array() );
		exit;
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		$settings   = DigiConsent::translate_default_texts( wp_parse_args( get_option( 'digiconsent_settings', array() ), DigiConsent::get_instance()->get_default_options() ) );
		$active_tab = $this->get_active_tab();
		$tab_groups = $this->get_settings_tabs();
		$tab_file   = $this->get_tab_file( $active_tab );
		require DIGICONSENT_PLUGIN_DIR . 'admin/views/settings.php';
	}

	/**
	 * Render consent logs page.
	 */
	public function render_logs_page() {
		$page     = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks the page of the list.
		$per_page = 50;

		$logs        = DigiConsent_Database::get_consent_logs(
			array(
				'limit'  => $per_page,
				'offset' => ( $page - 1 ) * $per_page,
			)
		);
		$total_logs  = (int) DigiConsent_Database::get_total_consent_logs();
		$total_pages = (int) ceil( $total_logs / $per_page );

		require DIGICONSENT_PLUGIN_DIR . 'admin/views/logs.php';
	}

	/**
	 * Render analytics page.
	 */
	public function render_analytics_page() {
		require DIGICONSENT_PLUGIN_DIR . 'admin/views/analytics.php';
	}

	/**
	 * Handle AJAX request to export settings.
	 */
	public function ajax_export_settings() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'digiconsent' ) ), 403 );
		}

		wp_send_json_success(
			array(
				'settings' => get_option( 'digiconsent_settings', array() ),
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
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'digiconsent' ) ), 403 );
		}

		$import_data = isset( $_POST['import_data'] ) ? json_decode( wp_unslash( $_POST['import_data'] ), true ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Every value is cleaned by sanitize_settings() through update_option().

		if ( ! is_array( $import_data ) || ! isset( $import_data['settings'] ) || ! is_array( $import_data['settings'] ) ) {
			wp_send_json_error( array( 'message' => __( 'This file is not a DigiConsent settings file.', 'digiconsent' ) ) );
		}

		update_option( 'digiconsent_settings', $import_data['settings'] );

		$message = __( 'The settings are imported.', 'digiconsent' );
		$version = isset( $import_data['version'] ) ? sanitize_text_field( $import_data['version'] ) : '';

		if ( $version && version_compare( $version, DIGICONSENT_VERSION, '!=' ) ) {
			$message .= ' ' . sprintf(
				/* translators: 1: version that exported the file, 2: version installed */
				__( 'They come from version %1$s and this site runs %2$s, so check each tab once.', 'digiconsent' ),
				$version,
				DIGICONSENT_VERSION
			);
		}

		wp_send_json_success( array( 'message' => $message ) );
	}

	/**
	 * Save the settings of one cookie category.
	 */
	public function save_category_settings() {
		if ( ! isset( $_POST['digiconsent_category_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['digiconsent_category_nonce'] ) ), 'digiconsent_save_category_settings' ) ) {
			wp_die( esc_html__( 'This form has expired. Go back, reload the page and save again.', 'digiconsent' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'digiconsent' ) );
		}

		$category = isset( $_POST['category'] ) ? sanitize_key( wp_unslash( $_POST['category'] ) ) : '';

		if ( ! in_array( $category, self::CATEGORIES, true ) ) {
			wp_die( esc_html__( 'This cookie category does not exist.', 'digiconsent' ) );
		}

		$raw = isset( $_POST['cookie_categories'][ $category ] ) && is_array( $_POST['cookie_categories'][ $category ] ) ? wp_unslash( $_POST['cookie_categories'][ $category ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned field by field in clean_category().

		$settings = get_option( 'digiconsent_settings', array() );
		$settings = is_array( $settings ) ? $settings : array();
		$previous = isset( $settings['cookie_categories'][ $category ] ) ? $settings['cookie_categories'][ $category ] : array();

		$clean = $this->clean_category( $category, $raw );

		/**
		 * One cookie category, about to be saved from its tab.
		 *
		 * @param array  $clean    Cleaned category.
		 * @param array  $raw      Raw posted data.
		 * @param string $category Category key.
		 * @param array  $previous Stored category.
		 */
		$settings['cookie_categories'][ $category ] = apply_filters( 'digiconsent_save_category_settings', $clean, $raw, $category, $previous );

		update_option( 'digiconsent_settings', $settings );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => 'digiconsent-settings',
					'tab'     => $category,
					'updated' => 'true',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * One sentence at the bottom of the DigiConsent screens.
	 *
	 * @param string $text Default footer text.
	 * @return string
	 */
	public function footer_text( $text ) {
		$screen = get_current_screen();

		if ( ! $screen || ! in_array( $screen->id, $this->screens, true ) ) {
			return $text;
		}

		return sprintf(
			/* translators: %s: link to the reviews of DigiConsent on WordPress.org */
			esc_html__( 'If DigiConsent helps you, %s helps other people find it.', 'digiconsent' ),
			'<a href="https://wordpress.org/support/plugin/digiconsent/reviews/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'a review on WordPress.org', 'digiconsent' ) . '</a>'
		);
	}
}
